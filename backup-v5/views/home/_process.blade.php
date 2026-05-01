{{-- Process — Quy trình làm lụa --}}
@php
$steps = [
    ['title'=>'Nuôi tằm & Trồng dâu','sub'=>'25-30 ngày','desc'=>'Tằm được nuôi trong nhà thoáng mát, ăn lá dâu tươi hái mỗi sáng sớm. Sau 25-30 ngày, tằm lớn bằng ngón tay út và bắt đầu nhả tơ kết kén. Chất lượng lá dâu — phải là lá non, hái lúc sáng sớm khi còn đẫm sương — quyết định trực tiếp độ bóng và độ bền của sợi tơ thành phẩm.','fact'=>'1 con tằm nhả được sợi tơ dài 800-1.200 mét liên tục không đứt, nhưng chỉ khoảng 300-500 mét ở đoạn giữa là tơ loại 1 — mềm mại và đều nhất.','stats'=>[['val'=>'25-30','lbl'=>'Ngày nuôi tằm'],['val'=>'800m','lbl'=>'Tơ mỗi con'],['val'=>'100%','lbl'=>'Lá dâu tươi']],'color'=>'#6B7C5E','bg'=>'linear-gradient(135deg,#4A5E3E,#6B7C5E,#8A9C7A)','pat'=>'repeating-linear-gradient(45deg,transparent,transparent 12px,rgba(255,255,255,.04) 12px,rgba(255,255,255,.04) 13px)'],
    ['title'=>'Ươm kén & Kéo tơ','sub'=>'Kỹ thuật cao','desc'=>'Kén tằm được ngâm trong nước nóng 80-90°C để chất sericin (keo tự nhiên) tan ra, giải phóng sợi tơ fibroin bên trong. Nghệ nhân dùng đũa tre khéo léo gỡ đầu sợi từ 5-8 kén cùng lúc, rồi se lại thành 1 sợi tơ duy nhất quấn lên guồng.','fact'=>'Cần khoảng 5.000 kén tằm để kéo đủ tơ dệt 1 mét lụa. Một nghệ nhân giỏi kéo được 400-500g tơ mỗi ngày — tương đương khoảng 0.5 mét lụa thành phẩm.','stats'=>[['val'=>'5.000','lbl'=>'Kén / 1m lụa'],['val'=>'80°C','lbl'=>'Nhiệt độ ươm'],['val'=>'5-8','lbl'=>'Sợi gộp / lần']],'color'=>'#8B7F70','bg'=>'linear-gradient(135deg,#6B5F50,#8B7F70,#A89888)','pat'=>'radial-gradient(circle at 35% 55%,rgba(255,255,255,.06) 0%,transparent 50%)'],
    ['title'=>'Guồng tơ & Mắc sợi','sub'=>'Kiên nhẫn tuyệt đối','desc'=>'Tơ thô được xe lại thành sợi chắc hơn trên guồng quay truyền thống. Sau đó nghệ nhân mắc sợi dọc lên khung dệt — xếp 3.000 đến 4.000 sợi song song, cách đều nhau chỉ vài phần milimet.','fact'=>'Mắc sợi cho 1 tấm lụa khổ rộng 90cm cần 1-2 ngày làm việc liên tục không được nghỉ giữa chừng, vì nếu dừng sợi sẽ bị chùng không đều.','stats'=>[['val'=>'4.000','lbl'=>'Sợi song song'],['val'=>'1-2','lbl'=>'Ngày mắc'],['val'=>'90cm','lbl'=>'Khổ vải chuẩn']],'color'=>'#7A6858','bg'=>'linear-gradient(135deg,#5A4838,#7A6858,#9A8878)','pat'=>'repeating-linear-gradient(-30deg,transparent,transparent 14px,rgba(255,255,255,.04) 14px,rgba(255,255,255,.04) 15px)'],
    ['title'=>'Dệt lụa trên khung cửi','sub'=>'Trái tim làng nghề','desc'=>'Nghệ nhân ngồi bên khung cửi gỗ truyền thống — có chiếc đã hơn 100 tuổi. Chân đạp bàn đạp nâng hạ go, tay đưa thoi chứa sợi ngang qua lại. Nhịp dệt đều đặn như nhạc — âm thanh đặc trưng nhất của làng Nha Xá.','fact'=>'Mỗi ngày một nghệ nhân chỉ dệt được 2-3 mét lụa trơn. Với lụa hoa văn phức tạp (gấm, the), con số giảm xuống chỉ 0.5-1 mét. Đây là lý do lụa dệt tay đắt hơn lụa máy 5-10 lần.','stats'=>[['val'=>'2-3m','lbl'=>'Lụa trơn / ngày'],['val'=>'0.5m','lbl'=>'Lụa hoa / ngày'],['val'=>'100+','lbl'=>'Tuổi khung cửi']],'color'=>'#5E6B7C','bg'=>'linear-gradient(135deg,#3E4B5C,#5E6B7C,#7A8A9C)','pat'=>'repeating-linear-gradient(0deg,transparent,transparent 8px,rgba(255,255,255,.03) 8px,rgba(255,255,255,.03) 9px),repeating-linear-gradient(90deg,transparent,transparent 8px,rgba(255,255,255,.03) 8px,rgba(255,255,255,.03) 9px)'],
    ['title'=>'Nhuộm màu tự nhiên','sub'=>'Từ đất & cây','desc'=>'Lụa trắng thành phẩm được nhuộm hoàn toàn bằng nguyên liệu từ thiên nhiên: củ nâu cho màu nâu đất, lá chàm cho xanh indigo, vỏ cây sầu đông cho vàng, quả mặc nưa cho đen bóng.','fact'=>'Nhuộm màu đen từ mặc nưa là kỹ thuật khó nhất — phải nhuộm rồi phơi lặp lại 15-20 lần trong vòng 1 tháng. Lụa đen có độ bóng tự nhiên mà không loại thuốc nhuộm hóa học nào tái tạo được.','stats'=>[['val'=>'15-20','lbl'=>'Lần / màu đen'],['val'=>'100%','lbl'=>'Nguyên liệu tự nhiên'],['val'=>'4+','lbl'=>'Loại nguyên liệu']],'color'=>'#6B5E7C','bg'=>'linear-gradient(135deg,#4B3E5C,#6B5E7C,#8A7A9C)','pat'=>'radial-gradient(circle at 55% 40%,rgba(255,255,255,.05) 0%,transparent 50%)'],
    ['title'=>'Kiểm tra & Thành phẩm','sub'=>'Hoàn thiện','desc'=>'Lụa thành phẩm trải qua kiểm tra nghiêm ngặt: soi dưới ánh sáng mạnh để tìm lỗi dệt, vuốt tay dọc theo thớ vải kiểm tra độ mượt, kéo nhẹ kiểm tra độ bền và đàn hồi. Sau đó gắn mã QR truy xuất nguồn gốc.','fact'=>'Cách đơn giản nhất để phân biệt lụa tơ tằm thật: đốt một sợi nhỏ — lụa thật cháy có mùi tóc khét (vì là protein), tàn tro rời và tan khi bóp nhẹ. Lụa giả cháy co lại thành hạt cứng, có mùi nhựa.','stats'=>[['val'=>'45-60','lbl'=>'Ngày tổng cộng'],['val'=>'QR','lbl'=>'Truy xuất nguồn gốc'],['val'=>'100%','lbl'=>'Kiểm tra bằng tay']],'color'=>'#6B7C5E','bg'=>'linear-gradient(135deg,#4A5E3E,#6B7C5E,#7A8C6E)','pat'=>'repeating-linear-gradient(60deg,transparent,transparent 16px,rgba(255,255,255,.04) 16px,rgba(255,255,255,.04) 17px)'],
];
$thumbLabels = ['Nuôi tằm','Ươm kén','Guồng tơ','Dệt lụa','Nhuộm màu','Thành phẩm'];
@endphp

