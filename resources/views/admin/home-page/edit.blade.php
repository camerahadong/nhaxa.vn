@extends('layouts.admin')

@section('title', 'Trang chủ')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Nội dung trang chủ</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">Quản lý tất cả text, ảnh hiển thị trên trang chủ</p>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-gray-700 hover:bg-slate-200 dark:hover:bg-gray-600 text-slate-600 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="external-link" class="w-4 h-4"></i> Xem trang
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.home-page.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @php $s = $settings; $f = fn($k, $d='') => $s[$k] ?? $d; @endphp

        {{-- HERO --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-4">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2 mb-4">
                <i data-lucide="star" class="w-4 h-4 text-amber-500"></i> Hero (đầu trang)
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Tag nhỏ</label>
                    <input type="text" name="home_hero_tag" value="{{ $f('home_hero_tag') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="✦ Bộ sưu tập Hè 2026">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Link text</label>
                    <input type="text" name="home_hero_link" value="{{ $f('home_hero_link') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Dòng 1</label>
                    <input type="text" name="home_hero_h1" value="{{ $f('home_hero_h1') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Dòng 2 (in nghiêng)</label>
                    <input type="text" name="home_hero_h1_em" value="{{ $f('home_hero_h1_em') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent italic">
                </div>
            </div>
            <div class="mt-3">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Mô tả bên phải</label>
                <textarea name="home_hero_desc" rows="2" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $f('home_hero_desc') }}</textarea>
            </div>
        </div>

        {{-- HERITAGE: Ảnh + captions --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-4">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2 mb-4">
                <i data-lucide="images" class="w-4 h-4 text-teal-600"></i> Làng nghề — 3 ảnh
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @for($i = 1; $i <= 3; $i++)
                <div>
                    <img id="heritage_preview_{{ $i }}" src="{{ $f("home_heritage_img{$i}") ? asset($f("home_heritage_img{$i}")) : '' }}" class="w-full h-28 object-cover rounded-lg mb-2 border border-gray-200 dark:border-gray-600 {{ $f("home_heritage_img{$i}") ? '' : 'hidden' }}">
                    <input type="hidden" name="home_heritage_img{{ $i }}" id="heritage_img_{{ $i }}" value="{{ $f("home_heritage_img{$i}") }}">
                    <div class="flex gap-2 mb-2">
                        <button type="button" onclick="openMediaPicker({{ $i }})" class="flex-1 px-3 py-1.5 bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs font-medium rounded-lg hover:bg-teal-100 dark:hover:bg-teal-900/50 transition-colors flex items-center justify-center gap-1">
                            <i data-lucide="image" class="w-3 h-3"></i> Chọn từ Media
                        </button>
                        <button type="button" onclick="removeHeritageImg({{ $i }})" class="px-2 py-1.5 bg-red-50 dark:bg-red-900/30 text-red-500 text-xs rounded-lg hover:bg-red-100 dark:hover:bg-red-900/50 transition-colors">
                            <i data-lucide="x" class="w-3 h-3"></i>
                        </button>
                    </div>
                    <input type="text" name="home_heritage_cap{{ $i }}" value="{{ $f("home_heritage_cap{$i}") }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="Caption ảnh {{ $i }}">
                </div>
                @endfor
            </div>
        </div>

        {{-- HERITAGE: Heading + text --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-4">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2 mb-4">
                <i data-lucide="type" class="w-4 h-4 text-teal-600"></i> Làng nghề — Nội dung
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Nhãn nhỏ</label>
                    <input type="text" name="home_heritage_label" value="{{ $f('home_heritage_label') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Heading trước</label>
                    <input type="text" name="home_heritage_tag" value="{{ $f('home_heritage_tag') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Heading sau (in nghiêng)</label>
                    <input type="text" name="home_heritage_heading" value="{{ $f('home_heritage_heading') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent italic">
                </div>
            </div>
            <div class="mt-3">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Mô tả ngắn</label>
                <input type="text" name="home_heritage_sub" value="{{ $f('home_heritage_sub') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Stat số</label>
                    <input type="text" name="home_heritage_stat" value="{{ $f('home_heritage_stat') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent font-bold" placeholder="700+">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Stat nhãn</label>
                    <input type="text" name="home_heritage_stat_label" value="{{ $f('home_heritage_stat_label') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="Năm lịch sử làng nghề">
                </div>
            </div>
            <div class="mt-3">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Tiêu đề phần text</label>
                <input type="text" name="home_heritage_h3" value="{{ $f('home_heritage_h3') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent font-bold">
            </div>
            <div class="mt-3">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Đoạn văn 1</label>
                <textarea name="home_heritage_p1" rows="3" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $f('home_heritage_p1') }}</textarea>
            </div>
            <div class="mt-3">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Đoạn văn 2</label>
                <textarea name="home_heritage_p2" rows="3" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">{{ $f('home_heritage_p2') }}</textarea>
            </div>
            <div class="mt-3">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Nút CTA</label>
                <input type="text" name="home_heritage_cta" value="{{ $f('home_heritage_cta') }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent" placeholder="Khám phá làng nghề">
            </div>
        </div>

        {{-- 3 feature cards --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-4">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2 mb-4">
                <i data-lucide="badge-check" class="w-4 h-4 text-teal-600"></i> 3 điểm nổi bật
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @for($i = 1; $i <= 3; $i++)
                <div class="bg-gray-50 dark:bg-[#1a1f2e] rounded-lg p-4 space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">Tiêu đề</label>
                        <input type="text" name="home_heritage_f{{ $i }}" value="{{ $f("home_heritage_f{$i}") }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#212738] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">Mô tả</label>
                        <input type="text" name="home_heritage_f{{ $i }}d" value="{{ $f("home_heritage_f{$i}d") }}" class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#212738] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    </div>
                </div>
                @endfor
            </div>
        </div>

        {{-- Headings các section khác --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-4">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2 mb-4">
                <i data-lucide="heading" class="w-4 h-4 text-teal-600"></i> Tiêu đề các phần còn lại
            </h3>
            <div class="space-y-4">
                @foreach([
                    ['Nghệ nhân — Nhãn', 'home_artisans_label', 'VD: Con người'],
                    ['Nghệ nhân — Heading', 'home_artisans_heading', 'VD: 6 Nghệ Nhân Tiêu Biểu'],
                    ['Blog — Nhãn', 'home_blog_label', 'VD: Tin tức & Blog'],
                    ['Blog — Heading', 'home_blog_heading', 'VD: Câu chuyện lụa Nha Xá'],
                    ['Đánh giá — Nhãn', 'home_testi_label', 'VD: Khách hàng nói gì'],
                    ['Đánh giá — Heading', 'home_testi_heading', 'VD: Trải nghiệm khách hàng'],
                    ['Lookbook — Heading', 'home_look_heading', ''],
                    ['Lookbook — Mô tả', 'home_look_sub', ''],
                    ['Báo chí — Nhãn', 'home_press_label', 'VD: Báo chí'],
                    ['Báo chí — Heading', 'home_press_heading', ''],
                    ['Báo chí — Heading (nghiêng)', 'home_press_heading_em', ''],
                ] as [$label, $key, $ph])
                <div class="grid grid-cols-4 gap-3 items-center">
                    <label class="text-xs font-bold text-slate-500 col-span-1">{{ $label }}</label>
                    <input type="text" name="{{ $key }}" value="{{ $f($key) }}" placeholder="{{ $ph }}" class="col-span-3 px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1a1f2e] text-slate-800 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
        </button>
    </form>
</div>
{{-- Media Picker Modal --}}
<div id="mediaPicker" style="display:none" class="fixed inset-0 z-[9999] bg-black/70 flex items-stretch justify-center" onclick="closeMediaPicker()">
    <div class="bg-white w-full max-w-[1000px] m-5 rounded flex flex-col shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-4 h-12 bg-[#23282d] rounded-t flex-shrink-0">
            <h3 class="text-white font-semibold text-sm">Chọn ảnh từ Media Library</h3>
            <div class="flex items-center gap-3">
                <button type="button" onclick="mediaUploadNew()" class="px-3 py-1 bg-[#0073aa] text-white text-xs font-medium rounded hover:bg-[#006799]">Upload mới</button>
                <button type="button" onclick="closeMediaPicker()" class="text-white/60 hover:text-white text-xl leading-none">&times;</button>
            </div>
        </div>
        <div id="mediaGrid" class="flex-1 overflow-y-auto p-4 grid grid-cols-3 sm:grid-cols-5 md:grid-cols-6 gap-2 bg-[#f1f1f1] align-content-start"></div>
        <div class="flex items-center justify-end gap-3 px-4 py-3 bg-[#fcfcfc] border-t border-gray-200 rounded-b flex-shrink-0">
            <button type="button" onclick="closeMediaPicker()" class="px-4 py-1.5 bg-gray-100 text-gray-600 text-xs font-medium rounded border border-gray-300 hover:bg-gray-200">Huỷ</button>
            <button type="button" id="mediaInsertBtn" onclick="confirmMediaPick()" disabled class="px-4 py-1.5 bg-[#0073aa] text-white text-xs font-medium rounded hover:bg-[#006799] disabled:bg-gray-400 disabled:cursor-not-allowed">Chọn ảnh này</button>
        </div>
    </div>
</div>

<style>
.mp-item{aspect-ratio:1;border:3px solid transparent;border-radius:3px;overflow:hidden;cursor:pointer;background:#fff;position:relative}
.mp-item img{width:100%;height:100%;object-fit:cover;display:block}
.mp-item:hover{border-color:#a0a5aa}
.mp-item.picked{border-color:#0073aa}
.mp-item .mp-ck{position:absolute;bottom:3px;right:3px;width:20px;height:20px;background:#0073aa;border-radius:50%;display:none;align-items:center;justify-content:center}
.mp-item.picked .mp-ck{display:flex}
</style>

<script>
var _mpTarget = null, _mpPickedUrl = null, _mpPickedPath = null;

function openMediaPicker(idx) {
    _mpTarget = idx;
    _mpPickedUrl = null;
    _mpPickedPath = null;
    document.getElementById('mediaInsertBtn').disabled = true;
    document.getElementById('mediaPicker').style.display = 'flex';
    loadMediaItems();
}

function closeMediaPicker() {
    document.getElementById('mediaPicker').style.display = 'none';
}

function confirmMediaPick() {
    if (!_mpTarget || !_mpPickedPath) return;
    document.getElementById('heritage_img_' + _mpTarget).value = _mpPickedPath;
    var preview = document.getElementById('heritage_preview_' + _mpTarget);
    preview.src = _mpPickedUrl;
    preview.classList.remove('hidden');
    closeMediaPicker();
}

function removeHeritageImg(idx) {
    document.getElementById('heritage_img_' + idx).value = '';
    document.getElementById('heritage_preview_' + idx).classList.add('hidden');
}

function loadMediaItems() {
    var grid = document.getElementById('mediaGrid');
    grid.innerHTML = '<p class="col-span-full text-center text-gray-400 py-10">Đang tải...</p>';
    fetch('{{ route("admin.media") }}?type=image', { headers: { 'Accept': 'application/json' } })
    .then(function(r) { return r.json(); })
    .then(function(res) {
        var items = res.data || [];
        if (!items.length) { grid.innerHTML = '<p class="col-span-full text-center text-gray-400 py-10">Chưa có ảnh</p>'; return; }
        var html = '';
        items.forEach(function(img) {
            html += '<div class="mp-item" onclick="pickMedia(this,\'' + img.url + '\',\'' + img.url.replace('{{ url("/") }}/', '') + '\')">';
            html += '<img src="' + (img.thumb || img.url) + '" loading="lazy">';
            html += '<div class="mp-ck"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg></div>';
            html += '</div>';
        });
        grid.innerHTML = html;
    });
}

function pickMedia(el, url, path) {
    document.querySelectorAll('.mp-item.picked').forEach(function(e) { e.classList.remove('picked'); });
    el.classList.add('picked');
    _mpPickedUrl = url;
    _mpPickedPath = path;
    document.getElementById('mediaInsertBtn').disabled = false;
}

function mediaUploadNew() {
    var input = document.createElement('input');
    input.type = 'file'; input.accept = 'image/*'; input.multiple = true; input.click();
    input.onchange = function() {
        if (!input.files.length) return;
        var fd = new FormData();
        for (var i = 0; i < input.files.length; i++) fd.append('files[]', input.files[i]);
        fetch('{{ route("admin.media.upload") }}', { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
        .then(function(r) { return r.json(); })
        .then(function(d) { if (d.success) loadMediaItems(); });
    };
}
</script>
@endsection
