@extends('layouts.app')

@section('title', __('home.blog_title'))
@section('meta_description', __('home.blog_meta'))

@section('styles')
/* Header, Lang, Search CSS loaded from _header partial */

/* FOOTER */
.footer{background:var(--ink);position:relative;overflow:hidden}
.footer::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(135deg,transparent,transparent 80px,rgba(255,255,255,.008) 80px,rgba(255,255,255,.008) 81px);pointer-events:none}
.ft-top{max-width:1400px;margin:0 auto;padding:56px 32px 44px;display:grid;grid-template-columns:1.4fr 1fr 1fr 1.1fr;gap:40px;position:relative;z-index:1}
@media(max-width:960px){.ft-top{grid-template-columns:1fr 1fr;gap:32px}}
@media(max-width:600px){.ft-top{grid-template-columns:1fr;gap:28px;padding:40px 20px 32px}}
.ft-logo{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--white);letter-spacing:1.5px;margin-bottom:4px}
.ft-desc{font-size:13px;color:rgba(255,255,255,.4);line-height:1.7;font-weight:300;margin-bottom:20px;max-width:300px}
.ft-socials{display:flex;gap:8px}
.ft-soc{width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .25s;color:rgba(255,255,255,.5)}
.ft-soc:hover{background:rgba(184,150,62,.3);border-color:rgba(184,150,62,.4);color:var(--white);transform:translateY(-2px)}
.ft-col h5{font-size:10.5px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);font-weight:600;margin-bottom:16px}
.ft-col a{display:block;font-size:13px;color:rgba(255,255,255,.55);text-decoration:none;padding:5px 0;font-weight:400;transition:all .2s;position:relative}
.ft-col a:hover{color:var(--white);padding-left:6px}
.ft-contact-item{display:flex;align-items:flex-start;gap:10px;margin-bottom:14px}
.ft-contact-icon{width:32px;height:32px;border-radius:8px;flex-shrink:0;background:rgba(255,255,255,.05);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.4);margin-top:2px}
.ft-contact-text{font-size:12.5px;color:rgba(255,255,255,.5);line-height:1.6;font-weight:300}
.ft-contact-text strong{display:block;font-size:13px;font-weight:500;color:rgba(255,255,255,.7);margin-bottom:1px}
.ft-zalo{display:inline-flex;align-items:center;gap:8px;margin-top:6px;padding:8px 16px;border-radius:8px;background:rgba(0,132,255,.12);border:1px solid rgba(0,132,255,.15);font-size:12px;font-weight:600;color:#4DA6FF;cursor:pointer;transition:all .25s;text-decoration:none}
.ft-zalo:hover{background:rgba(0,132,255,.2);transform:translateY(-1px)}
.ft-div{max-width:1400px;margin:0 auto;padding:0 32px;position:relative;z-index:1}
.ft-div-line{height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.08) 20%,rgba(255,255,255,.08) 80%,transparent)}
.ft-bot{max-width:1400px;margin:0 auto;padding:20px 32px 28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;position:relative;z-index:1}
@media(max-width:600px){.ft-bot{padding:16px 20px 24px;flex-direction:column;text-align:center}}
.ft-copy{font-size:11.5px;color:rgba(255,255,255,.25);font-weight:300}
.ft-copy a{color:rgba(255,255,255,.35);text-decoration:none;transition:color .2s}
.ft-copy a:hover{color:rgba(255,255,255,.6)}
.ft-bot-links{display:flex;gap:20px}
.ft-bot-links a{font-size:11px;color:rgba(255,255,255,.3);text-decoration:none;font-weight:400;transition:color .2s}
.ft-bot-links a:hover{color:rgba(255,255,255,.6)}
.mob-ov{position:fixed;inset:0;z-index:999;background:rgba(26,23,21,.35);backdrop-filter:blur(3px);animation:fadeIn .2s}
.mob-p{position:absolute;top:0;left:0;bottom:0;width:300px;max-width:85vw;background:var(--white);padding:28px 24px;overflow-y:auto;box-shadow:4px 0 24px rgba(0,0,0,.06);animation:slideRight .3s ease}
@keyframes slideRight{from{transform:translateX(-100%)}to{transform:translateX(0)}}
.mob-hd{display:flex;justify-content:space-between;align-items:center;margin-bottom:32px}
.mob-hd h2{font-family:'Fraunces',serif;font-size:22px;font-weight:400;color:var(--ink)}
.mob-cl{background:none;border:none;font-size:18px;cursor:pointer;color:var(--ink3)}
.mob-lk{display:block;padding:14px 0;font-size:14px;color:var(--ink);font-weight:500;border-bottom:1px solid var(--border);text-decoration:none;letter-spacing:.5px}
.mob-lk:last-of-type{border-bottom:none}
.mob-cta{margin-top:24px;padding:13px;border-radius:var(--r);background:var(--gold);color:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;width:100%;font-family:'Libre Franklin',sans-serif}

/* BLOG PAGE */
.blog-hero{padding:64px 32px 48px;text-align:center;background:var(--bg);max-width:1400px;margin:0 auto}
.blog-hero-label{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--accent);font-weight:600;margin-bottom:10px}
.blog-hero-title{font-family:'Fraunces',serif;font-size:38px;font-weight:400;color:var(--ink);margin-bottom:8px;letter-spacing:-.3px}
.blog-hero-title em{font-style:italic;color:var(--accent)}
.blog-hero-sub{font-size:14px;color:var(--ink3);font-weight:300;max-width:520px;margin:0 auto}
@media(max-width:640px){.blog-hero{padding:36px 16px 28px}.blog-hero-title{font-size:28px}}

