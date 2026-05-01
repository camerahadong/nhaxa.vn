@extends('layouts.admin')

@section('title', 'Cài đặt')

@section('content')
<div class="space-y-6">

    <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Cài đặt</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Profile -->
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-4">Thông tin cá nhân</h3>
            <form method="POST" action="{{ route('admin.settings.profile') }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Tên</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">
                </div>
                <button type="submit" class="px-6 py-2.5 bg-teal-700 text-white text-sm font-medium rounded-lg hover:bg-teal-800 transition-colors">
                    Cập nhật
                </button>
            </form>
        </div>

        <!-- Password -->
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-4">Đổi mật khẩu</h3>
            <form method="POST" action="{{ route('admin.settings.password') }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Mật khẩu hiện tại</label>
                    <input type="password" name="current_password" required
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Mật khẩu mới</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Xác nhận mật khẩu</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">
                </div>
                <button type="submit" class="px-6 py-2.5 bg-teal-700 text-white text-sm font-medium rounded-lg hover:bg-teal-800 transition-colors">
                    Đổi mật khẩu
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
