{{-- Press --}}
@php
$mainPress = \App\Models\PressItem::active()->main()->orderBy('sort_order')->get();
$otherPress = \App\Models\PressItem::active()->other()->orderBy('sort_order')->get();
@endphp

@if($mainPress->count() > 0 || $otherPress->count() > 0)
<section class="press">
    <div class="press-inner">
        <div class="press-hd">
            @php $hp = \App\Models\SiteSetting::where('key','like','home_press_%')->pluck('value','key')->toArray(); @endphp
            <div class="press-label">{{ $hp['home_press_label'] ?? __('home.press_label') }}</div>
            <h2 class="press-title">{{ $hp['home_press_heading'] ?? __('home.press_heading') }} <em>{{ $hp['home_press_heading_em'] ?? __('home.press_heading_em') }}</em></h2>
        </div>

        {{-- Main press --}}
        @if($mainPress->count() > 0)
        <div class="press-main">
            @foreach($mainPress as $p)
            <a href="{{ $p->url }}" target="_blank" rel="noopener" class="press-card">
                @if($p->logo)
                <img src="{{ asset($p->logo) }}" alt="{{ $p->source }}" class="press-card-logo">
                @endif
                <div class="press-card-body">
                    <span class="press-card-source">{{ $p->source }}</span>
                    <h3 class="press-card-title">{{ $p->title }}</h3>
                    @if($p->description)
                    <p class="press-card-desc">{{ $p->description }}</p>
                    @endif
                </div>
                <svg class="press-card-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
            @endforeach
        </div>
        @endif

        {{-- Other press - compact --}}
        @if($otherPress->count() > 0)
        <div class="press-more">
            @foreach($otherPress as $p)
            <a href="{{ $p->url }}" target="_blank" rel="noopener" class="press-mini">
                @if($p->logo)
                <img src="{{ asset($p->logo) }}" alt="{{ $p->source }}" class="press-mini-logo">
                @endif
                <span class="press-mini-source">{{ $p->source }}</span>
                <span class="press-mini-sep">·</span>
                <span class="press-mini-title">{{ $p->title }}</span>
                <svg class="press-mini-arrow" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif
