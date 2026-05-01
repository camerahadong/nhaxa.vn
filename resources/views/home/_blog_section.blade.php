{{-- Blog / Magazine Section --}}
@php $hb = \App\Models\SiteSetting::where('key','like','home_blog_%')->pluck('value','key')->toArray(); @endphp
<section class="blog">
    <div class="blog-hd">
        <div>
            <div class="ps-lb">{{ $hb['home_blog_label'] ?? __('home.blog_label') }}</div>
            <h2 class="ps-ttl">{{ $hb['home_blog_heading'] ?? __('home.blog_heading') }}</h2>
        </div>
        <a href="{{ route('blog') }}" class="blog-all">{{ __('home.blog_all') }} <span class="ar">→</span></a>
    </div>

    @if($posts->count() > 0)
    <div class="blog-mag">
        {{-- Hero article --}}
        @php $hero = $posts->first(); @endphp
        <a href="{{ route('blog.detail', $hero->slug) }}" class="bl-hero">
            <div class="bl-hero-bg">
                @if($hero->image)
                    <img src="{{ asset($hero->image) }}" alt="{{ $hero->title }}">
                @else
                    <div style="width:100%;height:100%;background:linear-gradient(155deg,#B8A898,#8A7868)"></div>
                @endif
            </div>
            <div class="bl-hero-overlay"></div>
            <div class="bl-hero-content">
                @if($hero->category)
                    <div class="bl-hero-cat">{{ $hero->category }}</div>
                @endif
                <h3 class="bl-hero-title">{{ $hero->title }}</h3>
                <p class="bl-hero-excerpt">{{ Str::limit($hero->excerpt ?? strip_tags($hero->content), 150) }}</p>
                <div class="bl-hero-meta">
                    <div class="bl-hero-av">{{ strtoupper(mb_substr($hero->author ?? 'NX', 0, 2)) }}</div>
                    <span class="bl-hero-author">{{ $hero->author ?? 'Nha Xá' }}</span>
                    <span class="bl-hero-dot"></span>
                    <span class="bl-hero-date">{{ $hero->published_at?->format('d/m/Y') }} · {{ $hero->reading_time }} {{ __('home.blog_min') }}</span>
                    <span class="bl-hero-read">{{ __('home.blog_read') }} <span>→</span></span>
                </div>
            </div>
        </a>

        {{-- Side cards --}}
        @foreach($posts->slice(1, 2) as $post)
        <a href="{{ route('blog.detail', $post->slug) }}" class="bl-side">
            <div class="bl-side-img">
                <div class="bl-bg">
                    @if($post->image)
                        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(145deg,#2E2A25,#1E1A15)"></div>
                    @endif
                </div>
                @if($post->category)
                    <div class="bl-cat">{{ $post->category }}</div>
                @endif
            </div>
            <div class="bl-side-body">
                <div class="bl-side-date">{{ $post->published_at?->format('d/m/Y') }}</div>
                <h3 class="bl-side-title">{{ $post->title }}</h3>
                <p class="bl-side-excerpt">{{ Str::limit($post->excerpt ?? strip_tags($post->content), 100) }}</p>
                <div class="bl-side-foot">
                    <div class="bl-side-author">
                        <div class="bl-side-av">{{ strtoupper(mb_substr($post->author ?? 'NX', 0, 2)) }}</div>
                        <span class="bl-side-name">{{ $post->author ?? 'Nha Xá' }}</span>
                    </div>
                    <span class="bl-side-link">{{ __('home.blog_read_short') }} <span>→</span></span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    {{-- Bottom row: mini cards --}}
    @if($posts->count() > 3)
    <div class="blog-row">
        @foreach($posts->slice(3) as $i => $post)
        <a href="{{ route('blog.detail', $post->slug) }}" class="bl-mini" style="animation:card .3s ease {{ $i * 0.06 }}s both">
            <div class="bl-mini-accent" style="background:var(--accent)"></div>
            <div class="bl-mini-head">
                @if($post->category)
                    <span class="bl-mini-cat">{{ $post->category }}</span>
                @endif
                <span class="bl-mini-time">{{ $post->reading_time }} {{ __('home.blog_min_short') }}</span>
            </div>
            <h3 class="bl-mini-title">{{ $post->title }}</h3>
            <p class="bl-mini-excerpt">{{ Str::limit($post->excerpt ?? strip_tags($post->content), 100) }}</p>
            <div class="bl-mini-foot">
                <div class="bl-mini-author">
                    <div class="bl-mini-av">{{ strtoupper(mb_substr($post->author ?? 'NX', 0, 2)) }}</div>
                    {{ $post->author ?? 'Nha Xá' }} · {{ $post->published_at?->format('d M, Y') }}
                </div>
                <span class="bl-mini-link">{{ __('home.blog_read_short') }} <span>→</span></span>
            </div>
        </a>
        @endforeach
    </div>
    @endif

    @else
    <p style="text-align:center;color:var(--ink4);padding:40px 0">{{ __('home.blog_empty') }}</p>
    @endif
</section>
