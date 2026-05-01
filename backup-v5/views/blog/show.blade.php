<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - NhaxaVN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    <style>
        body { font-family: 'Roboto', sans-serif; }
        .prose h1, .prose h2, .prose h3, .prose h4 { font-weight: 700; color: #1e293b; margin-top: 1.5em; margin-bottom: 0.5em; }
        .prose h2 { font-size: 1.5rem; }
        .prose h3 { font-size: 1.25rem; }
        .prose p { margin-bottom: 1em; line-height: 1.8; color: #475569; }
        .prose img { border-radius: 0.75rem; margin: 1.5em 0; max-width: 100%; }
        .prose ul, .prose ol { padding-left: 1.5em; margin-bottom: 1em; color: #475569; }
        .prose li { margin-bottom: 0.5em; }
        .prose blockquote { border-left: 4px solid #0d9488; padding-left: 1rem; color: #64748b; font-style: italic; margin: 1.5em 0; }
        .prose a { color: #0d9488; text-decoration: underline; }
    </style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="/" class="text-xl font-black text-slate-900">Nhaxa<span class="text-teal-600">VN</span></a>
        <div class="flex items-center gap-6">
            <a href="/" class="text-sm text-slate-600 hover:text-teal-700 font-medium">Trang chủ</a>
            <a href="{{ route('blog') }}" class="text-sm text-slate-600 hover:text-teal-700 font-medium">Blog</a>
        </div>
    </div>
</nav>

<!-- Article Header -->
<div class="relative bg-gradient-to-br from-[#0c1427] to-[#1a2744] py-20">
    @if($post->image)
    <div class="absolute inset-0 opacity-20">
        <img src="{{ asset($post->image) }}" class="w-full h-full object-cover">
    </div>
    @endif
    <div class="relative max-w-4xl mx-auto px-4 text-center">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-teal-600 text-white mb-4">{{ $post->category }}</span>
        <h1 class="text-3xl md:text-4xl font-black text-white mb-6 leading-tight">{{ $post->title }}</h1>
        <div class="flex items-center justify-center gap-4 text-gray-400 text-sm">
            <span class="font-medium">{{ $post->author }}</span>
            <span>&middot;</span>
            <span>{{ $post->published_at?->format('d/m/Y') ?? $post->created_at->format('d/m/Y') }}</span>
            <span>&middot;</span>
            <span>{{ $post->reading_time }} phút đọc</span>
        </div>
    </div>
</div>

<!-- Article Body -->
<div class="max-w-4xl mx-auto px-4 py-12">
    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 md:p-12">
        @if($post->excerpt)
        <p class="text-lg text-slate-600 font-medium leading-relaxed mb-8 border-l-4 border-teal-500 pl-4">{{ $post->excerpt }}</p>
        @endif

        <div class="prose max-w-none">
            {!! $post->content !!}
        </div>

        <!-- Share -->
        <div class="mt-12 pt-8 border-t border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-teal-700 flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr($post->author, 0, 1)) }}
                </div>
                <div>
                    <p class="font-bold text-slate-800 text-sm">{{ $post->author }}</p>
                    <p class="text-xs text-slate-400">Tác giả</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="p-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                    <i data-lucide="facebook" class="w-4 h-4"></i>
                </a>
                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Đã copy link!')" class="p-2 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors">
                    <i data-lucide="link" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </article>

    <!-- Related Posts -->
    @if($relatedPosts->count())
    <div class="mt-12">
        <h3 class="text-2xl font-bold text-slate-800 mb-6">Bài viết liên quan</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $related)
            <article class="bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
                <a href="{{ route('blog.detail', $related->slug) }}">
                    @if($related->image)
                    <img src="{{ asset($related->image) }}" alt="{{ $related->title }}" class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-40 bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center">
                        <i data-lucide="file-text" class="w-10 h-10 text-teal-300"></i>
                    </div>
                    @endif
                </a>
                <div class="p-5">
                    <span class="text-xs font-bold text-teal-700">{{ $related->category }}</span>
                    <a href="{{ route('blog.detail', $related->slug) }}">
                        <h4 class="font-bold text-slate-800 mt-1 line-clamp-2 group-hover:text-teal-700 transition-colors">{{ $related->title }}</h4>
                    </a>
                    <p class="text-xs text-slate-400 mt-2">{{ $related->created_at->format('d/m/Y') }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Footer -->
<footer class="bg-[#0c1427] text-gray-500 py-8">
    <div class="max-w-7xl mx-auto px-4 text-center text-sm">
        <p>Copyright &copy; {{ date('Y') }} NhaxaVN. All rights reserved.</p>
    </div>
</footer>

<script>lucide.createIcons();</script>
</body>
</html>
