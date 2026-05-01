@extends('layouts.app')

@section('title', ($post->meta_title ?: $post->title) . ' — NHA XÁ')
@section('meta_description', $post->meta_description ?: $post->excerpt ?: Str::limit(strip_tags($post->content), 160))
@section('og_type', 'article')
@section('og_image', $post->image ? asset($post->image) : asset(\App\Models\SiteSetting::get('site_og_image', 'images/nhaxa-og.jpg')))
@section('canonical', url('/blog/' . $post->slug))

@section('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $post->meta_title ?: $post->title,
    'description' => $post->meta_description ?: $post->excerpt,
    'image' => $post->image ? asset($post->image) : asset(\App\Models\SiteSetting::get('site_og_image', 'images/nhaxa-og.jpg')),
    'author' => ['@type' => 'Person', 'name' => $post->author],
    'publisher' => ['@type' => 'Organization', 'name' => 'NHA XÁ', 'logo' => ['@type' => 'ImageObject', 'url' => asset(\App\Models\SiteSetting::get('site_logo', 'nhaxa-logo.png'))]],
    'datePublished' => $post->published_at?->toW3cString(),
    'dateModified' => $post->updated_at->toW3cString(),
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url('/blog/' . $post->slug)],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('styles')
/* Header, Lang, Search CSS loaded from _header partial */

/* FOOTER */
.footer{background:var(--ink);position:relative;overflow:hidden}
.footer::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(135deg,transparent,transparent 80px,rgba(255,255,255,.008) 80px,rgba(255,255,255,.008) 81px);pointer-events:none}
.ft-top{max-width:1400px;margin:0 auto;padding:56px 32px 44px;display:grid;grid-template-columns:1.4fr 1fr 1fr 1.1fr;gap:40px;position:relative;z-index:1}
@media(max-width:960px){.ft-top{grid-template-columns:1fr 1fr;gap:32px}}
@media(max-width:600px){.ft-top{grid-template-columns:1fr;gap:28px;padding:40px 20px 32px}}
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
.mob-cl{background:none;border:none;font-size:18px;cursor:pointer;color:var(--ink3)}
.mob-lk{display:block;padding:14px 0;font-size:14px;color:var(--ink);font-weight:500;border-bottom:1px solid var(--border);text-decoration:none;letter-spacing:.5px}
.mob-lk:last-of-type{border-bottom:none}
.mob-cta{margin-top:24px;padding:13px;border-radius:var(--r);background:var(--gold);color:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;width:100%;font-family:'Libre Franklin',sans-serif}

/* ARTICLE */
.article-hero{padding:56px 32px 40px;text-align:center;max-width:800px;margin:0 auto}
@media(max-width:640px){.article-hero{padding:32px 16px 24px}}
.article-cat{display:inline-block;padding:5px 14px;border-radius:100px;font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;background:var(--accent-bg);color:var(--accent);border:1px solid rgba(184,150,62,.15);margin-bottom:16px}
.article-title{font-family:'Fraunces',serif;font-size:34px;font-weight:400;color:var(--ink);line-height:1.25;margin-bottom:16px;letter-spacing:-.3px}
@media(max-width:640px){.article-title{font-size:26px}}
.article-meta{display:flex;align-items:center;justify-content:center;gap:14px;font-size:13px;color:var(--ink3);font-weight:300}
.article-meta-dot{width:3px;height:3px;border-radius:50%;background:var(--ink4)}

.article-img{max-width:900px;margin:0 auto 40px;padding:0 32px}
@media(max-width:640px){.article-img{padding:0 16px;margin-bottom:28px}}
.article-img img{width:100%;border-radius:16px;object-fit:cover;max-height:420px}

