@extends('layouts.admin')

@section('title', 'Giao diện & Hình ảnh')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Giao diện & Hình ảnh</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">Logo, ảnh SEO, ảnh mặc định, ảnh trang Làng nghề</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.appearance.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Logo & SEO --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-6 mb-6">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                <i data-lucide="image" class="w-4 h-4 text-teal-600"></i> Logo & SEO
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    'site_logo' => ['label' => 'Logo website', 'hint' => 'Header, footer, schema'],
                    'site_og_image' => ['label' => 'Ảnh OG/SEO mặc định', 'hint' => 'Facebook, Twitter preview'],
                    'site_placeholder_image' => ['label' => 'Ảnh mặc định (placeholder)', 'hint' => 'Khi nghệ nhân/hoa văn chưa có ảnh'],
                ] as $key => $info)
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">{{ $info['label'] }}</label>
                    <p class="text-xs text-slate-400 dark:text-gray-500 mb-2">{{ $info['hint'] }}</p>
                    @if(!empty($settings[$key]))
                    <div class="mb-2 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-600" style="max-height:120px">
                        <img src="{{ asset($settings[$key]) }}" alt="{{ $info['label'] }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                    <input type="file" name="{{ $key }}" accept="image/*" class="w-full text-sm text-slate-500 dark:text-gray-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-teal-50 dark:file:bg-teal-900/30 file:text-teal-700 dark:file:text-teal-400 hover:file:bg-teal-100 dark:hover:file:bg-teal-900/50">
                </div>
                @endforeach
            </div>
        </div>

        {{-- Village Page --}}
        <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-6 mb-6">
            <h3 class="text-sm font-bold text-slate-700 dark:text-gray-300 flex items-center gap-2">
                <i data-lucide="map" class="w-4 h-4 text-teal-600"></i> Trang Làng nghề (/lang-nghe)
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach([
                    'village_hero_image' => 'Hero banner',
                    'village_about_image' => 'Giới thiệu',
                    'village_process_image' => 'Quy trình SX',
                    'village_product_image' => 'Sản phẩm',
                    'village_auth_image' => 'Phân biệt thật/giả',
                    'village_health_image' => 'Lợi ích sức khỏe',
                    'village_tour_image' => 'Tour trải nghiệm',
                    'village_shop_image' => 'Mua sắm',
                ] as $key => $label)
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-gray-400 mb-1 uppercase tracking-wide">{{ $label }}</label>
                    @if(!empty($settings[$key]))
                    <div class="mb-2 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-600" style="max-height:100px">
                        <img src="{{ asset($settings[$key]) }}" alt="{{ $label }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                    <input type="file" name="{{ $key }}" accept="image/*" class="w-full text-sm text-slate-500 dark:text-gray-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-teal-50 dark:file:bg-teal-900/30 file:text-teal-700 dark:file:text-teal-400 hover:file:bg-teal-100 dark:hover:file:bg-teal-900/50">
                </div>
                @endforeach
            </div>
        </div>

        <div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
                <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
            </button>
        </div>
    </form>
</div>
@endsection
