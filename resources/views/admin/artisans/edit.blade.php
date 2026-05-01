@extends('layouts.admin')

@section('title', 'Sửa nghệ nhân — ' . $artisan->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sửa nghệ nhân</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $artisan->name }}</p>
        </div>
        <a href="{{ route('admin.artisans') }}" class="text-slate-500 dark:text-gray-400 hover:text-slate-700 dark:hover:text-white font-medium text-sm flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Quay lại
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.artisans.update', $artisan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.artisans._form')
    </form>
</div>
@endsection
