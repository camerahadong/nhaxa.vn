<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Mô tả</label>
                <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ old('description', $product->description ?? '') }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Giá (VNĐ)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Giá cũ (VNĐ)</label>
                    <input type="number" name="old_price" value="{{ old('old_price', $product->old_price ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Danh mục</label>
                    <input type="text" name="category" value="{{ old('category', $product->category ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: Lụa tơ tằm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Cơ sở SX</label>
                    <input type="text" name="store_name" value="{{ old('store_name', $product->store_name ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Hình ảnh</label>
                <img id="img_preview" src="{{ isset($product) && $product->image ? asset($product->image) : '' }}" class="w-24 h-24 rounded-lg object-cover mb-3 {{ isset($product) && $product->image ? '' : 'hidden' }}">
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
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tag</label>
                <input type="text" name="tag" value="{{ old('tag', $product->tag ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: Mới, Hot">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Màu tag</label>
                <input type="text" name="tag_color" value="{{ old('tag_color', $product->tag_color ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: red, green">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Badge</label>
                <input type="text" name="badge" value="{{ old('badge', $product->badge ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="VD: Bán chạy">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Giảm giá (%)</label>
                <input type="number" name="discount_percent" value="{{ old('discount_percent', $product->discount_percent ?? '') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <label for="is_featured" class="text-sm text-slate-700 dark:text-gray-300">Nổi bật</label>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_flash_sale" id="is_flash_sale" value="1" {{ old('is_flash_sale', $product->is_flash_sale ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <label for="is_flash_sale" class="text-sm text-slate-700 dark:text-gray-300">Flash Sale</label>
                </div>
            </div>
        </div>
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ isset($product) && $product->exists ? 'Cập nhật' : 'Thêm mới' }}
        </button>
    </div>
</div>
@if($errors->any())
<div class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
