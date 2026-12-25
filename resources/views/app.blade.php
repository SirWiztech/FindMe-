<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <meta name="description" content="FindMe helps you discover trusted local businesses in your city — food, fashion, repairs and more — with WhatsApp contacts, photos and prices.">
        <meta name="keywords" content="FindMe, findme.ng, FindMe Nigeria, local businesses Nigeria, business directory Nigeria, find businesses near me, WhatsApp business contacts Nigeria, Onitsha businesses">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('app.name', 'FindMe') }}">
        <meta property="og:title" content="{{ config('app.name', 'FindMe') }} — Find trusted local businesses near you">
        <meta property="og:description" content="Discover trusted local businesses in your city — food, fashion, repairs and more — with WhatsApp contacts, photos and prices.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('findme-logo-pack/findme-logo-3.png') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ config('app.name', 'FindMe') }} — Find trusted local businesses near you">
        <meta name="twitter:description" content="Discover trusted local businesses in your city — food, fashion, repairs and more — with WhatsApp contacts, photos and prices.">
        <meta name="twitter:image" content="{{ asset('findme-logo-pack/findme-logo-3.png') }}">
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    ['@type' => 'Organization', 'name' => config('app.name', 'FindMe'), 'url' => url('/'), 'logo' => asset('findme-logo-pack/findme-icon-3.png')],
                    ['@type' => 'WebSite', 'name' => config('app.name', 'FindMe'), 'url' => url('/')],
                ],
            ]) !!}
        </script>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('findme-logo-pack/findme-icon-3.png') }}">
        <style>
            #findme-preloader{position:fixed;inset:0;z-index:9999;display:grid;place-content:center;justify-items:center;gap:16px;background:#fff;transition:opacity .45s ease,visibility .45s ease}
            #findme-preloader.gone{opacity:0;visibility:hidden;pointer-events:none}
            .fm-preloader-logo{animation:fm-preloader-spin 1.8s cubic-bezier(.65,0,.35,1) infinite}
            @keyframes fm-preloader-spin{0%{transform:rotate(0deg) scale(1)}50%{transform:rotate(180deg) scale(1.07)}100%{transform:rotate(360deg) scale(1)}}
            .fm-preloader-word{font-family:'Bricolage Grotesque',sans-serif;font-weight:800;font-size:1.4rem;color:#000}
            .fm-preloader-bar{width:120px;height:8px;border:2px solid #000;border-radius:999px;overflow:hidden}
            .fm-preloader-bar i{display:block;height:100%;width:40%;background:#25D366;animation:fm-preloader-slide 1.1s ease-in-out infinite}
            @keyframes fm-preloader-slide{0%{transform:translateX(-120%)}100%{transform:translateX(320%)}}
            @media(prefers-reduced-motion:reduce){.fm-preloader-logo,.fm-preloader-bar i{animation:none}}
        </style>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.ts','resources/css/app.css', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    </head>
    <body class="font-sans antialiased">
        <div id="findme-preloader" aria-hidden="true">
            <img class="fm-preloader-logo" src="{{ asset('findme-icon-green.svg') }}" width="84" height="84" alt="FindMe">
            <span class="fm-preloader-word">FindMe</span>
            <span class="fm-preloader-bar"><i></i></span>
        </div>
        <script>
            window.setTimeout(function () {
                var p = document.getElementById('findme-preloader');
                if (p) { p.classList.add('gone'); window.setTimeout(function () { p.remove(); }, 500); }
            }, 4000);
        </script>
        @inertia
    </body>
</html>
