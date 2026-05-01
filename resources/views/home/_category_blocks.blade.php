{{-- Category Blocks --}}
<div class="catblocks">
    @foreach($categoryBlocks as $cat)
        <div class="cb">
            <div class="cb-banner">
                <div class="cb-banner-bg" style="background:{{ $cat['bg'] }}"></div>
                <div class="cb-banner-overlay"></div>
                <div class="cb-banner-content">
                    <h3 style="white-space:pre-line">{{ $cat['title'] }}</h3>
                    <p>{{ $cat['desc'] }}</p>
                    <button class="cb-banner-cta">
                        {{ __('home.cat_more') }}
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>
                </div>
            </div>
            <div class="cb-grid">
                @foreach($cat['items'] as $item)
                    <div class="cb-item">
                        <div class="cb-item-img">
                            <div class="cb-item-img-bg" style="background:linear-gradient(155deg,{{ $item['color'] }},{{ $item['color'] }}cc)"></div>
                            <div class="cb-item-silk">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round">
                                    <path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/>
                                </svg>
                            </div>
                        </div>
                        <div class="cb-item-name">{{ $item['name'] }}</div>
                        <div class="cb-item-price">{{ $item['price'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