<section class="process">
    <div class="process-hd">
        <div class="ps-lb">Quy trình sản xuất</div>
        <h2 class="ps-ttl">Từ con tằm đến thước lụa</h2>
    </div>
    <p class="process-sub">6 công đoạn thủ công trải qua 45-60 ngày — hành trình mà không máy móc nào thay thế được. Click từng bước để khám phá.</p>

    <div class="proc-show">
        {{-- Main showcase --}}
        @foreach($steps as $si => $s)
        <div class="proc-main" x-show="procStep === {{ $si }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @if($si > 0) style="display:none" @endif>
            <div class="proc-img">
                <div class="proc-img-bg" style="background:{{ $s['bg'] }}"></div>
                <div class="proc-img-pat" style="background:{{ $s['pat'] }}"></div>
                <div class="proc-img-overlay"></div>
                <div class="proc-img-num">{{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="proc-img-icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.4" stroke-linecap="round"><path d="M5 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M19 3c-2 5-2 11 0 18"/></svg>
                </div>
                <div class="proc-img-info">
                    <div class="proc-img-step">Bước {{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }} / 06</div>
                    <div class="proc-img-title">{{ $s['title'] }}</div>
                </div>
            </div>
            <div class="proc-content">
                <div class="proc-content-badge" style="background:{{ $s['color'] }}15;color:{{ $s['color'] }}">
                    Bước {{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }} · {{ $s['sub'] }}
                </div>
                <div class="proc-content-title">{{ $s['title'] }}</div>
                <div class="proc-content-desc">{{ $s['desc'] }}</div>
                <div class="proc-stats">
                    @foreach($s['stats'] as $st)
                    <div class="proc-stat">
                        <span class="proc-stat-val" style="color:{{ $s['color'] }}">{{ $st['val'] }}</span>
                        <span class="proc-stat-lbl">{{ $st['lbl'] }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="proc-fact">
                    <div class="proc-fact-icon" style="background:{{ $s['color'] }}12">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    </div>
                    <div class="proc-fact-text"><b>Bạn biết không?</b> {{ $s['fact'] }}</div>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Bottom thumbnails --}}
        <div class="proc-thumbs">
            @foreach($steps as $si => $s)
            <button :class="procStep === {{ $si }} ? 'proc-thumb on' : 'proc-thumb'" @click="procStep = {{ $si }}">
                <div class="proc-thumb-circle" :style="procStep === {{ $si }} ? 'background:{{ $s['color'] }};border-color:transparent' : ''">
                    <span x-show="procStep !== {{ $si }}" style="font-size:12px;font-weight:700;color:var(--ink4)">{{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span x-show="procStep === {{ $si }}" x-cloak>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><path d="M5 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M19 3c-2 5-2 11 0 18"/></svg>
                    </span>
                </div>
                <span class="proc-thumb-title" :style="procStep === {{ $si }} ? 'color:{{ $s['color'] }}' : ''">{{ $thumbLabels[$si] }}</span>
                <span class="proc-thumb-sub" :style="procStep === {{ $si }} ? 'color:{{ $s['color'] }}' : 'color:var(--ink4)'">{{ $s['sub'] }}</span>
                <div x-show="procStep === {{ $si }}" style="position:absolute;top:0;left:0;right:0;height:3px;border-radius:0 0 2px 2px;background:{{ $s['color'] }}"></div>
            </button>
            @endforeach
        </div>
    </div>
</section>
