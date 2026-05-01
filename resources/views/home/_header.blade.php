{{-- Header: self-contained CSS + scroll logic (Headroom pattern) --}}
@once
<style>
/* LANGUAGE SWITCHER */
.lang-sw{display:flex;align-items:center;margin-left:16px;cursor:pointer;transition:opacity .3s}.lang-sw:hover{opacity:.8}
.lang-orn{flex-shrink:0;display:block}
.lang-mid{position:relative;height:32px;display:flex;align-items:center;padding:0 8px}
.lang-border{position:absolute;top:2px;bottom:2px;left:0;right:0;border-top:1.2px solid #6B522B;border-bottom:1.2px solid #6B522B;pointer-events:none}
.lang-text{display:flex;align-items:center;gap:7px;position:relative;z-index:1}
.lang-opt{font-family:'Cinzel',serif;font-size:14px;letter-spacing:.1em;text-decoration:none;color:#6B522B;transition:all .3s;line-height:1}
.lang-opt.on{font-weight:600;opacity:1}.lang-opt:not(.on){font-weight:500;opacity:.4}.lang-opt:not(.on):hover{opacity:.7}
.lang-div{color:#6B522B;font-size:12px;opacity:.3;font-weight:300;margin:0 1px}
@media(max-width:900px){.lang-sw{display:none}}
/* HEADER */
.hdr{position:fixed;top:0;left:0;right:0;z-index:100;background:var(--bg);will-change:transform;transition:transform .3s cubic-bezier(.4,0,.2,1),background .3s,box-shadow .3s}
.hdr.s{background:rgba(250,248,245,.97);backdrop-filter:blur(12px);box-shadow:0 1px 0 var(--border),0 4px 20px rgba(26,23,21,.04)}
.hdr.hide{transform:translateY(-100%)}
.hdr-spacer{visibility:hidden}
.hdr-logo-row{display:flex;align-items:center;justify-content:center;padding:16px 32px 10px;position:relative;max-width:1400px;margin:0 auto}
.hdr.s .hdr-logo-row{padding:8px 32px 6px}
.hdr-logo{text-align:center;cursor:pointer;text-decoration:none;display:flex;flex-direction:column;align-items:center;justify-content:center;transition:transform .3s}
.hdr-logo:hover{transform:scale(1.015)}
.hdr-logo-img{height:110px;width:auto;transition:height .35s cubic-bezier(.4,0,.2,1)}
.hdr.s .hdr-logo-img{height:56px}
.logo-sub{margin-top:4px;display:flex;align-items:center;gap:10px;transition:all .35s}
.hdr.s .logo-sub{margin-top:1px;gap:8px}
.logo-sub-text{font-size:9px;letter-spacing:4px;text-transform:uppercase;color:var(--gold);font-weight:600;white-space:nowrap}
.hdr.s .logo-sub-text{font-size:7px;letter-spacing:3px}
.logo-sub-diamond{width:5px;height:5px;background:var(--gold);transform:rotate(45deg);opacity:.5;flex-shrink:0}
.hdr.s .logo-sub-diamond{width:4px;height:4px}
.logo-line{flex:0 0 40px;height:1px;background:linear-gradient(to var(--dir),var(--gold),transparent);opacity:.35}
.logo-line.left{--dir:left}.logo-line.right{--dir:right}
.hdr.s .logo-line{flex:0 0 28px}
.hdr.s .lang-orn{width:18px;height:24px}
.hdr.s .lang-mid{height:24px;padding:0 6px}
.hdr.s .lang-opt{font-size:12px}
.hdr.s .lang-div{font-size:10px}
.hdr-nav-row{display:flex;align-items:center;justify-content:center;padding:0 32px 0;max-width:1400px;margin:0 auto;position:relative}
.hdr-nav-row::before{content:'';position:absolute;top:0;left:32px;right:32px;height:1px;background:linear-gradient(90deg,transparent 0%,var(--gold-light) 15%,var(--gold-light) 85%,transparent 100%);opacity:.3}
.hdr-nav{display:flex;align-items:center;gap:0;list-style:none;padding:10px 0}
.hdr-nav li{font-size:11.5px;font-weight:500;letter-spacing:1.2px;text-transform:uppercase;color:var(--ink3);cursor:pointer;padding:6px 22px;transition:color .25s;position:relative}
.hdr-nav li::after{content:'';position:absolute;bottom:2px;left:22px;right:22px;height:1.5px;background:var(--gold);transform:scaleX(0);transform-origin:center;transition:transform .3s cubic-bezier(.4,0,.2,1)}
.hdr-nav li a{color:inherit;text-decoration:none}
.hdr-nav li:hover{color:var(--ink)}.hdr-nav li:hover::after{transform:scaleX(1)}
.nav-sep{width:3px;height:3px;border-radius:50%;background:var(--gold-light);opacity:.4;flex-shrink:0}
.hdr-icon{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .25s;color:var(--ink3);background:transparent;border:none}
.hdr-icon:hover{background:var(--accent-bg);color:var(--gold)}
.hdr-ham{display:none;background:none;border:none;cursor:pointer;color:var(--ink);padding:4px;position:absolute;left:32px;top:50%;transform:translateY(-50%)}
.hdr-mob-search{display:none;background:none;border:none;cursor:pointer;color:var(--ink3);padding:4px;position:absolute;right:32px;top:50%;transform:translateY(-50%)}
@media(max-width:900px){.hdr-ham,.hdr-mob-search{display:flex}.hdr-nav-row{display:none}.hdr-logo-row{padding:10px 32px 8px}.hdr-logo-img{height:72px}.logo-sub-text{font-size:7.5px;letter-spacing:3px}.logo-line{flex:0 0 24px}.logo-sub-diamond{width:4px;height:4px}.hdr.s .hdr-logo-row{padding:6px 32px 4px}.hdr.s .hdr-logo-img{height:44px}.hdr.s .logo-sub{display:none}}
@media(max-width:480px){.srch-box{padding:20px;width:95%;border-radius:14px}.srch-input-w input{font-size:18px}.srch-pill{padding:6px 12px;font-size:12px}}
/* SEARCH OVERLAY */
.srch-ov{position:fixed;inset:0;z-index:999;background:rgba(26,23,21,.4);backdrop-filter:blur(6px);display:flex;align-items:flex-start;justify-content:center;padding-top:12vh;animation:fadeIn .25s ease}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes slideDown{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
.srch-box{background:var(--white);border-radius:20px;width:90%;max-width:640px;padding:32px;box-shadow:0 24px 64px rgba(26,23,21,.15);animation:slideDown .3s ease}
.srch-close{display:flex;justify-content:flex-end;margin-bottom:16px}
.srch-close button{background:none;border:none;font-size:14px;cursor:pointer;color:var(--ink3);font-family:'Libre Franklin',sans-serif;font-weight:500;display:flex;align-items:center;gap:6px;transition:color .2s}
.srch-close button:hover{color:var(--ink)}
.srch-input-w{border-bottom:2px solid var(--gold);padding-bottom:12px;display:flex;align-items:center;gap:12px;margin-bottom:24px}
.srch-input-w input{flex:1;border:none;outline:none;font-size:24px;font-family:'Fraunces',serif;font-weight:300;color:var(--ink);background:transparent}
.srch-input-w input::placeholder{color:var(--ink4)}
.srch-sugg-title{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--ink3);font-weight:600;margin-bottom:12px}
.srch-sugg{display:flex;flex-wrap:wrap;gap:8px}
.srch-pill{padding:8px 16px;border-radius:100px;font-size:13px;color:var(--ink2);background:var(--off);border:none;cursor:pointer;font-family:'Libre Franklin',sans-serif;font-weight:400;transition:all .2s}
.srch-pill:hover{background:var(--accent-bg);color:var(--accent)}
</style>
<script>
(function(){
    if(window.__hdrScrollInit) return;
    window.__hdrScrollInit=true;
    var lastY=0,lastDir=0,accumulated=0,ticking=false;
    window.addEventListener('scroll',function(){
        if(!ticking){
            window.requestAnimationFrame(function(){
                var y=window.scrollY,el=document.querySelector('.hdr');
                if(!el){ticking=false;return}
                if(y>20) el.classList.add('s'); else el.classList.remove('s');
                var delta=y-lastY;
                if(delta===0){ticking=false;return}
                var dir=delta>0?1:-1;
                if(dir!==lastDir){accumulated=0;lastDir=dir}
                accumulated+=Math.abs(delta);
                if(accumulated>30){
                    if(y>150&&dir>0) el.classList.add('hide');
                    else el.classList.remove('hide');
                }
                if(y<50) el.classList.remove('hide');
                lastY=y;
                ticking=false;
            });
            ticking=true;
        }
    });
})();
</script>
@endonce

<header class="hdr">
    <div class="hdr-logo-row">
        <button class="hdr-ham" @click="mob = true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="17" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>

        <a class="hdr-logo" href="{{ url('/') }}">
            <img src="{{ asset(\App\Models\SiteSetting::get('site_logo', 'nhaxa-logo.png')) }}" alt="Làng Nha Xá" class="hdr-logo-img">
            <div class="logo-sub">
                <span class="logo-line left"></span>
                <span class="logo-sub-text">{{ __('home.subtitle') }}</span>
                <span class="logo-sub-diamond"></span>
                <span class="logo-sub-text">{{ __('home.est') }}</span>
                <span class="logo-line right"></span>
            </div>
        </a>

        <button class="hdr-mob-search" @click="searchOpen = true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
    </div>

    <div class="hdr-nav-row">
        <ul class="hdr-nav">
            <li><a href="{{ route('village') }}">{{ __('nav.about') }}</a></li>
            <span class="nav-sep"></span>
            <li><a href="#">{{ __('nav.business') }}</a></li>
            <span class="nav-sep"></span>
            <li><a href="#">{{ __('nav.experience') }}</a></li>
            <span class="nav-sep"></span>
            <li><a href="{{ route('blog') }}">{{ __('nav.blog') }}</a></li>
            <span class="nav-sep"></span>
            <li><a href="{{ route('contact') }}">{{ __('nav.contact') }}</a></li>
            <span class="nav-sep"></span>
            <li><a href="#">{{ __('nav.products') }}</a></li>
        </ul>
        <div style="display:flex;align-items:center;gap:8px;margin-left:20px">
            <button class="hdr-icon" @click="searchOpen = true" title="{{ __('nav.search') }}">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
            {{-- Language Switcher --}}
            <div class="lang-sw">
                <svg class="lang-orn" width="24" height="32" viewBox="0 0 46 60" fill="none">
                    <path d="M46 5 L22 5" stroke="#6B522B" stroke-width="1.5"/>
                    <path d="M22 5 C22 10 18 12 16 9 C14 6 18 3 20 5" stroke="#6B522B" stroke-width="1.2" fill="none"/>
                    <path d="M22 5 C12 5 10 15 2 30 C10 45 12 55 22 55" stroke="#6B522B" stroke-width="1.5" fill="none"/>
                    <path d="M46 55 L22 55" stroke="#6B522B" stroke-width="1.5"/>
                    <path d="M22 55 C22 50 18 48 16 51 C14 54 18 57 20 55" stroke="#6B522B" stroke-width="1.2" fill="none"/>
                    <circle cx="14" cy="30" r="1" fill="#6B522B"/>
                    <path d="M14 27 C16.5 27 16.5 33 14 33 C11.5 33 11.5 27 14 27 Z" stroke="#6B522B" stroke-width="1" fill="none"/>
                    <path d="M11 30 C11 27.5 17 27.5 17 30 C17 32.5 11 32.5 11 30 Z" stroke="#6B522B" stroke-width="1" fill="none"/>
                </svg>
                <div class="lang-mid">
                    <div class="lang-border"></div>
                    <div class="lang-text">
                        <a href="{{ route('lang.switch', 'vi') }}" class="lang-opt{{ app()->getLocale() === 'vi' ? ' on' : '' }}">VN</a>
                        <span class="lang-div">|</span>
                        <a href="{{ route('lang.switch', 'en') }}" class="lang-opt{{ app()->getLocale() === 'en' ? ' on' : '' }}">EN</a>
                    </div>
                </div>
                <svg class="lang-orn" width="24" height="32" viewBox="0 0 46 60" fill="none">
                    <path d="M0 5 L24 5" stroke="#6B522B" stroke-width="1.5"/>
                    <path d="M24 5 C24 10 28 12 30 9 C32 6 28 3 26 5" stroke="#6B522B" stroke-width="1.2" fill="none"/>
                    <path d="M24 5 C34 5 36 15 44 30 C36 45 34 55 24 55" stroke="#6B522B" stroke-width="1.5" fill="none"/>
                    <path d="M0 55 L24 55" stroke="#6B522B" stroke-width="1.5"/>
                    <path d="M24 55 C24 50 28 48 30 51 C32 54 28 57 26 55" stroke="#6B522B" stroke-width="1.2" fill="none"/>
                    <circle cx="32" cy="30" r="1" fill="#6B522B"/>
                    <path d="M32 27 C34.5 27 34.5 33 32 33 C29.5 33 29.5 27 32 27 Z" stroke="#6B522B" stroke-width="1" fill="none"/>
                    <path d="M29 30 C29 27.5 35 27.5 35 30 C35 32.5 29 32.5 29 30 Z" stroke="#6B522B" stroke-width="1" fill="none"/>
                </svg>
            </div>
        </div>
    </div>
</header>
<div class="hdr-spacer" id="hdrSpacer"></div>
<script>
(function(){
    function syncSpacer(){
        var h=document.querySelector('.hdr'),s=document.getElementById('hdrSpacer');
        if(h&&s) s.style.height=h.offsetHeight+'px';
    }
    syncSpacer();
    window.addEventListener('resize',syncSpacer);
    window.addEventListener('load',syncSpacer);
})();
</script>

{{-- Search Overlay --}}
<div class="srch-ov" x-show="searchOpen" x-transition.opacity @click="searchOpen = false" style="display:none">
    <div class="srch-box" @click.stop>
        <div class="srch-close">
            <button @click="searchOpen = false">
                {{ __('nav.close') }}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="srch-input-w">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--ink3)" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input placeholder="{{ __('nav.search_placeholder') }}" x-model="query" />
        </div>
        <div class="srch-sugg-title">{{ __('nav.search_popular') }}</div>
        <div class="srch-sugg">
            @foreach(__('nav.search_pills') as $s)
                <button class="srch-pill" @click="query = '{{ $s }}'; searchOpen = false">{{ $s }}</button>
            @endforeach
        </div>
    </div>
</div>
