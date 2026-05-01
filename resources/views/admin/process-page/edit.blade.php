@extends('layouts.admin')

@section('title', 'Quy trình sản xuất')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Quy trình sản xuất</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">Chỉnh sửa 6 bước quy trình hiển thị trên trang chủ</p>
        </div>
        <a href="{{ url('/') }}#process" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-gray-700 hover:bg-slate-200 dark:hover:bg-gray-600 text-slate-600 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="external-link" class="w-4 h-4"></i> Xem trang
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.process-page.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Heading chung --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4 mb-6">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                <i data-lucide="type" class="w-4 h-4 text-teal-600"></i> Tiêu đề & mô tả chung
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Nhãn</label>
                    <input type="text" name="proc_process_label" value="{{ $settings['proc_process_label'] ?? '' }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tiêu đề</label>
                    <input type="text" name="proc_process_heading" value="{{ $settings['proc_process_heading'] ?? '' }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Mô tả</label>
                <textarea name="proc_process_sub" rows="2" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $settings['proc_process_sub'] ?? '' }}</textarea>
            </div>
        </div>

        {{-- 6 bước --}}
        <div x-data="{ openStep: 1 }" class="space-y-3">
            @for($i = 1; $i <= 6; $i++)
            <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                {{-- Accordion header --}}
                <button type="button" @click="openStep = openStep === {{ $i }} ? 0 : {{ $i }}" class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-400 flex items-center justify-center text-sm font-bold flex-shrink-0">{{ $i }}</span>
                        <div>
                            <span class="text-sm font-bold text-slate-800 dark:text-white">{{ $settings["proc_step{$i}_title"] ?? "Bước $i" }}</span>
                            <span class="text-xs text-slate-400 dark:text-gray-500 ml-2">{{ $settings["proc_step{$i}_sub"] ?? '' }}</span>
                        </div>
                    </div>
                    <svg :class="openStep === {{ $i }} ? 'rotate-180' : ''" class="w-5 h-5 text-slate-400 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                {{-- Accordion body --}}
                <div x-show="openStep === {{ $i }}" x-collapse class="px-6 pb-6 space-y-4 border-t border-gray-100 dark:border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Tên bước</label>
                            <input type="text" name="proc_step{{ $i }}_title" value="{{ $settings["proc_step{$i}_title"] ?? '' }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Phụ đề</label>
                            <input type="text" name="proc_step{{ $i }}_sub" value="{{ $settings["proc_step{$i}_sub"] ?? '' }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Tên thumbnail</label>
                            <input type="text" name="proc_step{{ $i }}_thumb" value="{{ $settings["proc_step{$i}_thumb"] ?? '' }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Ảnh minh họa (hình nền lớn)</label>
                        <img id="proc_img_{{ $i }}" src="{{ !empty($settings["proc_step{$i}_image"]) ? asset($settings["proc_step{$i}_image"]) : '' }}" class="w-44 h-24 object-cover rounded-lg mb-2 border border-gray-200 dark:border-gray-600 {{ !empty($settings["proc_step{$i}_image"]) ? '' : 'hidden' }}">
                        <input type="hidden" name="proc_step{{ $i }}_image" id="proc_img_path_{{ $i }}" value="{{ $settings["proc_step{$i}_image"] ?? '' }}">
                        <div class="flex gap-2">
                            <button type="button" onclick="mpOpen(function(url,path){document.getElementById('proc_img_path_{{ $i }}').value=path;var p=document.getElementById('proc_img_{{ $i }}');p.src=url;p.classList.remove('hidden')})" class="px-3 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-medium rounded-lg hover:bg-blue-100 whitespace-nowrap">Chọn từ Media</button>
                            <button type="button" onclick="document.getElementById('proc_img_path_{{ $i }}').value='';document.getElementById('proc_img_{{ $i }}').classList.add('hidden')" class="px-2 py-1.5 text-red-500 text-xs rounded-lg hover:bg-red-50">Xóa</button>
                        </div>
                        <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">Thay thế gradient mặc định bằng ảnh thật</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Mô tả chi tiết</label>
                        <textarea name="proc_step{{ $i }}_desc" rows="3" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $settings["proc_step{$i}_desc"] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">Bạn biết không? (Fact)</label>
                        <textarea name="proc_step{{ $i }}_fact" rows="2" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $settings["proc_step{$i}_fact"] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">3 chỉ số thống kê</label>
                        <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
                            @for($s = 1; $s <= 3; $s++)
                            <div>
                                <input type="text" name="proc_step{{ $i }}_s{{ $s }}" value="{{ $settings["proc_step{$i}_s{$s}"] ?? '' }}" placeholder="Giá trị" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent text-center font-bold">
                            </div>
                            <div>
                                <input type="text" name="proc_step{{ $i }}_s{{ $s }}l" value="{{ $settings["proc_step{$i}_s{$s}l"] ?? '' }}" placeholder="Nhãn" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>

        <div class="mt-6">
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
                <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
            </button>
        </div>
    </form>
</div>
@include('admin._media-picker')
@endsection
