<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kondi — councils of LLMs that plan, code, and review together')</title>
    <meta name="description" content="@yield('description', 'Kondi is an open-source desktop app that runs councils of multiple LLMs — different models plan, code, and review each other\'s work. Runs free on NVIDIA NIM credits.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,700;12..96,800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrap">
        <header class="site-head">
            <a class="brand" href="{{ route('home') }}">kondi<span class="tld">.com</span></a>
            <nav class="site-nav">
                <a class="nav-plain" href="{{ route('home') }}#how">How it works</a>
                <a class="nav-plain" href="{{ route('home') }}#free">Run it free</a>
                <a href="https://github.com/thisPointOn/kondi" rel="noopener">GitHub</a>
                <a class="nav-cta" href="{{ route('chat') }}">Try the chat</a>
            </nav>
        </header>
    </div>

    @yield('content')

    <div class="wrap">
        <footer class="site-foot">
            <div>Kondi — open source, MIT licensed. Your keys never leave your machine.</div>
            <div>
                <a href="https://github.com/thisPointOn/kondi" rel="noopener">GitHub</a> ·
                <a href="https://github.com/thisPointOn/kondi/releases/latest" rel="noopener">Download</a> ·
                <a href="{{ route('chat') }}">Live chat demo</a>
            </div>
        </footer>
    </div>
</body>
</html>
