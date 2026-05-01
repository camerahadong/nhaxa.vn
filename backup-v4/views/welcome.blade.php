@extends('layouts.app')

@section('title', 'NHA XÁ — Lụa Tơ Tằm Chính Gốc Làng Nghề Nha Xá')

@section('styles')
/* ═══════════════════════════════════
   TOP BAR — Premium dark
   ═══════════════════════════════════ */
.ubar{
    background:#292420;position:relative;overflow:hidden;
    padding:9px 32px;font-size:11px;letter-spacing:.4px;
    display:flex;justify-content:space-between;align-items:center;
}
.ubar::before{
    content:'';position:absolute;inset:0;
    background:repeating-linear-gradient(90deg,transparent,transparent 120px,rgba(255,255,255,.015) 120px,rgba(255,255,255,.015) 121px);
    pointer-events:none;
}
.ubar-l{display:flex;gap:16px}
.ubar a{
    color:rgba(255,255,255,.5);font-weight:400;
    transition:color .2s;position:relative;z-index:1;
}
.ubar a:hover{color:rgba(255,255,255,.85)}
.ubar-c{
    text-align:center;flex:1;color:rgba(255,255,255,.6);
    position:relative;z-index:1;
}
.ubar-c b{color:#D4B896;font-weight:600}
.ubar-r{display:flex;gap:16px;align-items:center}
@media(max-width:768px){
    .ubar{padding:7px 16px;font-size:10px}
    .ubar-l{display:none}
    .ubar-r a:first-child{display:none}
}

/* ═══════════════════════════════════
   HEADER — Two-tier: Logo row + Nav row
   ═══════════════════════════════════ */
.hdr{
    position:sticky;top:0;z-index:100;
    background:var(--bg);
    transition:all .35s cubic-bezier(.4,0,.2,1);
}
.hdr.s{
    background:rgba(247,245,242,.97);
    backdrop-filter:blur(12px);
    box-shadow:0 1px 0 var(--border),0 4px 20px rgba(26,23,21,.04);
}

/* Logo row */
.hdr-logo-row{
    display:flex;align-items:center;justify-content:center;
    padding:20px 32px 14px;position:relative;
    max-width:1400px;margin:0 auto;
}
.hdr.s .hdr-logo-row{padding:12px 32px 8px}

.hdr-ham{
    position:absolute;left:16px;
    background:none;border:none;color:var(--ink3);
    padding:8px;display:none;
}
@media(max-width:768px){.hdr-ham{display:block}}
.hdr-mob-search{
    position:absolute;right:16px;
    background:none;border:none;color:var(--ink3);padding:8px;display:none;
}
@media(max-width:768px){.hdr-mob-search{display:block}}

.hdr-logo{
    text-align:center;cursor:pointer;
    display:flex;flex-direction:column;align-items:center;
    position:relative;transition:transform .3s;
}
.hdr-logo:hover{transform:scale(1.015)}

/* Decorative silk threads flanking logo */
.logo-thread{
    position:absolute;top:50%;width:80px;height:1px;
    display:flex;flex-direction:column;gap:3px;
    transform:translateY(-50%);
}
.logo-thread.left{right:calc(100% + 20px)}
.logo-thread.right{left:calc(100% + 20px)}
@media(max-width:768px){.logo-thread{display:none}}
.thread-line{height:1px;border-radius:1px}
.logo-thread.left .thread-line{background:linear-gradient(to left,var(--ink4),transparent)}
.logo-thread.right .thread-line{background:linear-gradient(to right,var(--ink4),transparent)}

.hdr-logo h1{
    font-family:'Fraunces',serif;font-size:32px;font-weight:400;
    color:var(--ink);letter-spacing:2px;line-height:1;
}
.hdr.s .hdr-logo h1{font-size:24px;letter-spacing:1.5px}
@media(max-width:768px){.hdr-logo h1{font-size:26px}}
.hdr-logo .logo-sub{
    font-size:8px;letter-spacing:5px;text-transform:uppercase;
    color:var(--ink3);font-weight:500;margin-top:5px;
    display:flex;align-items:center;gap:8px;
}
.hdr.s .hdr-logo .logo-sub{font-size:7px;margin-top:3px}
.logo-sub-dot{width:3px;height:3px;border-radius:50%;background:var(--accent);opacity:.6}

/* Nav row */
.hdr-nav-row{
    display:flex;align-items:center;justify-content:center;
    padding:0 32px 0;max-width:1400px;margin:0 auto;
    position:relative;
}
.hdr-nav-row::before{
    content:'';position:absolute;top:0;left:32px;right:32px;
    height:1px;
    background:linear-gradient(90deg,transparent 0%,var(--border) 15%,var(--border) 85%,transparent 100%);
}
@media(max-width:768px){.hdr-nav-row{display:none}}

.hdr-nav{
    display:flex;align-items:center;gap:0;list-style:none;
    padding:10px 0;
}
.hdr-nav li{
    font-size:11.5px;font-weight:500;letter-spacing:1.2px;
    text-transform:uppercase;color:var(--ink3);cursor:pointer;
    padding:6px 22px;transition:color .25s;position:relative;
}
.hdr-nav li::after{
    content:'';position:absolute;bottom:2px;left:22px;right:22px;
    height:1.5px;background:var(--accent);
    transform:scaleX(0);transform-origin:center;
    transition:transform .3s cubic-bezier(.4,0,.2,1);
}
.hdr-nav li:hover{color:var(--ink)}
.hdr-nav li:hover::after{transform:scaleX(1)}
.hdr-nav li a{color:inherit;text-decoration:none}

/* Dot separators between nav items */
.nav-sep{
    width:3px;height:3px;border-radius:50%;
    background:var(--border);flex-shrink:0;
}

/* Nav icons */
.hdr-icon{
    width:34px;height:34px;border-radius:50%;display:flex;
    align-items:center;justify-content:center;
    transition:all .25s;color:var(--ink3);background:transparent;border:none;
}
.hdr-icon:hover{background:var(--accent-bg);color:var(--ink)}

/* B2B button */
.hdr-b2b{
    margin-left:16px;padding:7px 16px;border-radius:6px;
    font-size:10.5px;font-weight:600;letter-spacing:.8px;
    text-transform:uppercase;
    background:var(--ink);color:var(--bg);border:none;
    transition:all .25s;
}
.hdr-b2b:hover{background:var(--accent)}

/* ═══════════════════════════════════
   SEARCH OVERLAY (fullscreen)
   ═══════════════════════════════════ */
.srch-ov{
    position:fixed;inset:0;z-index:999;
    background:rgba(26,23,21,.4);
    backdrop-filter:blur(6px);
    display:flex;align-items:flex-start;justify-content:center;
    padding-top:12vh;
    animation:fadeIn .25s ease;
}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes slideDown{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
.srch-box{
    background:var(--white);border-radius:20px;
    width:90%;max-width:640px;padding:32px;
    box-shadow:0 24px 64px rgba(26,23,21,.15);
    animation:slideDown .3s ease;
}
.srch-close{display:flex;justify-content:flex-end;margin-bottom:16px}
.srch-close button{
    background:none;border:none;font-size:14px;
    color:var(--ink3);font-family:'Libre Franklin',sans-serif;font-weight:500;
    display:flex;align-items:center;gap:6px;transition:color .2s;
}
.srch-close button:hover{color:var(--ink)}
.srch-input-w{
    border-bottom:2px solid var(--ink);padding-bottom:12px;
    display:flex;align-items:center;gap:12px;margin-bottom:24px;
}
.srch-input-w input{
    flex:1;border:none;outline:none;font-size:24px;
    font-family:'Fraunces',serif;font-weight:300;
    color:var(--ink);background:transparent;
}
.srch-input-w input::placeholder{color:var(--ink4)}
.srch-sugg-title{
    font-size:10px;letter-spacing:2px;text-transform:uppercase;
    color:var(--ink3);font-weight:600;margin-bottom:12px;
}
.srch-sugg{display:flex;flex-wrap:wrap;gap:8px}
.srch-pill{
    padding:8px 16px;border-radius:100px;font-size:13px;
    color:var(--ink2);background:var(--bg);border:none;
    font-family:'Libre Franklin',sans-serif;font-weight:400;
    transition:all .2s;
}
.srch-pill:hover{background:var(--accent-bg);color:var(--accent)}

/* ═══════════════════════════════════
   HERITAGE BLOCK
   ═══════════════════════════════════ */
.heritage{
    max-width:1400px;margin:0 auto;padding:56px 32px 48px;
    text-align:center;
}
@media(max-width:640px){.heritage{padding:36px 16px 32px}}
.heritage-label{text-align:center;margin-bottom:12px}
.heritage-label span{
    display:inline-block;font-size:10px;letter-spacing:3px;
    text-transform:uppercase;font-weight:600;color:var(--accent);
    padding:6px 16px;border:1px solid rgba(107,124,94,.2);
    border-radius:100px;background:var(--accent-bg);
}
.heritage-heading{
    font-family:'Fraunces',serif;font-size:36px;font-weight:400;
    color:var(--ink);line-height:1.25;margin-bottom:10px;
    letter-spacing:-.5px;
}
@media(max-width:640px){.heritage-heading{font-size:26px}}
.heritage-heading em{font-style:italic;color:var(--accent)}
.heritage-sub{
    font-size:15px;color:var(--ink3);font-weight:300;
    max-width:520px;margin:0 auto 36px;
}
.ht-row{
    display:flex;gap:48px;align-items:flex-start;text-align:left;
}
@media(max-width:960px){.ht-row{flex-direction:column;gap:32px}}
.ht-imgs{
    flex:0 0 48%;position:relative;display:grid;
    grid-template-columns:1fr 1fr;gap:12px;min-height:380px;
}
@media(max-width:640px){.ht-imgs{min-height:280px}}
.ht-img{border-radius:12px;overflow:hidden;position:relative}
.ht-img-inner{position:absolute;inset:0;transition:transform .6s cubic-bezier(.4,0,.2,1)}
.ht-img:hover .ht-img-inner{transform:scale(1.04)}
.ht-img-cap{
    position:absolute;bottom:10px;left:10px;right:10px;
    font-size:10px;color:rgba(255,255,255,.7);font-weight:500;
    letter-spacing:.5px;z-index:2;
}
.ht-img-1{grid-row:1/3;border-radius:12px}
.ht-img-2{border-radius:12px}
.ht-img-3{border-radius:12px}
.ht-stat{
    position:absolute;bottom:16px;right:-20px;
    background:var(--white);border-radius:12px;padding:14px 18px;
    box-shadow:0 8px 28px rgba(26,23,21,.1);
    border:1px solid var(--border);z-index:5;
    display:flex;flex-direction:column;align-items:center;
    animation:float 3s ease-in-out infinite;
}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
.ht-stat-num{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--accent);line-height:1}
.ht-stat-label{font-size:9px;color:var(--ink4);font-weight:500;letter-spacing:1px;text-transform:uppercase;margin-top:3px}
.ht-text{flex:1}
.ht-text h3{
    font-family:'Fraunces',serif;font-size:24px;font-weight:400;
    color:var(--ink);margin-bottom:16px;line-height:1.3;
}
.ht-text p{
    font-size:14px;color:var(--ink3);line-height:1.8;
    font-weight:300;margin-bottom:12px;
}
.ht-feats{display:flex;gap:12px;margin:24px 0;flex-wrap:wrap}
.hf-card{
    flex:1;min-width:120px;padding:16px;border-radius:12px;
    background:var(--white);border:1px solid var(--border);
    text-align:center;transition:all .3s;
}
.hf-card:hover{border-color:rgba(107,124,94,.2);box-shadow:0 4px 16px rgba(26,23,21,.06)}
.hf-icon{
    width:36px;height:36px;border-radius:10px;
    background:var(--accent-bg);color:var(--accent);
    display:flex;align-items:center;justify-content:center;
    margin:0 auto 8px;
}
.hf-name{font-size:12px;font-weight:600;color:var(--ink);margin-bottom:2px}
.hf-desc{font-size:10.5px;color:var(--ink4);font-weight:400}
.heritage-cta{
    display:inline-flex;align-items:center;gap:8px;
    padding:12px 24px;border-radius:var(--r);font-size:13px;
    font-weight:600;background:var(--accent);color:#fff;
    border:none;letter-spacing:.3px;transition:all .25s;
    font-family:'Libre Franklin',sans-serif;
}
.heritage-cta:hover{background:var(--ink);transform:translateY(-1px);box-shadow:0 4px 16px rgba(107,124,94,.2)}
.heritage-divider{max-width:1400px;margin:0 auto;padding:0 32px}
.heritage-divider-line{height:1px;background:linear-gradient(90deg,transparent,var(--border),transparent)}

/* ═══════════════════════════════════
   HERO — Bento Grid
   ═══════════════════════════════════ */
.hero{max-width:1400px;margin:0 auto;padding:48px 32px}
@media(max-width:640px){.hero{padding:32px 16px}}
.hero-top{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:28px;flex-wrap:wrap;gap:16px}
.hero-tag{
    font-size:11px;letter-spacing:2px;text-transform:uppercase;
    color:var(--accent);font-weight:600;margin-bottom:8px;
}
.hero-h{
    font-family:'Fraunces',serif;font-size:40px;font-weight:400;
    color:var(--ink);line-height:1.15;letter-spacing:-.5px;
}
@media(max-width:640px){.hero-h{font-size:28px}}
.hero-h i{font-style:italic;color:var(--accent)}
.hero-desc{
    max-width:340px;font-size:14px;color:var(--ink3);
    line-height:1.7;font-weight:300;
}
.hero-desc a{color:var(--accent);font-weight:600;transition:color .2s}
.hero-desc a:hover{color:var(--ink)}
.bento{
    display:grid;grid-template-columns:1.4fr 1fr 1fr;
    grid-template-rows:200px 200px;gap:12px;
}
@media(max-width:900px){.bento{grid-template-columns:1fr 1fr;grid-template-rows:auto}}
@media(max-width:500px){.bento{grid-template-columns:1fr;grid-template-rows:auto}}
.bento-item{
    position:relative;border-radius:14px;overflow:hidden;
    cursor:pointer;transition:all .35s cubic-bezier(.4,0,.2,1);
    min-height:180px;
}
.bento-item:first-child{grid-row:1/3}
@media(max-width:900px){.bento-item:first-child{grid-row:auto}}
/* 5th item spans bottom-right if present */
.bento-item:nth-child(5){min-height:180px}
.bento-item:hover{transform:translateY(-3px);box-shadow:0 14px 44px rgba(26,23,21,.1)}
.bento-bg{position:absolute;inset:0;transition:transform .6s cubic-bezier(.4,0,.2,1)}
.bento-item:hover .bento-bg{transform:scale(1.04)}
.bento-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(26,23,21,.55) 0%,rgba(26,23,21,.05) 50%)}
.bento-content{position:absolute;bottom:0;left:0;right:0;padding:20px;z-index:2}
.bento-tag{
    display:inline-block;padding:3px 10px;border-radius:4px;
    font-size:9px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;
    background:rgba(255,255,255,.15);color:rgba(255,255,255,.85);
    backdrop-filter:blur(4px);border:1px solid rgba(255,255,255,.1);margin-bottom:8px;
}
.bento-name{font-family:'Fraunces',serif;font-size:18px;font-weight:400;color:#fff;line-height:1.3;margin-bottom:6px}
.bento-item:first-child .bento-name{font-size:24px}
.bento-meta{display:flex;align-items:baseline;gap:6px;flex-wrap:wrap}
.bento-price{font-size:15px;font-weight:700;color:#fff}
.bento-old{font-size:11px;color:rgba(255,255,255,.5);text-decoration:line-through}
.bento-store{font-size:11px;color:rgba(255,255,255,.5);font-weight:400}
.bento-arrow{
    position:absolute;top:14px;right:14px;width:32px;height:32px;
    border-radius:50%;background:rgba(255,255,255,.12);backdrop-filter:blur(4px);
    border:1px solid rgba(255,255,255,.08);color:#fff;
    display:flex;align-items:center;justify-content:center;
    opacity:0;transform:translateY(4px);transition:all .25s;z-index:3;
}
.bento-item:hover .bento-arrow{opacity:1;transform:translateY(0)}

/* ═══════════════════════════════════
   CATEGORIES
   ═══════════════════════════════════ */
.cats{
    position:sticky;top:0;z-index:35;
    background:var(--bg);border-bottom:1px solid var(--border);
    padding:0 32px;
}
.cats-in{
    max-width:1400px;margin:0 auto;
    display:flex;gap:0;overflow-x:auto;scrollbar-width:none;
    -webkit-overflow-scrolling:touch;
}
.cats-in::-webkit-scrollbar{display:none}
.cat-pill{
    padding:14px 20px;font-size:12.5px;font-weight:500;
    color:var(--ink3);background:none;border:none;
    white-space:nowrap;transition:color .2s;
    font-family:'Libre Franklin',sans-serif;
    position:relative;letter-spacing:.3px;
}
.cat-pill::after{
    content:'';position:absolute;bottom:0;left:20px;right:20px;
    height:2px;background:var(--accent);transform:scaleX(0);
    transition:transform .3s cubic-bezier(.4,0,.2,1);
}
.cat-pill:hover{color:var(--ink2)}
.cat-pill.on{color:var(--accent);font-weight:600}
.cat-pill.on::after{transform:scaleX(1)}

/* ═══════════════════════════════════
   PRODUCTS GRID
   ═══════════════════════════════════ */
.ps{max-width:1400px;margin:0 auto;padding:40px 32px 48px;background:var(--bg)}
@media(max-width:600px){.ps{padding:24px 16px 32px}}
.ps-hd{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:14px}
.ps-ttl{font-family:'Fraunces',serif;font-size:24px;font-weight:400;color:var(--ink)}
.ps-lb{font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:var(--accent);font-weight:600;margin-bottom:4px}
.tbs{display:flex;gap:2px;border:1px solid var(--border);border-radius:var(--r);padding:2px;background:var(--white)}
.tb{
    padding:7px 18px;font-size:12px;font-weight:500;
    color:var(--ink3);background:transparent;border:none;
    border-radius:6px;transition:all .2s;white-space:nowrap;
    font-family:'Libre Franklin',sans-serif;
}
.tb:hover{color:var(--ink2)}
.tb.on{background:var(--ink);color:var(--white);font-weight:600}

@keyframes card{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}

.pg{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
@media(max-width:1024px){.pg{grid-template-columns:repeat(3,1fr)}}
@media(max-width:640px){.pg{grid-template-columns:repeat(2,1fr);gap:10px}}

.pc{
    background:var(--white);border-radius:12px;overflow:hidden;
    border:1px solid var(--border);
    transition:all .3s cubic-bezier(.4,0,.2,1);cursor:pointer;
}
.pc:hover{transform:translateY(-3px);box-shadow:0 12px 36px rgba(26,23,21,.08);border-color:rgba(107,124,94,.2)}

.pi{position:relative;height:200px;overflow:hidden;display:flex;align-items:center;justify-content:center}
@media(max-width:640px){.pi{height:155px}}
.pi-bg{position:absolute;inset:0;transition:transform .5s cubic-bezier(.4,0,.2,1)}
.pc:hover .pi-bg{transform:scale(1.04)}
.pi-silk{position:relative;z-index:2;opacity:.18}
.pi-tag{position:absolute;top:8px;left:8px;padding:3px 8px;border-radius:4px;font-size:10px;font-weight:700;color:#fff;z-index:3}
.pi-bd{
    position:absolute;top:8px;right:8px;padding:3px 7px;border-radius:4px;
    font-size:9px;font-weight:600;color:var(--ink2);z-index:3;
    background:rgba(255,255,255,.88);backdrop-filter:blur(4px);
    border:1px solid var(--border);
}
.pi-ht{
    position:absolute;bottom:8px;right:8px;width:28px;height:28px;
    border-radius:50%;background:rgba(255,255,255,.88);border:none;
    display:flex;align-items:center;justify-content:center;
    font-size:12px;z-index:3;opacity:0;transform:translateY(3px);
    transition:all .22s;backdrop-filter:blur(4px);
}
.pc:hover .pi-ht{opacity:1;transform:translateY(0)}
.pi-ht:hover{background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.08);transform:scale(1.1)!important}

.pf{padding:12px 14px 14px}
.pf-st{font-size:10px;color:var(--ink4);font-weight:500;margin-bottom:3px;display:flex;align-items:center;gap:4px}
.pf-d{width:4px;height:4px;border-radius:50%;background:var(--accent2)}
.pf-nm{font-size:13px;font-weight:600;color:var(--ink);line-height:1.4;margin-bottom:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:36px}
.pf-pr{display:flex;align-items:baseline;gap:6px;margin-bottom:8px}
.pf-p{font-size:15px;font-weight:700;color:var(--ink)}
.pf-po{font-size:11px;color:var(--ink4);text-decoration:line-through}
.pf-ft{display:flex;align-items:center;justify-content:space-between}
.pf-rt{display:flex;align-items:center;gap:3px;font-size:10.5px;color:var(--ink2)}
.pf-s{color:#C4993B;font-size:10px}
.pf-rv{color:var(--ink4);font-size:10px}
.pf-ct{
    padding:5px 11px;border-radius:5px;font-size:10.5px;font-weight:600;
    background:var(--accent-bg);color:var(--accent);
    border:1px solid rgba(107,124,94,.15);
    font-family:'Libre Franklin',sans-serif;transition:all .2s;
}
.pf-ct:hover{background:var(--accent);color:#fff;border-color:var(--accent)}

.va{display:flex;justify-content:center;margin-top:32px}
.va-b{
    display:inline-flex;align-items:center;gap:8px;
    padding:12px 32px;border-radius:var(--r);font-size:13px;font-weight:600;
    color:var(--ink);background:var(--white);
    border:1.5px solid var(--border2);
    font-family:'Libre Franklin',sans-serif;transition:all .25s;
}
.va-b:hover{border-color:var(--accent);color:var(--accent);box-shadow:0 4px 16px rgba(107,124,94,.1);transform:translateY(-1px)}
.va-b .ar{transition:transform .25s}
.va-b:hover .ar{transform:translateX(3px)}

/* ═══════════════════════════════════
   FLASH SALE
   ═══════════════════════════════════ */
.flash{padding:48px 32px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.flash{padding:28px 16px}}
.flash-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:14px}
.flash-hd-left{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.flash-badge{
    display:inline-flex;align-items:center;gap:6px;
    padding:6px 14px;border-radius:8px;
    background:#C0392B;color:#fff;
    font-size:12px;font-weight:700;letter-spacing:.5px;
    animation:pulse 2s ease-in-out infinite;
}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.8}}
.flash-timer{display:flex;gap:6px;align-items:center}
.flash-unit{
    display:flex;flex-direction:column;align-items:center;
    background:var(--ink);border-radius:8px;padding:6px 10px;min-width:44px;
}
.flash-unit-num{font-size:18px;font-weight:700;color:var(--white);font-variant-numeric:tabular-nums}
.flash-unit-lbl{font-size:8px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:1px;margin-top:1px}
.flash-colon{font-size:18px;font-weight:700;color:var(--ink3);margin:0 -2px}
.flash-scroll{
    display:flex;gap:14px;overflow-x:auto;
    scroll-snap-type:x mandatory;scrollbar-width:none;
    -webkit-overflow-scrolling:touch;padding-bottom:4px;
}
.flash-scroll::-webkit-scrollbar{display:none}
.flash-card{
    flex:0 0 200px;scroll-snap-align:start;
    background:var(--white);border:1px solid var(--border);
    border-radius:12px;overflow:hidden;cursor:pointer;
    transition:all .3s cubic-bezier(.4,0,.2,1);position:relative;
}
@media(max-width:640px){.flash-card{flex:0 0 170px}}
.flash-card:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(26,23,21,.08);border-color:rgba(192,57,43,.15)}
.flash-img{height:140px;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center}
@media(max-width:640px){.flash-img{height:120px}}
.flash-img-bg{position:absolute;inset:0;transition:transform .5s}
.flash-card:hover .flash-img-bg{transform:scale(1.04)}
.flash-discount{
    position:absolute;top:8px;left:8px;padding:3px 8px;
    border-radius:5px;font-size:10.5px;font-weight:700;
    background:#C0392B;color:#fff;z-index:2;
}
.flash-silk{position:relative;z-index:2;opacity:.15}
.flash-body{padding:10px 12px 12px}
.flash-name{
    font-size:12px;font-weight:600;color:var(--ink);
    line-height:1.35;margin-bottom:5px;
    display:-webkit-box;-webkit-line-clamp:2;
    -webkit-box-orient:vertical;overflow:hidden;min-height:32px;
}
.flash-prices{display:flex;align-items:baseline;gap:6px}
.flash-price{font-size:15px;font-weight:700;color:#C0392B}
.flash-old{font-size:11px;color:var(--ink4);text-decoration:line-through}

/* ═══════════════════════════════════
   CATEGORY BLOCKS
   ═══════════════════════════════════ */
.catblocks{padding:0 32px 48px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.catblocks{padding:0 16px 32px}}
.cb{
    display:flex;gap:16px;margin-bottom:28px;
    background:var(--white);border:1px solid var(--border);
    border-radius:16px;overflow:hidden;transition:border-color .3s;
}
.cb:hover{border-color:rgba(107,124,94,.15)}
@media(max-width:900px){.cb{flex-direction:column}}
.cb-banner{
    flex:0 0 220px;position:relative;overflow:hidden;
    display:flex;flex-direction:column;justify-content:flex-end;
    padding:24px;min-height:280px;
}
@media(max-width:900px){.cb-banner{min-height:160px;flex:none}}
.cb-banner-bg{position:absolute;inset:0;transition:transform .6s cubic-bezier(.4,0,.2,1)}
.cb:hover .cb-banner-bg{transform:scale(1.04)}
.cb-banner-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(26,23,21,.6) 0%,rgba(26,23,21,.1) 50%)}
.cb-banner-content{position:relative;z-index:2}
.cb-banner h3{font-family:'Fraunces',serif;font-size:22px;font-weight:400;color:#fff;line-height:1.25;margin-bottom:6px}
.cb-banner p{font-size:11.5px;color:rgba(255,255,255,.6);font-weight:300;line-height:1.5;margin-bottom:14px}
.cb-banner-cta{
    display:inline-flex;align-items:center;gap:6px;
    font-size:11px;font-weight:600;color:#fff;
    padding:7px 14px;border-radius:6px;
    background:rgba(255,255,255,.15);backdrop-filter:blur(4px);
    border:1px solid rgba(255,255,255,.15);
    font-family:'Libre Franklin',sans-serif;transition:all .25s;
}
.cb-banner-cta:hover{background:rgba(255,255,255,.25)}
.cb-grid{flex:1;display:grid;grid-template-columns:repeat(4,1fr);gap:0;padding:12px}
@media(max-width:1100px){.cb-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:700px){.cb-grid{grid-template-columns:repeat(2,1fr)}}
.cb-item{padding:10px;border-radius:10px;cursor:pointer;transition:all .25s;text-align:center}
.cb-item:hover{background:var(--bg)}
.cb-item-img{height:100px;border-radius:8px;overflow:hidden;position:relative;margin-bottom:8px}
@media(max-width:640px){.cb-item-img{height:80px}}
.cb-item-img-bg{position:absolute;inset:0;transition:transform .4s}
.cb-item:hover .cb-item-img-bg{transform:scale(1.05)}
.cb-item-silk{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;opacity:.12}
.cb-item-name{font-size:11.5px;font-weight:600;color:var(--ink);line-height:1.3;margin-bottom:3px;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden}
.cb-item-price{font-size:12.5px;font-weight:700;color:var(--accent)}

/* ═══════════════════════════════════
   STORES
   ═══════════════════════════════════ */
.stores{padding:52px 0 56px;background:var(--white);border-top:1px solid var(--border);border-bottom:1px solid var(--border)}
.stores-hd{max-width:1400px;margin:0 auto;padding:0 32px;display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px}
.stores-hd-right{display:flex;align-items:center;gap:12px}
.stores-count{font-size:12px;color:var(--ink3);font-weight:400}
.stores-all{
    font-size:12.5px;font-weight:600;color:var(--accent);
    display:inline-flex;align-items:center;gap:5px;
    transition:color .2s;border:none;background:none;
    font-family:'Libre Franklin',sans-serif;
}
.stores-all:hover{color:var(--ink)}
.stores-all .ar{transition:transform .2s}
.stores-all:hover .ar{transform:translateX(3px)}
.stores-track{
    display:flex;gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;
    -webkit-overflow-scrolling:touch;scrollbar-width:none;
    padding:0 32px 8px;max-width:1400px;margin:0 auto;
}
.stores-track::-webkit-scrollbar{display:none}
.st-card{
    flex:0 0 340px;scroll-snap-align:start;
    background:var(--white);border:1px solid var(--border);
    border-radius:14px;overflow:hidden;
    transition:all .35s cubic-bezier(.4,0,.2,1);cursor:pointer;position:relative;
}
@media(max-width:640px){.st-card{flex:0 0 280px}}
.st-card:hover{transform:translateY(-4px);box-shadow:0 12px 40px rgba(26,23,21,.09);border-color:rgba(107,124,94,.2)}
.st-banner{height:100px;position:relative;overflow:hidden;display:flex;align-items:flex-end;padding:14px 16px}
.st-banner-bg{position:absolute;inset:0;transition:transform .5s cubic-bezier(.4,0,.2,1)}
.st-card:hover .st-banner-bg{transform:scale(1.04)}
.st-banner-pattern{
    position:absolute;inset:0;opacity:.06;
    background-image:
        repeating-linear-gradient(45deg,transparent,transparent 12px,rgba(255,255,255,.8) 12px,rgba(255,255,255,.8) 13px),
        repeating-linear-gradient(-45deg,transparent,transparent 12px,rgba(255,255,255,.8) 12px,rgba(255,255,255,.8) 13px);
}
.st-banner-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.35),transparent 60%)}
.st-gen{position:relative;z-index:2;font-size:10px;color:rgba(255,255,255,.8);font-weight:500;letter-spacing:.5px;display:flex;align-items:center;gap:5px}
.st-gen-icon{width:16px;height:16px;border-radius:50%;background:rgba(255,255,255,.2);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;font-size:8px;color:#fff}
.st-avatar{
    width:52px;height:52px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    position:absolute;top:-26px;right:16px;
    box-shadow:0 4px 12px rgba(26,23,21,.1);z-index:3;
}
.st-body{padding:20px 16px 16px;position:relative}
.st-name{font-family:'Fraunces',serif;font-size:18px;font-weight:400;color:var(--ink);margin-bottom:4px;line-height:1.3;padding-right:48px}
.st-since{font-size:10.5px;color:var(--ink4);margin-bottom:12px;font-weight:400}
.st-badges{display:flex;flex-wrap:wrap;gap:4px;margin-bottom:12px}
.st-badge{padding:3px 8px;border-radius:4px;font-size:9.5px;font-weight:600;letter-spacing:.3px}
.st-badge:nth-child(odd){background:var(--accent-bg);color:var(--accent)}
.st-badge:nth-child(even){background:var(--warm-bg);color:var(--warm)}
.st-spec{font-size:12px;color:var(--ink2);margin-bottom:14px;line-height:1.5;font-weight:300}
.st-spec b{font-weight:500;color:var(--ink)}
.st-stats{display:flex;gap:16px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--border)}
.st-stat{display:flex;flex-direction:column;gap:1px}
.st-stat-val{font-size:15px;font-weight:700;color:var(--ink)}
.st-stat-lbl{font-size:9.5px;color:var(--ink4);font-weight:400;letter-spacing:.3px}
.st-foot{display:flex;align-items:center;justify-content:space-between}
.st-rating{display:flex;align-items:center;gap:4px;font-size:12px;color:var(--ink2)}
.st-rating-stars{color:#C4993B;font-size:11px;letter-spacing:.5px}
.st-rating-count{color:var(--ink4);font-size:10.5px}
.st-cta{
    padding:7px 16px;border-radius:var(--r);font-size:11.5px;font-weight:600;
    background:var(--ink);color:var(--bg);border:none;
    font-family:'Libre Franklin',sans-serif;transition:all .25s;
    display:inline-flex;align-items:center;gap:5px;letter-spacing:.3px;
}
.st-cta:hover{background:var(--accent);color:var(--white)}

/* ═══════════════════════════════════
   TRUST STRIP
   ═══════════════════════════════════ */
.trust{background:var(--ink);position:relative;overflow:hidden;padding:44px 32px}
.trust::before{
    content:'';position:absolute;inset:0;
    background:
        repeating-linear-gradient(90deg,transparent,transparent 200px,rgba(255,255,255,.01) 200px,rgba(255,255,255,.01) 201px),
        repeating-linear-gradient(0deg,transparent,transparent 200px,rgba(255,255,255,.01) 200px,rgba(255,255,255,.01) 201px);
    pointer-events:none;
}
.trust-in{max-width:1400px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:32px;position:relative;z-index:1}
@media(max-width:900px){.trust-in{grid-template-columns:repeat(2,1fr);gap:24px}}
@media(max-width:500px){.trust-in{grid-template-columns:1fr;gap:20px}}
.trust-item{display:flex;align-items:flex-start;gap:14px}
.trust-icon{
    width:44px;height:44px;border-radius:12px;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;
    background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06);
    transition:all .3s;
}
.trust-item:hover .trust-icon{background:rgba(107,124,94,.25);border-color:rgba(107,124,94,.3);transform:scale(1.05)}
.trust-text h4{font-size:14px;font-weight:600;color:var(--white);margin-bottom:3px;letter-spacing:.2px}
.trust-text p{font-size:12px;color:rgba(255,255,255,.4);font-weight:300;line-height:1.5}

