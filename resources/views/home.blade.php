@extends('layouts.site')

@section('content')
<div class="wrap">
    <div class="hero">
        <div>
            <h1>One model gives you an answer. A council gives you a <em>verdict</em>.</h1>
            <p class="sub">Kondi is an open-source desktop app that puts multiple LLMs in one room — a manager plans, consultants weigh in, a worker executes, a reviewer tears it apart. You get the result that survived.</p>
            <div class="hero-ctas">
                <a class="btn btn-primary" href="https://github.com/thisPointOn/kondi/releases/latest" rel="noopener">Download Kondi</a>
                <a class="btn btn-ghost" href="{{ route('chat') }}">Try the live chat</a>
            </div>
            <p class="hero-meta">macOS · Windows · Linux — MIT licensed, runs locally</p>
        </div>

        <div class="ledger" id="hero-ledger" aria-label="Example council session">
            <div class="ledger-bar"><span class="dot"></span> council in session — “should we cache per-user or per-request?”</div>
            <div class="ledger-body" id="ledger-body"></div>
        </div>
    </div>
</div>

<section id="how">
    <div class="wrap">
        <p class="eyebrow">The procedure</p>
        <h2>Deliberation is a state machine, not a group chat.</h2>
        <p class="section-sub">Every council runs the same auditable sequence. Models analyze independently before they see each other's takes — that's what stops multi-agent setups from collapsing into agreement loops.</p>
        <div class="procedure">
            <div class="phase"><span class="num">01</span><span class="name">Framing</span><p>The manager restates the problem, constraints, and what a good outcome looks like.</p></div>
            <div class="phase"><span class="num">02</span><span class="name">Independent analysis</span><p>Each consultant answers alone, before reading anyone else. No anchoring.</p></div>
            <div class="phase"><span class="num">03</span><span class="name">Discussion rounds</span><p>Positions collide. Disagreements are surfaced instead of averaged away.</p></div>
            <div class="phase"><span class="num">04</span><span class="name">Decision & directive</span><p>The manager rules and issues a concrete directive to the worker.</p></div>
            <div class="phase"><span class="num">05</span><span class="name">Execution</span><p>The worker builds it — with real tools: files, git, shell, web, any MCP server.</p></div>
            <div class="phase"><span class="num">06</span><span class="name">Review</span><p>A reviewer attacks the result. Revisions loop until it holds or honestly fails.</p></div>
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <p class="eyebrow">The delegates</p>
        <h2>Every seat can be a different model, from a different provider.</h2>
        <p class="section-sub">Nine providers in one session: Anthropic, OpenAI, Google, DeepSeek, xAI, Z.AI, NVIDIA NIM, Ollama — plus your Claude Code or Codex subscription via CLI. No lock-in, per-persona.</p>
        <div class="roles">
            <div class="role" data-role="manager"><span class="role-tag">Manager</span><h3>Chairs the session</h3><p>Frames the problem, runs the rounds, makes the call. Give this seat to your strongest reasoner.</p></div>
            <div class="role" data-role="consultant"><span class="role-tag">Consultant</span><h3>Advises independently</h3><p>Domain takes formed in isolation — a security view, a cost view, a contrarian view.</p></div>
            <div class="role" data-role="worker"><span class="role-tag">Worker</span><h3>Does the work</h3><p>Writes the code and files with real tool access, contained to its working directory.</p></div>
            <div class="role" data-role="reviewer"><span class="role-tag">Reviewer</span><h3>Holds the red pen</h3><p>Tries to break the deliverable before you ship it. Dissent is the feature.</p></div>
        </div>
    </div>
</section>

<section class="nim-band" id="free">
    <div class="wrap">
        <p class="eyebrow">Run it for $0</p>
        <div class="nim-grid">
            <div>
                <h2>NVIDIA is giving away the inference. Kondi puts it to work.</h2>
                <p class="section-sub">A free developer key from <a href="https://build.nvidia.com" rel="noopener">build.nvidia.com</a> — two minutes, no credit card — runs an entire council on NVIDIA's hosted frontier open models. Kondi ships a built-in routing profile for it: Nemotron plans, GLM codes, DeepSeek reviews.</p>
                <p class="nim-note">Every model in Kondi's NIM catalog is verified with real streaming completions — NIM advertises a few models that don't actually work; we ship only the ones that do. The chat demo on this site runs on the same free credits.</p>
            </div>
            <ul class="nim-models">
                <li><span>nemotron-3-ultra-550b</span><span class="price">free credits</span></li>
                <li><span>nemotron-3-super-120b</span><span class="price">free credits</span></li>
                <li><span>deepseek-v4-pro</span><span class="price">free credits</span></li>
                <li><span>glm-5.2</span><span class="price">free credits</span></li>
                <li><span>gpt-oss-120b</span><span class="price">free credits</span></li>
                <li><span>nemotron-super-49b · nano-30b</span><span class="price">free credits</span></li>
            </ul>
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <p class="eyebrow">Beyond the council room</p>
        <h2>Built for real work, not demos.</h2>
        <div class="feature-grid">
            <div class="feature"><h3>Real tools via MCP</h3><p>Agents read files, commit to git, query databases, search the web — any MCP server you connect, 120+ built-in tools.</p></div>
            <div class="feature"><h3>Write containment</h3><p>Workers run with real file access but cannot write outside their working directory — enforced by hooks, not honor system.</p></div>
            <div class="feature"><h3>Pipelines</h3><p>Chain councils into multi-stage workflows with human approval gates. Research feeds design feeds implementation feeds review.</p></div>
            <div class="feature"><h3>Honest failure</h3><p>A council that couldn't do the job says so. No false “completed” — the ledger shows exactly what happened and why.</p></div>
            <div class="feature"><h3>Local-first</h3><p>Keys, tokens, and history stay on your machine. CLI providers reuse the subscriptions you already pay for.</p></div>
            <div class="feature"><h3>Smart routing</h3><p>Budget profiles pick the right model per phase — or pin every seat yourself. Your custom profiles show up everywhere.</p></div>
        </div>
    </div>
</section>

<section id="download">
    <div class="wrap">
        <p class="eyebrow">Get Kondi</p>
        <h2>Download, add one key, convene.</h2>
        <div class="dl-row">
            <a class="btn btn-primary" href="https://github.com/thisPointOn/kondi/releases/latest" rel="noopener">Latest release — macOS / Windows / Linux</a>
            <a class="btn btn-ghost" href="https://github.com/thisPointOn/kondi" rel="noopener">Star on GitHub</a>
        </div>
        <p class="dl-note">MIT licensed · Tauri (Rust + React) · unsigned dev builds for now — macOS: right-click → Open</p>
    </div>
</section>
@endsection
