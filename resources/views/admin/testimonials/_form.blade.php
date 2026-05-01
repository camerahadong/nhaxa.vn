<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tên khách hàng <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $testimonial->name ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Vai trò / Chức danh</label>
                    <input type="text" name="role" value="{{ old('role', $testimonial->role ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: Nhà thiết kế thời trang">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Số sao <span class="text-red-500">*</span></label>
                <select name="stars" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ old('stars', $testimonial->stars ?? 5) == $i ? 'selected' : '' }}>{{ $i }} sao</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Nội dung đánh giá <span class="text-red-500">*</span></label>
                <textarea name="text" rows="4" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ old('text', $testimonial->text ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Sản phẩm đã mua</label>
                <input type="text" name="product" value="{{ old('product', $testimonial->product ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: Khăn lụa tơ tằm cao cấp">
            </div>
        </div>
    </div>
    <div class="space-y-6">
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Avatar chữ viết tắt</label>
                <input type="text" name="avatar_initials" value="{{ old('avatar_initials', $testimonial->avatar_initials ?? '') }}" maxlength="5" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: TH">
                <p class="text-xs text-gray-400 mt-1">Để trống sẽ lấy chữ cái đầu tên</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Màu nền avatar</label>
                <input type="text" name="avatar_bg" value="{{ old('avatar_bg', $testimonial->avatar_bg ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: #e8d5c4">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Màu chữ avatar</label>
                <input type="text" name="avatar_color" value="{{ old('avatar_color', $testimonial->avatar_color ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: #8B6914">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                <label for="is_active" class="text-sm text-slate-700 dark:text-gray-300">Hiển thị</label>
            </div>
        </div>
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ isset($testimonial) && $testimonial->exists ? 'Cập nhật' : 'Thêm mới' }}
        </button>
    </div>
</div>
@if($errors->any())
<div class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
