@extends('layouts.admin')

@section('title', 'Nghệ nhân')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Nghệ nhân</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $artisans->total() }} nghệ nhân</p>
        </div>
        <a href="{{ route('admin.artisans.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Thêm nghệ nhân
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @if($artisans->isEmpty())
        <div class="p-12 text-center">
            <i data-lucide="hand-heart" class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Chưa có nghệ nhân nào.</p>
        </div>
        @else
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700 text-left">
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Ảnh</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Nghệ nhân</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Vai trò</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Kinh nghiệm</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden lg:table-cell">Trạng thái</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($artisans as $artisan)
                <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    <td class="px-6 py-3">
                        @if($artisan->image)
                        <img src="{{ asset($artisan->image) }}" alt="{{ $artisan->name }}" class="w-14 h-14 rounded-full object-cover">
                        @else
                        <div class="w-14 h-14 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                            <i data-lucide="user" class="w-5 h-5 text-gray-400"></i>
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $artisan->name }}</div>
                        @if($artisan->tags && is_array($artisan->tags))
                        <div class="flex flex-wrap gap-1 mt-1">
                            @foreach(array_slice($artisan->tags, 0, 3) as $tag)
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400">{{ $tag }}</span>
                            @endforeach
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        <span class="text-sm text-slate-600 dark:text-gray-300">{{ $artisan->role ?? '—' }}</span>
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        <span class="text-sm text-slate-600 dark:text-gray-300">{{ $artisan->experience ?? '—' }}</span>
                    </td>
                    <td class="px-6 py-3 hidden lg:table-cell">
                        @if($artisan->is_active)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400">Hiện</span>
                        @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400">Ẩn</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.artisans.edit', $artisan) }}" class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors" title="Sửa">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.artisans.destroy', $artisan) }}" method="POST" onsubmit="return confirm('Xóa nghệ nhân {{ $artisan->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Xóa">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($artisans->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $artisans->links() }}</div>
        @endif
        @endif
    </div>
</div>
@endsection
