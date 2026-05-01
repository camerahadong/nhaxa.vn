@extends('layouts.admin')

@section('title', 'Import WordPress XML')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Import từ WordPress</h1>
            <p class="text-slate-500 dark:text-gray-400 text-sm mt-1">Upload file XML (WXR) export từ WordPress — hệ thống sẽ tự động xử lý nội dung thông minh.</p>
        </div>
        <a href="{{ route('admin.blog') }}" class="text-slate-500 dark:text-gray-400 hover:text-slate-700 dark:hover:text-white font-medium text-sm flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Quay lại
        </a>
    </div>

    @if($errors->any())
    <div class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Upload Form -->
    <form action="{{ route('admin.blog.import.store') }}" method="POST" enctype="multipart/form-data" id="importForm">
        @csrf
        <div class="bg-white dark:bg-[#212738] p-8 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
            <!-- Drag & Drop Zone -->
            <div id="dropZone" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-10 text-center hover:border-teal-500 hover:bg-teal-50/30 dark:hover:bg-teal-900/10 transition-all cursor-pointer relative">
                <input type="file" name="xml_files[]" id="xmlFile" accept=".xml,.wxr" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>

                <div id="uploadPlaceholder">
                    <i data-lucide="upload-cloud" class="w-12 h-12 text-slate-300 dark:text-gray-600 mx-auto mb-3"></i>
                    <p class="text-base font-medium text-slate-600 dark:text-gray-300 mb-1">Kéo thả file XML vào đây</p>
                    <p class="text-sm text-slate-400 dark:text-gray-500">hoặc click để chọn file (chọn nhiều file cùng lúc)</p>
                    <p class="text-xs text-slate-400 dark:text-gray-500 mt-3">Hỗ trợ: WordPress Export XML (.xml, .wxr) - Tối đa 50MB/file</p>
                </div>

                <div id="fileInfo" class="hidden">
                    <i data-lucide="file-check" class="w-12 h-12 text-teal-500 mx-auto mb-3"></i>
                    <p class="text-base font-medium text-teal-700 dark:text-teal-400 mb-1" id="fileName"></p>
                    <p class="text-sm text-slate-500 dark:text-gray-400" id="fileSize"></p>
                    <button type="button" onclick="clearFile()" class="mt-3 text-xs text-red-500 hover:text-red-700 font-medium">Xoá file</button>
                </div>
            </div>

            <!-- Settings -->
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-1.5">Danh mục</label>
                    <select name="category" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-700 dark:text-gray-200 text-sm">
                        <option value="">-- Giữ nguyên từ XML --</option>
                        @foreach(['Tin tức', 'Kiến thức lụa', 'Làng nghề', 'Nghệ nhân', 'Thời trang', 'Thiết kế', 'Văn hóa', 'Trải nghiệm', 'Sản phẩm', 'Khuyến mãi'] as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-1.5">Tác giả</label>
                    <select name="author" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-700 dark:text-gray-200 text-sm">
                        <option value="">-- Giữ nguyên từ XML --</option>
                        @foreach(\App\Models\User::where('is_admin', true)->get() as $admin)
                        <option value="{{ $admin->name }}" {{ $admin->id === Auth::id() ? 'selected' : '' }}>{{ $admin->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Smart Options -->
            <div class="mt-6 bg-slate-50 dark:bg-[#1a1f2e] border border-gray-200 dark:border-gray-600 rounded-lg p-5">
                <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 mb-3 flex items-center">
                    <i data-lucide="sparkles" class="w-4 h-4 mr-2 text-amber-500"></i>
                    Xử lý thông minh
                </h3>
                <div class="space-y-3">
                    <label class="flex items-start cursor-pointer group">
                        <input type="checkbox" name="skip_duplicates" value="1" checked class="mt-0.5 mr-3 rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="text-sm font-medium text-slate-700 dark:text-gray-300 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">Bỏ qua bài trùng lặp</span>
                            <p class="text-xs text-slate-400 dark:text-gray-500 mt-0.5">Kiểm tra tiêu đề & slug — nếu đã tồn tại sẽ skip, không tạo bản sao.</p>
                        </div>
                    </label>
                    <label class="flex items-start cursor-pointer group">
                        <input type="checkbox" name="clean_content" value="1" checked class="mt-0.5 mr-3 rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="text-sm font-medium text-slate-700 dark:text-gray-300 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">Dọn dẹp nội dung WordPress</span>
                            <p class="text-xs text-slate-400 dark:text-gray-500 mt-0.5">Xóa shortcodes <code class="bg-gray-200 dark:bg-gray-700 px-1 rounded text-xs">[gallery]</code> <code class="bg-gray-200 dark:bg-gray-700 px-1 rounded text-xs">[caption]</code>, block comments <code class="bg-gray-200 dark:bg-gray-700 px-1 rounded text-xs">&lt;!-- wp:* --&gt;</code>, Visual Composer, Divi, inline styles thừa.</p>
                        </div>
                    </label>
                    <label class="flex items-start cursor-pointer group">
                        <input type="checkbox" name="download_images" value="1" checked class="mt-0.5 mr-3 rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="text-sm font-medium text-slate-700 dark:text-gray-300 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">Tải ảnh về local</span>
                            <p class="text-xs text-slate-400 dark:text-gray-500 mt-0.5">Tải toàn bộ ảnh từ site WordPress cũ về server — không phụ thuộc site gốc. Bao gồm ảnh đại diện + ảnh trong nội dung.</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start">
                    <i data-lucide="info" class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0"></i>
                    <div class="text-sm text-blue-700 dark:text-blue-300">
                        <p class="font-medium mb-1">Hệ thống sẽ tự động:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-blue-600 dark:text-blue-400">
                            <li>Import bài viết (post), bỏ qua trang (page) và attachment</li>
                            <li>Phát hiện & bỏ qua bài đã import (nếu bật)</li>
                            <li>Xóa shortcodes & markup thừa từ WordPress (nếu bật)</li>
                            <li>Tải ảnh external về lưu local, ảnh base64 cũng được extract (nếu bật)</li>
                            <li>Tự tạo mô tả ngắn (excerpt) nếu XML không có</li>
                            <li>Slug trùng sẽ tự động thêm hậu tố</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="mt-6 flex items-center justify-between">
                <p class="text-xs text-slate-400 dark:text-gray-500">
                    <i data-lucide="clock" class="w-3 h-3 inline mr-1"></i>
                    File lớn hoặc nhiều ảnh có thể mất 1-2 phút
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.blog') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Huỷ</a>
                    <button type="submit" id="submitBtn" class="px-5 py-2.5 text-sm font-bold text-white bg-teal-700 rounded-lg hover:bg-teal-800 shadow-sm transition-colors flex items-center disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        <i data-lucide="upload" class="w-4 h-4 mr-2"></i> Import
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('xmlFile');
    const placeholder = document.getElementById('uploadPlaceholder');
    const fileInfo = document.getElementById('fileInfo');
    const submitBtn = document.getElementById('submitBtn');

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) showFileInfo(this.files);
    });

    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('border-teal-500', 'bg-teal-50/50');
    });

    dropZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('border-teal-500', 'bg-teal-50/50');
    });

    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('border-teal-500', 'bg-teal-50/50');
        if (e.dataTransfer.files.length > 0) {
            fileInput.files = e.dataTransfer.files;
            showFileInfo(e.dataTransfer.files);
        }
    });

    function showFileInfo(files) {
        const count = files.length;
        let totalSize = 0;
        const names = [];
        for (let i = 0; i < count; i++) {
            names.push(files[i].name);
            totalSize += files[i].size;
        }
        document.getElementById('fileName').textContent = count === 1 ? names[0] : count + ' file XML';
        document.getElementById('fileSize').textContent = (count > 1 ? names.join(', ') + ' — ' : '') + formatFileSize(totalSize);
        placeholder.classList.add('hidden');
        fileInfo.classList.remove('hidden');
        submitBtn.disabled = false;
        lucide.createIcons();
    }

    function clearFile() {
        fileInput.value = '';
        placeholder.classList.remove('hidden');
        fileInfo.classList.add('hidden');
        submitBtn.disabled = true;
        lucide.createIcons();
    }

    function formatFileSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(1) + ' MB';
    }

    document.getElementById('importForm').addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="animate-spin w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Đang import & xử lý...';
    });
</script>
@endsection
