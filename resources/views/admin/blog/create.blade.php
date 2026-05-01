@extends('layouts.admin')

@section('title', 'Viết bài mới')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Viết bài mới</h1>
            <p class="text-slate-500 dark:text-gray-400 text-sm mt-1">Tạo bài viết mới cho blog.</p>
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
    <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" id="blogForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Title -->
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Tiêu đề bài viết <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 font-bold text-lg" placeholder="Nhập tiêu đề bài viết..." required>
                </div>

                <!-- Excerpt -->
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Mô tả ngắn</label>
                    <textarea name="excerpt" rows="2" class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm" placeholder="Mô tả ngắn hiển thị trên danh sách bài viết...">{{ old('excerpt') }}</textarea>
                </div>

                <!-- Content with Quill -->
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Nội dung <span class="text-red-500">*</span></label>
                    <div id="editor" class="bg-white dark:bg-[#1a1f2e]" style="height: 400px;">{!! old('content') !!}</div>
                    <input type="hidden" name="content" id="content">
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Publish -->
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center">
                        <i data-lucide="send" class="w-4 h-4 mr-2 text-teal-600"></i> Đăng bài
                    </h3>
                    <button type="submit" name="status" value="published" class="w-full py-2.5 bg-teal-700 text-white font-bold rounded-lg shadow-md hover:bg-teal-800 transition-all mb-3 flex items-center justify-center">
                        <i data-lucide="globe" class="w-4 h-4 mr-2"></i> Đăng ngay
                    </button>
                    <button type="submit" name="status" value="draft" class="w-full py-2.5 bg-gray-100 dark:bg-gray-700 text-slate-600 dark:text-gray-300 font-bold rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-all flex items-center justify-center">
                        <i data-lucide="file" class="w-4 h-4 mr-2"></i> Lưu nháp
                    </button>
                </div>

                <!-- Settings -->
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 space-y-4">
                    <h3 class="font-bold text-slate-800 dark:text-white mb-2 flex items-center">
                        <i data-lucide="settings" class="w-4 h-4 mr-2 text-teal-600"></i> Cài đặt
                    </h3>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Danh mục</label>
                        <select name="category" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-700 dark:text-gray-200 text-sm">
                            @foreach(['Tin tức', 'Thị trường', 'Phong thủy', 'Kinh nghiệm', 'Pháp lý', 'Đầu tư', 'Thiết kế', 'Dự án'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Author -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1.5">Tác giả</label>
                        <select name="author" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-700 dark:text-gray-200 text-sm">
                            @foreach(\App\Models\User::where('is_admin', true)->get() as $admin)
                            <option value="{{ $admin->name }}" {{ old('author', Auth::user()->name) == $admin->name ? 'selected' : '' }}>{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center">
                        <i data-lucide="image" class="w-4 h-4 mr-2 text-teal-600"></i> Ảnh đại diện
                    </h3>
                    <div class="border-2 border-dashed border-gray-200 dark:border-gray-600 rounded-lg p-4 text-center hover:border-teal-500 hover:bg-teal-50/30 dark:hover:bg-teal-900/10 transition-all cursor-pointer relative">
                        <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(this)">
                        <div id="imagePreview" class="hidden">
                            <img id="previewImg" class="max-h-32 mx-auto rounded-lg mb-2">
                            <p class="text-xs text-green-600 font-medium">Ảnh đã chọn</p>
                        </div>
                        <div id="imagePlaceholder">
                            <i data-lucide="upload" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                            <p class="text-xs text-slate-500 dark:text-gray-400">Click để chọn ảnh</p>
                            <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">JPG, PNG, GIF, WEBP (max 5MB)</p>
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
            modules: {
                toolbar: {
                    container: toolbarOptions,
                    handlers: {
                        image: function() {
                            mpOpen(function(url) {
                                var range = quill.getSelection(true);
                                quill.insertEmbed(range.index, 'image', url);
                                quill.setSelection(range.index + 1);
                            });
                        }
                    }
                }
            },
            placeholder: 'Viết nội dung bài viết...'
        });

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
@include('admin._media-picker')

<style>
    .ql-container { font-size: 16px; }
    .ql-editor { min-height: 400px; line-height: 1.8; }
    .ql-toolbar.ql-snow { border-radius: 8px 8px 0 0; background: #f8fafc; }
    .ql-container.ql-snow { border-radius: 0 0 8px 8px; }
    .ql-editor blockquote { border-left: 4px solid #0d9488; padding-left: 16px; color: #64748b; font-style: italic; }
    .ql-editor img { max-width:100%;height:auto;border-radius:8px;margin:12px 0 }
</style>
@endsection
