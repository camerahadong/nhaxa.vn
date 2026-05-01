@extends('layouts.app')

@section('title', $group->title . ' — NHA XÁ')
@section('meta_description', $group->description ?: 'Tổng hợp bài viết chuyên sâu về ' . $group->title . ' từ NHA XÁ.')

@section('styles')
.topic-hero{max-width:900px;margin:0 auto;padding:60px 24px 40px;text-align:center}
.topic-hero h1{font-size:clamp(28px,4vw,42px);font-weight:700;color:var(--ink);margin-bottom:12px;line-height:1.2}
.topic-hero p{font-size:15px;color:var(--muted);max-width:600px;margin:0 auto;line-height:1.7}
.topic-section{max-width:900px;margin:0 auto;padding:0 24px 60px}
.topic-pillar{background:var(--white);border-radius:16px;padding:32px;border:1px solid rgba(0,0,0,.06);margin-bottom:40px;box-shadow:0 2px 12px rgba(0,0,0,.04)}
.topic-pillar h2{font-size:22px;font-weight:700;color:var(--ink);margin-bottom:8px}
.topic-pillar h2 a{color:inherit;text-decoration:none}
.topic-pillar h2 a:hover{color:var(--gold)}
.topic-pillar .tp-badge{display:inline-block;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;font-weight:700;color:var(--gold);background:rgba(184,150,62,.1);padding:4px 10px;border-radius:6px;margin-bottom:12px}
.topic-pillar p{font-size:14px;color:var(--muted);line-height:1.7}
.topic-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
.topic-card{background:var(--white);border-radius:12px;border:1px solid rgba(0,0,0,.06);overflow:hidden;transition:all .25s;box-shadow:0 1px 6px rgba(0,0,0,.03)}
.topic-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.08)}
.topic-card img{width:100%;height:180px;object-fit:cover}
.topic-card-body{padding:20px}
.topic-card-body h3{font-size:16px;font-weight:600;color:var(--ink);margin-bottom:6px;line-height:1.4}
.topic-card-body h3 a{color:inherit;text-decoration:none}
.topic-card-body h3 a:hover{color:var(--gold)}
.topic-card-body p{font-size:13px;color:var(--muted);line-height:1.6;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
@media(max-width:600px){.topic-hero{padding:40px 16px 24px}.topic-section{padding:0 16px 40px}.topic-pillar{padding:20px}.topic-grid{grid-template-columns:1fr}}
@endsection

@section('content')
<section class="topic-hero">
    <h1>{{ $group->title }}</h1>
    @if($group->description)
    <p>{{ $group->description }}</p>
    @endif
</section>

<section class="topic-section">
    @if($pillar)
    <div class="topic-pillar">
        <span class="tp-badge">Bài trụ cột</span>
        <h2><a href="{{ route('blog.detail', $pillar->slug) }}">{{ $pillar->title }}</a></h2>
        @if($pillar->excerpt)
        <p>{{ $pillar->excerpt }}</p>
        @endif
    </div>
    @endif

    @if($supporting->count() > 0)
    <h2 style="font-size:18px;font-weight:700;color:var(--ink);margin-bottom:20px">Bài viết hỗ trợ</h2>
    <div class="topic-grid">
        @foreach($supporting as $post)
        <div class="topic-card">
            @if($post->image)
            <a href="{{ route('blog.detail', $post->slug) }}">
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" loading="lazy">
            </a>
            @endif
            <div class="topic-card-body">
                <h3><a href="{{ route('blog.detail', $post->slug) }}">{{ $post->title }}</a></h3>
                @if($post->excerpt)
                <p>{{ $post->excerpt }}</p>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</section>
@endsection
