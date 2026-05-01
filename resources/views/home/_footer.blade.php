{{-- Footer --}}
@once
<style>
.footer{background:var(--ink);position:relative;overflow:hidden}
.footer::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(135deg,transparent,transparent 80px,rgba(255,255,255,.008) 80px,rgba(255,255,255,.008) 81px);pointer-events:none}
.ft-top{max-width:1400px;margin:0 auto;padding:56px 32px 44px;display:grid;grid-template-columns:1.4fr 1fr 1fr 1.1fr;gap:40px;position:relative;z-index:1}
@media(max-width:960px){.ft-top{grid-template-columns:1fr 1fr;gap:32px}}
@media(max-width:600px){.ft-top{grid-template-columns:1fr 1fr;gap:20px 24px;padding:32px 16px 28px}.ft-brand{grid-column:1/-1}.ft-col:last-child{grid-column:1/-1}}
.ft-logo{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--white);letter-spacing:1.5px;margin-bottom:4px}
.ft-logo-sub{font-size:8px;letter-spacing:4px;text-transform:uppercase;color:rgba(255,255,255,.3);font-weight:500;margin-bottom:16px;display:flex;align-items:center;gap:6px}
.ft-logo-dot{width:3px;height:3px;border-radius:50%;background:rgba(255,255,255,.2)}
.ft-desc{font-size:13px;color:rgba(255,255,255,.4);line-height:1.7;font-weight:300;margin-bottom:20px;max-width:300px}
.ft-socials{display:flex;gap:8px}
.ft-soc{width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .25s;color:rgba(255,255,255,.5)}
.ft-soc:hover{background:rgba(184,150,62,.3);border-color:rgba(184,150,62,.4);color:var(--white);transform:translateY(-2px)}
.ft-col h5{font-size:10.5px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);font-weight:600;margin-bottom:16px}
.ft-col a{display:block;font-size:13px;color:rgba(255,255,255,.55);text-decoration:none;padding:5px 0;font-weight:400;transition:all .2s;position:relative}
.ft-col a:hover{color:var(--white);padding-left:6px}
.ft-col a::before{content:'';position:absolute;left:-2px;top:50%;width:0;height:1px;background:var(--gold-light);transition:width .25s;transform:translateY(-50%)}
.ft-col a:hover::before{width:10px;left:-14px}
.ft-contact-item{display:flex;align-items:flex-start;gap:10px;margin-bottom:14px}
.ft-contact-icon{width:32px;height:32px;border-radius:8px;flex-shrink:0;background:rgba(255,255,255,.05);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.4);margin-top:2px}
.ft-contact-text{font-size:12.5px;color:rgba(255,255,255,.5);line-height:1.6;font-weight:300}
.ft-contact-text strong{display:block;font-size:13px;font-weight:500;color:rgba(255,255,255,.7);margin-bottom:1px}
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
/* Floating call */
.fl-call{position:fixed;bottom:24px;left:24px;z-index:81;width:52px;height:52px;border-radius:50%;background:#25D366;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(37,211,102,.4);cursor:pointer;transition:all .3s;text-decoration:none}
.fl-call:hover{transform:scale(1.1);box-shadow:0 6px 24px rgba(37,211,102,.5)}
.fl-call-pulse{position:absolute;inset:-4px;border-radius:50%;border:2px solid #25D366;animation:flPulse 2s ease-in-out infinite}
@keyframes flPulse{0%,100%{transform:scale(1);opacity:.6}50%{transform:scale(1.3);opacity:0}}
@media(max-width:480px){.fl-call{width:46px;height:46px;bottom:16px;left:16px}}

.ft-btt{position:fixed;bottom:24px;right:24px;z-index:80;width:40px;height:40px;border-radius:12px;background:var(--ink);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;cursor:pointer;color:rgba(255,255,255,.5);transition:all .25s;box-shadow:0 4px 16px rgba(0,0,0,.15);opacity:0;pointer-events:none}
.ft-btt.show{opacity:1;pointer-events:auto}
.ft-btt:hover{background:var(--gold);color:var(--white);border-color:var(--gold);transform:translateY(-2px)}
.mob-ov{position:fixed;inset:0;z-index:999;background:rgba(26,23,21,.35);backdrop-filter:blur(3px);animation:fadeIn .2s}
.mob-p{position:absolute;top:0;left:0;bottom:0;width:300px;max-width:85vw;background:var(--white);padding:28px 24px;overflow-y:auto;box-shadow:4px 0 24px rgba(0,0,0,.06);animation:slideRight .3s ease}
.mob-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border)}
.mob-cl{background:none;border:none;font-size:22px;color:var(--ink3);padding:4px}
.mob-lk{display:block;padding:12px 0;font-size:15px;font-weight:500;color:var(--ink);border-bottom:1px solid var(--border)}
.mob-cta{width:100%;margin-top:20px;padding:14px;border-radius:10px;background:var(--ink);color:var(--white);font-size:13px;font-weight:600;border:none;letter-spacing:.5px}
</style>
@endonce
@php
    $ft = \App\Models\SiteSetting::getMany([
        'contact_address','contact_phone','contact_email','contact_zalo',
        'contact_facebook','contact_instagram','contact_youtube','contact_tiktok',
        'site_logo',
    ]);
