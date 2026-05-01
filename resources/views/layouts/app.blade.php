<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'NHA XÁ — Lụa tơ tằm chính gốc từ làng nghề Nha Xá, Hà Nam. Hơn 700 năm truyền thống dệt lụa thủ công.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <title>@yield('title', 'NHA XÁ — Lụa Tơ Tằm Chính Gốc')</title>

    {{-- Canonical --}}
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Hreflang --}}
    <link rel="alternate" hreflang="vi" href="{{ url(request()->path()) }}">
    <link rel="alternate" hreflang="en" href="{{ url('en/' . (request()->path() === '/' ? '' : request()->path())) }}">
    <link rel="alternate" hreflang="x-default" href="{{ url(request()->path()) }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'NHA XÁ — Lụa Tơ Tằm Chính Gốc')">
    <meta property="og:description" content="@yield('meta_description', 'NHA XÁ — Lụa tơ tằm chính gốc từ làng nghề Nha Xá, Hà Nam. Hơn 700 năm truyền thống dệt lụa thủ công.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset(\App\Models\SiteSetting::get('site_og_image', 'images/nhaxa-og.jpg')))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="NHA XÁ">
    <meta property="og:locale" content="{{ app()->getLocale() === 'vi' ? 'vi_VN' : 'en_US' }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'NHA XÁ — Lụa Tơ Tằm Chính Gốc')">
    <meta name="twitter:description" content="@yield('meta_description', 'NHA XÁ — Lụa tơ tằm chính gốc từ làng nghề Nha Xá, Hà Nam. Hơn 700 năm truyền thống dệt lụa thủ công.')">
    <meta name="twitter:image" content="@yield('og_image', asset(\App\Models\SiteSetting::get('site_og_image', 'images/nhaxa-og.jpg')))">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Libre+Franklin:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- JSON-LD Schema --}}
    @yield('schema')

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:#FAF8F5;--white:#FFFFFF;--off:#F3EFE8;--sand:#E4DDD2;
            --ink:#1A1715;--ink2:#4A4540;--ink3:#8A847C;--ink4:#B5AFA7;
            --accent:#B8963E;--accent2:#C9A84E;--accent-bg:#FBF6ED;
            --warm:#8B6914;--warm-bg:#FBF3EE;
            --gold:#B8963E;--gold-light:#D4B96A;--gold-dark:#8B6914;
            --navy:#1E2A3A;
            --border:rgba(26,23,21,.08);--border2:rgba(26,23,21,.12);
            --r:8px;
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Libre Franklin', sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; font-family: inherit; }
        img { max-width: 100%; display: block; }

        @yield('styles')
    </style>
</head>
<body>
    @yield('content')

    @yield('scripts')
</body>
</html>
