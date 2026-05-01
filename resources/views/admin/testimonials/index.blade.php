@extends('layouts.admin')
@section('title', 'Đánh giá')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Đánh giá khách hàng</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $testimonials->total() }} đánh giá</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Thêm đánh giá
        </a>
    </div>
    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @if($testimonials->isEmpty())
        <div class="p-12 text-center">
            <i data-lucide="message-square" class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Chưa có đánh giá nào.</p>
        </div>
        @else
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700 text-left">
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Avatar</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Khách hàng</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Sao</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden lg:table-cell">Nội dung</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Trạng thái</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($testimonials as $testimonial)
                <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    <td class="px-6 py-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold" style="background:{{ $testimonial->avatar_bg ?: '#e2e8f0' }};color:{{ $testimonial->avatar_color ?: '#64748b' }}">
                            {{ $testimonial->avatar_initials ?: strtoupper(mb_substr($testimonial->name, 0, 1)) }}
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $testimonial->name }}</div>
                        @if($testimonial->role)<div class="text-xs text-gray-400 mt-0.5">{{ $testimonial->role }}</div>@endif
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $testimonial->stars ? 'text-amber-400 fill-current' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                    </td>
                    <td class="px-6 py-3 hidden lg:table-cell">
                        <p class="text-sm text-slate-500 dark:text-gray-400 max-w-xs truncate">{{ Str::limit($testimonial->text, 80) }}</p>
                    </td>
                    <td class="px-6 py-3">
                        @if($testimonial->is_active)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400">Hiện</span>
                        @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400">Ẩn</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors" title="Sửa"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Xóa đánh giá này?');">@csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Xóa"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($testimonials->hasPages())<div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $testimonials->links() }}</div>@endif
        @endif
    </div>
</div>
@endsection
