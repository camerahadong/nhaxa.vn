@extends('layouts.admin')
@section('title', 'Sửa đánh giá')
@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.testimonials') }}" class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-gray-300 transition-colors"><i data-lucide="arrow-left" class="w-5 h-5"></i></a>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sửa: {{ $testimonial->name }}</h1>
    </div>
    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">@csrf @method('PUT') @include('admin.testimonials._form')</form>
</div>
@endsection
