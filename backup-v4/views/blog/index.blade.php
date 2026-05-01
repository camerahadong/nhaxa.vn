<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - NhaxaVN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    <style>body { font-family: 'Roboto', sans-serif; }</style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="/" class="text-xl font-black text-slate-900">Nhaxa<span class="text-teal-600">VN</span></a>
        <div class="flex items-center gap-6">
            <a href="/" class="text-sm text-slate-600 hover:text-teal-700 font-medium">Trang chủ</a>
            <a href="{{ route('blog') }}" class="text-sm text-teal-700 font-bold">Blog</a>
        </div>
    </div>
</nav>

<!-- Hero -->
<div class="bg-gradient-to-br from-[#0c1427] to-[#1a2744] py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-black text-white mb-3">Tin tức & Blog</h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Cập nhật tin tức thị trường bất động sản, kinh nghiệm mua bán nhà đất, phong thủy và nhiều chủ đề hữu ích khác.</p>
    </div>
</div>

<!-- Category Filter -->
<div class="max-w-7xl mx-auto px-4 -mt-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-wrap items-center gap-3">
        <a href="{{ route('blog') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ !request('category') ? 'bg-teal-700 text-white' : 'bg-gray-100 text-slate-600 hover:bg-gray-200' }} transition-colors">
            Tất cả
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('blog', ['category' => $cat]) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request('category') == $cat ? 'bg-teal-700 text-white' : 'bg-gray-100 text-slate-600 hover:bg-gray-200' }} transition-colors">
            {{ $cat }}
        </a>
        @endforeach
    </div>
</div>

<!-- Posts Grid -->
<div class="max-w-7xl mx-auto px-4 py-12">
    @if($posts->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($posts as $post)
        <article class="bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
            <a href="{{ route('blog.detail', $post->slug) }}">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-52 bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-12 h-12 text-teal-300"></i>
                </div>
                @endif
            </a>
            <div class="p-6">
                <div class="flex items-center gap-3 mb-3">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-teal-700">{{ $post->category }}</span>
                    <span class="text-xs text-slate-400">{{ $post->reading_time }} phút đọc</span>
                </div>
                <a href="{{ route('blog.detail', $post->slug) }}">
                    <h2 class="text-lg font-bold text-slate-900 mb-2 line-clamp-2 group-hover:text-teal-700 transition-colors">{{ $post->title }}</h2>
                </a>
                <p class="text-sm text-slate-500 line-clamp-2 mb-4">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                <div class="flex items-center justify-between text-xs text-slate-400">
                    <span>{{ $post->author }}</span>
                    <span>{{ $post->published_at?->format('d/m/Y') ?? $post->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </article>
        @endforeach
    </div>

    <div class="mt-10">
        {{ $posts->withQueryString()->links() }}
    </div>
    @else
    <div class="text-center py-20">
        <i data-lucide="file-text" class="w-16 h-16 text-slate-200 mx-auto mb-4"></i>
        <h3 class="text-xl font-bold text-slate-600 mb-2">Chưa có bài viết</h3>
        <p class="text-slate-400">Nội dung đang được cập nhật, vui lòng quay lại sau.</p>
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
