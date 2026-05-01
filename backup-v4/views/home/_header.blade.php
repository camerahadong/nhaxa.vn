{{-- Utility Bar --}}
<div class="ubar">
    <div class="ubar-l">
        <a href="#">Theo dõi đơn hàng</a>
    </div>
    <div class="ubar-c">
        Miễn phí vận chuyển đơn từ <b>500.000₫</b> · Lụa chính gốc Nha Xá
    </div>
    <div class="ubar-r">
        <a href="#">VI / EN</a>
        @auth
            <a href="{{ route('admin.dashboard') }}">Quản trị</a>
        @else
            <a href="{{ route('login') }}">Đăng nhập</a>
        @endauth
    </div>
</div>

{{-- Header --}}
<header class="hdr" x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 60" :class="{ 's': scrolled }">
    {{-- Row 1: Logo --}}
    <div class="hdr-logo-row">
        <button class="hdr-ham" @click="mobileMenu = true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="17" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>

        <a class="hdr-logo" href="{{ url('/') }}">
            <div class="logo-thread left">
                <div class="thread-line" style="width:100%"></div>
                <div class="thread-line" style="width:70%;margin-left:auto"></div>
                <div class="thread-line" style="width:85%;margin-left:auto"></div>
            </div>
            <h1>NHA XÁ</h1>
            <div class="logo-sub">
                <span>Lụa Tơ Tằm</span>
                <span class="logo-sub-dot"></span>
                <span>Est. 1300s</span>
            </div>
            <div class="logo-thread right">
                <div class="thread-line" style="width:100%"></div>
                <div class="thread-line" style="width:70%"></div>
                <div class="thread-line" style="width:85%"></div>
            </div>
        </a>

        <button class="hdr-mob-search" @click="searchOpen = true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
    </div>

    {{-- Row 2: Navigation --}}
    <div class="hdr-nav-row">
        <ul class="hdr-nav">
            <li><a href="#">Sản phẩm</a></li>
            <span class="nav-sep"></span>
            <li><a href="#">Hộ kinh doanh</a></li>
            <span class="nav-sep"></span>
            <li><a href="#">Về Nha Xá</a></li>
            <span class="nav-sep"></span>
            <li><a href="#">Trải nghiệm</a></li>
            <span class="nav-sep"></span>
            <li><a href="{{ route('blog') }}">Blog</a></li>
            <span class="nav-sep"></span>
            <li><a href="#">Liên hệ</a></li>
        </ul>
        <div style="display:flex;align-items:center;gap:4px;margin-left:20px">
            <button class="hdr-icon" @click="searchOpen = true" title="Tìm kiếm">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
            <button class="hdr-b2b">Báo giá sỉ</button>
        </div>
    </div>
</header>

{{-- Search Overlay --}}
<template x-if="searchOpen">
    <div class="srch-ov" @click="searchOpen = false">
        <div class="srch-box" @click.stop>
            <div class="srch-close">
                <button @click="searchOpen = false">
                    Đóng
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="srch-input-w">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--ink3)" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Tìm kiếm sản phẩm..." x-ref="searchInput" @keydown.escape="searchOpen = false">
            </div>
            <div class="srch-sugg-title">Tìm kiếm phổ biến</div>
            <div class="srch-sugg">
                @foreach(['Lụa tơ tằm trắng', 'Khăn lụa quà tặng', 'Vải áo dài cưới', 'Lụa tơ sen', 'Cà vạt lụa', 'Rèm lụa', 'Set quà tặng'] as $suggest)
                    <button class="srch-pill">{{ $suggest }}</button>
                @endforeach
            </div>
        </div>
    </div>
</template>
