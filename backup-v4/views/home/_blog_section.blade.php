{{-- Blog / Magazine Section --}}
<section class="blog">
    <div class="blog-hd">
        <div>
            <div class="ps-lb">Từ Nha Xá</div>
            <h2 class="ps-ttl">Câu chuyện & Kiến thức</h2>
        </div>
        <a href="{{ route('blog') }}" class="blog-all">Xem tất cả bài viết <span class="ar">→</span></a>
    </div>

    @if($posts->count() > 0)
        {{-- Featured post --}}
        @php $featured = $posts->first(); @endphp
        <a href="{{ route('blog.detail', $featured->slug) }}" class="bl-feat">
            <div class="bl-feat-img">
                @if($featured->image)
                    <div class="bl-bg" style="background:url('{{ asset($featured->image) }}') center/cover"></div>
                @else
                    <div class="bl-bg" style="background:radial-gradient(circle at 30% 60%,rgba(180,160,120,.15) 0%,transparent 50%),linear-gradient(155deg,#C8BDB0,#A89888)"></div>
                @endif
                <div class="bl-cat">{{ $featured->category }}</div>
                <div class="bl-read">{{ $featured->reading_time }} phút đọc</div>
            </div>
            <div class="bl-feat-body">
                <div class="bl-date">
                    {{ $featured->created_at->format('d \\T\\h\\á\\n\\g n, Y') }}
                    <span class="bl-date-dot"></span>
                    Bài nổi bật
                </div>
                <h3 class="bl-title">{{ $featured->title }}</h3>
                <p class="bl-excerpt">{{ $featured->excerpt ?? Str::limit(strip_tags($featured->content), 200) }}</p>
                <div class="bl-foot">
                    <div class="bl-author">
                        <div class="bl-author-av" style="background:var(--accent-bg);color:var(--accent)">{{ mb_substr($featured->author, 0, 2) }}</div>
                        <span class="bl-author-name">{{ $featured->author }}</span>
                    </div>
                    <span class="bl-read-link">Đọc bài viết <span>→</span></span>
                </div>
            </div>
        </a>

        {{-- Small cards --}}
        @if($posts->count() > 1)
            @php
                $blogBgs = [
                    'linear-gradient(145deg,#3A352E,#2A2520)',
                    'linear-gradient(145deg,#D4C8B0,#BAAC94)',
                    'linear-gradient(145deg,#B8C4A8,#A0AC90)',
                    'linear-gradient(145deg,#C0B0A0,#A89888)',
                ];
                $avStyles = [
                    ['bg' => 'var(--warm-bg)', 'color' => 'var(--warm)'],
                    ['bg' => '#EBF0F5', 'color' => '#5A7A8F'],
                    ['bg' => 'var(--accent-bg)', 'color' => 'var(--accent)'],
                    ['bg' => 'var(--warm-bg)', 'color' => 'var(--warm)'],
                ];
            @endphp
            <div class="bl-grid">
                @foreach($posts->skip(1)->take(4) as $i => $post)
                    <a href="{{ route('blog.detail', $post->slug) }}" class="bl-sm" style="animation:card .3s ease {{ $i * 0.05 }}s both">
                        <div class="bl-sm-img">
                            @if($post->image)
                                <div class="bl-bg" style="background:url('{{ asset($post->image) }}') center/cover"></div>
                            @else
                                <div class="bl-bg" style="background:{{ $blogBgs[$i] ?? $blogBgs[0] }}"></div>
                            @endif
                            <div class="bl-cat">{{ $post->category }}</div>
                        </div>
                        <div class="bl-sm-body">
                            <div class="bl-date">{{ $post->created_at->format('d \\T\\h\\á\\n\\g n, Y') }}</div>
                            <h3 class="bl-title">{{ $post->title }}</h3>
                            <p class="bl-excerpt">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 100) }}</p>
                            <div class="bl-foot">
                                <div class="bl-author">
                                    <div class="bl-author-av" style="background:{{ $avStyles[$i]['bg'] ?? 'var(--accent-bg)' }};color:{{ $avStyles[$i]['color'] ?? 'var(--accent)' }}">{{ mb_substr($post->author, 0, 2) }}</div>
                                    <span class="bl-author-name">{{ $post->author }}</span>
                                </div>
                                <span class="bl-read-link">Đọc <span>→</span></span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    @endif
</section>
