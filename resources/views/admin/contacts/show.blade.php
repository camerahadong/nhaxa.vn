@extends('layouts.admin')

@section('title', 'Xem tin nhắn')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.contacts') }}" class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-gray-300 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Tin nhắn từ {{ $contact->name }}</h1>
        </div>
        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Xóa tin nhắn này?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Xóa
            </button>
        </form>
    </div>

    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0 border-b border-gray-100 dark:border-gray-700">
            <div class="px-6 py-4 border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-700">
                <div class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Họ tên</div>
                <div class="text-sm font-medium text-slate-800 dark:text-white">{{ $contact->name }}</div>
            </div>
            <div class="px-6 py-4">
                <div class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Email</div>
                <div class="text-sm font-medium text-slate-800 dark:text-white">
                    <a href="mailto:{{ $contact->email }}" class="text-teal-600 dark:text-teal-400 hover:underline">{{ $contact->email }}</a>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-0 border-b border-gray-100 dark:border-gray-700">
            <div class="px-6 py-4 border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-700">
                <div class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Số điện thoại</div>
                <div class="text-sm text-slate-800 dark:text-white">{{ $contact->phone ?: '—' }}</div>
            </div>
            <div class="px-6 py-4 border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-700">
                <div class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Chủ đề</div>
                <div class="text-sm text-slate-800 dark:text-white">{{ $contact->subject ?: '—' }}</div>
            </div>
            <div class="px-6 py-4">
                <div class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-1">Thời gian</div>
                <div class="text-sm text-slate-800 dark:text-white">{{ $contact->created_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>
        <div class="px-6 py-6">
            <div class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide mb-3">Nội dung</div>
            <div class="text-sm text-slate-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap bg-gray-50 dark:bg-[#1a1f2e] rounded-lg p-4 border border-gray-100 dark:border-gray-700">{{ $contact->message }}</div>
        </div>
    </div>

</div>
@endsection