/* ═══════════════════════════════════
   BLOG SECTION
   ═══════════════════════════════════ */
.blog{padding:52px 32px 56px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.blog{padding:32px 16px 40px}}
.blog-hd{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px}
.blog-all{
    font-size:12.5px;font-weight:600;color:var(--accent);
    display:inline-flex;align-items:center;gap:5px;
    transition:color .2s;border:none;background:none;
    font-family:'Libre Franklin',sans-serif;
}
.blog-all:hover{color:var(--ink)}
.blog-all .ar{transition:transform .2s}
.blog-all:hover .ar{transform:translateX(3px)}
.bl-feat{
    display:flex;background:var(--white);
    border:1px solid var(--border);border-radius:16px;
    overflow:hidden;cursor:pointer;
    transition:all .35s cubic-bezier(.4,0,.2,1);margin-bottom:20px;
}
.bl-feat:hover{box-shadow:0 14px 44px rgba(26,23,21,.09);border-color:rgba(107,124,94,.18);transform:translateY(-3px)}
@media(max-width:800px){.bl-feat{flex-direction:column}}
.bl-feat-img{flex:0 0 44%;position:relative;overflow:hidden;min-height:260px}
@media(max-width:800px){.bl-feat-img{min-height:200px;flex:none}}
.bl-bg{position:absolute;inset:0;transition:transform .6s cubic-bezier(.4,0,.2,1)}
.bl-feat:hover .bl-bg{transform:scale(1.04)}
.bl-cat{
    position:absolute;top:14px;left:14px;z-index:2;
    padding:5px 12px;border-radius:6px;font-size:10px;
    font-weight:600;letter-spacing:.8px;text-transform:uppercase;
    background:rgba(255,255,255,.9);color:var(--ink2);
    backdrop-filter:blur(4px);
}
.bl-read{
    position:absolute;top:14px;right:14px;z-index:2;
    padding:4px 10px;border-radius:5px;font-size:9px;
    font-weight:500;color:rgba(255,255,255,.75);
    background:rgba(26,23,21,.35);backdrop-filter:blur(4px);
}
.bl-feat-body{flex:1;padding:28px 32px;display:flex;flex-direction:column;justify-content:center}
@media(max-width:640px){.bl-feat-body{padding:20px}}
.bl-date{font-size:11px;color:var(--ink4);margin-bottom:10px;font-weight:400;letter-spacing:.3px;display:flex;align-items:center;gap:8px}
.bl-date-dot{width:3px;height:3px;border-radius:50%;background:var(--ink4)}
.bl-title{font-family:'Fraunces',serif;font-size:24px;font-weight:400;color:var(--ink);line-height:1.3;margin-bottom:12px;letter-spacing:-.3px;transition:color .2s}
@media(max-width:640px){.bl-feat-body .bl-title{font-size:20px}}
.bl-feat:hover .bl-title{color:var(--accent)}
.bl-excerpt{font-size:14px;color:var(--ink3);line-height:1.7;font-weight:300;margin-bottom:20px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.bl-foot{display:flex;align-items:center;justify-content:space-between;margin-top:auto}
.bl-author{display:flex;align-items:center;gap:8px}
.bl-author-av{
    width:28px;height:28px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:10px;font-weight:600;
}
.bl-author-name{font-size:11.5px;font-weight:500;color:var(--ink2)}
.bl-read-link{font-size:12px;font-weight:600;color:var(--accent);display:inline-flex;align-items:center;gap:5px;transition:gap .2s}
.bl-feat:hover .bl-read-link,.bl-sm:hover .bl-read-link{gap:8px}

.bl-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
@media(max-width:1024px){.bl-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.bl-grid{grid-template-columns:1fr;gap:12px}}
.bl-sm{
    background:var(--white);border:1px solid var(--border);
    border-radius:14px;overflow:hidden;cursor:pointer;
    transition:all .35s cubic-bezier(.4,0,.2,1);
    display:flex;flex-direction:column;
}
.bl-sm:hover{transform:translateY(-3px);box-shadow:0 10px 32px rgba(26,23,21,.08);border-color:rgba(107,124,94,.18)}
.bl-sm-img{position:relative;overflow:hidden;height:140px}
@media(max-width:600px){.bl-sm-img{height:120px}}
.bl-sm:hover .bl-bg{transform:scale(1.05)}
.bl-sm-img .bl-cat{position:absolute;top:10px;left:10px;z-index:2;padding:3px 8px;border-radius:4px;font-size:9px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;background:rgba(255,255,255,.88);color:var(--ink2);backdrop-filter:blur(4px)}
.bl-sm-body{padding:14px 14px 16px;display:flex;flex-direction:column;flex:1}
.bl-sm-body .bl-date{font-size:10px;color:var(--ink4);margin-bottom:6px;font-weight:400;letter-spacing:.3px}
.bl-sm-body .bl-title{font-family:'Fraunces',serif;font-size:15px;font-weight:400;color:var(--ink);line-height:1.35;margin-bottom:8px;letter-spacing:-.1px;transition:color .2s;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:40px}
.bl-sm:hover .bl-title{color:var(--accent)}
.bl-sm-body .bl-excerpt{font-size:12px;color:var(--ink3);line-height:1.6;font-weight:300;margin-bottom:12px;flex:1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.bl-sm-body .bl-foot{display:flex;align-items:center;justify-content:space-between;margin-top:auto}
.bl-sm .bl-author-av{width:22px;height:22px;font-size:8px}
.bl-sm .bl-author-name{font-size:10.5px}
.bl-sm .bl-read-link{font-size:10.5px}

/* ═══════════════════════════════════
   B2B CTA
   ═══════════════════════════════════ */
.b2b-cta{
    margin:0 32px 48px;max-width:1336px;margin-left:auto;margin-right:auto;
    background:var(--accent);border-radius:16px;position:relative;overflow:hidden;
    padding:40px 44px;display:flex;align-items:center;justify-content:space-between;
    gap:24px;flex-wrap:wrap;
}
@media(max-width:640px){.b2b-cta{padding:28px 20px;margin:0 16px 32px}}
.b2b-cta::before{
    content:'';position:absolute;inset:0;
    background:repeating-linear-gradient(120deg,transparent,transparent 40px,rgba(255,255,255,.04) 40px,rgba(255,255,255,.04) 41px);
    pointer-events:none;
}
.b2b-left{position:relative;z-index:1}
.b2b-left h3{font-family:'Fraunces',serif;font-size:24px;font-weight:400;color:var(--white);margin-bottom:6px;line-height:1.3}
@media(max-width:640px){.b2b-left h3{font-size:20px}}
.b2b-left p{font-size:13.5px;color:rgba(255,255,255,.7);font-weight:300;max-width:440px}
.b2b-btns{display:flex;gap:10px;flex-wrap:wrap;position:relative;z-index:1}
.b2b-btn{
    padding:12px 24px;border-radius:var(--r);font-size:13.5px;
    font-weight:600;font-family:'Libre Franklin',sans-serif;
    transition:all .25s;display:inline-flex;align-items:center;gap:7px;
    border:none;letter-spacing:.3px;
}
.b2b-btn.white{background:var(--white);color:var(--accent)}
.b2b-btn.white:hover{background:var(--bg);transform:translateY(-1px);box-shadow:0 4px 16px rgba(0,0,0,.12)}
.b2b-btn.ghost{background:rgba(255,255,255,.12);color:var(--white);border:1px solid rgba(255,255,255,.2)}
.b2b-btn.ghost:hover{background:rgba(255,255,255,.2)}

/* ═══════════════════════════════════
   PRESS STRIP
   ═══════════════════════════════════ */
.press{padding:36px 0;background:var(--white);border-top:1px solid var(--border);border-bottom:1px solid var(--border);overflow:hidden}
.press-label{text-align:center;font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:var(--ink4);font-weight:500;margin-bottom:20px}
.press-track{display:flex;gap:48px;align-items:center;animation:marquee 25s linear infinite;width:max-content}
@keyframes marquee{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.press-logo{flex-shrink:0;display:flex;align-items:center;gap:8px;font-size:15px;font-weight:700;color:var(--ink4);letter-spacing:.5px;white-space:nowrap;opacity:.45;transition:opacity .3s;cursor:default}
.press-logo:hover{opacity:.75}
.pl-dot{width:4px;height:4px;border-radius:50%;background:var(--ink4);opacity:.4}

/* ═══════════════════════════════════
   FOOTER
   ═══════════════════════════════════ */
.footer{background:var(--ink);position:relative;overflow:hidden}
.footer::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(135deg,transparent,transparent 80px,rgba(255,255,255,.008) 80px,rgba(255,255,255,.008) 81px);pointer-events:none}
.ft-top{max-width:1400px;margin:0 auto;padding:56px 32px 44px;display:grid;grid-template-columns:1.4fr 1fr 1fr 1.1fr;gap:40px;position:relative;z-index:1}
@media(max-width:960px){.ft-top{grid-template-columns:1fr 1fr;gap:32px}}
@media(max-width:600px){.ft-top{grid-template-columns:1fr;gap:28px;padding:40px 20px 32px}}
.ft-logo{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--white);letter-spacing:1.5px;margin-bottom:4px}
.ft-logo-sub{font-size:8px;letter-spacing:4px;text-transform:uppercase;color:rgba(255,255,255,.3);font-weight:500;margin-bottom:16px;display:flex;align-items:center;gap:6px}
.ft-logo-dot{width:3px;height:3px;border-radius:50%;background:rgba(255,255,255,.2)}
.ft-desc{font-size:13px;color:rgba(255,255,255,.4);line-height:1.7;font-weight:300;margin-bottom:20px;max-width:300px}
.ft-socials{display:flex;gap:8px}
.ft-soc{
    width:36px;height:36px;border-radius:10px;
    background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06);
    display:flex;align-items:center;justify-content:center;
    transition:all .25s;color:rgba(255,255,255,.5);
}
.ft-soc:hover{background:rgba(107,124,94,.3);border-color:rgba(107,124,94,.4);color:var(--white);transform:translateY(-2px)}
.ft-col h5{font-size:10.5px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);font-weight:600;margin-bottom:16px}
.ft-col a{display:block;font-size:13px;color:rgba(255,255,255,.55);padding:5px 0;font-weight:400;transition:all .2s;position:relative}
.ft-col a:hover{color:var(--white);padding-left:6px}
.ft-col a::before{content:'';position:absolute;left:-2px;top:50%;width:0;height:1px;background:var(--accent2);transition:width .25s;transform:translateY(-50%)}
.ft-col a:hover::before{width:10px;left:-14px}
.ft-contact-item{display:flex;align-items:flex-start;gap:10px;margin-bottom:14px}
.ft-contact-icon{width:32px;height:32px;border-radius:8px;flex-shrink:0;background:rgba(255,255,255,.05);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.4);margin-top:2px}
.ft-contact-text{font-size:12.5px;color:rgba(255,255,255,.5);line-height:1.6;font-weight:300}
.ft-contact-text strong{display:block;font-size:13px;font-weight:500;color:rgba(255,255,255,.7);margin-bottom:1px}
.ft-zalo{
    display:inline-flex;align-items:center;gap:8px;
    margin-top:6px;padding:8px 16px;border-radius:8px;
    background:rgba(0,132,255,.12);border:1px solid rgba(0,132,255,.15);
    font-size:12px;font-weight:600;color:#4DA6FF;transition:all .25s;
}
.ft-zalo:hover{background:rgba(0,132,255,.2);transform:translateY(-1px)}
.ft-div{max-width:1400px;margin:0 auto;padding:0 32px;position:relative;z-index:1}
.ft-div-line{height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.08) 20%,rgba(255,255,255,.08) 80%,transparent)}
.ft-bot{max-width:1400px;margin:0 auto;padding:20px 32px 28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;position:relative;z-index:1}
@media(max-width:600px){.ft-bot{padding:16px 20px 24px;flex-direction:column;text-align:center}}
.ft-copy{font-size:11.5px;color:rgba(255,255,255,.25);font-weight:300}
.ft-copy a{color:rgba(255,255,255,.35);transition:color .2s}
.ft-copy a:hover{color:rgba(255,255,255,.6)}
.ft-bot-links{display:flex;gap:20px}
.ft-bot-links a{font-size:11px;color:rgba(255,255,255,.3);font-weight:400;transition:color .2s}
.ft-bot-links a:hover{color:rgba(255,255,255,.6)}