@endphp
<footer class="footer">
    <div class="ft-top">
        {{-- Brand column --}}
        <div class="ft-brand">
            <a href="{{ url('/') }}">
                <img src="{{ asset($ft['site_logo'] ?? 'nhaxa-logo.png') }}" alt="Làng Nha Xá" style="height:64px;width:auto;margin-bottom:12px;filter:brightness(0) invert(1);opacity:.85">
            </a>
            <p class="ft-desc">{{ __('home.ft_desc') }}</p>
            <div class="ft-socials">
                @if($ft['contact_facebook'] ?? '')
                <a class="ft-soc" href="{{ $ft['contact_facebook'] }}" target="_blank" title="Facebook">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                </a>
                @endif
                @if($ft['contact_instagram'] ?? '')
                <a class="ft-soc" href="{{ $ft['contact_instagram'] }}" target="_blank" title="Instagram">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1.5" fill="currentColor" stroke="none"/></svg>
                </a>
                @endif
                @if($ft['contact_youtube'] ?? '')
                <a class="ft-soc" href="{{ $ft['contact_youtube'] }}" target="_blank" title="YouTube">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23 9.71a8.5 8.5 0 00-.91-4.13 2.92 2.92 0 00-1.72-1A78.4 78.4 0 0012 4.27a78.5 78.5 0 00-8.34.3 2.87 2.87 0 00-1.72 1A8.5 8.5 0 001 9.71a57.5 57.5 0 000 4.58 8.5 8.5 0 00.91 4.13 2.92 2.92 0 001.72 1A78.4 78.4 0 0012 19.73a78.4 78.4 0 008.34-.3 2.87 2.87 0 001.72-1 8.5 8.5 0 00.91-4.13 57.5 57.5 0 000-4.58zM9.74 14.85V8.55l5.53 3.15-5.53 3.15z"/></svg>
                </a>
                @endif
                @if($ft['contact_tiktok'] ?? '')
                <a class="ft-soc" href="{{ $ft['contact_tiktok'] }}" target="_blank" title="TikTok">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.8.1V9.01a6.27 6.27 0 00-.8-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V9.39a8.16 8.16 0 004.77 1.53V7.47a4.85 4.85 0 01-1-.78z"/></svg>
                </a>
                @endif
            </div>
        </div>

        {{-- Products --}}
        <div class="ft-col">
            <h5>{{ __('home.ft_products') }}</h5>
            <a href="#">{{ __('home.ft_silk') }}</a>
            <a href="#">{{ __('home.ft_lotus') }}</a>
            <a href="#">{{ __('home.ft_scarf') }}</a>
            <a href="#">{{ __('home.ft_aodai') }}</a>
            <a href="#">{{ __('home.ft_tie') }}</a>
            <a href="#">{{ __('home.ft_gift') }}</a>
            <a href="#">{{ __('home.ft_interior') }}</a>
        </div>

        {{-- Explore --}}
        <div class="ft-col">
            <h5>{{ __('home.ft_explore') }}</h5>
            <a href="{{ route('village') }}">{{ __('home.ft_about_village') }}</a>
            <a href="#">{{ __('home.ft_business') }}</a>
            <a href="#">{{ __('home.ft_artisans') }}</a>
            <a href="#">{{ __('home.ft_tour') }}</a>
            <a href="{{ route('blog') }}">{{ __('home.ft_blog') }}</a>
            <a href="{{ route('contact') }}">{{ __('home.ft_contact') }}</a>
        </div>

        {{-- Contact --}}
        <div class="ft-col">
            <h5>{{ __('home.ft_contact') }}</h5>
            @if($ft['contact_address'] ?? '')
            <div class="ft-contact-item">
                <div class="ft-contact-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div class="ft-contact-text">
                    <strong>{{ __('home.ft_address') }}</strong>
                    {!! nl2br(e($ft['contact_address'])) !!}
                </div>
            </div>
            @endif
            @if($ft['contact_phone'] ?? '')
            <div class="ft-contact-item">
                <div class="ft-contact-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.81.37 1.61.7 2.36a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.75.33 1.55.57 2.36.7A2 2 0 0122 16.92z"/></svg>
                </div>
                <div class="ft-contact-text">
                    <strong>{{ __('home.ft_hotline') }}</strong>
                    <a href="tel:{{ $ft['contact_phone'] }}" style="color:inherit">{{ $ft['contact_phone'] }}</a>
                </div>
            </div>
            @endif
            @if($ft['contact_email'] ?? '')
            <div class="ft-contact-item">
                <div class="ft-contact-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <div class="ft-contact-text">
                    <strong>Email</strong>
                    <a href="mailto:{{ $ft['contact_email'] }}" style="color:inherit">{{ $ft['contact_email'] }}</a>
                </div>
            </div>
            @endif
            @if($ft['contact_zalo'] ?? '')
            <div class="ft-contact-item">
                <div class="ft-contact-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                </div>
                <div class="ft-contact-text">
                    <strong>Zalo</strong>
                    {{ $ft['contact_zalo'] }}
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="ft-div"><div class="ft-div-line"></div></div>

    <div class="ft-bot">
        <div class="ft-copy">
            &copy; {{ date('Y') }} <a href="{{ url('/') }}">nhaxa.vn</a> — {{ __('home.ft_copy') }}
        </div>
        <div class="ft-bot-links">
            <a href="{{ route('privacy') }}">{{ __('home.ft_privacy') }}</a>
            <a href="{{ route('terms') }}">{{ __('home.ft_terms') }}</a>
        </div>
    </div>
