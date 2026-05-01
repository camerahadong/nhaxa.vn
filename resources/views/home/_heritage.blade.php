{{-- Heritage Block --}}
@php
$hs = \App\Models\SiteSetting::where('key','like','home_heritage_%')->pluck('value','key')->toArray();
$htImages = [
    ['src' => asset($hs['home_heritage_img1'] ?? 'images/cong-lang-nha-xa-hd.jpg'), 'cap' => $hs['home_heritage_cap1'] ?? __('home.heritage_img1')],
    ['src' => asset($hs['home_heritage_img2'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-2.jpg'), 'cap' => $hs['home_heritage_cap2'] ?? __('home.heritage_img2')],
    ['src' => asset($hs['home_heritage_img3'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-7.jpg'), 'cap' => $hs['home_heritage_cap3'] ?? __('home.heritage_img3')],
];
@endphp
<section class="heritage" x-data="{ lb: false, lbSrc: '', lbCap: '' }">
    <div class="heritage-label"><span>{{ $hs['home_heritage_label'] ?? __('home.heritage_label') }}</span></div>
    <h2 class="heritage-heading">{{ $hs['home_heritage_tag'] ?? __('home.heritage_tag') }} <em>{{ $hs['home_heritage_heading'] ?? __('home.heritage_heading') }}</em></h2>
    <p class="heritage-sub">{{ $hs['home_heritage_sub'] ?? __('home.heritage_sub') }}</p>

    <div class="ht-row">
        {{-- Left — Overlapping staggered images --}}
        <div class="ht-imgs">
            @foreach($htImages as $i => $img)
            <div class="ht-img ht-img-{{ $i+1 }}" @click="lbSrc='{{ $img['src'] }}'; lbCap='{{ e($img['cap']) }}'; lb=true">
                <div class="ht-img-inner" style="background:url('{{ $img['src'] }}') center/cover no-repeat"></div>
                <div class="ht-img-cap">{{ $img['cap'] }}</div>
                <div class="ht-img-zoom">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                </div>
            </div>
            @endforeach
            <div class="ht-stat">
                <span class="ht-stat-num">{{ $hs['home_heritage_stat'] ?? __('home.heritage_stat') }}</span>
                <span class="ht-stat-label">{{ $hs['home_heritage_stat_label'] ?? __('home.heritage_stat_label') }}</span>
            </div>
        </div>

    {{-- Lightbox Modal --}}
    <div class="ht-lb" x-show="lb" x-transition.opacity.duration.200ms @click="lb=false" @keydown.escape.window="lb=false" style="display:none">
        <button class="ht-lb-close" @click="lb=false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="ht-lb-body" @click.stop>
            <img :src="lbSrc" :alt="lbCap" class="ht-lb-img" x-show="lb" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="ht-lb-cap" x-text="lbCap" x-show="lbCap"></div>
        </div>
    </div>

        {{-- Right — Text + features --}}
        <div class="ht-text">
            <h3>{{ $hs['home_heritage_h3'] ?? __('home.heritage_h3') }}</h3>
            <p>{{ $hs['home_heritage_p1'] ?? __('home.heritage_p1') }}</p>
            <p>{{ $hs['home_heritage_p2'] ?? __('home.heritage_p2') }}</p>

            <div class="ht-feats">
                <div class="hf-card">
                    <div class="hf-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4-3 8-7 8-12A8 8 0 004 10c0 5 4 9 8 12z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div class="hf-name">{{ $hs['home_heritage_f1'] ?? __('home.heritage_f1') }}</div>
                    <div class="hf-desc">{{ $hs['home_heritage_f1d'] ?? __('home.heritage_f1d') }}</div>
                </div>
                <div class="hf-card">
                    <div class="hf-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                    </div>
                    <div class="hf-name">{{ $hs['home_heritage_f2'] ?? __('home.heritage_f2') }}</div>
                    <div class="hf-desc">{{ $hs['home_heritage_f2d'] ?? __('home.heritage_f2d') }}</div>
                </div>
                <div class="hf-card">
                    <div class="hf-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/></svg>
                    </div>
                    <div class="hf-name">{{ $hs['home_heritage_f3'] ?? __('home.heritage_f3') }}</div>
                    <div class="hf-desc">{{ $hs['home_heritage_f3d'] ?? __('home.heritage_f3d') }}</div>
                </div>
            </div>

            <a href="{{ route('village') }}" class="heritage-cta">
                {{ $hs['home_heritage_cta'] ?? __('home.heritage_cta') }}
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>
</section>

<div class="heritage-divider"><div class="heritage-divider-line"></div></div>
