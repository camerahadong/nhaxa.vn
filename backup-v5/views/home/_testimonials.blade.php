{{-- Testimonials — Đánh giá khách hàng --}}
@php
$testimonials = [
    ['name'=>'Nguyễn Minh Anh','role'=>'Nhà thiết kế thời trang, Hà Nội','stars'=>5,'text'=>'Tôi đã dùng lụa Nha Xá cho 3 bộ sưu tập liên tiếp. Chất lụa mềm, óng, bắt sáng tuyệt vời — không đâu sánh được. Đặc biệt dịch vụ đặt sỉ rất chuyên nghiệp.','product'=>'Lụa tơ tằm trắng ngà','av'=>'MA','avBg'=>'#EFF3EB','avColor'=>'#6B7C5E'],
    ['name'=>'Trần Thị Hải Yến','role'=>'Cô dâu, TP.HCM','stars'=>5,'text'=>'Áo dài cưới may từ lụa Nha Xá mặc lên người khác hẳn lụa thường. Mẹ chồng khen mãi không thôi. Sẽ quay lại mua khăn lụa cho cả nhà!','product'=>'Vải lụa áo dài cưới đỏ','av'=>'HY','avBg'=>'#F5EFEB','avColor'=>'#B07A5A'],
    ['name'=>'Lê Hoàng Dũng','role'=>'Giám đốc, Công ty XYZ','stars'=>5,'text'=>'Đặt 200 set quà tặng lụa cho đối tác cuối năm. Đóng hộp đẹp, giao đúng hẹn, chất lượng đồng đều. Đối tác ai cũng ấn tượng. Năm sau chắc chắn đặt tiếp.','product'=>'Set quà tặng lụa 3 món','av'=>'HD','avBg'=>'#EBF0F5','avColor'=>'#5A7A8F'],
    ['name'=>'Park Min Ji','role'=>'Du khách, Seoul, Hàn Quốc','stars'=>5,'text'=>'The silk village experience was incredible! I watched real artisans weave silk by hand, and bought the most beautiful scarf. A must-visit when in Vietnam.','product'=>'Khăn lụa tơ tằm thêu hoa sen','av'=>'MJ','avBg'=>'#FDF0F2','avColor'=>'#8B6B6B'],
    ['name'=>'Phạm Quốc Bảo','role'=>'Kiến trúc sư nội thất, Đà Nẵng','stars'=>4,'text'=>'Rèm lụa Nha Xá lắp cho dự án resort Hội An — ánh sáng xuyên qua lụa rất mềm mại, khách quốc tế ai cũng hỏi mua ở đâu.','product'=>'Rèm lụa tơ tằm phòng khách','av'=>'QB','avBg'=>'#EFF3EB','avColor'=>'#5E7C6B'],
];
@endphp

<section class="testi">
    <div style="text-align:center;margin-bottom:32px">
        <div class="ps-lb">Đánh giá</div>
        <h2 class="ps-ttl">Khách hàng nói gì về Lụa Nha Xá</h2>
    </div>
    <div class="testi-scroll">
        @foreach($testimonials as $i => $t)
        <div class="testi-card" style="animation:card .3s ease {{ $i * 0.06 }}s both">
            <div class="testi-stars">{!! str_repeat('★', $t['stars']) !!}{{ $t['stars'] < 5 ? '☆' : '' }}</div>
            <div class="testi-text">{{ $t['text'] }}</div>
            <div class="testi-author">
                <div class="testi-av" style="background:{{ $t['avBg'] }};color:{{ $t['avColor'] }}">{{ $t['av'] }}</div>
                <div class="testi-info">
                    <h5>{{ $t['name'] }}</h5>
                    <span>{{ $t['role'] }}</span>
                </div>
            </div>
            <div class="testi-product">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/></svg>
                Đã mua: <b>{{ $t['product'] }}</b>
            </div>
        </div>
        @endforeach
    </div>
</section>