</footer>

{{-- Floating call button --}}
@php $callPhone = \App\Models\SiteSetting::get('contact_phone', '0xxx.xxx.xxx'); @endphp
<a href="tel:{{ $callPhone }}" class="fl-call" title="Gọi ngay: {{ $callPhone }}">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.81.37 1.61.7 2.36a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.75.33 1.55.57 2.36.7A2 2 0 0122 16.92z"/></svg>
    <span class="fl-call-pulse"></span>
</a>

{{-- Back to top --}}
<button :class="scrolled ? 'ft-btt show' : 'ft-btt'" @click="window.scrollTo({top:0,behavior:'smooth'})">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
</button>

{{-- Mobile Menu --}}
<div class="mob-ov" x-show="mob" x-transition.opacity @click="mob = false" style="display:none">
    <div class="mob-p" @click.stop>
        <div class="mob-hd">
            <img src="{{ asset($ft['site_logo'] ?? 'nhaxa-logo.png') }}" alt="Làng Nha Xá" style="height:44px;width:auto">
            <button class="mob-cl" @click="mob = false">✕</button>
        </div>
        <a class="mob-lk" href="{{ route('village') }}">{{ __('nav.about') }}</a>
        <a class="mob-lk" href="#">{{ __('nav.business') }}</a>
        <a class="mob-lk" href="#">{{ __('nav.experience') }}</a>
        <a class="mob-lk" href="{{ route('blog') }}">{{ __('nav.blog') }}</a>
        <a class="mob-lk" href="{{ route('contact') }}">{{ __('nav.contact') }}</a>
        <a class="mob-lk" href="#">{{ __('nav.products') }}</a>
        <div style="display:flex;gap:12px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
            @if(app()->getLocale() === 'vi')
                <a href="{{ route('lang.switch', 'vi') }}" style="font-size:13px;font-weight:600;color:var(--gold);display:flex;align-items:center;gap:4px">Tiếng Việt</a>
                <a href="{{ route('lang.switch', 'en') }}" style="font-size:13px;color:var(--ink3);display:flex;align-items:center;gap:4px">English</a>
            @else
                <a href="{{ route('lang.switch', 'vi') }}" style="font-size:13px;color:var(--ink3);display:flex;align-items:center;gap:4px">Tiếng Việt</a>
                <a href="{{ route('lang.switch', 'en') }}" style="font-size:13px;font-weight:600;color:var(--gold);display:flex;align-items:center;gap:4px">English</a>
            @endif
        </div>
    </div>
</div>