.article-body{max-width:760px;margin:0 auto;padding:0 32px 48px}
@media(max-width:640px){.article-body{padding:0 16px 32px}}
.article-content{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:40px 44px}
@media(max-width:640px){.article-content{padding:24px 20px}}
.article-content .excerpt{font-size:16px;color:var(--ink2);font-weight:400;line-height:1.8;margin-bottom:28px;padding-left:18px;border-left:3px solid var(--accent);font-style:italic}
.article-content .prose{font-size:15px;color:var(--ink2);line-height:1.9;font-weight:300}
.article-content .prose h1{font-family:'Fraunces',serif;font-size:28px;font-weight:600;color:var(--ink);margin:0 0 16px;line-height:1.2}
.article-content .prose h2{font-family:'Fraunces',serif;font-size:22px;font-weight:600;color:var(--ink);margin:36px 0 14px;line-height:1.3;padding-bottom:10px;border-bottom:1px solid var(--border)}
.article-content .prose h3{font-family:'Fraunces',serif;font-size:18px;font-weight:600;color:var(--ink);margin:28px 0 10px;line-height:1.4}
.article-content .prose h4{font-size:16px;font-weight:600;color:var(--ink);margin:24px 0 8px}
.article-content .prose p{margin:16px 0;line-height:1.85}
.article-content .prose img{max-width:100%;height:auto;border-radius:12px;margin:24px auto;display:block}
.article-content .prose figure{margin:28px 0;text-align:center}
.article-content .prose figure img{margin:0 auto 10px}
.article-content .prose figcaption{font-size:13px;color:var(--ink4);font-style:italic;line-height:1.5}
.article-content .prose ul,.article-content .prose ol{padding-left:24px;margin:16px 0}
.article-content .prose ul{list-style-type:disc}
.article-content .prose ol{list-style-type:decimal}
.article-content .prose li{margin-bottom:8px;line-height:1.75}
.article-content .prose blockquote{border-left:3px solid var(--accent);padding-left:18px;color:var(--ink3);font-style:italic;margin:24px 0;background:var(--accent-bg);padding:16px 18px;border-radius:0 8px 8px 0}
.article-content .prose a{color:var(--accent);text-decoration:underline;text-underline-offset:3px}
.article-content .prose a:hover{color:var(--warm)}
.article-content .prose strong{color:var(--ink);font-weight:600}
.article-content .prose hr{border:0;border-top:1px solid var(--border);margin:36px 0}
.article-content .prose table{width:100%;border-collapse:collapse;margin:24px 0;font-size:14px;border-radius:8px;overflow:hidden;border:1px solid var(--border)}
.article-content .prose th,.article-content .prose td{border:1px solid var(--border);padding:12px 16px;text-align:left;line-height:1.6}
.article-content .prose th{background:var(--off);font-weight:600;color:var(--ink);font-size:13px;letter-spacing:.3px}
.article-content .prose td{color:var(--ink2)}
.article-content .prose tr:nth-child(even) td{background:rgba(243,239,232,.4)}
.article-content .prose tr:hover td{background:var(--accent-bg)}
.article-content .prose pre{background:var(--ink);color:var(--sand);padding:20px;border-radius:10px;overflow-x:auto;margin:24px 0;font-size:13px;line-height:1.7}
.article-content .prose code{font-size:0.875em;background:var(--off);padding:2px 6px;border-radius:4px;color:var(--warm)}
.article-content .prose pre code{background:none;padding:0;color:inherit}
.article-content .prose em{font-style:italic}
.article-content .prose mark{background:var(--accent-bg);padding:2px 4px;border-radius:3px}

.article-share{display:flex;align-items:center;justify-content:space-between;margin-top:32px;padding-top:24px;border-top:1px solid var(--border)}
.article-author{display:flex;align-items:center;gap:10px}
.article-av{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:600;background:var(--accent-bg);color:var(--accent)}
.article-author-name{font-size:13px;font-weight:600;color:var(--ink)}
.article-author-role{font-size:11px;color:var(--ink4)}
.article-share-btns{display:flex;gap:8px}
.article-share-btn{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .25s;border:1px solid var(--border);background:var(--bg);color:var(--ink3)}
.article-share-btn:hover{border-color:var(--accent);color:var(--accent);background:var(--accent-bg)}

