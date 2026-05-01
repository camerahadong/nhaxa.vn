{{-- Hero — Bento Grid --}}
@php $hh = \App\Models\SiteSetting::where('key','like','home_hero_%')->pluck('value','key')->toArray(); @endphp
<section class="hero">
    <div class="hero-top">
        <div>
            <div class="hero-tag">{{ $hh['home_hero_tag'] ?? __('home.hero_tag') }}</div>
            <h1 class="hero-h">{{ $hh['home_hero_h1'] ?? __('home.hero_h1') }}<br>{{ $hh['home_hero_h1_em'] ?? __('home.hero_h1_em') }}</h1>
        </div>
        <div class="hero-desc">
            {{ $hh['home_hero_desc'] ?? __('home.hero_desc') }}
            <br><br>
            <a href="{{ route('silk-patterns') }}">{{ $hh['home_hero_link'] ?? __('home.hero_link') }}</a>
        </div>
    </div>

    <div class="bento">
        @foreach($featuredProducts as $f)
            @php $i = $loop->index; @endphp
            @if($i < 5)
            <div class="bento-item">
                <div class="bento-bg" style="background:url('{{ asset($f->image) }}') center/cover no-repeat"></div>
                <div class="bento-overlay"></div>
                <div class="bento-content">
                    @if($f->tag)
                        <div class="bento-tag">{{ $f->tag }}</div>
                    @endif
                    <div class="bento-name">{{ $f->name }}</div>
                    <div class="bento-meta">
                        <span class="bento-store">{{ $f->store_name ?? 'Nha Xá' }}</span>
                    </div>
                </div>
                <div class="bento-arrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
                </div>
            </div>
            @endif
        @endforeach
    </div>
</section>