.blog-filter{max-width:1400px;margin:0 auto;padding:0 32px 40px;display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
@media(max-width:640px){.blog-filter{padding:0 16px 28px}}
.blog-filter a{padding:8px 20px;border-radius:100px;font-size:12px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;transition:all .25s;border:1px solid var(--border)}
.blog-filter a.on{background:var(--ink);color:var(--white);border-color:var(--ink)}
.blog-filter a:not(.on){background:var(--white);color:var(--ink3)}
.blog-filter a:not(.on):hover{border-color:var(--accent);color:var(--accent)}

.blog-grid{max-width:1400px;margin:0 auto;padding:0 32px 60px;display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
@media(max-width:900px){.blog-grid{grid-template-columns:repeat(2,1fr);gap:16px}}
@media(max-width:600px){.blog-grid{grid-template-columns:1fr;padding:0 16px 40px}}

.blog-card{background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all .35s cubic-bezier(.4,0,.2,1);cursor:pointer}
.blog-card:hover{transform:translateY(-4px);box-shadow:0 14px 44px rgba(26,23,21,.08);border-color:rgba(184,150,62,.18)}
.blog-card-img{width:100%;height:200px;object-fit:cover;transition:transform .6s cubic-bezier(.4,0,.2,1)}
.blog-card:hover .blog-card-img{transform:scale(1.04)}
.blog-card-img-wrap{overflow:hidden;position:relative}
.blog-card-placeholder{width:100%;height:200px;background:linear-gradient(155deg,var(--off),var(--sand));display:flex;align-items:center;justify-content:center}
.blog-card-body{padding:22px 20px}
.blog-card-cat{display:inline-block;padding:3px 10px;border-radius:4px;font-size:10px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;background:var(--accent-bg);color:var(--accent);margin-bottom:10px}
.blog-card-time{font-size:10px;color:var(--ink4);margin-left:8px}
.blog-card-title{font-family:'Fraunces',serif;font-size:17px;font-weight:400;color:var(--ink);line-height:1.35;margin-bottom:8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;transition:color .2s}
.blog-card:hover .blog-card-title{color:var(--accent)}
.blog-card-excerpt{font-size:13px;color:var(--ink3);line-height:1.6;font-weight:300;margin-bottom:14px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.blog-card-foot{display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid var(--border)}
.blog-card-author{font-size:11px;color:var(--ink3);font-weight:500}
.blog-card-date{font-size:11px;color:var(--ink4)}

.blog-empty{text-align:center;padding:80px 32px;max-width:1400px;margin:0 auto}
.blog-empty h3{font-family:'Fraunces',serif;font-size:22px;color:var(--ink3);margin-bottom:6px}
.blog-empty p{font-size:14px;color:var(--ink4)}

.blog-pagination{max-width:1400px;margin:0 auto;padding:0 32px 60px;display:flex;justify-content:center}
.blog-pagination nav{display:flex;gap:6px}
@endsection

@section('content')
<div x-data="{ searchOpen: false, query: '', mob: false }"
     @keydown.escape.window="searchOpen = false; mob = false">

    @include('home._header')

    {{-- Hero --}}
    <section class="blog-hero">
        <div class="blog-hero-label">Blog</div>
        <h1 class="blog-hero-title">Tin tức & <em>Câu chuyện lụa</em></h1>
        <p class="blog-hero-sub">Khám phá văn hóa lụa tơ tằm, kinh nghiệm làng nghề và những câu chuyện nghệ nhân Nha Xá.</p>
    </section>

    {{-- Category Filter --}}
    <div class="blog-filter">
        <a href="{{ route('blog') }}" class="{{ !request('category') ? 'on' : '' }}">Tất cả</a>
        @foreach($categories as $cat)
        <a href="{{ route('blog', ['category' => $cat]) }}" class="{{ request('category') == $cat ? 'on' : '' }}">{{ $cat }}</a>
        @endforeach
    </div>

    {{-- Posts Grid --}}
    @if($posts->count())
    <div class="blog-grid">
        @foreach($posts as $post)
        <a href="{{ route('blog.detail', ['slug' => $post->slug]) }}" class="blog-card">
            <div class="blog-card-img-wrap">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="blog-card-img">
                @else
                <div class="blog-card-placeholder">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--ink4)" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                @endif
            </div>
            <div class="blog-card-body">
                <span class="blog-card-cat">{{ $post->category }}</span>
                <span class="blog-card-time">{{ $post->reading_time }} phút đọc</span>
                <h2 class="blog-card-title">{{ $post->title }}</h2>
                <p class="blog-card-excerpt">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                <div class="blog-card-foot">
                    <span class="blog-card-author">{{ $post->author }}</span>
                    <span class="blog-card-date">{{ $post->published_at?->format('d/m/Y') ?? $post->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    @if($posts->hasPages())
    <div class="blog-pagination">
        {{ $posts->withQueryString()->links() }}
    </div>
    @endif
    @else
    <div class="blog-empty">
        <h3>Chưa có bài viết</h3>
        <p>Nội dung đang được cập nhật, vui lòng quay lại sau.</p>
    </div>
    @endif

    @include('home._footer')
</div>
@endsection

@section('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
