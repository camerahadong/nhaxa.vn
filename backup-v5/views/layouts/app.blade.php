<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="NHA XÁ — Nền tảng lụa tơ tằm chính gốc từ làng nghề Nha Xá, Hà Nam. Hơn 700 năm truyền thống.">
    <title>@yield('title', 'NHA XÁ — Lụa Tơ Tằm Chính Gốc')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Libre+Franklin:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:#F7F5F2;--white:#FFFFFF;--off:#F0EDE8;--sand:#E4DFD7;
            --ink:#1A1715;--ink2:#4A4540;--ink3:#8A847C;--ink4:#B5AFA7;
            --accent:#6B7C5E;--accent2:#8A9C7A;--accent-bg:#EFF3EB;
            --warm:#B07A5A;--warm-bg:#FBF3EE;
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