/* Back to top */
.ft-btt{
    position:fixed;bottom:24px;right:24px;z-index:80;
    width:40px;height:40px;border-radius:12px;
    background:var(--ink);border:1px solid rgba(255,255,255,.1);
    display:flex;align-items:center;justify-content:center;
    color:rgba(255,255,255,.5);transition:all .25s;
    box-shadow:0 4px 16px rgba(0,0,0,.15);
    opacity:0;pointer-events:none;
}
.ft-btt.show{opacity:1;pointer-events:auto}
.ft-btt:hover{background:var(--accent);color:var(--white);border-color:var(--accent);transform:translateY(-2px)}

/* Mobile Menu */
.mob-ov{position:fixed;inset:0;z-index:999;background:rgba(26,23,21,.35);backdrop-filter:blur(3px);animation:fadeIn .2s}
.mob-p{
    position:absolute;top:0;left:0;bottom:0;width:300px;max-width:85vw;
    background:var(--white);padding:28px 24px;overflow-y:auto;
    box-shadow:4px 0 24px rgba(0,0,0,.06);animation:slideRight .3s ease;
}
@keyframes slideRight{from{transform:translateX(-100%)}to{transform:translateX(0)}}
.mob-hd{display:flex;justify-content:space-between;align-items:center;margin-bottom:32px}
.mob-hd h2{font-family:'Fraunces',serif;font-size:22px;font-weight:400;color:var(--ink)}
.mob-cl{background:none;border:none;font-size:18px;color:var(--ink3)}
.mob-lk{
    display:block;padding:14px 0;font-size:14px;color:var(--ink);
    font-weight:500;border-bottom:1px solid var(--border);
    letter-spacing:.5px;
}
.mob-lk:last-of-type{border-bottom:none}
.mob-cta{
    margin-top:24px;padding:13px;border-radius:var(--r);
    background:var(--accent);color:#fff;border:none;
    font-size:13px;font-weight:600;width:100%;
    font-family:'Libre Franklin',sans-serif;
}
@endsection

