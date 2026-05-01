@extends('layouts.app')

@section('title', 'Hoa Văn Lụa Nha Xá — Họa Tiết Truyền Thống & Hiện Đại')
@section('meta_description', 'Bộ sưu tập hoa văn lụa Nha Xá — từ họa tiết truyền thống hơn 700 năm đến thiết kế hiện đại. Khám phá vẻ đẹp hoa văn tơ tằm Việt Nam.')

@section('styles')
.sp-hero{padding:60px 32px 40px;text-align:center;max-width:1400px;margin:0 auto}
.sp-hero,.sp-hero *{text-align:center}
.sp-hero-tag{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--accent);font-weight:600;margin-bottom:8px}
.sp-hero h1{font-family:'Fraunces',serif;font-size:42px;font-weight:400;color:var(--ink);line-height:1.15;margin-bottom:12px}
.sp-hero p{font-size:15px;color:var(--ink3);max-width:560px;margin:0 auto;line-height:1.8;font-weight:300}
@media(max-width:640px){.sp-hero{padding:36px 16px 24px}.sp-hero h1{font-size:28px}}

.sp-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;max-width:1400px;margin:0 auto;padding:0 32px 60px}
@media(max-width:900px){.sp-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.sp-grid{grid-template-columns:1fr;padding:0 16px 40px}}

.sp-card{background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all .35s cubic-bezier(.4,0,.2,1)}
.sp-card:hover{transform:translateY(-4px);box-shadow:0 14px 44px rgba(26,23,21,.08)}
.sp-card-img{width:100%;height:260px;overflow:hidden;position:relative}
.sp-card-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s cubic-bezier(.4,0,.2,1)}
.sp-card:hover .sp-card-img img{transform:scale(1.05)}
.sp-card-cat{position:absolute;top:12px;left:12px;padding:4px 10px;border-radius:6px;font-size:10px;font-weight:600;background:rgba(255,255,255,.9);color:var(--ink);letter-spacing:.5px;backdrop-filter:blur(4px)}
.sp-card-body{padding:20px}
.sp-card-name{font-family:'Fraunces',serif;font-size:20px;font-weight:400;color:var(--ink);margin-bottom:6px}
.sp-card-meta{display:flex;flex-wrap:wrap;gap:12px;font-size:12px;color:var(--ink4);margin-bottom:10px}
.sp-card-meta span{display:flex;align-items:center;gap:4px}
.sp-card-desc{font-size:13.5px;color:var(--ink3);line-height:1.7;font-weight:300}

.sp-empty{text-align:center;padding:60px 20px;color:var(--ink4);font-size:15px}

.sp-pagi{max-width:1400px;margin:0 auto;padding:0 32px 60px;display:flex;justify-content:center}
.sp-pagi nav{display:flex;gap:4px}
.sp-pagi .page-link{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;padding:0 10px;border-radius:8px;font-size:13px;color:var(--ink3);border:1px solid var(--border);background:var(--white);transition:all .2s;text-decoration:none}
.sp-pagi .page-link:hover{background:var(--bg);border-color:var(--accent)}
.sp-pagi .page-item.active .page-link{background:var(--accent);color:#fff;border-color:var(--accent)}
.sp-pagi .page-item.disabled .page-link{opacity:.4;pointer-events:none}
@endsection

@section('content')
@include('home._header')

<div class="sp-hero">
    <div class="sp-hero-tag">Nha Xá</div>
    <h1>Hoa văn lụa & Làng Nha Xá</h1>
    <p>Khám phá bộ sưu tập hoa văn lụa tơ tằm truyền thống và hiện đại từ làng nghề dệt lụa hơn 700 năm lịch sử.</p>
</div>

@if($patterns->isEmpty())
<div class="sp-empty">Đang cập nhật hoa văn...</div>
@else
<div class="sp-grid">
    @foreach($patterns as $pattern)
    <div class="sp-card">
        <div class="sp-card-img">
            @if($pattern->image)
            <img src="{{ asset($pattern->image) }}" alt="{{ $pattern->name }}">
            @else
            <img src="{{ asset(\App\Models\SiteSetting::get('site_placeholder_image', 'images/cong-lang-nha-xa-hd.jpg')) }}" alt="{{ $pattern->name }}">
            @endif
            @if($pattern->category)
            <div class="sp-card-cat">{{ $pattern->category }}</div>
            @endif
        </div>
        <div class="sp-card-body">
            <div class="sp-card-name">{{ $pattern->name }}</div>
            <div class="sp-card-meta">
                @if($pattern->technique)
                <span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                    {{ $pattern->technique }}
                </span>
                @endif
                @if($pattern->material)
                <span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/></svg>
                    {{ $pattern->material }}
                </span>
                @endif
                @if($pattern->origin)
                <span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22c4-3 8-7 8-12A8 8 0 004 10c0 5 4 9 8 12z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ $pattern->origin }}
                </span>
                @endif
            </div>
            @if($pattern->description)
            <div class="sp-card-desc">{{ Str::limit($pattern->description, 120) }}</div>
            @endif
        </div>
    </div>
    @endforeach
</div>

@if($patterns->hasPages())
<div class="sp-pagi">
    {{ $patterns->links() }}
</div>
@endif
@endif

@include('home._footer')
@endsection
