@extends('layouts.admin')

@section('title', 'Thư viện Media')

@section('content')
<div x-data="mediaLibrary()" x-init="init()" class="space-y-4">
    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Thư viện Media</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $media->total() }} file</p>
        </div>
        <button @click="$refs.fileInput.click()" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="upload" class="w-4 h-4"></i> Upload
        </button>
        <input type="file" x-ref="fileInput" @change="uploadFiles($event)" multiple accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx" class="hidden">
    </div>

    {{-- Toolbar --}}
    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 px-4 py-3 flex flex-wrap items-center gap-3">
        {{-- View toggle --}}
        <div class="flex items-center bg-gray-100 dark:bg-gray-700 rounded-lg p-0.5">
            <button @click="viewMode='grid'" :class="viewMode==='grid' ? 'bg-white dark:bg-[#212738] shadow-sm text-teal-700' : 'text-gray-400'" class="p-1.5 rounded-md transition-all">
                <i data-lucide="grid-3x3" class="w-4 h-4"></i>
            </button>
            <button @click="viewMode='list'" :class="viewMode==='list' ? 'bg-white dark:bg-[#212738] shadow-sm text-teal-700' : 'text-gray-400'" class="p-1.5 rounded-md transition-all">
                <i data-lucide="list" class="w-4 h-4"></i>
            </button>
        </div>
        {{-- Filter type --}}
        <select x-model="filterType" @change="applyFilter()" class="px-3 py-1.5 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-700 dark:text-gray-300">
            <option value="all">Tất cả</option>
            <option value="image">Ảnh</option>
            <option value="video">Video</option>
            <option value="document">Tài liệu</option>
        </select>
        {{-- Filter month --}}
        <select x-model="filterMonth" @change="applyFilter()" class="px-3 py-1.5 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-700 dark:text-gray-300">
            <option value="">Tất cả thời gian</option>
            @foreach($months as $ym => $label)
            <option value="{{ $ym }}">{{ $label }}</option>
            @endforeach
        </select>
        {{-- Search --}}
        <div class="flex-1 min-w-[200px]">
            <input type="text" x-model="searchQuery" @input.debounce.400ms="applyFilter()" placeholder="Tìm kiếm..." class="w-full px-3 py-1.5 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-700 dark:text-gray-300">
        </div>
        {{-- Bulk actions --}}
        <template x-if="selected.length > 0">
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500" x-text="selected.length + ' đã chọn'"></span>
                <button @click="bulkDelete()" class="px-3 py-1.5 bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs font-medium rounded-lg hover:bg-red-100 dark:hover:bg-red-900/50 transition-colors">Xóa</button>
                <button @click="selected=[]" class="text-xs text-gray-400 hover:text-gray-600">Bỏ chọn</button>
            </div>
        </template>
    </div>

    {{-- Upload progress --}}
    <template x-if="uploading">
        <div class="bg-teal-50 dark:bg-teal-900/20 border border-teal-200 dark:border-teal-800 rounded-lg p-4">
            <div class="flex items-center gap-3 mb-2">
                <svg class="animate-spin w-5 h-5 text-teal-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                <span class="text-sm font-medium text-teal-700 dark:text-teal-400" x-text="uploadStatus"></span>
            </div>
            <div class="w-full bg-teal-100 dark:bg-teal-900/40 rounded-full h-2">
                <div class="bg-teal-600 h-2 rounded-full transition-all" :style="'width:'+uploadProgress+'%'"></div>
            </div>
        </div>
    </template>

    {{-- Drag & Drop zone --}}
    <div class="relative" @dragover.prevent="dragOver=true" @dragleave.prevent="dragOver=false" @drop.prevent="handleDrop($event)">
        <div x-show="dragOver" class="absolute inset-0 z-50 bg-teal-50/90 dark:bg-teal-900/50 border-2 border-dashed border-teal-500 rounded-lg flex items-center justify-center" style="display:none">
            <div class="text-center">
                <i data-lucide="upload-cloud" class="w-12 h-12 text-teal-500 mx-auto mb-2"></i>
                <p class="text-teal-700 dark:text-teal-400 font-medium">Thả file để upload</p>
            </div>
        </div>

        <div class="flex gap-4" style="min-height:500px">
            {{-- Grid/List --}}
            <div class="flex-1">
                {{-- GRID VIEW --}}
                <div x-show="viewMode==='grid'" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 xl:grid-cols-8 gap-2">
                    @foreach($media as $item)
                    <div class="ml-item" :class="{'ml-selected': selected.includes({{ $item->id }})}" @click.stop="selectItem({{ $item->id }}, $event)" @dblclick="openDetail({{ $item->id }})">
                        @if($item->isImage())
                        <img src="{{ $item->thumb_url }}" alt="{{ $item->alt ?? $item->filename }}" loading="lazy">
                        @else
                        <div class="ml-file-icon">
                            <i data-lucide="file-text" class="w-8 h-8 text-gray-400"></i>
                            <span>{{ strtoupper(pathinfo($item->filename, PATHINFO_EXTENSION)) }}</span>
                        </div>
                        @endif
                        <div class="ml-check"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg></div>
                    </div>
                    @endforeach
                </div>

                {{-- LIST VIEW --}}
                <div x-show="viewMode==='list'" style="display:none">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-700 text-left text-xs font-bold text-slate-400 uppercase tracking-wide">
                                <th class="px-3 py-2 w-8"><input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300 text-teal-600"></th>
                                <th class="px-3 py-2 w-12"></th>
                                <th class="px-3 py-2">File</th>
                                <th class="px-3 py-2 hidden md:table-cell">Loại</th>
                                <th class="px-3 py-2 hidden md:table-cell">Kích thước</th>
                                <th class="px-3 py-2 hidden lg:table-cell">Ngày</th>
                                <th class="px-3 py-2 w-20"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($media as $item)
                            <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-white/5 cursor-pointer" @click="openDetail({{ $item->id }})">
                                <td class="px-3 py-2" @click.stop>
                                    <input type="checkbox" :checked="selected.includes({{ $item->id }})" @change="toggleSelect({{ $item->id }})" class="rounded border-gray-300 text-teal-600">
                                </td>
                                <td class="px-3 py-2">
                                    @if($item->isImage())
                                    <img src="{{ $item->thumb_url }}" class="w-10 h-10 rounded object-cover">
                                    @else
                                    <div class="w-10 h-10 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center"><i data-lucide="file" class="w-4 h-4 text-gray-400"></i></div>
                                    @endif
                                </td>
                                <td class="px-3 py-2">
                                    <div class="text-sm font-medium text-slate-800 dark:text-white truncate max-w-[200px]">{{ $item->title ?? $item->filename }}</div>
                                    <div class="text-xs text-gray-400 truncate max-w-[200px]">{{ $item->filename }}</div>
                                </td>
                                <td class="px-3 py-2 hidden md:table-cell text-xs text-gray-500">{{ $item->mime_type }}</td>
                                <td class="px-3 py-2 hidden md:table-cell text-xs text-gray-500">{{ $item->human_size }}</td>
                                <td class="px-3 py-2 hidden lg:table-cell text-xs text-gray-500">{{ $item->created_at->format('d/m/Y') }}</td>
                                <td class="px-3 py-2 text-right" @click.stop>
                                    <button @click="deleteItem({{ $item->id }})" class="p-1 text-gray-400 hover:text-red-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($media->hasPages())
                <div class="mt-4">{{ $media->withQueryString()->links() }}</div>
                @endif

                {{-- Empty --}}
                @if($media->isEmpty())
                <div class="text-center py-20">
                    <i data-lucide="image" class="w-16 h-16 text-gray-200 dark:text-gray-700 mx-auto mb-4"></i>
                    <p class="text-gray-400 dark:text-gray-500 mb-2">Chưa có file nào</p>
                    <button @click="$refs.fileInput.click()" class="text-teal-600 hover:text-teal-700 text-sm font-medium">Upload ngay</button>
                </div>
                @endif
            </div>

            {{-- Detail Sidebar --}}
            <div x-show="detailOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="w-80 flex-shrink-0 bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden" style="display:none" @click.outside="detailOpen=false">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300">Chi tiết</h3>
                    <button @click="detailOpen=false" class="text-gray-400 hover:text-gray-600 dark:hover:text-white">&times;</button>
                </div>
                <div class="overflow-y-auto" style="max-height:calc(100vh - 260px)">
                    {{-- Preview --}}
                    <div class="p-4 bg-gray-50 dark:bg-[#1a1f2e] border-b border-gray-100 dark:border-gray-700 text-center">
                        <template x-if="detail && detail.is_image">
                            <img :src="detail.url" class="max-h-48 mx-auto rounded object-contain">
                        </template>
                        <template x-if="detail && !detail.is_image">
                            <div class="py-8"><i data-lucide="file-text" class="w-12 h-12 text-gray-300 mx-auto"></i></div>
                        </template>
                    </div>
                    {{-- Info --}}
                    <div class="p-4 space-y-3 text-xs">
                        <div><span class="text-gray-400 block mb-0.5">FILE</span><span class="text-slate-700 dark:text-gray-200 font-medium break-all" x-text="detail?.filename"></span></div>
                        <div class="flex gap-4">
                            <div><span class="text-gray-400 block mb-0.5">TYPE</span><span class="text-slate-600 dark:text-gray-300" x-text="detail?.mime_type"></span></div>
                            <div><span class="text-gray-400 block mb-0.5">SIZE</span><span class="text-slate-600 dark:text-gray-300" x-text="detail?.size"></span></div>
                        </div>
                        <template x-if="detail?.width"><div><span class="text-gray-400 block mb-0.5">DIMENSIONS</span><span class="text-slate-600 dark:text-gray-300" x-text="detail?.width+'×'+detail?.height+' px'"></span></div></template>
                        <div><span class="text-gray-400 block mb-0.5">DATE</span><span class="text-slate-600 dark:text-gray-300" x-text="detail?.date"></span></div>
                        <div><span class="text-gray-400 block mb-0.5">UPLOADED BY</span><span class="text-slate-600 dark:text-gray-300" x-text="detail?.uploader"></span></div>
                    </div>
                    {{-- Editable fields --}}
                    <div class="px-4 pb-4 space-y-3 border-t border-gray-100 dark:border-gray-700 pt-3">
                        <div><label class="block text-xs font-bold text-gray-400 mb-1">Title</label><input type="text" x-model="detail.title" @change="saveDetail()" class="w-full px-2 py-1.5 border border-gray-200 dark:border-gray-600 rounded text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white"></div>
                        <div><label class="block text-xs font-bold text-gray-400 mb-1">Alt Text</label><input type="text" x-model="detail.alt" @change="saveDetail()" class="w-full px-2 py-1.5 border border-gray-200 dark:border-gray-600 rounded text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white"></div>
                        <div><label class="block text-xs font-bold text-gray-400 mb-1">Caption</label><textarea x-model="detail.caption" @change="saveDetail()" rows="2" class="w-full px-2 py-1.5 border border-gray-200 dark:border-gray-600 rounded text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white"></textarea></div>
                        <div><label class="block text-xs font-bold text-gray-400 mb-1">URL</label><div class="flex gap-1"><input type="text" :value="detail?.url" readonly class="flex-1 px-2 py-1.5 border border-gray-200 dark:border-gray-600 rounded text-xs bg-gray-50 dark:bg-[#0d1117] text-slate-600 dark:text-gray-400 font-mono" @click="$event.target.select()"><button @click="copyUrl()" class="px-2 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-500 rounded text-xs hover:bg-gray-200 dark:hover:bg-gray-600">Copy</button></div></div>
                    </div>
                    {{-- Actions --}}
                    <div class="px-4 pb-4">
                        <button @click="deleteItem(detail.id)" class="w-full py-2 text-red-600 dark:text-red-400 text-xs font-medium border border-red-200 dark:border-red-800 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">Xóa vĩnh viễn</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.ml-item{position:relative;aspect-ratio:1;border-radius:4px;overflow:hidden;cursor:pointer;border:3px solid transparent;background:#f1f5f9;transition:border-color .1s}
.ml-item img{width:100%;height:100%;object-fit:cover;display:block}
.ml-item:hover{border-color:#94a3b8}
.ml-item.ml-selected{border-color:#0d9488}
.ml-check{position:absolute;bottom:3px;right:3px;width:20px;height:20px;background:#0d9488;border-radius:50%;display:none;align-items:center;justify-content:center}
.ml-selected .ml-check{display:flex}
.ml-file-icon{display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;gap:4px}
.ml-file-icon span{font-size:9px;font-weight:700;color:#94a3b8}
@keyframes spin{to{transform:rotate(360deg)}}.animate-spin{animation:spin 1s linear infinite}
</style>

<script>
function mediaLibrary() {
    return {
        viewMode: 'grid',
        filterType: 'all',
        filterMonth: '',
        searchQuery: '',
        selected: [],
        detailOpen: false,
        detail: null,
        uploading: false,
        uploadStatus: '',
        uploadProgress: 0,
        dragOver: false,
        init() { lucide.createIcons(); },
        applyFilter() {
            let params = new URLSearchParams();
            if (this.filterType !== 'all') params.set('type', this.filterType);
            if (this.filterMonth) params.set('month', this.filterMonth);
            if (this.searchQuery) params.set('search', this.searchQuery);
            window.location.href = '{{ route("admin.media") }}' + (params.toString() ? '?' + params : '');
        },
        selectItem(id, e) {
            if (e.ctrlKey || e.metaKey) {
                let idx = this.selected.indexOf(id);
                if (idx > -1) this.selected.splice(idx, 1); else this.selected.push(id);
            } else {
                this.selected = [id];
                this.openDetail(id);
            }
        },
        toggleSelect(id) {
            let idx = this.selected.indexOf(id);
            if (idx > -1) this.selected.splice(idx, 1); else this.selected.push(id);
        },
        toggleAll(e) {
            if (e.target.checked) {
                this.selected = @json($media->pluck('id'));
            } else { this.selected = []; }
        },
        async openDetail(id) {
            let res = await fetch('/quan-tri/media/' + id, { headers: { 'Accept': 'application/json' } });
            this.detail = await res.json();
            this.detailOpen = true;
        },
        async saveDetail() {
            if (!this.detail) return;
            await fetch('/quan-tri/media/' + this.detail.id, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ title: this.detail.title, alt: this.detail.alt, caption: this.detail.caption, description: this.detail.description })
            });
        },
        async deleteItem(id) {
            if (!confirm('Xóa file này vĩnh viễn?')) return;
            await fetch('/quan-tri/media/' + id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
            this.detailOpen = false;
            location.reload();
        },
        async bulkDelete() {
            if (!confirm('Xóa ' + this.selected.length + ' file đã chọn?')) return;
            await fetch('{{ route("admin.media.bulk-delete") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ ids: this.selected })
            });
            this.selected = [];
            location.reload();
        },
        copyUrl() {
            if (this.detail?.url) { navigator.clipboard.writeText(this.detail.url); }
        },
        handleDrop(e) {
            this.dragOver = false;
            if (e.dataTransfer.files.length) this.doUpload(e.dataTransfer.files);
        },
        uploadFiles(e) {
            if (e.target.files.length) this.doUpload(e.target.files);
        },
        async doUpload(files) {
            this.uploading = true;
            this.uploadProgress = 0;
            this.uploadStatus = 'Đang upload ' + files.length + ' file...';
            let fd = new FormData();
            for (let i = 0; i < files.length; i++) fd.append('files[]', files[i]);
            try {
                let xhr = new XMLHttpRequest();
                xhr.upload.onprogress = (e) => { if (e.lengthComputable) this.uploadProgress = Math.round(e.loaded / e.total * 100); };
                xhr.onload = () => {
                    this.uploading = false;
                    if (xhr.status === 200) location.reload();
                    else { this.uploadStatus = 'Upload thất bại'; setTimeout(() => this.uploading = false, 2000); }
                };
                xhr.onerror = () => { this.uploading = false; alert('Upload thất bại'); };
                xhr.open('POST', '{{ route("admin.media.upload") }}');
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.send(fd);
            } catch (err) { this.uploading = false; alert('Upload thất bại'); }
        }
    }
}
</script>
@endsection
