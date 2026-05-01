{{-- Testimonials --}}
@php $ht = \App\Models\SiteSetting::where('key','like','home_testi_%')->pluck('value','key')->toArray(); @endphp
<section class="testi">
    <div style="text-align:center;margin-bottom:32px">
        <div class="ps-lb">{{ $ht['home_testi_label'] ?? __('home.testi_label') }}</div>
        <h2 class="ps-ttl">{{ $ht['home_testi_heading'] ?? __('home.testi_heading') }}</h2>
    </div>
    <div class="testi-grid">
        @foreach($testimonials as $i => $t)
        <div class="testi-card" style="animation:polFade .4s ease {{ $i * 0.06 }}s both">
            <div class="testi-stars">{!! str_repeat('★', $t->stars) !!}{{ $t->stars < 5 ? '☆' : '' }}</div>
            <div class="testi-text">{{ $t->text }}</div>
            <div class="testi-author">
                <div class="testi-av" style="background:{{ $t->avatar_bg ?: '#e2e8f0' }};color:{{ $t->avatar_color ?: '#64748b' }}">{{ $t->avatar_initials ?: strtoupper(mb_substr($t->name, 0, 1)) }}</div>
                <div class="testi-info">
                    <h5>{{ $t->name }}</h5>
                    <span>{{ $t->role }}</span>
                </div>
            </div>
            @if($t->product)
            <div class="testi-product">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/></svg>
                {{ __('home.testi_bought') }} <b>{{ $t->product }}</b>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</section>
