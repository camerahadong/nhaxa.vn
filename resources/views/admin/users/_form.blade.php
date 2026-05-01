<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Họ tên <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="Nguyễn Văn A">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="email@example.com">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">
                        Mật khẩu
                        @if(isset($user) && $user->exists)
                        <span class="text-xs text-slate-400 font-normal">(để trống nếu không đổi)</span>
                        @else
                        <span class="text-red-500">*</span>
                        @endif
                    </label>
                    <input type="password" name="password" {{ !(isset($user) && $user->exists) ? 'required' : '' }} minlength="6" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="Tối thiểu 6 ký tự">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Nhập lại mật khẩu</label>
                    <input type="password" name="password_confirmation" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="Nhập lại mật khẩu">
                </div>
            </div>
        </div>
    </div>
    <div class="space-y-6">
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-3">Vai trò</label>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_admin" id="is_admin" value="1" {{ old('is_admin', $user->is_admin ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <label for="is_admin" class="text-sm text-slate-700 dark:text-gray-300">Quyền Admin</label>
                </div>
                <p class="text-xs text-slate-400 dark:text-gray-500 mt-2">Admin có thể truy cập trang quản trị và quản lý toàn bộ nội dung.</p>
            </div>

            @if(isset($user) && $user->exists)
            <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                <div class="text-xs text-slate-400 dark:text-gray-500 space-y-1">
                    <div class="flex justify-between"><span>ID:</span><span class="font-medium text-slate-600 dark:text-gray-300">#{{ $user->id }}</span></div>
                    <div class="flex justify-between"><span>Ngày tạo:</span><span class="font-medium text-slate-600 dark:text-gray-300">{{ $user->created_at->format('d/m/Y H:i') }}</span></div>
                    <div class="flex justify-between"><span>Cập nhật:</span><span class="font-medium text-slate-600 dark:text-gray-300">{{ $user->updated_at->format('d/m/Y H:i') }}</span></div>
                </div>
            </div>
            @endif
        </div>
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ isset($user) && $user->exists ? 'Cập nhật' : 'Tạo người dùng' }}
        </button>
    </div>
</div>
@if($errors->any())
<div class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
