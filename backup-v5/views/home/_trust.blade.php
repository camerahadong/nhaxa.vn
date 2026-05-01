{{-- Trust Strip --}}
<section class="trust">
    <div class="trust-in">
        @foreach([
            ['title' => '700+ Năm Truyền Thống', 'desc' => 'Di sản dệt lụa lâu đời nhất Việt Nam, từ thời nhà Trần', 'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.7)" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>'],
            ['title' => '100% Tơ Tằm Tự Nhiên', 'desc' => 'Nguyên liệu sạch, không pha trộn, an toàn cho làn da', 'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.7)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4-3 8-7 8-12A8 8 0 004 10c0 5 4 9 8 12z"/><circle cx="12" cy="10" r="3"/></svg>'],
            ['title' => 'Mua Trực Tiếp Nghệ Nhân', 'desc' => 'Không qua trung gian — giá tốt nhất, đảm bảo chất lượng', 'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.7)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>'],
            ['title' => 'Truy Xuất Nguồn Gốc', 'desc' => 'Quét QR biết ngay ai dệt, ngày sản xuất, chất liệu', 'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.7)" stroke-width="1.6" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="4" height="4" rx="1"/><line x1="21" y1="14" x2="21" y2="21"/><line x1="14" y1="21" x2="21" y2="21"/></svg>'],
        ] as $item)
            <div class="trust-item">
                <div class="trust-icon">{!! $item['icon'] !!}</div>
                <div class="trust-text">
                    <h4>{{ $item['title'] }}</h4>
                    <p>{{ $item['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
