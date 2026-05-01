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
            --bg: #F7F5F2;
            --white: #FFFFFF;
            --ink: #1A1715;
            --ink2: #3D3832;
            --ink3: #6B6560;
            --ink4: #9B958F;
            --accent: #6B7C5E;
            --accent2: #8FA07E;
            --accent-bg: #EDF2EA;
            --warm: #B07A5A;
            --warm-bg: #F5EDE6;
            --border: #E8E4DF;
            --border2: #D4CFC8;
            --r: 8px;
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
