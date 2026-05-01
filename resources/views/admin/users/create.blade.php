@extends('layouts.admin')

@section('title', 'Thêm người dùng')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Thêm người dùng</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">Tạo tài khoản mới</p>
        </div>
        <a href="{{ route('admin.users') }}" class="text-slate-500 dark:text-gray-400 hover:text-slate-700 dark:hover:text-white font-medium text-sm flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        @include('admin.users._form')
    </form>
</div>
@endsection
