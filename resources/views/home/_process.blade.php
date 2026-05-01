{{-- Process --}}
@php
$ps = \App\Models\SiteSetting::where('key','like','proc_%')->pluck('value','key')->toArray();
$isVi = app()->getLocale() === 'vi';
$stepColors = ['#6B7C5E','#8B7F70','#7A6858','#5E6B7C','#6B5E7C','#6B7C5E'];
$stepBgs = [
    'linear-gradient(135deg,#4A5E3E,#6B7C5E,#8A9C7A)',
    'linear-gradient(135deg,#6B5F50,#8B7F70,#A89888)',
    'linear-gradient(135deg,#5A4838,#7A6858,#9A8878)',
    'linear-gradient(135deg,#3E4B5C,#5E6B7C,#7A8A9C)',
    'linear-gradient(135deg,#4B3E5C,#6B5E7C,#8A7A9C)',
    'linear-gradient(135deg,#4A5E3E,#6B7C5E,#7A8C6E)',
];
$stepPats = [
    'repeating-linear-gradient(45deg,transparent,transparent 12px,rgba(255,255,255,.04) 12px,rgba(255,255,255,.04) 13px)',
    'radial-gradient(circle at 35% 55%,rgba(255,255,255,.06) 0%,transparent 50%)',
    'repeating-linear-gradient(-30deg,transparent,transparent 14px,rgba(255,255,255,.04) 14px,rgba(255,255,255,.04) 15px)',
    'repeating-linear-gradient(0deg,transparent,transparent 8px,rgba(255,255,255,.03) 8px,rgba(255,255,255,.03) 9px),repeating-linear-gradient(90deg,transparent,transparent 8px,rgba(255,255,255,.03) 8px,rgba(255,255,255,.03) 9px)',
    'radial-gradient(circle at 55% 40%,rgba(255,255,255,.05) 0%,transparent 50%)',
    'repeating-linear-gradient(60deg,transparent,transparent 16px,rgba(255,255,255,.04) 16px,rgba(255,255,255,.04) 17px)',
];
$steps = [];
for ($n = 1; $n <= 6; $n++) {
    $steps[] = [
        'title' => $isVi ? ($ps["proc_step{$n}_title"] ?? __("home.step{$n}_title")) : __("home.step{$n}_title"),
        'sub' => $isVi ? ($ps["proc_step{$n}_sub"] ?? __("home.step{$n}_sub")) : __("home.step{$n}_sub"),
        'desc' => $isVi ? ($ps["proc_step{$n}_desc"] ?? __("home.step{$n}_desc")) : __("home.step{$n}_desc"),
        'fact' => $isVi ? ($ps["proc_step{$n}_fact"] ?? __("home.step{$n}_fact")) : __("home.step{$n}_fact"),
        'stats' => [
            ['val' => $ps["proc_step{$n}_s1"] ?? __("home.step{$n}_s1"), 'lbl' => $isVi ? ($ps["proc_step{$n}_s1l"] ?? __("home.step{$n}_s1l")) : __("home.step{$n}_s1l")],
            ['val' => $ps["proc_step{$n}_s2"] ?? __("home.step{$n}_s2"), 'lbl' => $isVi ? ($ps["proc_step{$n}_s2l"] ?? __("home.step{$n}_s2l")) : __("home.step{$n}_s2l")],
            ['val' => $ps["proc_step{$n}_s3"] ?? __("home.step{$n}_s3"), 'lbl' => $isVi ? ($ps["proc_step{$n}_s3l"] ?? __("home.step{$n}_s3l")) : __("home.step{$n}_s3l")],
        ],
        'thumb' => $isVi ? ($ps["proc_step{$n}_thumb"] ?? __("home.step{$n}_thumb")) : __("home.step{$n}_thumb"),
        'image' => $ps["proc_step{$n}_image"] ?? null,
        'color' => $stepColors[$n-1],
        'bg' => $stepBgs[$n-1],
        'pat' => $stepPats[$n-1],
    ];
}
@endphp

