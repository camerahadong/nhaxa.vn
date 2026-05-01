@extends('layouts.admin')

@section('title', 'Báo chí')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Báo chí</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">Quản lý các bài báo viết về lụa Nha Xá</p>
        </div>
        <a href="{{ route('admin.press.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Thêm mới
        </a>
    </div>

    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700 text-left">
                    <th class="px-4 py-3 font-bold text-slate-500 dark:text-gray-400 text-xs uppercase tracking-wide">Logo</th>
                    <th class="px-4 py-3 font-bold text-slate-500 dark:text-gray-400 text-xs uppercase tracking-wide">Nguồn</th>
                    <th class="px-4 py-3 font-bold text-slate-500 dark:text-gray-400 text-xs uppercase tracking-wide">Tiêu đề</th>
                    <th class="px-4 py-3 font-bold text-slate-500 dark:text-gray-400 text-xs uppercase tracking-wide">Nhóm</th>
                    <th class="px-4 py-3 font-bold text-slate-500 dark:text-gray-400 text-xs uppercase tracking-wide">TT</th>
                    <th class="px-4 py-3 font-bold text-slate-500 dark:text-gray-400 text-xs uppercase tracking-wide w-24"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                @forelse($pressItems as $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                    <td class="px-4 py-3">
                        @if($item->logo)
                        <img src="{{ asset($item->logo) }}" alt="{{ $item->source }}" style="max-height:24px">
                        @else
                        <span class="text-gray-300">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800 dark:text-white">{{ $item->source }}</td>
                    <td class="px-4 py-3 text-slate-600 dark:text-gray-300 max-w-xs truncate">{{ $item->title }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $item->group === 'main' ? 'bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400' }}">
                            {{ $item->group === 'main' ? 'Nổi bật' : 'Khác' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($item->is_active)
                        <span class="w-2 h-2 bg-green-500 rounded-full inline-block"></span>
                        @else
                        <span class="w-2 h-2 bg-gray-300 rounded-full inline-block"></span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.press.edit', $item) }}" class="p-1.5 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 text-slate-500 dark:text-gray-400 transition-colors">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.press.destroy', $item) }}" method="POST" onsubmit="return confirm('Xóa bài báo này?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 rounded-md hover:bg-red-50 dark:hover:bg-red-900/20 text-slate-400 hover:text-red-600 dark:text-gray-500 dark:hover:text-red-400 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-slate-400 dark:text-gray-500">Chưa có bài báo nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $pressItems->links() }}
</div>
@endsection
