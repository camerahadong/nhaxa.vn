{{-- Hero — Bento Grid --}}
<section class="hero">
    <div class="hero-top">
        <div>
            <div class="hero-tag">✦ Bộ sưu tập Hè 2026</div>
            <h2 class="hero-h">Tinh hoa dệt lụa<br>hơn <i>700 năm</i></h2>
        </div>
        <div class="hero-desc">
            Mỗi thước lụa là câu chuyện của đất và người Nha Xá, Hà Nam — từ bàn tay nghệ nhân đến tác phẩm nghệ thuật.
            <br><br>
            <a href="#">Khám phá câu chuyện →</a>
        </div>
    </div>

    @php
    $colors = [
        ['#D4C5B4', '#BFB09C'],
        ['#C9B8B0', '#B5A298'],
        ['#B8C4A8', '#A4B294'],
        ['#C4B4A0', '#B0A08E'],
    ];
    $patterns = [
        'repeating-linear-gradient(50deg,transparent,transparent 18px,rgba(255,255,255,.06) 18px,rgba(255,255,255,.06) 19px)',
        'radial-gradient(circle at 30% 70%,rgba(255,255,255,.08) 0%,transparent 50%)',
        'repeating-linear-gradient(-30deg,transparent,transparent 14px,rgba(255,255,255,.05) 14px,rgba(255,255,255,.05) 15px)',
        'radial-gradient(circle at 70% 30%,rgba(255,255,255,.1) 0%,transparent 60%)',
    ];
    @endphp

    <div class="bento">
        @foreach($featuredProducts as $f)
            @php $i = $loop->index; @endphp
            @if($i < 4)
            <div class="bento-item">
                <div class="bento-bg" style="background:{{ $patterns[$i] }},linear-gradient(145deg,{{ $colors[$i][0] }},{{ $colors[$i][1] }})"></div>
                <div class="bento-overlay"></div>
                <div class="bento-content">
                    @if($f->tag)
                        <div class="bento-tag">{{ $f->tag }}</div>
                    @endif
                    <div class="bento-name">{{ $f->name }}</div>
                    <div class="bento-meta">
                        <span class="bento-price">{{ $f->price }}</span>
                        @if($f->old_price)
                            <span class="bento-old">{{ $f->old_price }}</span>
                        @endif
                        <span class="bento-store">· {{ $f->store_name ?? 'Nha Xá' }}</span>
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
