@extends('layouts.admin')

@section('title', 'Sửa bài báo')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sửa bài báo</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $pressItem->source }} — {{ $pressItem->title }}</p>
        </div>
        <a href="{{ route('admin.press') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-gray-700 hover:bg-slate-200 dark:hover:bg-gray-600 text-slate-600 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.press.update', $pressItem) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.press._form')
    </form>
</div>
@endsection
