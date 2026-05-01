@extends('layouts.admin')

@section('title', 'Trang liên hệ')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Trang liên hệ</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">Chỉnh sửa nội dung hiển thị trên trang /lien-he</p>
        </div>
        <a href="{{ route('contact') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-gray-700 hover:bg-slate-200 dark:hover:bg-gray-600 text-slate-600 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="external-link" class="w-4 h-4"></i> Xem trang
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.contact-page.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">

                {{-- Hero --}}
                <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                        <i data-lucide="layout" class="w-4 h-4 text-teal-600"></i> Phần đầu trang
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tiêu đề</label>
                        <input type="text" name="contact_hero_title" value="{{ $settings['contact_hero_title'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Mô tả</label>
                        <textarea name="contact_hero_desc" rows="2" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $settings['contact_hero_desc'] }}</textarea>
                    </div>
                </div>

                {{-- Thông tin liên hệ --}}
                <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-teal-600"></i> Thông tin liên hệ
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Địa chỉ</label>
                        <textarea name="contact_address" rows="2" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $settings['contact_address'] }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Điện thoại</label>
                            <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Email</label>
                            <input type="text" name="contact_email" value="{{ $settings['contact_email'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Zalo</label>
                        <input type="text" name="contact_zalo" value="{{ $settings['contact_zalo'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    </div>
                </div>

                {{-- Giờ làm việc --}}
                <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-teal-600"></i> Giờ làm việc
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Thứ 2 — Thứ 6</label>
                            <input type="text" name="contact_hours_weekday" value="{{ $settings['contact_hours_weekday'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="8:00 — 17:30">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Thứ 7</label>
                            <input type="text" name="contact_hours_saturday" value="{{ $settings['contact_hours_saturday'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="8:00 — 12:00">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Chủ nhật</label>
                            <input type="text" name="contact_hours_sunday" value="{{ $settings['contact_hours_sunday'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="Nghỉ">
                        </div>
                    </div>
                </div>

                {{-- Google Maps --}}
                <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                        <i data-lucide="map" class="w-4 h-4 text-teal-600"></i> Google Maps
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Embed URL</label>
                        <input type="url" name="contact_map_embed" value="{{ $settings['contact_map_embed'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="https://www.google.com/maps/embed?pb=...">
                        <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">Lấy từ Google Maps → Chia sẻ → Nhúng bản đồ → Copy src URL</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Mạng xã hội --}}
                <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                        <i data-lucide="share-2" class="w-4 h-4 text-teal-600"></i> Mạng xã hội
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Facebook</label>
                        <input type="url" name="contact_facebook" value="{{ $settings['contact_facebook'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="https://facebook.com/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Instagram</label>
                        <input type="url" name="contact_instagram" value="{{ $settings['contact_instagram'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="https://instagram.com/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">YouTube</label>
                        <input type="url" name="contact_youtube" value="{{ $settings['contact_youtube'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="https://youtube.com/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">TikTok</label>
                        <input type="url" name="contact_tiktok" value="{{ $settings['contact_tiktok'] }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="https://tiktok.com/@...">
                    </div>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
