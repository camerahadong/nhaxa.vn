{{-- Stores Section --}}
<section class="stores">
    <div class="stores-hd">
        <div>
            <div class="ps-lb">{{ __('home.stores_label') }}</div>
            <h2 class="ps-ttl">{{ __('home.stores_heading') }}</h2>
        </div>
        <div class="stores-hd-right">
            <span class="stores-count">{{ __('home.stores_count') }}</span>
            <button class="stores-all">{{ __('home.stores_all') }} <span class="ar">→</span></button>
        </div>
    </div>

    <div class="stores-track">
        @foreach($stores as $i => $s)
            <div class="st-card" style="animation:card .3s ease {{ $i * 0.06 }}s both">
                <div class="st-banner">
                    <div class="st-banner-bg" style="background:linear-gradient(135deg,{{ $s->color }},{{ $s->color }}dd)"></div>
                    <div class="st-banner-pattern"></div>
                    <div class="st-banner-overlay"></div>
                    <div class="st-gen">
                        <span class="st-gen-icon">✦</span>
                        {{ $s->generation }}
                    </div>
                </div>

                <div class="st-body">
                    <div class="st-avatar" style="background:{{ $s->color }}18;border:3px solid var(--white)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="{{ $s->color }}" stroke-width="1.5" stroke-linecap="round">
                            <path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/>
                        </svg>
                    </div>

                    <div class="st-name">{{ $s->name }}</div>
                    <div class="st-since">{{ __('home.stores_since') }} {{ $s->since_year }}</div>

                    <div class="st-badges">
                        @foreach($s->badges ?? [] as $badge)
                            <span class="st-badge">{{ $badge }}</span>
                        @endforeach
                    </div>

                    <div class="st-spec"><b>{{ __('home.stores_specialty') }}</b> {{ $s->specialty }}</div>

                    <div class="st-stats">
                        <div class="st-stat">
                            <span class="st-stat-val">{{ $s->products_count }}</span>
                            <span class="st-stat-lbl">{{ __('home.stores_products') }}</span>
                        </div>
                        <div class="st-stat">
                            <span class="st-stat-val">{{ $s->reviews_count }}</span>
                            <span class="st-stat-lbl">{{ __('home.stores_reviews') }}</span>
                        </div>
                        <div class="st-stat">
                            <span class="st-stat-val">{{ $s->years_experience }}+</span>
                            <span class="st-stat-lbl">{{ __('home.stores_experience') }}</span>
                        </div>
                    </div>

                    <div class="st-foot">
                        <div class="st-rating">
                            <span class="st-rating-stars">{!! str_repeat('★', floor($s->rating)) !!}</span>
                            <span>{{ $s->rating }}</span>
                            <span class="st-rating-count">({{ $s->reviews_count }})</span>
                        </div>
                        <button class="st-cta">
                            {{ __('home.stores_view') }}
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
