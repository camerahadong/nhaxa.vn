@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

<div class="max-w-6xl mx-auto" x-data="{ viewMode: 'visual' }">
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
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Left Column — wider -->
            <div class="lg:col-span-3 space-y-6">
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Tiêu đề bài viết <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 font-bold text-lg" required>
                </div>

                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2">Mô tả ngắn</label>
                    <textarea name="excerpt" rows="2" class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white dark:bg-[#1a1f2e] text-gray-900 dark:text-gray-200 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-bold text-slate-700 dark:text-gray-300">Nội dung <span class="text-red-500">*</span></label>
                        <div class="flex items-center gap-1 bg-gray-100 dark:bg-gray-700 rounded-lg p-0.5">
                            <button type="button"
                                @click="viewMode = 'visual'; switchToVisual()"
                                :class="viewMode === 'visual' ? 'bg-white dark:bg-[#212738] shadow-sm text-teal-700 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400'"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all flex items-center gap-1">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> Trực quan
                            </button>
                            <button type="button"
                                @click="viewMode = 'html'; switchToHtml()"
                                :class="viewMode === 'html' ? 'bg-white dark:bg-[#212738] shadow-sm text-teal-700 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400'"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all flex items-center gap-1">
                                <i data-lucide="code-2" class="w-3.5 h-3.5"></i> HTML
                            </button>
                        </div>
                    </div>

                    <!-- Quill Visual Editor -->
                    <div id="editor-visual" x-show="viewMode === 'visual'">
                        <div id="editor" class="bg-white dark:bg-[#1a1f2e]"></div>
                    </div>

                    <!-- HTML Source Editor -->
                    <div id="editor-html" x-show="viewMode === 'html'" style="display:none">
                        <textarea id="htmlSource" class="w-full px-4 py-4 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-gray-50 dark:bg-[#0d1117] text-gray-800 dark:text-gray-200 font-mono text-sm leading-relaxed" style="min-height:600px;resize:vertical;tab-size:2"></textarea>
                    </div>

                    <input type="hidden" name="content" id="content" value="{{ old('content', $post->content) }}">
                    <div id="existing-content" style="display:none;">{!! old('content', $post->content) !!}</div>

                    <!-- Word count -->
                    <div class="flex items-center justify-between mt-3 text-xs text-gray-400 dark:text-gray-500">
                        <span id="wordCount">0 từ · 0 ký tự</span>
                        <span>Tip: Dùng tab HTML để xem và sửa source code trực tiếp</span>
                    </div>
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
                    <a href="{{ route('blog.detail', ['slug' => $post->slug]) }}" target="_blank" class="block text-center w-full py-2.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-bold rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-all">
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
                            @foreach(['Tin tức', 'Thị trường', 'Phong thủy', 'Kinh nghiệm', 'Pháp lý', 'Đầu tư', 'Thiết kế', 'Dự án', 'Kiến thức lụa', 'Làng nghề', 'Thời trang'] as $cat)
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
    var quill;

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

        quill = new Quill('#editor', {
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

        var existingContent = document.getElementById('existing-content');
        if (existingContent) {
            var html = existingContent.innerHTML.trim();
            if (html && html.length > 0) {
                // Clean excessive line breaks
                html = html.replace(/(<br\s*\/?>[\s\n]*){3,}/gi, '<br><br>');
                html = html.replace(/(<p>\s*<br\s*\/?>\s*<\/p>[\s\n]*){2,}/gi, '<p><br></p>');
                html = html.replace(/\n{3,}/g, '\n\n');
                quill.clipboard.dangerouslyPasteHTML(html);
            }
        }

        updateWordCount();
        quill.on('text-change', updateWordCount);

        document.getElementById('blogForm').addEventListener('submit', function(e) {
            // Sync from HTML source if in HTML mode
            var viewMode = document.getElementById('editor-html').style.display;
            if (viewMode !== 'none') {
                quill.root.innerHTML = document.getElementById('htmlSource').value;
            }

            var content = quill.root.innerHTML;
            if (content === '<p><br></p>' || content.trim() === '') {
                e.preventDefault();
                alert('Vui lòng nhập nội dung bài viết!');
                return false;
            }
            document.getElementById('content').value = content;
        });
    });

    function switchToHtml() {
        var html = quill.root.innerHTML;
        // Format HTML for readability
        html = formatHtml(html);
        document.getElementById('htmlSource').value = html;
    }

    function switchToVisual() {
        var htmlSource = document.getElementById('htmlSource');
        if (htmlSource.value.trim()) {
            quill.root.innerHTML = htmlSource.value;
        }
        updateWordCount();
    }

    function formatHtml(html) {
        // Simple HTML formatter for readability
        var formatted = '';
        var indent = 0;
        var tags = html.replace(/>\s*</g, '>\n<').split('\n');

        tags.forEach(function(tag) {
            var isClosing = /^<\//.test(tag.trim());
            var isSelfClosing = /\/>$/.test(tag.trim()) || /^<(img|br|hr|input|meta|link)[\s>]/i.test(tag.trim());

            if (isClosing) indent = Math.max(0, indent - 1);
            formatted += '  '.repeat(indent) + tag.trim() + '\n';
            if (!isClosing && !isSelfClosing && /^<[a-zA-Z]/.test(tag.trim()) && !/^<(p|span|a|strong|em|b|i|u|s|sub|sup|small|big|code|mark)[\s>]/i.test(tag.trim())) {
                indent++;
            }
        });

        return formatted.trim();
    }

    function updateWordCount() {
        var text = quill.getText().trim();
        var words = text ? text.split(/\s+/).length : 0;
        var chars = text.length;
        document.getElementById('wordCount').textContent = words + ' từ · ' + chars + ' ký tự';
    }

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
    /* Quill Editor — Larger, more readable */
    .ql-container { font-size: 16px; border-color: #e5e7eb !important; }
    .ql-editor {
        min-height: 600px;
        max-height: 80vh;
        overflow-y: auto;
        line-height: 2;
        font-size: 16px;
        padding: 24px 28px;
        color: #1f2937;
    }
    .ql-toolbar.ql-snow {
        border-radius: 8px 8px 0 0;
        background: #f8fafc;
        border-color: #e5e7eb !important;
        padding: 10px 12px;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .ql-container.ql-snow { border-radius: 0 0 8px 8px; }
    .ql-editor blockquote {
        border-left: 4px solid #0d9488;
        padding-left: 16px;
        color: #64748b;
        font-style: italic;
        margin: 16px 0;
    }
    .ql-editor h1 { font-size: 28px; font-weight: 700; margin: 24px 0 12px; }
    .ql-editor h2 { font-size: 24px; font-weight: 700; margin: 20px 0 10px; }
    .ql-editor h3 { font-size: 20px; font-weight: 600; margin: 18px 0 8px; }
    .ql-editor p { margin: 8px 0; }
    .ql-editor img { max-width: 100%; height: auto; border-radius: 8px; margin: 16px 0; }
    .ql-editor a { color: #0d9488; text-decoration: underline; }
    .ql-editor ul, .ql-editor ol { padding-left: 24px; margin: 8px 0; }
    .ql-editor li { margin: 4px 0; }

    /* Dark mode for Quill */
    .dark .ql-toolbar.ql-snow {
        background: #1a1f2e;
        border-color: #374151 !important;
    }
    .dark .ql-toolbar .ql-stroke { stroke: #9ca3af; }
    .dark .ql-toolbar .ql-fill { fill: #9ca3af; }
    .dark .ql-toolbar .ql-picker-label { color: #9ca3af; }
    .dark .ql-toolbar .ql-picker-options {
        background: #1a1f2e;
        border-color: #374151;
    }
    .dark .ql-toolbar .ql-picker-item { color: #d1d5db; }
    .dark .ql-toolbar button:hover .ql-stroke,
    .dark .ql-toolbar .ql-picker-label:hover .ql-stroke { stroke: #fff; }
    .dark .ql-toolbar button:hover .ql-fill { fill: #fff; }
    .dark .ql-toolbar button.ql-active .ql-stroke { stroke: #14b8a6; }
    .dark .ql-toolbar button.ql-active .ql-fill { fill: #14b8a6; }
    .dark .ql-container { border-color: #374151 !important; }
    .dark .ql-editor {
        color: #e5e7eb;
        background: #0d1117;
    }
    .dark .ql-editor.ql-blank::before { color: #6b7280; }
    .dark .ql-editor a { color: #5eead4; }
    .dark .ql-editor blockquote { color: #9ca3af; border-left-color: #14b8a6; }

    /* (Media picker styles loaded from _media-picker partial) */

    /* HTML Source textarea */
    #htmlSource {
        font-family: 'JetBrains Mono', 'Fira Code', 'Consolas', monospace;
        line-height: 1.7;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
</style>
@endsection
