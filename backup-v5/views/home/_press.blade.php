{{-- Press — Báo chí nói gì --}}
<section class="press">
    <div class="press-inner">
        <div class="press-hd">
            <div class="press-label">Truyền thông</div>
            <h2 class="press-title">Báo chí nói gì về <em>Lụa Nha Xá</em></h2>
            <p class="press-sub">Hơn 50 bài viết từ các tờ báo uy tín trong nước và quốc tế</p>
        </div>

        <div class="press-layout">
            {{-- Featured large quote --}}
            <div class="press-feat">
                <div class="press-feat-source">
                    <div class="press-feat-logo" style="background:#E8F5E9;color:#2E7D32">VnE</div>
                    <div class="press-feat-info">
                        <h4>VnExpress</h4>
                        <span>Báo điện tử hàng đầu Việt Nam</span>
                    </div>
                </div>
                <div class="press-feat-quote">
                    "Làng Nha Xá là một trong những cái nôi cuối cùng còn giữ nguyên vẹn nghề dệt lụa tơ tằm truyền thống, nơi mỗi nghệ nhân là một kho báu sống của văn hóa Việt Nam — và mỗi thước lụa họ dệt ra đều mang trong mình câu chuyện 700 năm."
                </div>
                <div class="press-feat-foot">
                    <span class="press-feat-date">Tháng 2, 2026</span>
                    <span class="press-feat-link">Đọc bài gốc <span>→</span></span>
                </div>
            </div>

            {{-- 4 smaller quotes --}}
            @php
            $pressCards = [
                ['name'=>'VTV1','type'=>'Truyền hình quốc gia','logo'=>'VTV','logoBg'=>'#E3F2FD','logoColor'=>'#1565C0','quote'=>'Sản phẩm lụa Nha Xá đang dần khẳng định vị thế trên thị trường quốc tế, được các nhà thiết kế Nhật Bản và Hàn Quốc đánh giá cao về chất lượng sợi tơ vượt trội.'],
                ['name'=>'Thanh Niên','type'=>'Nhật báo','logo'=>'TN','logoBg'=>'#FFF3E0','logoColor'=>'#E65100','quote'=>'Từ một làng nghề trầm lắng, Nha Xá đang hồi sinh mạnh mẽ nhờ thế hệ trẻ kết hợp truyền thống với thương mại điện tử, đưa lụa Việt đến gần hơn với người tiêu dùng.'],
                ['name'=>'Forbes VN','type'=>'Tạp chí kinh doanh','logo'=>'F','logoBg'=>'#ECEFF1','logoColor'=>'#37474F','quote'=>'Mô hình marketplace làng nghề của Nha Xá là case study thú vị về digitalization ngành thủ công truyền thống — vừa bảo tồn vừa thương mại hóa thành công.'],
                ['name'=>'Elle Vietnam','type'=>'Tạp chí thời trang','logo'=>'ELLE','logoBg'=>'#FCE4EC','logoColor'=>'#C62828','quote'=>'Lụa tơ tằm Nha Xá mang vẻ đẹp mà không chất liệu nhân tạo nào bắt chước — sự mềm mại có trọng lượng, độ bóng có chiều sâu, và linh hồn của hàng trăm năm.'],
            ];
            @endphp
            <div class="press-grid">
                @foreach($pressCards as $p)
                <div class="press-card">
                    <div class="press-card-source">
                        <div class="press-card-logo" style="background:{{ $p['logoBg'] }};color:{{ $p['logoColor'] }}">{{ $p['logo'] }}</div>
                        <div>
                            <span class="press-card-name">{{ $p['name'] }}</span>
                            <span class="press-card-type">{{ $p['type'] }}</span>
                        </div>
                    </div>
                    <div class="press-card-quote">{{ $p['quote'] }}</div>
                    <span class="press-card-link">Đọc bài gốc <span>→</span></span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
