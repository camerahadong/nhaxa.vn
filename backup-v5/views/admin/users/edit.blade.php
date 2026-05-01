@extends('layouts.admin')

@section('title', 'Sửa người dùng')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sửa người dùng</h1>
        <a href="{{ route('admin.users') }}" class="text-sm text-teal-700 dark:text-teal-400 hover:underline flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Quay lại
        </a>
    </div>

    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Tên</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center">
                <input type="hidden" name="is_admin" value="0">
                <input type="checkbox" name="is_admin" value="1" id="is_admin" {{ $user->is_admin ? 'checked' : '' }}
                    class="w-4 h-4 text-teal-600 border-gray-300 dark:border-gray-600 rounded focus:ring-teal-500">
                <label for="is_admin" class="ml-2 text-sm text-slate-700 dark:text-gray-300">Quyền Admin</label>
            </div>

            <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                <button type="submit" class="px-6 py-2.5 bg-teal-700 text-white text-sm font-medium rounded-lg hover:bg-teal-800 transition-colors">
                    Cập nhật
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
