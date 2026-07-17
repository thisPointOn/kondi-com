<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    /**
     * Models served by the demo — the same completion-verified subset Kondi
     * ships (NIM's /models list advertises models that don't work; these are
     * tested with real streaming completions).
     */
    public const MODELS = [
        'nvidia/nemotron-3-super-120b-a12b'        => 'Nemotron 3 Super 120B',
        'nvidia/nemotron-3-ultra-550b-a55b'        => 'Nemotron 3 Ultra 550B',
        'deepseek-ai/deepseek-v4-pro'              => 'DeepSeek V4 Pro',
        'z-ai/glm-5.2'                             => 'GLM 5.2',
        'nvidia/llama-3.3-nemotron-super-49b-v1.5' => 'Nemotron Super 49B',
        'openai/gpt-oss-120b'                      => 'GPT-OSS 120B',
        'nvidia/nemotron-3-nano-30b-a3b'           => 'Nemotron 3 Nano 30B',
    ];

    private const PER_MINUTE = 8;      // messages per IP per minute
    private const PER_DAY = 60;        // messages per IP per day
    private const GLOBAL_PER_DAY = 1500; // all visitors combined — protects the credit pool

    public function stream(Request $request)
    {
        $data = $request->validate([
            'model'              => 'required|string',
            'messages'           => 'required|array|min:1|max:16',
            'messages.*.role'    => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:8000',
        ]);

        if (! array_key_exists($data['model'], self::MODELS)) {
            return response()->json(['error' => 'Unknown model.'], 422);
        }

        $ip = $request->ip();

        if (RateLimiter::tooManyAttempts('chat-min:'.$ip, self::PER_MINUTE)) {
            return response()->json(['error' => 'Slow down a little — you can send '.self::PER_MINUTE.' messages per minute.'], 429);
        }
        $daily = (int) Cache::get('chat-day:'.$ip, 0);
        if ($daily >= self::PER_DAY) {
            return response()->json(['error' => 'You have used today\'s free demo allowance ('.self::PER_DAY.' messages). Download Kondi to chat without limits on your own key.'], 429);
        }
        $global = (int) Cache::get('chat-day:global', 0);
        if ($global >= self::GLOBAL_PER_DAY) {
            return response()->json(['error' => 'The shared demo pool is used up for today. Download Kondi and bring a free NVIDIA key — it takes two minutes.'], 429);
        }

        RateLimiter::hit('chat-min:'.$ip, 60);
        Cache::put('chat-day:'.$ip, $daily + 1, now()->addDay());
        Cache::put('chat-day:global', $global + 1, now()->addDay());

        $payload = [
            'model'      => $data['model'],
            'messages'   => array_merge(
                [['role' => 'system', 'content' => 'You are a helpful assistant on kondi.com, the site for Kondi — an open-source desktop app that runs councils of multiple LLMs which plan, code, and review together. Answer the user\'s questions plainly and helpfully on any topic. Keep responses concise.']],
                $data['messages']
            ),
            'stream'     => true,
            'max_tokens' => 1024,
        ];

        return response()->stream(function () use ($payload) {
            $ch = curl_init(rtrim(config('services.nvidia.base_url'), '/').'/chat/completions');
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer '.config('services.nvidia.key'),
                    'Content-Type: application/json',
                    'Accept: text/event-stream',
                ],
                CURLOPT_WRITEFUNCTION  => function ($ch, $chunk) {
                    echo $chunk;
                    if (ob_get_level() > 0) {
                        ob_flush();
                    }
                    flush();

                    return strlen($chunk);
                },
                CURLOPT_CONNECTTIMEOUT => 20,
                CURLOPT_TIMEOUT        => 180,
            ]);
            curl_exec($ch);
            if (curl_errno($ch)) {
                echo "data: ".json_encode(['error' => 'Upstream connection failed. Try again.'])."\n\n";
            }
            curl_close($ch);
        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
