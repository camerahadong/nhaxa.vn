@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Title -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Dashboard</h1>
        <div class="text-sm text-slate-500 dark:text-gray-400">{{ now()->format('d/m/Y') }}</div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 - Users -->
        <div class="bg-white dark:bg-[#212738] rounded-lg p-6 shadow-[0_0_10px_rgba(0,0,0,0.03)] border border-gray-100 dark:border-gray-700 flex flex-col justify-between h-36 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Người dùng</p>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white">{{ number_format($totalUsers) }}</h3>
                </div>
                <div class="p-2 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-md"><i data-lucide="users" class="w-5 h-5"></i></div>
            </div>
            <div class="flex items-center text-sm z-10">
                <span class="text-slate-400 dark:text-gray-500">+{{ $newUsersThisMonth }} tháng này</span>
            </div>
            <i data-lucide="users" class="w-24 h-24 text-slate-50 dark:text-gray-700/30 absolute -bottom-4 -right-4 transform -rotate-12 opacity-50 group-hover:scale-110 transition-transform duration-500"></i>
        </div>

        <!-- Card 2 - Posts -->
        <div class="bg-white dark:bg-[#212738] rounded-lg p-6 shadow-[0_0_10px_rgba(0,0,0,0.03)] border border-gray-100 dark:border-gray-700 flex flex-col justify-between h-36 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Bài viết</p>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white">{{ number_format($totalPosts) }}</h3>
                </div>
                <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-md"><i data-lucide="file-text" class="w-5 h-5"></i></div>
            </div>
            <div class="flex items-center text-sm z-10">
                <span class="text-slate-400 dark:text-gray-500">{{ $publishedPosts }} đã xuất bản</span>
            </div>
            <i data-lucide="file-text" class="w-24 h-24 text-slate-50 dark:text-gray-700/30 absolute -bottom-4 -right-4 transform -rotate-12 opacity-50 group-hover:scale-110 transition-transform duration-500"></i>
        </div>

        <!-- Card 3 - Contacts -->
        <a href="{{ route('admin.contacts') }}" class="bg-white dark:bg-[#212738] rounded-lg p-6 shadow-[0_0_10px_rgba(0,0,0,0.03)] border border-gray-100 dark:border-gray-700 flex flex-col justify-between h-36 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Tin nhắn</p>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white">{{ number_format($totalContacts) }}</h3>
                </div>
                <div class="p-2 bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 rounded-md"><i data-lucide="mail" class="w-5 h-5"></i></div>
            </div>
            <div class="flex items-center text-sm z-10">
                <span class="{{ $unreadContacts > 0 ? 'text-orange-500 dark:text-orange-400 font-medium' : 'text-slate-400 dark:text-gray-500' }}">{{ $unreadContacts }} chưa đọc</span>
            </div>
            <i data-lucide="mail" class="w-24 h-24 text-slate-50 dark:text-gray-700/30 absolute -bottom-4 -right-4 transform -rotate-12 opacity-50 group-hover:scale-110 transition-transform duration-500"></i>
        </a>

        <!-- Card 4 - Laravel -->
        <div class="bg-white dark:bg-[#212738] rounded-lg p-6 shadow-[0_0_10px_rgba(0,0,0,0.03)] border border-gray-100 dark:border-gray-700 flex flex-col justify-between h-36 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Laravel</p>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white">v{{ app()->version() }}</h3>
                </div>
                <div class="p-2 bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-md"><i data-lucide="code-2" class="w-5 h-5"></i></div>
            </div>
            <div class="flex items-center text-sm z-10">
                <span class="text-slate-400 dark:text-gray-500">PHP {{ phpversion() }}</span>
            </div>
            <i data-lucide="code-2" class="w-24 h-24 text-slate-50 dark:text-gray-700/30 absolute -bottom-4 -right-4 transform -rotate-12 opacity-50 group-hover:scale-110 transition-transform duration-500"></i>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h3 class="font-bold text-slate-800 dark:text-white mb-4">Thao tác nhanh</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.users') }}" class="flex flex-col items-center p-4 rounded-lg bg-slate-50 dark:bg-[#1a1f2e] hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-700 dark:hover:text-teal-400 text-slate-600 dark:text-gray-400 transition-colors text-center">
                <i data-lucide="users" class="w-6 h-6 mb-2"></i>
                <span class="text-sm font-medium">Quản lý User</span>
            </a>
            <a href="{{ route('admin.settings') }}" class="flex flex-col items-center p-4 rounded-lg bg-slate-50 dark:bg-[#1a1f2e] hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-700 dark:hover:text-teal-400 text-slate-600 dark:text-gray-400 transition-colors text-center">
                <i data-lucide="settings" class="w-6 h-6 mb-2"></i>
                <span class="text-sm font-medium">Cài đặt</span>
            </a>
            <a href="{{ route('admin.settings') }}" class="flex flex-col items-center p-4 rounded-lg bg-slate-50 dark:bg-[#1a1f2e] hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-700 dark:hover:text-teal-400 text-slate-600 dark:text-gray-400 transition-colors text-center">
                <i data-lucide="shield-check" class="w-6 h-6 mb-2"></i>
                <span class="text-sm font-medium">Bảo mật</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center p-4 rounded-lg bg-slate-50 dark:bg-[#1a1f2e] hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-700 dark:hover:text-teal-400 text-slate-600 dark:text-gray-400 transition-colors text-center">
                <i data-lucide="bar-chart-2" class="w-6 h-6 mb-2"></i>
                <span class="text-sm font-medium">Thống kê</span>
            </a>
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h3 class="font-bold text-slate-800 dark:text-white mb-4">Thông tin hệ thống</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-700">
                <span class="text-slate-500 dark:text-gray-400">Domain</span>
                <span class="font-medium text-slate-800 dark:text-gray-200">nhaxa.vn</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-700">
                <span class="text-slate-500 dark:text-gray-400">Laravel Version</span>
                <span class="font-medium text-slate-800 dark:text-gray-200">{{ app()->version() }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-700">
                <span class="text-slate-500 dark:text-gray-400">PHP Version</span>
                <span class="font-medium text-slate-800 dark:text-gray-200">{{ phpversion() }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-700">
                <span class="text-slate-500 dark:text-gray-400">Database</span>
                <span class="font-medium text-slate-800 dark:text-gray-200">MySQL</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-700">
                <span class="text-slate-500 dark:text-gray-400">Server</span>
                <span class="font-medium text-slate-800 dark:text-gray-200">Nginx</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-700">
                <span class="text-slate-500 dark:text-gray-400">SSL</span>
                <span class="font-medium text-green-600 dark:text-green-400">Active (Let's Encrypt)</span>
            </div>
        </div>
    </div>

</div>
@endsection