@section('content')
<div x-data="{ searchOpen: false, mobileMenu: false }">
    @include('home._header')
    @include('home._heritage')
    @include('home._hero')
    @include('home._categories')
    @include('home._products')
    @include('home._flash_sale')
    @include('home._category_blocks')
    @include('home._stores')
    @include('home._trust')
    @include('home._blog_section')
    @include('home._b2b')
    @include('home._footer')
</div>
@endsection

@section('scripts')
<script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>
<script>
    function flashSaleTimer() {
        return {
            days: '02', hours: '14', minutes: '36', seconds: '52',
            totalSeconds: 2 * 86400 + 14 * 3600 + 36 * 60 + 52,
            startTimer() {
                setInterval(() => {
                    if (this.totalSeconds <= 0) return;
                    this.totalSeconds--;
                    const d = Math.floor(this.totalSeconds / 86400);
                    const h = Math.floor((this.totalSeconds % 86400) / 3600);
                    const m = Math.floor((this.totalSeconds % 3600) / 60);
                    const s = this.totalSeconds % 60;
                    this.days = String(d).padStart(2, '0');
                    this.hours = String(h).padStart(2, '0');
                    this.minutes = String(m).padStart(2, '0');
                    this.seconds = String(s).padStart(2, '0');
                }, 1000);
            }
        };
    }
</script>
@endsection
