<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $lookbook->title ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Danh mục</label>
                    <input type="text" name="category" value="{{ old('category', $lookbook->category ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: Áo dài, Khăn lụa">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Credit / Tác giả</label>
                    <input type="text" name="credit" value="{{ old('credit', $lookbook->credit ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: Photo by Nguyen Van A">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Hình ảnh</label>
                <img id="img_preview" src="{{ isset($lookbook) && $lookbook->image ? asset($lookbook->image) : '' }}" class="w-24 h-24 rounded-lg object-cover mb-3 {{ isset($lookbook) && $lookbook->image ? '' : 'hidden' }}">
                <input type="hidden" name="image_from_media" id="img_media_path" value="">
                <div class="flex gap-2">
                    <input type="file" name="image" accept="image/*" class="flex-1 text-sm text-slate-500 dark:text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-teal-50 file:text-teal-700 dark:file:bg-teal-900/30 dark:file:text-teal-400">
                    <button type="button" onclick="mpOpen(function(url,path){document.getElementById('img_media_path').value=path;document.getElementById('img_preview').src=url;document.getElementById('img_preview').classList.remove('hidden')})" class="px-3 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-medium rounded-lg hover:bg-blue-100 whitespace-nowrap">Media</button>
                </div>
                @include('admin._media-picker')
            </div>
        </div>
    </div>
    <div class="space-y-6">
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Kích thước <span class="text-red-500">*</span></label>
                <select name="size" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    <option value="tall" {{ old('size', $lookbook->size ?? 'short') === 'tall' ? 'selected' : '' }}>Dọc (tall)</option>
                    <option value="short" {{ old('size', $lookbook->size ?? 'short') === 'short' ? 'selected' : '' }}>Ngang (short)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $lookbook->sort_order ?? 0) }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $lookbook->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                <label for="is_active" class="text-sm text-slate-700 dark:text-gray-300">Hiển thị</label>
            </div>
        </div>
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ isset($lookbook) && $lookbook->exists ? 'Cập nhật' : 'Thêm mới' }}
        </button>
    </div>
</div>
@if($errors->any())
<div class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
