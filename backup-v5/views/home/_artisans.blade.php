{{-- Artisans — Nghệ nhân tiêu biểu --}}
@php
$artisans = [
    ['name'=>'Nghệ nhân Nguyễn Thị Hương','role'=>'Nghệ nhân ưu tú','exp'=>'45 năm kinh nghiệm · Đời thứ 4','initials'=>'NH','color'=>'#6B7C5E','quote'=>'Mỗi sợi tơ đều có linh hồn. Khi ngồi bên khung cửi, tôi không chỉ dệt vải — tôi đang kể câu chuyện của ông bà, của làng mình.','tags'=>['Lụa tơ tằm','Lụa tơ sen','Nhuộm tự nhiên']],
    ['name'=>'Nghệ nhân Trần Văn Long','role'=>'Nghệ nhân dệt gấm','exp'=>'38 năm kinh nghiệm · Đời thứ 3','initials'=>'TL','color'=>'#7A6B5E','quote'=>'Dệt gấm khó nhất là giữ cho hoa văn sống. Phải mất 3-4 ngày cho một mét gấm hoa — không máy nào thay được bàn tay.','tags'=>['Gấm','The','Hoa văn cổ']],
    ['name'=>'Nghệ nhân Phạm Thị Ngọc','role'=>'Chuyên gia nhuộm tự nhiên','exp'=>'30 năm kinh nghiệm · Đời thứ 3','initials'=>'PN','color'=>'#5E6B7C','quote'=>'Màu của thiên nhiên không bao giờ giống nhau. Đó là cái đẹp — mỗi tấm lụa là duy nhất, như chính người mặc nó.','tags'=>['Nhuộm củ nâu','Nhuộm chàm','Nhuộm mặc nưa']],
];
@endphp

<section class="artisans">
    <div style="text-align:center;margin-bottom:36px">
        <div class="ps-lb">Con người</div>
        <h2 class="ps-ttl">Nghệ nhân Nha Xá</h2>
    </div>
    <div class="art-grid">
        @foreach($artisans as $i => $a)
        <div class="art-card" style="animation:card .3s ease {{ $i * 0.08 }}s both">
            <div class="art-top">
                <div class="art-avatar" style="background:{{ $a['color'] }}12;color:{{ $a['color'] }}">{{ $a['initials'] }}</div>
                <div class="art-info">
                    <h4>{{ $a['name'] }}</h4>
                    <div class="art-role">{{ $a['role'] }}</div>
                    <div class="art-exp">{{ $a['exp'] }}</div>
                </div>
            </div>
            <div class="art-quote">
                <p>{{ $a['quote'] }}</p>
            </div>
            <div class="art-footer">
                @foreach($a['tags'] as $tag)
                    <span class="art-tag">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>
