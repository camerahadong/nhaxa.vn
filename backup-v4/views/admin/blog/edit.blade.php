@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Chỉnh sửa bài viết</h1>
            <p class="text-slate-500 dark:text-gray-400 text-sm mt-1">{{ $post->title }}</p>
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

    <!-- Form -->
    <form action="{{ route('admin.blog.update', $post) }}" method="POST" enctype="multipart/form-data" id="blogForm">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Tiêu đề bài viết <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 font-bold text-lg" required>
                </div>

                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Mô tả ngắn</label>
                    <textarea name="excerpt" rows="2" class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Nội dung <span class="text-red-500">*</span></label>
                    <div id="editor" class="bg-white dark:bg-[#1a1f2e]" style="height: 400px;"></div>
                    <input type="hidden" name="content" id="content" value="{{ old('content', $post->content) }}">
                    <div id="existing-content" style="display:none;">{!! old('content', $post->content) !!}</div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center">
                        <i data-lucide="save" class="w-4 h-4 mr-2 text-teal-600"></i> Cập nhật
                    </h3>
                    <button type="submit" class="w-full py-2.5 bg-teal-700 text-white font-bold rounded-lg shadow-md hover:bg-teal-800 transition-all mb-3 flex items-center justify-center">
                        <i data-lucide="check" class="w-4 h-4 mr-2"></i> Lưu thay đổi
                    </button>
                    <a href="{{ route('blog.detail', $post->slug) }}" target="_blank" class="block text-center w-full py-2.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-bold rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-all">
                        <i data-lucide="external-link" class="w-4 h-4 inline mr-1"></i> Xem bài viết
                    </a>
                </div>

                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 space-y-4">
                    <h3 class="font-bold text-slate-800 dark:text-white mb-2 flex items-center">
                        <i data-lucide="settings" class="w-4 h-4 mr-2 text-teal-600"></i> Cài đặt
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Danh mục</label>
                        <select name="category" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-700 dark:text-gray-200 text-sm">
                            @foreach(['Tin tức', 'Thị trường', 'Phong thủy', 'Kinh nghiệm', 'Pháp lý', 'Đầu tư', 'Thiết kế', 'Dự án'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $post->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Tác giả</label>
                        <select name="author" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-700 dark:text-gray-200 text-sm">
                            @foreach(\App\Models\User::where('is_admin', true)->get() as $admin)
                            <option value="{{ $admin->name }}" {{ old('author', $post->author) == $admin->name ? 'selected' : '' }}>{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Trạng thái</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-700 dark:text-gray-200 text-sm">
                            <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                            <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                        </select>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center">
                        <i data-lucide="image" class="w-4 h-4 mr-2 text-teal-600"></i> Ảnh đại diện
                    </h3>
                    @if($post->image)
                    <div class="mb-3">
                        <img src="{{ asset($post->image) }}" class="w-full h-40 rounded-lg object-cover border border-gray-200 dark:border-gray-600">
                        <p class="text-xs text-slate-500 dark:text-gray-500 mt-1">Ảnh hiện tại</p>
                    </div>
                    @endif
                    <div class="border-2 border-dashed border-gray-200 dark:border-gray-600 rounded-lg p-4 text-center hover:border-teal-500 hover:bg-teal-50/30 dark:hover:bg-teal-900/10 transition-all cursor-pointer relative">
                        <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(this)">
                        <div id="imagePreview" class="hidden">
                            <img id="previewImg" class="max-h-32 mx-auto rounded-lg mb-2">
                            <p class="text-xs text-green-600 font-medium">Ảnh mới đã chọn</p>
                        </div>
                        <div id="imagePlaceholder">
                            <i data-lucide="upload" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                            <p class="text-xs text-slate-500 dark:text-gray-400">Click để chọn ảnh mới</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var toolbarOptions = [
            [{ 'font': [] }],
            [{ 'size': ['small', false, 'large', 'huge'] }],
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            [{ 'align': [] }],
            ['blockquote', 'code-block'],
            ['link', 'image', 'video'],
            ['clean']
        ];

        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: { toolbar: toolbarOptions },
            placeholder: 'Viết nội dung bài viết...'
        });

        var existingContent = document.getElementById('existing-content');
        if (existingContent) {
            var html = existingContent.innerHTML.trim();
            if (html && html.length > 0) {
                quill.root.innerHTML = html;
            }
        }

        document.getElementById('blogForm').addEventListener('submit', function(e) {
            var content = quill.root.innerHTML;
            if (content === '<p><br></p>' || content.trim() === '') {
                e.preventDefault();
                alert('Vui lòng nhập nội dung bài viết!');
                return false;
            }
            document.getElementById('content').value = content;
        });
    });

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('imagePlaceholder').classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<style>
    .ql-container { font-size: 16px; }
    .ql-editor { min-height: 400px; line-height: 1.8; }
    .ql-toolbar.ql-snow { border-radius: 8px 8px 0 0; background: #f8fafc; }
    .ql-container.ql-snow { border-radius: 0 0 8px 8px; }
    .ql-editor blockquote { border-left: 4px solid #0d9488; padding-left: 16px; color: #64748b; font-style: italic; }
</style>
@endsection