.related{max-width:900px;margin:0 auto;padding:0 32px 60px}
@media(max-width:640px){.related{padding:0 16px 40px}}
.related h3{font-family:'Fraunces',serif;font-size:24px;font-weight:400;color:var(--ink);margin-bottom:24px}
.related-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:900px){.related-grid{grid-template-columns:1fr}}
.related-card{background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:all .3s;cursor:pointer}
.related-card:hover{transform:translateY(-3px);box-shadow:0 10px 32px rgba(26,23,21,.07);border-color:rgba(184,150,62,.18)}
.related-card-img{width:100%;height:150px;object-fit:cover}
.related-card-img-wrap{overflow:hidden}
.related-card:hover .related-card-img{transform:scale(1.04);transition:transform .5s}
.related-card-body{padding:16px}
.related-card-cat{font-size:10px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;color:var(--accent);margin-bottom:6px}
.related-card-title{font-family:'Fraunces',serif;font-size:15px;font-weight:400;color:var(--ink);line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;transition:color .2s}
.related-card:hover .related-card-title{color:var(--accent)}
.related-card-date{font-size:10px;color:var(--ink4);margin-top:8px}
@endsection

@section('content')
<div x-data="{ searchOpen: false, query: '', mob: false }"
     @keydown.escape.window="searchOpen = false; mob = false">

    @include('home._header')

    {{-- Article Header --}}
    <section class="article-hero">
        <span class="article-cat">{{ $post->category }}</span>
        <h1 class="article-title">{{ $post->title }}</h1>
        <div class="article-meta">
            <span>{{ $post->author }}</span>
            <span class="article-meta-dot"></span>
            <span>{{ $post->published_at?->format('d/m/Y') ?? $post->created_at->format('d/m/Y') }}</span>
            <span class="article-meta-dot"></span>
            <span>{{ $post->reading_time }} phút đọc</span>
        </div>
    </section>

    {{-- Featured Image --}}
    @if($post->image)
    <div class="article-img">
        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}">
    </div>
    @endif

    {{-- Article Body --}}
    <div class="article-body">
        <div class="article-content">
            @if($post->excerpt)
            <p class="excerpt">{{ $post->excerpt }}</p>
            @endif

            <div class="prose">
                {!! $post->content !!}
            </div>

            <div class="article-share">
                <div class="article-author">
                    <div class="article-av">{{ strtoupper(substr($post->author, 0, 1)) }}</div>
                    <div>
                        <div class="article-author-name">{{ $post->author }}</div>
                        <div class="article-author-role">Tác giả</div>
                    </div>
                </div>
                <div class="article-share-btns">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="article-share-btn" title="Chia sẻ Facebook">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                    <button onclick="navigator.clipboard.writeText(window.location.href)" class="article-share-btn" title="Copy link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Posts --}}
    @if($relatedPosts->count())
    <div class="related">
        <h3>Bài viết liên quan</h3>
        <div class="related-grid">
            @foreach($relatedPosts as $related)
            <a href="{{ route('blog.detail', ['slug' => $related->slug]) }}" class="related-card">
                <div class="related-card-img-wrap">
                    @if($related->image)
                    <img src="{{ asset($related->image) }}" alt="{{ $related->title }}" class="related-card-img">
                    @else
                    <div style="width:100%;height:150px;background:linear-gradient(155deg,var(--off),var(--sand));display:flex;align-items:center;justify-content:center">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--ink4)" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    @endif
                </div>
                <div class="related-card-body">
                    <div class="related-card-cat">{{ $related->category }}</div>
                    <h4 class="related-card-title">{{ $related->title }}</h4>
                    <div class="related-card-date">{{ $related->created_at->format('d/m/Y') }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @include('home._footer')
</div>
@endsection

@section('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
