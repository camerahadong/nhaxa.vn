{{-- Products Grid --}}
<section class="ps" x-data="{ tab: '{{ __('home.tab_bestseller') }}' }">
    <div class="ps-hd">
        <h2 class="ps-ttl">{{ __('home.products_heading') }}</h2>
        <div class="tbs">
            @foreach([__('home.tab_bestseller'), __('home.tab_newest'), __('home.tab_sale')] as $t)
                <button class="tb" :class="{ 'on': tab === '{{ $t }}' }" @click="tab = '{{ $t }}'">{{ $t }}</button>
            @endforeach
        </div>
    </div>

    <div class="pg">
        @php
            $hues = [
                ['#F4EDE6','#EBE2D6'], ['#F2EAE5','#E8DDD5'], ['#EDF2EA','#E0E8DC'],
                ['#EBF0F2','#DEE6EA'], ['#F2EDE6','#E8DFD2'], ['#F5EEE4','#EBE2D2'],
                ['#F4EAEC','#EAE0E3'], ['#EFEBE5','#E4DDD2'],
            ];
        @endphp
        @foreach($products as $i => $p)
            <div class="pc" style="animation:card .28s ease {{ $i * 0.04 }}s both">
                <div class="pi">
                    <div class="pi-bg" style="background:linear-gradient(155deg,{{ $hues[$i][0] ?? '#F4EDE6' }},{{ $hues[$i][1] ?? '#EBE2D6' }})"></div>
                    <div class="pi-silk">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round">
                            <path d="M5 3c2 5 2 11 0 18"/><path d="M10 2c2 6 2 12 0 19"/>
                            <path d="M15 3c1 5 1 11 0 18"/><path d="M20 4c1 4 0 9-1 16"/>
                        </svg>
                    </div>
                    @if($p->tag)
                        <div class="pi-tag" style="background:{{ $p->tag_color ?? '#6B7C5E' }}">{{ $p->tag }}</div>
                    @endif
                    @if($p->badge)
                        <div class="pi-bd">{{ $p->badge }}</div>
                    @endif
                    <button class="pi-ht">♡</button>
                </div>
                <div class="pf">
                    <div class="pf-st"><span class="pf-d"></span>{{ $p->store_name ?? 'Nha Xá' }}</div>
                    <div class="pf-nm">{{ $p->name }}</div>
                    <div class="pf-pr">
                        <span class="pf-p">{{ $p->price }}</span>
                        @if($p->old_price)
                            <span class="pf-po">{{ $p->old_price }}</span>
                        @endif
                    </div>
                    <div class="pf-ft">
                        <div class="pf-rt">
                            <span class="pf-s">{!! str_repeat('★', floor($p->rating)) !!}</span>
                            <span>{{ $p->rating }}</span>
                            <span class="pf-rv">({{ $p->reviews_count }})</span>
                        </div>
                        <button class="pf-ct">{{ __('home.product_contact') }}</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="va">
        <button class="va-b">{{ __('home.products_all') }} <span class="ar">→</span></button>
    </div>
</section>
