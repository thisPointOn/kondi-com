@extends('layouts.site')

@section('title', 'Kondi — live chat demo (free NVIDIA NIM models)')
@section('description', 'Chat with Nemotron, DeepSeek V4 Pro, GLM 5.2 and more — switch models mid-conversation. Runs on NVIDIA NIM free developer credits.')

@section('content')
<div class="chat-shell">
    <div class="chat-top">
        <div class="model-pick">
            <label for="model">model</label>
            <select id="model">
                @foreach (\App\Http\Controllers\ChatController::MODELS as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-ghost" id="clear" style="padding:7px 14px; font-size:13px;">New chat</button>
    </div>

    <div class="chat-log" id="log">
        <div class="msg assistant">
            <div class="m-who">kondi.com</div>
            <div class="m-body">This is the multi-model chat from Kondi, running in your browser on NVIDIA NIM free credits. Pick a model above — you can switch mid-conversation and ask the next model what it thinks of the last one's answer. The full app puts these same models in a council. Ask anything.</div>
        </div>
    </div>

    <div class="chat-input">
        <textarea id="input" placeholder="Ask anything — Enter to send, Shift+Enter for a new line" rows="1"></textarea>
        <button id="send">Send</button>
    </div>
    <p class="chat-hint">Rate-limited demo on shared free credits · want unlimited? <a href="https://build.nvidia.com" rel="noopener">get your own free key</a> and <a href="https://github.com/thisPointOn/kondi/releases/latest" rel="noopener">download Kondi</a></p>
</div>

<script>
const log = document.getElementById('log');
const input = document.getElementById('input');
const sendBtn = document.getElementById('send');
const modelSel = document.getElementById('model');
const csrf = document.querySelector('meta[name="csrf-token"]').content;
let history = [];
let busy = false;

function addMsg(cls, who, text) {
  const el = document.createElement('div');
  el.className = 'msg ' + cls;
  el.innerHTML = '<div class="m-who"></div><div class="m-body"></div>';
  el.querySelector('.m-who').textContent = who;
  el.querySelector('.m-body').textContent = text;
  log.appendChild(el);
  log.scrollTop = log.scrollHeight;
  return el.querySelector('.m-body');
}

async function send() {
  const text = input.value.trim();
  if (!text || busy) return;
  busy = true; sendBtn.disabled = true; input.value = '';
  const model = modelSel.value;
  const shortName = modelSel.options[modelSel.selectedIndex].text;

  addMsg('user', 'you', text);
  history.push({ role: 'user', content: text });
  const body = addMsg('assistant', shortName, '…');

  try {
    const res = await fetch('{{ route('chat.stream') }}', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ model, messages: history.slice(-12) }),
    });

    if (!res.ok) {
      const err = await res.json().catch(() => ({}));
      body.parentElement.classList.add('error');
      body.textContent = err.error || ('Request failed (' + res.status + '). Try again.');
      busy = false; sendBtn.disabled = false;
      return;
    }

    const reader = res.body.getReader();
    const decoder = new TextDecoder();
    let buf = '', answer = '';
    body.textContent = '';

    while (true) {
      const { done, value } = await reader.read();
      if (done) break;
      buf += decoder.decode(value, { stream: true });
      const parts = buf.split('\n\n');
      buf = parts.pop();
      for (const part of parts) {
        for (const line of part.split('\n')) {
          if (!line.startsWith('data:')) continue;
          const data = line.slice(5).trim();
          if (data === '[DONE]') continue;
          try {
            const j = JSON.parse(data);
            if (j.error) { body.parentElement.classList.add('error'); body.textContent = typeof j.error === 'string' ? j.error : 'Upstream error — try again.'; continue; }
            if (!answer && j.choices?.[0]?.delta?.reasoning_content) { body.textContent = 'thinking…'; }
            const delta = j.choices?.[0]?.delta?.content;
            if (delta) {
              answer += delta;
              body.textContent = answer;
              const nearBottom = log.scrollHeight - log.scrollTop - log.clientHeight < 120;
              if (nearBottom) log.scrollTop = log.scrollHeight;
            }
          } catch {}
        }
      }
    }
    if (answer) history.push({ role: 'assistant', content: answer });
    else if (!body.parentElement.classList.contains('error')) { body.parentElement.classList.add('error'); body.textContent = 'No response — the model may be busy. Try again or switch models.'; }
  } catch (e) {
    body.parentElement.classList.add('error');
    body.textContent = 'Connection lost — try again.';
  }
  busy = false; sendBtn.disabled = false; input.focus();
}

sendBtn.addEventListener('click', send);
input.addEventListener('keydown', (e) => {
  if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(); }
});
document.getElementById('clear').addEventListener('click', () => {
  history = [];
  log.innerHTML = '';
  addMsg('assistant', 'kondi.com', 'Fresh session. Pick a model and go.');
});
</script>
@endsection