<section class="process">
    <div class="process-hd">
        <div class="ps-lb">{{ $isVi ? ($ps['proc_process_label'] ?? __('home.process_label')) : __('home.process_label') }}</div>
        <h2 class="ps-ttl">{{ $isVi ? ($ps['proc_process_heading'] ?? __('home.process_heading')) : __('home.process_heading') }}</h2>
    </div>
    <p class="process-sub">{{ $isVi ? ($ps['proc_process_sub'] ?? __('home.process_sub')) : __('home.process_sub') }}</p>

    <div class="proc-show">
        {{-- Main showcase --}}
        @foreach($steps as $si => $s)
        <div class="proc-main" x-show="procStep === {{ $si }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @if($si > 0) style="display:none" @endif>
            <div class="proc-img">
                @if($s['image'])
                <div class="proc-img-bg" style="background:url('{{ asset($s['image']) }}') center/cover no-repeat"></div>
                <div class="proc-img-overlay" style="background:linear-gradient(135deg,rgba(0,0,0,.4),rgba(0,0,0,.2))"></div>
                @else
                <div class="proc-img-bg" style="background:{{ $s['bg'] }}"></div>
                <div class="proc-img-pat" style="background:{{ $s['pat'] }}"></div>
                <div class="proc-img-overlay"></div>
                @endif
                <div class="proc-img-num">{{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }}</div>
                @if(!$s['image'])
                <div class="proc-img-icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.4" stroke-linecap="round"><path d="M5 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M19 3c-2 5-2 11 0 18"/></svg>
                </div>
                @endif
                <div class="proc-img-info">
                    <div class="proc-img-step">{{ __('home.step_prefix') }} {{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }} / 06</div>
                    <div class="proc-img-title">{{ $s['title'] }}</div>
                </div>
            </div>
            <div class="proc-content">
                <div class="proc-content-badge" style="background:{{ $s['color'] }}15;color:{{ $s['color'] }}">
                    {{ __('home.step_prefix') }} {{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }} · {{ $s['sub'] }}
                </div>
                <div class="proc-content-title">{{ $s['title'] }}</div>
                <div class="proc-content-desc">{{ $s['desc'] }}</div>
                <div class="proc-stats">
                    @foreach($s['stats'] as $st)
                    <div class="proc-stat">
                        <span class="proc-stat-val" style="color:{{ $s['color'] }}">{{ $st['val'] }}</span>
                        <span class="proc-stat-lbl">{{ $st['lbl'] }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="proc-fact">
                    <div class="proc-fact-icon" style="background:{{ $s['color'] }}12">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    </div>
                    <div class="proc-fact-text"><b>{{ __('home.process_fact_label') }}</b> {{ $s['fact'] }}</div>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Bottom thumbnails --}}
        <div class="proc-thumbs">
            @foreach($steps as $si => $s)
            <button :class="procStep === {{ $si }} ? 'proc-thumb on' : 'proc-thumb'" @click="procStep = {{ $si }}">
                <div class="proc-thumb-circle" :style="procStep === {{ $si }} ? 'background:{{ $s['color'] }};border-color:transparent' : ''">
                    <span x-show="procStep !== {{ $si }}" style="font-size:12px;font-weight:700;color:var(--ink4)">{{ str_pad($si+1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span x-show="procStep === {{ $si }}" x-cloak>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><path d="M5 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M19 3c-2 5-2 11 0 18"/></svg>
                    </span>
                </div>
                <span class="proc-thumb-title" :style="procStep === {{ $si }} ? 'color:{{ $s['color'] }}' : ''">{{ $s['thumb'] }}</span>
                <span class="proc-thumb-sub" :style="procStep === {{ $si }} ? 'color:{{ $s['color'] }}' : 'color:var(--ink4)'">{{ $s['sub'] }}</span>
                <div x-show="procStep === {{ $si }}" style="position:absolute;top:0;left:0;right:0;height:3px;border-radius:0 0 2px 2px;background:{{ $s['color'] }}"></div>
            </button>
            @endforeach
        </div>
    </div>
    <div style="text-align:center;margin-top:20px">
        <a href="{{ route('village') }}" class="heritage-cta">
            Xem thêm quy trình
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>
</section>
