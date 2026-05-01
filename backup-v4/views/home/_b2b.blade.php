{{-- B2B CTA Banner --}}
<div class="b2b-cta">
    <div class="b2b-left">
        <h3>Bạn là Nhà Thiết Kế hay Doanh Nghiệp?</h3>
        <p>Đặt hàng sỉ trực tiếp từ làng nghề — giá xưởng, chất lượng đồng đều, giao toàn quốc.</p>
    </div>
    <div class="b2b-btns">
        <button class="b2b-btn white">
            Nhận báo giá sỉ
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
        <button class="b2b-btn ghost">Liên hệ tư vấn</button>
    </div>
</div>

{{-- Press Strip --}}
<section class="press">
    <div class="press-label">Báo chí & Đối tác tin tưởng</div>
    <div class="press-track">
        @for($rep = 0; $rep < 2; $rep++)
            <div style="display:flex;gap:48px;align-items:center">
                @foreach(['VTV', 'VnExpress', 'Thanh Niên', 'Tuổi Trẻ', 'NTK Minh Hạnh', 'NTK Lan Hương', 'Vietnam Airlines', 'Sofitel Legend', 'JW Marriott', 'Silk Path Hotel', 'Forbes Vietnam', 'Elle Vietnam'] as $k => $name)
                    <div class="press-logo">
                        {{ $name }}
                        @if($k < 11)<span class="pl-dot"></span>@endif
                    </div>
                @endforeach
            </div>
        @endfor
    </div>
</section>
