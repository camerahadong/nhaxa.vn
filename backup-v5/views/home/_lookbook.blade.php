{{-- Lookbook / Gallery --}}
<section class="lookbook">
    <div style="text-align:center;margin-bottom:8px">
        <div class="ps-lb">Lookbook</div>
        <h2 class="ps-ttl">Lụa Nha Xá trong đời sống</h2>
    </div>
    <p class="look-sub">Từ sàn runway đến bàn tiệc ngoại giao, từ resort 5 sao đến ngày trọng đại — lụa tơ tằm hiện diện trong mọi khoảnh khắc đẹp.</p>

    {{-- Row 1: 3 tall cards --}}
    @php
    $tallCards = [
        ['cat'=>'Thời trang cưới','title'=>'Áo dài cưới lụa trắng ngà','credit'=>'NTK Minh Hạnh · BST Cưới 2026','bg'=>'linear-gradient(155deg,#D4C5B4,#B8A898,#A09080)','pat'=>'repeating-linear-gradient(25deg,transparent,transparent 24px,rgba(255,255,255,.03) 24px,rgba(255,255,255,.03) 25px)'],
        ['cat'=>'Runway','title'=>'Vietnam International Fashion Week','credit'=>'NTK Lan Hương × Lụa Nha Xá · Xuân Hè 2026','bg'=>'linear-gradient(155deg,#38322C,#2A2420,#1E1A16)','pat'=>'radial-gradient(circle at 40% 55%,rgba(200,160,80,.08) 0%,transparent 50%)'],
        ['cat'=>'Nội thất cao cấp','title'=>'Rèm lụa phòng Presidential Suite','credit'=>'Sofitel Legend Metropole · Hà Nội','bg'=>'linear-gradient(155deg,#8B7F70,#6B6055,#5A5048)','pat'=>'repeating-linear-gradient(0deg,transparent,transparent 12px,rgba(255,255,255,.025) 12px,rgba(255,255,255,.025) 13px)'],
    ];
    $shortCards = [
        ['cat'=>'Quà tặng','title'=>'Hộp quà lụa ngoại giao','credit'=>'Bộ Ngoại giao Việt Nam','bg'=>'linear-gradient(155deg,#6B7C5E,#4F6345)','pat'=>'repeating-linear-gradient(60deg,transparent,transparent 16px,rgba(255,255,255,.04) 16px,rgba(255,255,255,.04) 17px)'],
        ['cat'=>'Phụ kiện','title'=>'Khăn lụa thanh lịch','credit'=>'Nha Xá Studio · 2026','bg'=>'linear-gradient(155deg,#C9B8B0,#A89888)','pat'=>''],
        ['cat'=>'Tơ sen','title'=>'Lụa tơ sen — hiếm nhất VN','credit'=>'Cơ sở Thanh Hương · Limited Edition','bg'=>'linear-gradient(155deg,#B8A8C0,#9A8AA8)','pat'=>'radial-gradient(circle at 50% 50%,rgba(255,255,255,.05) 0%,transparent 50%)'],
        ['cat'=>'Nghệ nhân','title'=>'Bàn tay 45 năm bên khung cửi','credit'=>'Nghệ nhân Nguyễn Thị Hương','bg'=>'linear-gradient(155deg,#A09080,#807060)','pat'=>'repeating-linear-gradient(-30deg,transparent,transparent 14px,rgba(255,255,255,.03) 14px,rgba(255,255,255,.03) 15px)'],
    ];
    @endphp

    <div class="look-row-top">
        @foreach($tallCards as $item)
        <div class="look-card tall">
            <div class="look-card-bg" style="background:{{ $item['pat'] ? $item['pat'].',' : '' }}{{ $item['bg'] }}"></div>
            <div class="look-card-grad"></div>
            <div class="look-card-info">
                <div class="look-card-cat">{{ $item['cat'] }}</div>
                <div class="look-card-title">{{ $item['title'] }}</div>
                <div class="look-card-credit">{{ $item['credit'] }}</div>
            </div>
            <div class="look-card-expand">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Row 2: 4 shorter cards --}}
    <div class="look-row-bot">
        @foreach($shortCards as $item)
        <div class="look-card short">
            <div class="look-card-bg" style="background:{{ $item['pat'] ? $item['pat'].',' : '' }}{{ $item['bg'] }}"></div>
            <div class="look-card-grad"></div>
            <div class="look-card-info">
                <div class="look-card-cat">{{ $item['cat'] }}</div>
                <div class="look-card-title">{{ $item['title'] }}</div>
                <div class="look-card-credit">{{ $item['credit'] }}</div>
            </div>
            <div class="look-card-expand">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Stats --}}
    <div class="look-stats">
        @foreach([['val'=>'200+','lbl'=>'Bộ ảnh lookbook'],['val'=>'50+','lbl'=>'NTK đã sử dụng'],['val'=>'10+','lbl'=>'Quốc gia xuất khẩu'],['val'=>'15+','lbl'=>'Resort & khách sạn']] as $s)
        <div class="look-stat">
            <div class="look-stat-val">{{ $s['val'] }}</div>
            <div class="look-stat-lbl">{{ $s['lbl'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="look-cta-wrap">
        <button class="look-cta">
            Xem toàn bộ gallery
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        </button>
    </div>
</section>
