{{-- Lookbook / Gallery --}}
<section class="lookbook" x-data="{ lbOpen:false, lbSrc:'', lbTitle:'' }">
    <div style="text-align:center;margin-bottom:8px">
        <div class="ps-lb">Lookbook</div>
        @php $hl = \App\Models\SiteSetting::where('key','like','home_look_%')->pluck('value','key')->toArray(); @endphp
        <h2 class="ps-ttl">{{ $hl['home_look_heading'] ?? __('home.look_heading') }}</h2>
    </div>
    <p class="look-sub">{{ $hl['home_look_sub'] ?? __('home.look_sub') }}</p>

    @php
    $tallItems = $lookbooks->where('size', 'tall');
    $shortItems = $lookbooks->where('size', 'short');
    $defaultBgs = ['linear-gradient(155deg,#D4C5B4,#B8A898,#A09080)','linear-gradient(155deg,#38322C,#2A2420,#1E1A16)','linear-gradient(155deg,#8B7F70,#6B6055,#5A5048)','linear-gradient(155deg,#6B7C5E,#4F6345)','linear-gradient(155deg,#C9B8B0,#A89888)','linear-gradient(155deg,#B8A8C0,#9A8AA8)','linear-gradient(155deg,#A09080,#807060)'];
    @endphp

    <div class="look-row-top">
        @foreach($tallItems as $i => $item)
        <div class="look-card tall" @if($item->image) @click="lbSrc='{{ asset($item->image) }}';lbTitle='{{ e($item->title) }}';lbOpen=true" @endif>
            @if($item->image)
            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="look-card-bg" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
            @else
            <div class="look-card-bg" style="background:{{ $defaultBgs[$i % count($defaultBgs)] }}"></div>
            @endif
            <div class="look-card-grad"></div>
            <div class="look-card-info">
                <div class="look-card-cat">{{ $item->category }}</div>
                <div class="look-card-title">{{ $item->title }}</div>
                <div class="look-card-credit">{{ $item->credit }}</div>
            </div>
            <div class="look-card-expand">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Row 2: shorter cards --}}
    <div class="look-row-bot">
        @foreach($shortItems as $i => $item)
        <div class="look-card short" @if($item->image) @click="lbSrc='{{ asset($item->image) }}';lbTitle='{{ e($item->title) }}';lbOpen=true" @endif>
            @if($item->image)
            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="look-card-bg" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
            @else
            <div class="look-card-bg" style="background:{{ $defaultBgs[($i + 3) % count($defaultBgs)] }}"></div>
            @endif
            <div class="look-card-grad"></div>
            <div class="look-card-info">
                <div class="look-card-cat">{{ $item->category }}</div>
                <div class="look-card-title">{{ $item->title }}</div>
                <div class="look-card-credit">{{ $item->credit }}</div>
            </div>
            <div class="look-card-expand">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Stats --}}
    <div class="look-stats">
        @foreach([
            ['val' => __('home.look_s1'), 'lbl' => __('home.look_s1l')],
            ['val' => __('home.look_s2'), 'lbl' => __('home.look_s2l')],
            ['val' => __('home.look_s3'), 'lbl' => __('home.look_s3l')],
            ['val' => __('home.look_s4'), 'lbl' => __('home.look_s4l')],
        ] as $s)
        <div class="look-stat">
            <div class="look-stat-val">{{ $s['val'] }}</div>
            <div class="look-stat-lbl">{{ $s['lbl'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="look-cta-wrap">
        <button class="look-cta">
            {{ __('home.look_cta') }}
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        </button>
    </div>

    {{-- Lightbox --}}
    <div class="ht-lb" x-show="lbOpen" x-transition.opacity.duration.200ms @click="lbOpen=false" @keydown.escape.window="lbOpen=false" style="display:none">
        <button class="ht-lb-close" @click="lbOpen=false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="ht-lb-body" @click.stop>
            <img :src="lbSrc" :alt="lbTitle" class="ht-lb-img" x-show="lbOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="ht-lb-cap" x-text="lbTitle" x-show="lbTitle"></div>
        </div>
    </div>
</section>
