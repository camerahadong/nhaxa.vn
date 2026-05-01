@extends('layouts.admin')
@section('title', 'Lookbook')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Lookbook</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $lookbooks->total() }} ảnh lookbook</p>
        </div>
        <a href="{{ route('admin.lookbooks.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Thêm lookbook
        </a>
    </div>
    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @if($lookbooks->isEmpty())
        <div class="p-12 text-center">
            <i data-lucide="image" class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Chưa có lookbook nào.</p>
        </div>
        @else
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700 text-left">
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Ảnh</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Tiêu đề</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Danh mục</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Kích thước</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Trạng thái</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lookbooks as $lookbook)
                <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    <td class="px-6 py-3">
                        @if($lookbook->image)
                        <img src="{{ asset($lookbook->image) }}" alt="{{ $lookbook->title }}" class="w-14 h-20 rounded-lg object-cover">
                        @else
                        <div class="w-14 h-20 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center"><i data-lucide="image" class="w-5 h-5 text-gray-400"></i></div>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $lookbook->title }}</div>
                        @if($lookbook->credit)<div class="text-xs text-gray-400 mt-0.5">{{ $lookbook->credit }}</div>@endif
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        @if($lookbook->category)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400">{{ $lookbook->category }}</span>
                        @else <span class="text-xs text-gray-400">—</span> @endif
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $lookbook->size === 'tall' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400' }}">
                            {{ $lookbook->size === 'tall' ? 'Dọc' : 'Ngang' }}
                        </span>
                    </td>
                    <td class="px-6 py-3">
                        @if($lookbook->is_active)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400">Hiện</span>
                        @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400">Ẩn</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.lookbooks.edit', $lookbook) }}" class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors" title="Sửa"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                            <form action="{{ route('admin.lookbooks.destroy', $lookbook) }}" method="POST" onsubmit="return confirm('Xóa lookbook này?');">@csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Xóa"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($lookbooks->hasPages())<div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $lookbooks->links() }}</div>@endif
        @endif
    </div>
</div>
@endsection
