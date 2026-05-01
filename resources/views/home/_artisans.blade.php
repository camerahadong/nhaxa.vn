{{-- Artisans --}}
@php $ha = \App\Models\SiteSetting::where('key','like','home_artisans_%')->pluck('value','key')->toArray(); @endphp
<section class="artisans" x-data="{ open: false, video: '' }">
    <div style="text-align:center;margin-bottom:36px">
        <div class="ps-lb">{{ $ha['home_artisans_label'] ?? __('home.artisans_label') }}</div>
        <h2 class="ps-ttl">{{ $ha['home_artisans_heading'] ?? __('home.artisans_heading') }}</h2>
    </div>
    <div class="art-grid">
        @foreach($artisans as $i => $a)
        <div class="art-card" @if($a->video_url) @click="video=toEmbed('{{ e($a->video_url) }}'); open=true" @endif style="animation:card .3s ease {{ $i * 0.08 }}s both">
            <div class="art-thumb">
                @if($a->image)
                <img src="{{ asset($a->image) }}" alt="{{ $a->name }}">
                @else
                <img src="{{ asset(\App\Models\SiteSetting::get('site_placeholder_image', 'images/cong-lang-nha-xa-hd.jpg')) }}" alt="{{ $a->name }}">
                @endif
                @if($a->video_url)
                <div class="art-play">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 3 20 12 6 21"/></svg>
                </div>
                @endif
                <div class="art-thumb-overlay"></div>
            </div>
            <div class="art-body">
                <div class="art-top">
                    <div class="art-info">
                        <h4>{{ $a->name }}</h4>
                        @if($a->role)<div class="art-role">{{ $a->role }}</div>@endif
                        @if($a->experience)<div class="art-exp">{{ $a->experience }}</div>@endif
                    </div>
                </div>
                @if($a->quote)
                <div class="art-quote">
                    <p>{{ $a->quote }}</p>
                </div>
                @endif
                @if($a->tags && is_array($a->tags))
                <div class="art-footer">
                    @foreach($a->tags as $tag)
                        <span class="art-tag">{{ $tag }}</span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Video Modal --}}
    <template x-teleport="body">
        <div class="art-modal" x-show="open" x-transition.opacity.duration.200ms @click.self="open=false; video=''" style="display:none">
            <div class="art-modal-inner" x-show="open" x-transition.scale.origin.center.duration.250ms>
                <button class="art-modal-close" @click="open=false; video=''">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
                <iframe :src="video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </template>

    <script>
    function toEmbed(url) {
        if (!url) return '';
        var m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([\w-]+)/);
        return m ? 'https://www.youtube.com/embed/' + m[1] + '?autoplay=1' : url;
    }
    </script>
</section>
