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

    <div class="bento">
        @php
            $bentoColors = [
                ['#D4C5B4','#BFB09C'], ['#C9B8B0','#B5A298'],
                ['#B8C4A8','#A4B294'], ['#C4B4A0','#B0A08E'],
                ['#C8B8A4','#B4A490'],
            ];
            $bentoPatterns = [
                'repeating-linear-gradient(50deg,transparent,transparent 18px,rgba(255,255,255,.06) 18px,rgba(255,255,255,.06) 19px)',
                'radial-gradient(circle at 30% 70%,rgba(255,255,255,.08) 0%,transparent 50%)',
                'repeating-linear-gradient(-30deg,transparent,transparent 14px,rgba(255,255,255,.05) 14px,rgba(255,255,255,.05) 15px)',
                'radial-gradient(circle at 70% 30%,rgba(255,255,255,.1) 0%,transparent 60%)',
                'repeating-linear-gradient(35deg,transparent,transparent 12px,rgba(255,255,255,.07) 12px,rgba(255,255,255,.07) 13px)',
            ];
        @endphp
        @foreach($featuredProducts as $i => $fp)
            <div class="bento-item">
                <div class="bento-bg" style="background:{{ $bentoPatterns[$i] ?? $bentoPatterns[0] }},linear-gradient(145deg,{{ $bentoColors[$i][0] ?? '#D4C5B4' }},{{ $bentoColors[$i][1] ?? '#BFB09C' }})"></div>
                <div class="bento-overlay"></div>
                <div class="bento-content">
                    <div class="bento-tag">{{ $fp->tag ?? 'Nổi bật' }}</div>
                    <div class="bento-name">{{ $fp->name }}</div>
                    <div class="bento-meta">
                        <span class="bento-price">{{ $fp->price }}</span>
                        @if($fp->old_price)
                            <span class="bento-old">{{ $fp->old_price }}</span>
                        @endif
                        @if($fp->store_name)
                            <span class="bento-store">· {{ $fp->store_name }}</span>
                        @endif
                    </div>
                </div>
                <div class="bento-arrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
                </div>
            </div>
        @endforeach
    </div>
</section>
