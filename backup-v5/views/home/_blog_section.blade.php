{{-- Blog / Magazine Section --}}
<section class="blog">
    <div class="blog-hd">
        <div>
            <div class="ps-lb">Từ Nha Xá</div>
            <h2 class="ps-ttl">Câu chuyện & Kiến thức</h2>
        </div>
        <button class="blog-all">Xem tất cả bài viết <span class="ar">→</span></button>
    </div>

    {{-- Magazine grid: hero + 2 side cards --}}
    <div class="blog-mag">
        {{-- Hero article --}}
        <div class="bl-hero">
            <div class="bl-hero-bg" style="background:repeating-linear-gradient(30deg,transparent,transparent 20px,rgba(255,255,255,.03) 20px,rgba(255,255,255,.03) 21px),radial-gradient(circle at 30% 70%,rgba(180,160,120,.15) 0%,transparent 50%),linear-gradient(155deg,#B8A898,#8A7868)"></div>
            <div class="bl-hero-overlay"></div>
            <div class="bl-hero-content">
                <div class="bl-hero-cat">Kiến thức lụa</div>
                @if($posts->count() > 0)
                    <h3 class="bl-hero-title">{{ $posts->first()->title }}</h3>
                    <p class="bl-hero-excerpt">{{ Str::limit($posts->first()->excerpt ?? strip_tags($posts->first()->content), 150) }}</p>
                @else
                    <h3 class="bl-hero-title">Cách phân biệt lụa tơ tằm thật và lụa giả — Hướng dẫn chi tiết từ nghệ nhân Nha Xá</h3>
                    <p class="bl-hero-excerpt">Thị trường lụa Việt Nam tràn ngập sản phẩm giả mạo. 5 phương pháp nhận biết lụa chính gốc, từ cảm nhận bằng tay đến thử nghiệm bằng lửa.</p>
                @endif
                <div class="bl-hero-meta">
                    <div class="bl-hero-av">NX</div>
                    <span class="bl-hero-author">Nha Xá Editorial</span>
                    <span class="bl-hero-dot"></span>
                    <span class="bl-hero-date">{{ $posts->count() > 0 ? $posts->first()->published_at?->format('d/m/Y') : '12 Tháng 3, 2026' }} · 8 phút đọc</span>
                    <span class="bl-hero-read">Đọc bài viết <span>→</span></span>
                </div>
            </div>
        </div>

        {{-- Side card 1 --}}
        <div class="bl-side">
            <div class="bl-side-img">
                <div class="bl-bg" style="background:linear-gradient(145deg,#2E2A25,#1E1A15)"></div>
                <div class="bl-cat">Thời trang</div>
            </div>
            <div class="bl-side-body">
                <div class="bl-side-date">{{ $posts->count() > 1 ? $posts->get(1)->published_at?->format('d/m/Y') : '8 Tháng 3, 2026' }}</div>
                <h3 class="bl-side-title">{{ $posts->count() > 1 ? $posts->get(1)->title : 'Top 7 mẫu áo dài lụa tơ tằm đẹp nhất cho mùa cưới 2026' }}</h3>
                <p class="bl-side-excerpt">Xu hướng áo dài cưới năm nay tôn vinh chất liệu tự nhiên. Lụa Nha Xá trở thành lựa chọn hàng đầu.</p>
                <div class="bl-side-foot">
                    <div class="bl-side-author">
                        <div class="bl-side-av" style="background:var(--warm-bg);color:var(--warm)">TH</div>
                        <span class="bl-side-name">Thanh Hương</span>
                    </div>
                    <span class="bl-side-link">Đọc <span>→</span></span>
                </div>
            </div>
        </div>

        {{-- Side card 2 --}}
        <div class="bl-side">
            <div class="bl-side-img">
                <div class="bl-bg" style="background:linear-gradient(145deg,#C4B8A4,#A89880)"></div>
                <div class="bl-cat">Bảo quản</div>
            </div>
            <div class="bl-side-body">
                <div class="bl-side-date">{{ $posts->count() > 2 ? $posts->get(2)->published_at?->format('d/m/Y') : '2 Tháng 3, 2026' }}</div>
                <h3 class="bl-side-title">{{ $posts->count() > 2 ? $posts->get(2)->title : 'Hướng dẫn giặt và bảo quản lụa tơ tằm đúng cách tại nhà' }}</h3>
                <p class="bl-side-excerpt">6 bước đơn giản giúp giữ lụa mềm mại, bền màu sau nhiều lần sử dụng — bí quyết từ nghệ nhân.</p>
                <div class="bl-side-foot">
                    <div class="bl-side-author">
                        <div class="bl-side-av" style="background:#EBF0F5;color:#5A7A8F">VL</div>
                        <span class="bl-side-name">Văn Long</span>
                    </div>
                    <span class="bl-side-link">Đọc <span>→</span></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom row: 3 mini text cards --}}
    @php
    $miniPosts = [
        ['cat'=>'Làng nghề','catBg'=>'var(--accent-bg)','catColor'=>'var(--accent)','accent'=>'var(--accent)','title'=>'Một ngày trải nghiệm dệt lụa tại Nha Xá — Qua lời kể du khách Hàn Quốc','excerpt'=>'Từ kéo tơ tằm đến tự tay dệt trên khung cửi gỗ 100 tuổi — hành trình đầy bất ngờ.','date'=>'25 Th2, 2026','time'=>'6 phút','author'=>'BN','authorName'=>'Bích Ngọc','avBg'=>'var(--accent-bg)','avColor'=>'var(--accent)'],
        ['cat'=>'Thiết kế','catBg'=>'var(--warm-bg)','catColor'=>'var(--warm)','accent'=>'var(--warm)','title'=>"NTK Minh Hạnh: 'Lụa Nha Xá là chất liệu tôi tin tưởng nhất cho áo dài Việt'",'excerpt'=>'Phỏng vấn độc quyền — lý do bà chọn lụa Nha Xá suốt 20 năm sự nghiệp thiết kế.','date'=>'18 Th2, 2026','time'=>'10 phút','author'=>'NX','authorName'=>'Nha Xá Editorial','avBg'=>'var(--warm-bg)','avColor'=>'var(--warm)'],
        ['cat'=>'Văn hóa','catBg'=>'#EBF0F5','catColor'=>'#5A7A8F','accent'=>'#5A7A8F','title'=>'Lụa Nha Xá trên bàn ngoại giao — Câu chuyện những món quà cấp Nhà nước','excerpt'=>'Từ APEC 2017 đến quà tặng nguyên thủ — lụa Nha Xá đại diện cho tinh hoa Việt.','date'=>'10 Th2, 2026','time'=>'7 phút','author'=>'HG','authorName'=>'Hoàng Gia','avBg'=>'#EBF0F5','avColor'=>'#5A7A8F'],
    ];
    @endphp
    <div class="blog-row">
        @foreach($miniPosts as $i => $p)
        <div class="bl-mini" style="animation:card .3s ease {{ $i * 0.06 }}s both">
            <div class="bl-mini-accent" style="background:{{ $p['accent'] }}"></div>
            <div class="bl-mini-head">
                <span class="bl-mini-cat" style="background:{{ $p['catBg'] }};color:{{ $p['catColor'] }}">{{ $p['cat'] }}</span>
                <span class="bl-mini-time">{{ $p['time'] }} đọc</span>
            </div>
            <h3 class="bl-mini-title">{{ $p['title'] }}</h3>
            <p class="bl-mini-excerpt">{{ $p['excerpt'] }}</p>
            <div class="bl-mini-foot">
                <div class="bl-mini-author">
                    <div class="bl-mini-av" style="background:{{ $p['avBg'] }};color:{{ $p['avColor'] }}">{{ $p['author'] }}</div>
                    {{ $p['authorName'] }} · {{ $p['date'] }}
                </div>
                <span class="bl-mini-link">Đọc <span>→</span></span>
            </div>
        </div>
        @endforeach
    </div>
</section>
