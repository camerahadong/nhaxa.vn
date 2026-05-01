@extends('layouts.admin')

@section('title', 'Import Nội dung')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Import Nội dung (JSON)</h1>
            <p class="text-slate-500 dark:text-gray-400 text-sm mt-1">Import bài viết từ file JSON — hỗ trợ topical map (pillar + supporting articles).</p>
        </div>
        <a href="{{ route('admin.blog') }}" class="text-slate-500 dark:text-gray-400 hover:text-slate-700 dark:hover:text-white font-medium text-sm flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Blog
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg flex items-start">
        <i data-lucide="check-circle" class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <form action="{{ route('admin.import.store') }}" method="POST" enctype="multipart/form-data" id="importForm">
                @csrf
                <div class="bg-white dark:bg-[#212738] p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                    <!-- Drop zone -->
                    <div id="dropZone" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center hover:border-teal-500 hover:bg-teal-50/30 dark:hover:bg-teal-900/10 transition-all cursor-pointer relative">
                        <input type="file" name="json_file" id="jsonFile" accept=".json" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                        <div id="uploadPlaceholder">
                            <i data-lucide="file-json" class="w-12 h-12 text-slate-300 dark:text-gray-600 mx-auto mb-3"></i>
                            <p class="text-base font-medium text-slate-600 dark:text-gray-300 mb-1">Kéo thả file JSON vào đây</p>
                            <p class="text-sm text-slate-400 dark:text-gray-500">hoặc click để chọn file</p>
                        </div>
                        <div id="fileInfo" class="hidden">
                            <i data-lucide="file-check" class="w-12 h-12 text-teal-500 mx-auto mb-3"></i>
                            <p class="text-base font-medium text-teal-700 dark:text-teal-400" id="fileName"></p>
                            <p class="text-sm text-slate-500 dark:text-gray-400" id="fileSize"></p>
                            <button type="button" onclick="clearFile()" class="mt-2 text-xs text-red-500 hover:text-red-700 font-medium">Xoá file</button>
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="mt-5">
                        <label class="flex items-start cursor-pointer group">
                            <input type="checkbox" name="download_images" value="1" checked class="mt-0.5 mr-3 rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500">
                            <div>
                                <span class="text-sm font-medium text-slate-700 dark:text-gray-300">Tải ảnh về local</span>
                                <p class="text-xs text-slate-400 dark:text-gray-500 mt-0.5">Tải ảnh external trong content và featured image về server.</p>
                            </div>
                        </label>
                    </div>

                    <div class="mt-5 flex items-center justify-end gap-3">
                        <button type="submit" id="submitBtn" class="px-5 py-2.5 text-sm font-bold text-white bg-teal-700 rounded-lg hover:bg-teal-800 shadow-sm transition-colors flex items-center disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i data-lucide="upload" class="w-4 h-4 mr-2"></i> Import
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar: JSON format guide + existing groups -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-[#212738] p-5 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 mb-3 flex items-center">
                    <i data-lucide="code" class="w-4 h-4 mr-2 text-blue-500"></i> Định dạng JSON
                </h3>
                <div class="text-xs text-slate-500 dark:text-gray-400 space-y-2">
                    <p><strong>1. Bài đơn lẻ:</strong></p>
                    <pre class="bg-slate-50 dark:bg-[#1a1f2e] p-2 rounded text-xs overflow-x-auto">{"title": "...",
 "content": "...",
 "category": "...",
 "meta_title": "...",
 "focus_keyword": "..."}</pre>
                    <p class="mt-3"><strong>2. Topical map:</strong></p>
                    <pre class="bg-slate-50 dark:bg-[#1a1f2e] p-2 rounded text-xs overflow-x-auto">{"brand": "Nha Xa",
 "topical_groups": [{
   "keyword": "lụa tơ tằm",
   "title": "Lụa Tơ Tằm",
   "pillar": {"title": "..."},
   "supporting": [
     {"title": "..."}
   ]
 }]}</pre>
                    <p class="mt-2 text-xs text-slate-400">Hỗ trợ <code class="bg-gray-200 dark:bg-gray-700 px-1 rounded">format: "markdown"</code> nếu content viết bằng Markdown.</p>
                </div>
            </div>

            @if($groups->count() > 0)
            <div class="bg-white dark:bg-[#212738] p-5 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 mb-3 flex items-center">
                    <i data-lucide="network" class="w-4 h-4 mr-2 text-purple-500"></i> Nhóm chủ đề
                </h3>
                <div class="space-y-2">
                    @foreach($groups as $g)
                    <div class="flex items-center justify-between text-sm">
                        <a href="{{ route('topic', $g->slug) }}" target="_blank" class="text-slate-600 dark:text-gray-300 hover:text-teal-600 dark:hover:text-teal-400 truncate">{{ $g->title }}</a>
                        <span class="text-xs text-slate-400 dark:text-gray-500 ml-2 flex-shrink-0">{{ $g->supporting_articles_count }} bài</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <a href="{{ route('admin.blog.import') }}" class="block w-full text-center px-4 py-2.5 text-sm font-medium text-slate-600 dark:text-gray-400 bg-white dark:bg-[#212738] rounded-lg border border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <i data-lucide="file-code" class="w-4 h-4 inline mr-1"></i> Import XML (WordPress)
            </a>
        </div>
    </div>
</div>

<script>
    const fileInput = document.getElementById('jsonFile');
    const placeholder = document.getElementById('uploadPlaceholder');
    const fileInfo = document.getElementById('fileInfo');
    const submitBtn = document.getElementById('submitBtn');

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) showFileInfo(this.files[0]);
    });

    document.getElementById('dropZone').addEventListener('dragover', function(e) {
        e.preventDefault(); this.classList.add('border-teal-500', 'bg-teal-50/50');
    });
    document.getElementById('dropZone').addEventListener('dragleave', function(e) {
        e.preventDefault(); this.classList.remove('border-teal-500', 'bg-teal-50/50');
    });
    document.getElementById('dropZone').addEventListener('drop', function(e) {
        e.preventDefault(); this.classList.remove('border-teal-500', 'bg-teal-50/50');
        if (e.dataTransfer.files.length > 0) { fileInput.files = e.dataTransfer.files; showFileInfo(e.dataTransfer.files[0]); }
    });

    function showFileInfo(file) {
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSize').textContent = file.size < 1048576 ? (file.size / 1024).toFixed(1) + ' KB' : (file.size / 1048576).toFixed(1) + ' MB';
        placeholder.classList.add('hidden'); fileInfo.classList.remove('hidden');
        submitBtn.disabled = false; lucide.createIcons();
    }

    function clearFile() {
        fileInput.value = ''; placeholder.classList.remove('hidden'); fileInfo.classList.add('hidden');
        submitBtn.disabled = true; lucide.createIcons();
    }

    document.getElementById('importForm').addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="animate-spin w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Đang import...';
    });
</script>
@endsection
