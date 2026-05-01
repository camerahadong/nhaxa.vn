@extends('layouts.admin')

@section('title', 'Tin nhắn liên hệ')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Tin nhắn liên hệ</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $unreadCount }} tin chưa đọc · {{ $contacts->total() }} tổng cộng</p>
        </div>
    </div>

    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @if($contacts->isEmpty())
        <div class="p-12 text-center">
            <i data-lucide="inbox" class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Chưa có tin nhắn nào.</p>
        </div>
        @else
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700 text-left">
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Người gửi</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Chủ đề</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Nguồn</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Thời gian</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors {{ !$contact->is_read ? 'bg-blue-50/50 dark:bg-blue-900/10' : '' }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if(!$contact->is_read)
                            <span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0"></span>
                            @else
                            <span class="w-2 h-2 flex-shrink-0"></span>
                            @endif
                            <div>
                                <div class="text-sm font-semibold text-slate-800 dark:text-white {{ !$contact->is_read ? 'font-bold' : '' }}">{{ $contact->name }}</div>
                                <div class="text-xs text-slate-400 dark:text-gray-500">{{ $contact->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-slate-600 dark:text-gray-300 {{ !$contact->is_read ? 'font-semibold' : '' }}">{{ $contact->subject ?: Str::limit($contact->message, 50) }}</div>
                    </td>
                    <td class="px-6 py-4 hidden md:table-cell">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400">{{ $contact->source }}</span>
                    </td>
                    <td class="px-6 py-4 hidden md:table-cell">
                        <span class="text-sm text-slate-400 dark:text-gray-500">{{ $contact->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors" title="Xem">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Xóa tin nhắn này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Xóa">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($contacts->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $contacts->links() }}
        </div>
        @endif
        @endif
    </div>

</div>
@endsection
