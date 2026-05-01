{{-- Flash Sale --}}
<section class="flash" x-data="flashSaleTimer()" x-init="startTimer()">
    <div class="flash-hd">
        <div class="flash-hd-left">
            <div class="flash-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                Flash Sale
            </div>
            <div class="flash-timer">
                <div style="display:flex;align-items:center;gap:6px">
                    <div class="flash-unit">
                        <span class="flash-unit-num" x-text="days">02</span>
                        <span class="flash-unit-lbl">{{ __('home.flash_days') }}</span>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:6px">
                    <span class="flash-colon">:</span>
                    <div class="flash-unit">
                        <span class="flash-unit-num" x-text="hours">14</span>
                        <span class="flash-unit-lbl">{{ __('home.flash_hours') }}</span>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:6px">
                    <span class="flash-colon">:</span>
                    <div class="flash-unit">
                        <span class="flash-unit-num" x-text="minutes">36</span>
                        <span class="flash-unit-lbl">{{ __('home.flash_minutes') }}</span>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:6px">
                    <span class="flash-colon">:</span>
                    <div class="flash-unit">
                        <span class="flash-unit-num" x-text="seconds">52</span>
                        <span class="flash-unit-lbl">{{ __('home.flash_seconds') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <button class="blog-all">{{ __('home.flash_all') }} <span class="ar">→</span></button>
    </div>

    <div class="flash-scroll">
        @php
            $flashColors = ['#F2EAE5','#EEF2EA','#EBF0F5','#F5EFEB','#F2EDE6','#FDF0F2'];
        @endphp
        @foreach($flashSaleProducts as $i => $p)
            <div class="flash-card" style="animation:card .3s ease {{ $i * 0.04 }}s both">
                <div class="flash-img">
                    <div class="flash-img-bg" style="background:linear-gradient(155deg,{{ $flashColors[$i] ?? '#F2EAE5' }},{{ $flashColors[$i] ?? '#F2EAE5' }}dd)"></div>
                    <div class="flash-silk">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round">
                            <path d="M5 3c2 5 2 11 0 18"/><path d="M10 2c2 6 2 12 0 19"/>
                            <path d="M15 3c1 5 1 11 0 18"/><path d="M20 4c1 4 0 9-1 16"/>
                        </svg>
                    </div>
                    <div class="flash-discount">{{ $p->discount_percent }}</div>
                </div>
                <div class="flash-body">
                    <div class="flash-name">{{ $p->name }}</div>
                    <div class="flash-prices">
                        <span class="flash-price">{{ $p->price }}</span>
                        <span class="flash-old">{{ $p->old_price }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
