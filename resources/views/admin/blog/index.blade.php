@extends('layouts.admin')

@section('title', 'Quản lý Tin tức')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Tin tức & Bài viết</h1>
            <p class="text-slate-500 dark:text-gray-400 text-sm mt-1">Quản lý các bài viết trên blog.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.import') }}" class="flex items-center px-4 py-2 bg-white dark:bg-[#1a1f2e] text-slate-700 dark:text-gray-300 font-medium rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 shadow-sm transition-colors text-sm">
                <i data-lucide="file-json" class="w-4 h-4 mr-2"></i> Import JSON
            </a>
            <a href="{{ route('admin.blog.import') }}" class="flex items-center px-4 py-2 bg-white dark:bg-[#1a1f2e] text-slate-700 dark:text-gray-300 font-medium rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 shadow-sm transition-colors text-sm">
                <i data-lucide="file-code" class="w-4 h-4 mr-2"></i> Import XML
            </a>
            <a href="{{ route('admin.blog.create') }}" class="flex items-center px-4 py-2 bg-teal-700 text-white font-medium rounded hover:bg-teal-800 shadow-sm transition-colors text-sm">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Viết bài mới
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white dark:bg-[#212738] rounded-lg p-4 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-wrap gap-4 items-center justify-between">
        <form method="GET" class="relative flex-1 min-w-[200px]">
            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm bài viết..."
                class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-[#1a1f2e] border border-gray-200 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 text-sm text-gray-700 dark:text-gray-200">
        </form>
        <div class="flex items-center gap-3">
            <form method="GET">
                <select name="category" onchange="this.form.submit()"
                    class="px-4 py-2 bg-slate-50 dark:bg-[#1a1f2e] border border-gray-200 dark:border-gray-600 rounded-lg text-sm text-slate-600 dark:text-gray-300 focus:outline-none focus:border-teal-500">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </form>
            <form method="GET">
                <select name="status" onchange="this.form.submit()"
                    class="px-4 py-2 bg-slate-50 dark:bg-[#1a1f2e] border border-gray-200 dark:border-gray-600 rounded-lg text-sm text-slate-600 dark:text-gray-300 focus:outline-none focus:border-teal-500">
                    <option value="">Tất cả trạng thái</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Blog Table -->
    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-[#1a1f2e] border-b border-gray-100 dark:border-gray-700 text-slate-600 dark:text-gray-400 text-xs uppercase font-bold tracking-wider">
                        <th class="px-6 py-4">Bài viết</th>
                        <th class="px-6 py-4">Danh mục</th>
                        <th class="px-6 py-4">Trạng thái</th>
                        <th class="px-6 py-4">Tác giả</th>
                        <th class="px-6 py-4">Ngày đăng</th>
                        <th class="px-6 py-4 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($posts as $post)
                    <tr class="hover:bg-gray-50 dark:hover:bg-[#1a1f2e] transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($post->image)
                                <img src="{{ asset($post->image) }}" class="w-12 h-12 rounded object-cover mr-3 border border-gray-100 dark:border-gray-600">
                                @else
                                <div class="w-12 h-12 rounded bg-slate-100 dark:bg-gray-700 mr-3 flex items-center justify-center">
                                    <i data-lucide="file-text" class="w-5 h-5 text-slate-400"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="font-bold text-slate-800 dark:text-white line-clamp-1">{{ $post->title }}</div>
                                    <div class="text-xs text-slate-500 dark:text-gray-500">{{ Str::limit($post->slug, 30) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-bold bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-800">{{ $post->category }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($post->status === 'published')
                            <span class="px-2 py-1 rounded text-xs font-bold bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400">Đã đăng</span>
                            @else
                            <span class="px-2 py-1 rounded text-xs font-bold bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400">Nháp</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-600 dark:text-gray-400 text-sm">{{ $post->author }}</td>
                        <td class="px-6 py-4 text-slate-500 dark:text-gray-500 text-sm">{{ $post->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('blog.detail', ['slug' => $post->slug]) }}" target="_blank" class="p-1.5 text-slate-500 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-900/20 rounded transition-colors" title="Xem"><i data-lucide="eye" class="w-4 h-4"></i></a>
                                <a href="{{ route('admin.blog.edit', $post) }}" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded transition-colors" title="Sửa"><i data-lucide="edit-2" class="w-4 h-4"></i></a>
                                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded transition-colors" title="Xóa"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500 dark:text-gray-500">
                            <i data-lucide="file-text" class="w-10 h-10 mx-auto mb-3 text-slate-300"></i>
                            <p>Chưa có bài viết nào.</p>
                            <a href="{{ route('admin.blog.create') }}" class="text-teal-700 dark:text-teal-400 font-medium hover:underline mt-2 inline-block">Viết bài đầu tiên</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $posts->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
