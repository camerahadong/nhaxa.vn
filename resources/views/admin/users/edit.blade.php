@extends('layouts.admin')

@section('title', 'Sửa người dùng — ' . $user->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sửa người dùng</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $user->email }}</p>
        </div>
        <a href="{{ route('admin.users') }}" class="text-slate-500 dark:text-gray-400 hover:text-slate-700 dark:hover:text-white font-medium text-sm flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Quay lại
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.users._form')
    </form>
</div>
@endsection
