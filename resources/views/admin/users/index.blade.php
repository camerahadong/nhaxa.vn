@extends('layouts.admin')

@section('title', 'Người dùng')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Người dùng</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $users->total() }} tài khoản</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            Thêm người dùng
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm tên hoặc email..." class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent w-64">
        <select name="role" class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            <option value="">Tất cả vai trò</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-100 dark:bg-gray-700 hover:bg-slate-200 dark:hover:bg-gray-600 text-slate-600 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="search" class="w-4 h-4"></i>
        </button>
        @if(request()->hasAny(['search', 'role']))
        <a href="{{ route('admin.users') }}" class="px-4 py-2 text-sm text-slate-500 dark:text-gray-400 hover:text-slate-700 dark:hover:text-white transition-colors">Xóa lọc</a>
        @endif
    </form>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4"></i> {{ session('error') }}
    </div>
    @endif

    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @if($users->isEmpty())
        <div class="p-12 text-center">
            <i data-lucide="users" class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Không tìm thấy người dùng nào.</p>
        </div>
        @else
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700 text-left">
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">ID</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Người dùng</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Email</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Vai trò</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden lg:table-cell">Ngày tạo</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    <td class="px-6 py-3 text-sm text-slate-500 dark:text-gray-400">#{{ $user->id }}</td>
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-teal-100 dark:bg-teal-900/40 flex items-center justify-center text-teal-700 dark:text-teal-400 font-bold text-sm flex-shrink-0">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $user->name }}</div>
                                <div class="text-xs text-gray-400 md:hidden">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        <span class="text-sm text-slate-600 dark:text-gray-300">{{ $user->email }}</span>
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        @if($user->is_admin)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400">
                            <i data-lucide="shield" class="w-3 h-3 mr-1"></i> Admin
                        </span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">
                            User
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-3 hidden lg:table-cell">
                        <span class="text-sm text-slate-500 dark:text-gray-400">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </td>
                    <td class="px-6 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors" title="Sửa">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Xóa người dùng {{ $user->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Xóa">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                            @else
                            <span class="p-1.5 text-slate-200 dark:text-gray-700" title="Không thể xóa chính mình">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $users->links() }}</div>
        @endif
        @endif
    </div>
</div>
@endsection
