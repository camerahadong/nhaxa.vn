@extends('layouts.app')

@section('title', 'NHA XÁ — Lụa Tơ Tằm Chính Gốc Làng Nghề Nha Xá')

@section('styles')
/* TOP BAR */
.ubar{background:#292420;position:relative;overflow:hidden;padding:9px 32px;font-size:11px;letter-spacing:.4px;display:flex;justify-content:space-between;align-items:center}
.ubar::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(90deg,transparent,transparent 120px,rgba(255,255,255,.015) 120px,rgba(255,255,255,.015) 121px);pointer-events:none}
.ubar-l{display:flex;gap:16px}
.ubar a{color:rgba(255,255,255,.5);text-decoration:none;font-weight:400;transition:color .2s;position:relative;z-index:1}
.ubar a:hover{color:rgba(255,255,255,.85)}
.ubar-c{text-align:center;flex:1;color:rgba(255,255,255,.6);position:relative;z-index:1}
.ubar-c b{color:#D4B896;font-weight:600}
.ubar-r{display:flex;gap:16px;align-items:center}
@media(max-width:768px){.ubar{padding:7px 16px;font-size:10px}.ubar-l{display:none}.ubar-r a:first-child{display:none}}

/* HEADER */
.hdr{position:sticky;top:0;z-index:100;background:var(--bg);transition:all .35s cubic-bezier(.4,0,.2,1)}
.hdr.s{background:rgba(247,245,242,.97);backdrop-filter:blur(12px);box-shadow:0 1px 0 var(--border),0 4px 20px rgba(26,23,21,.04)}
.hdr-logo-row{display:flex;align-items:center;justify-content:center;padding:20px 32px 14px;position:relative;max-width:1400px;margin:0 auto}
.hdr.s .hdr-logo-row{padding:12px 32px 8px}
.hdr-logo{text-align:center;cursor:pointer;text-decoration:none;display:flex;flex-direction:column;align-items:center;position:relative;transition:transform .3s}
.hdr-logo:hover{transform:scale(1.015)}
.logo-thread{position:absolute;top:50%;width:80px;height:1px;display:flex;flex-direction:column;gap:3px;transform:translateY(-50%)}
.logo-thread.left{right:calc(100% + 20px)}
.logo-thread.right{left:calc(100% + 20px)}
.thread-line{height:1px;border-radius:1px}
.logo-thread.left .thread-line{background:linear-gradient(to left,var(--ink4),transparent)}
.logo-thread.right .thread-line{background:linear-gradient(to right,var(--ink4),transparent)}
.hdr-logo h1{font-family:'Fraunces',serif;font-size:32px;font-weight:400;color:var(--ink);letter-spacing:2px;line-height:1}
.hdr.s .hdr-logo h1{font-size:24px;letter-spacing:1.5px}
.hdr-logo .logo-sub{font-size:8px;letter-spacing:5px;text-transform:uppercase;color:var(--ink3);font-weight:500;margin-top:5px;display:flex;align-items:center;gap:8px}
.hdr.s .hdr-logo .logo-sub{font-size:7px;margin-top:3px}
.logo-sub-dot{width:3px;height:3px;border-radius:50%;background:var(--accent);opacity:.6}
.hdr-nav-row{display:flex;align-items:center;justify-content:center;padding:0 32px 0;max-width:1400px;margin:0 auto;position:relative}
.hdr-nav-row::before{content:'';position:absolute;top:0;left:32px;right:32px;height:1px;background:linear-gradient(90deg,transparent 0%,var(--sand) 15%,var(--sand) 85%,transparent 100%)}
.hdr-nav{display:flex;align-items:center;gap:0;list-style:none;padding:10px 0}
.hdr-nav li{font-size:11.5px;font-weight:500;letter-spacing:1.2px;text-transform:uppercase;color:var(--ink3);cursor:pointer;padding:6px 22px;transition:color .25s;position:relative}
.hdr-nav li::after{content:'';position:absolute;bottom:2px;left:22px;right:22px;height:1.5px;background:var(--accent);transform:scaleX(0);transform-origin:center;transition:transform .3s cubic-bezier(.4,0,.2,1)}
.hdr-nav li:hover{color:var(--ink)}
.hdr-nav li:hover::after{transform:scaleX(1)}
.nav-sep{width:3px;height:3px;border-radius:50%;background:var(--sand);flex-shrink:0}
.hdr-icon{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .25s;color:var(--ink3);background:transparent;border:none}
.hdr-icon:hover{background:var(--sand);color:var(--ink)}
.hdr-b2b{margin-left:16px;padding:7px 16px;border-radius:6px;font-size:10.5px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;cursor:pointer;background:var(--ink);color:var(--bg);border:none;font-family:'Libre Franklin',sans-serif;transition:all .25s}
.hdr-b2b:hover{background:var(--accent);color:var(--white)}
.hdr-ham{display:none;background:none;border:none;cursor:pointer;color:var(--ink);padding:4px;position:absolute;left:32px;top:50%;transform:translateY(-50%)}
.hdr-mob-search{display:none;background:none;border:none;cursor:pointer;color:var(--ink3);padding:4px;position:absolute;right:32px;top:50%;transform:translateY(-50%)}
@media(max-width:900px){.hdr-ham,.hdr-mob-search{display:flex}.hdr-nav-row{display:none}.hdr-logo-row{padding:14px 32px 12px}.hdr-logo h1{font-size:24px}.logo-thread{width:40px}.hdr.s .hdr-logo-row{padding:10px 32px 8px}.hdr.s .hdr-logo h1{font-size:20px}}

/* SEARCH OVERLAY */
.srch-ov{position:fixed;inset:0;z-index:999;background:rgba(26,23,21,.4);backdrop-filter:blur(6px);display:flex;align-items:flex-start;justify-content:center;padding-top:12vh;animation:fadeIn .25s ease}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes slideDown{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
.srch-box{background:var(--white);border-radius:20px;width:90%;max-width:640px;padding:32px;box-shadow:0 24px 64px rgba(26,23,21,.15);animation:slideDown .3s ease}
.srch-close{display:flex;justify-content:flex-end;margin-bottom:16px}
.srch-close button{background:none;border:none;font-size:14px;cursor:pointer;color:var(--ink3);font-family:'Libre Franklin',sans-serif;font-weight:500;display:flex;align-items:center;gap:6px;transition:color .2s}
.srch-close button:hover{color:var(--ink)}
.srch-input-w{border-bottom:2px solid var(--ink);padding-bottom:12px;display:flex;align-items:center;gap:12px;margin-bottom:24px}
.srch-input-w input{flex:1;border:none;outline:none;font-size:24px;font-family:'Fraunces',serif;font-weight:300;color:var(--ink);background:transparent}
.srch-input-w input::placeholder{color:var(--ink4)}
.srch-sugg-title{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--ink3);font-weight:600;margin-bottom:12px}
.srch-sugg{display:flex;flex-wrap:wrap;gap:8px}
.srch-pill{padding:8px 16px;border-radius:100px;font-size:13px;color:var(--ink2);background:var(--off);border:none;cursor:pointer;font-family:'Libre Franklin',sans-serif;font-weight:400;transition:all .2s}
.srch-pill:hover{background:var(--accent-bg);color:var(--accent)}

/* HERITAGE BLOCK */
.heritage{background:var(--bg);padding:56px 32px 48px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.heritage{padding:32px 16px}}
.heritage-label{text-align:center;margin-bottom:12px}
.heritage-label span{display:inline-block;font-size:10px;letter-spacing:3px;text-transform:uppercase;font-weight:600;color:var(--accent);padding:6px 16px;border:1px solid rgba(107,124,94,.2);border-radius:100px;background:var(--accent-bg)}
.heritage-heading{text-align:center;margin-bottom:6px;font-family:'Fraunces',serif;font-size:36px;font-weight:400;color:var(--ink);letter-spacing:-.3px;line-height:1.2}
@media(max-width:640px){.heritage-heading{font-size:26px}}
.heritage-heading em{font-style:italic;color:var(--accent)}
.heritage-sub{text-align:center;font-size:14px;color:var(--ink3);font-weight:300;margin-bottom:44px;letter-spacing:.2px}
.ht-row{display:flex;gap:48px;align-items:center}
@media(max-width:960px){.ht-row{flex-direction:column;gap:32px}}
.ht-imgs{flex:0 0 48%;position:relative;min-height:420px}
@media(max-width:960px){.ht-imgs{width:100%;min-height:340px}}
.ht-img{position:absolute;border-radius:14px;overflow:hidden;box-shadow:0 8px 28px rgba(26,23,21,.1);transition:transform .5s cubic-bezier(.4,0,.2,1),box-shadow .4s;cursor:pointer}
.ht-img:hover{transform:scale(1.02)!important;box-shadow:0 12px 40px rgba(26,23,21,.14);z-index:5!important}
.ht-img-inner{width:100%;height:100%;transition:transform .6s cubic-bezier(.4,0,.2,1)}
.ht-img:hover .ht-img-inner{transform:scale(1.06)}
.ht-img-cap{position:absolute;bottom:0;left:0;right:0;padding:10px 14px;background:linear-gradient(to top,rgba(26,23,21,.5),transparent);font-size:9px;color:rgba(255,255,255,.7);letter-spacing:2px;text-transform:uppercase;font-weight:500}
.ht-img-1{left:0;top:0;width:52%;height:55%;z-index:2}
.ht-img-2{right:0;top:12%;width:50%;height:48%;z-index:3}
.ht-img-3{left:4%;bottom:0;width:44%;height:42%;z-index:2}
@media(max-width:640px){.ht-img-1{width:58%;height:50%}.ht-img-2{width:52%;height:44%;top:8%}.ht-img-3{width:48%;height:40%}}
.ht-stat{position:absolute;right:8%;bottom:6%;z-index:6;background:var(--ink);border-radius:14px;padding:22px 28px;min-width:140px;box-shadow:0 12px 36px rgba(26,23,21,.18);overflow:hidden}
.ht-stat::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(135deg,transparent,transparent 16px,rgba(255,255,255,.02) 16px,rgba(255,255,255,.02) 17px);pointer-events:none}
.ht-stat-num{font-family:'Fraunces',serif;font-size:40px;font-weight:400;color:var(--white);line-height:1;position:relative;z-index:1}
.ht-stat-label{font-size:11px;color:rgba(255,255,255,.45);margin-top:4px;font-weight:400;letter-spacing:.5px;position:relative;z-index:1}
.ht-text{flex:1;min-width:0}
.ht-text h3{font-family:'Fraunces',serif;font-size:26px;font-weight:400;color:var(--ink);margin-bottom:18px;line-height:1.3;letter-spacing:-.2px}
.ht-text p{font-size:14px;line-height:1.8;color:var(--ink2);margin-bottom:14px;font-weight:300}
.ht-text p:last-of-type{margin-bottom:30px}
.ht-feats{display:flex;gap:10px;margin-bottom:30px}
@media(max-width:500px){.ht-feats{flex-direction:column;gap:8px}}
.hf-card{flex:1;background:var(--white);border:1px solid var(--border);border-radius:10px;padding:16px 14px;text-align:center;transition:all .25s}
.hf-card:hover{border-color:rgba(107,124,94,.2);box-shadow:0 4px 16px rgba(26,23,21,.04);transform:translateY(-2px)}
.hf-icon{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px}
.hf-card:nth-child(1) .hf-icon{background:#EFF3EB;color:var(--accent)}
.hf-card:nth-child(2) .hf-icon{background:#EBF0F5;color:#5A7A8F}
.hf-card:nth-child(3) .hf-icon{background:#F5EFEB;color:var(--warm)}
.hf-name{font-size:12.5px;font-weight:600;color:var(--ink);margin-bottom:3px}
.hf-desc{font-size:10.5px;color:var(--ink3);font-weight:400}
.heritage-cta{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:var(--r);font-size:13px;font-weight:600;background:var(--accent);color:var(--white);border:none;cursor:pointer;font-family:'Libre Franklin',sans-serif;transition:all .25s;letter-spacing:.3px}
.heritage-cta:hover{background:var(--accent2);transform:translateY(-1px);box-shadow:0 4px 16px rgba(107,124,94,.2)}
.heritage-cta svg{transition:transform .25s}
.heritage-cta:hover svg{transform:translateX(3px)}
.heritage-divider{max-width:1400px;margin:0 auto;padding:0 32px}
.heritage-divider-line{height:1px;background:linear-gradient(90deg,transparent 0%,var(--sand) 20%,var(--sand) 80%,transparent 100%)}

/* HERO — Bento Grid */
.hero{background:var(--bg);padding:40px 32px 0;max-width:1400px;margin:0 auto}
.hero-top{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:32px;gap:20px;flex-wrap:wrap}
.hero-tag{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--accent);font-weight:600;margin-bottom:8px}
.hero-h{font-family:'Fraunces',serif;font-size:44px;font-weight:400;color:var(--ink);line-height:1.1;letter-spacing:-.5px;max-width:500px}
.hero-h i{font-style:italic;color:var(--accent)}
.hero-desc{font-size:14px;color:var(--ink3);max-width:340px;line-height:1.7;font-weight:300;text-align:right}
.hero-desc a{color:var(--accent);text-decoration:underline;text-underline-offset:3px;font-weight:500}
.bento{display:grid;grid-template-columns:1.1fr .9fr .9fr;grid-template-rows:200px 200px;gap:12px;margin-bottom:40px}
@media(max-width:900px){.bento{grid-template-columns:1fr 1fr;grid-template-rows:180px 180px 180px}.hero-h{font-size:32px}}
@media(max-width:600px){.bento{grid-template-columns:1fr;grid-template-rows:repeat(4,160px)}.hero{padding:24px 16px 0}.hero-h{font-size:28px}.hero-desc{text-align:left}}
.bento-item{position:relative;border-radius:16px;overflow:hidden;cursor:pointer;transition:transform .35s cubic-bezier(.4,0,.2,1)}
.bento-item:hover{transform:scale(.985)}
.bento-item:nth-child(1){grid-row:1/3}
@media(max-width:900px){.bento-item:nth-child(1){grid-row:1/2}}
.bento-bg{position:absolute;inset:0;transition:transform .6s cubic-bezier(.4,0,.2,1)}
.bento-item:hover .bento-bg{transform:scale(1.04)}
.bento-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(26,23,21,.55) 0%,rgba(26,23,21,.05) 50%);transition:background .3s}
.bento-item:hover .bento-overlay{background:linear-gradient(to top,rgba(26,23,21,.65) 0%,rgba(26,23,21,.08) 50%)}
.bento-content{position:absolute;bottom:0;left:0;right:0;padding:20px;z-index:2}
.bento-tag{display:inline-block;padding:3px 9px;border-radius:4px;font-size:9.5px;font-weight:700;color:#fff;background:rgba(255,255,255,.2);backdrop-filter:blur(6px);margin-bottom:8px;letter-spacing:.5px}
.bento-name{font-family:'Fraunces',serif;font-size:18px;font-weight:400;color:#fff;line-height:1.25;white-space:pre-line;margin-bottom:6px}
.bento-meta{display:flex;align-items:center;gap:10px}
.bento-price{font-size:14px;font-weight:600;color:#fff}
.bento-old{font-size:11px;color:rgba(255,255,255,.6);text-decoration:line-through}
.bento-store{font-size:10px;color:rgba(255,255,255,.55);font-weight:400}
.bento-arrow{position:absolute;top:16px;right:16px;width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.15);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;opacity:0;transform:translateX(-4px);transition:all .3s;color:#fff}
.bento-item:hover .bento-arrow{opacity:1;transform:translateX(0)}

/* PROCESS — Quy trình */
.process{padding:60px 32px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.process{padding:36px 16px}}
.process-hd{text-align:center;margin-bottom:6px}
.process-sub{text-align:center;font-size:14.5px;color:var(--ink3);font-weight:300;max-width:560px;margin:0 auto 40px;line-height:1.7}
.ps-lb{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--accent);font-weight:600;margin-bottom:8px}
.ps-ttl{font-family:'Fraunces',serif;font-size:24px;font-weight:400;color:var(--ink)}
.proc-show{background:var(--white);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 8px 40px rgba(26,23,21,.06)}
.proc-main{display:flex;min-height:480px;transition:background .4s}
@media(max-width:900px){.proc-main{flex-direction:column;min-height:auto}}
.proc-img{flex:0 0 48%;position:relative;overflow:hidden;min-height:480px}
@media(max-width:900px){.proc-img{min-height:280px;flex:none}}
.proc-img-bg{position:absolute;inset:0;transition:all .6s cubic-bezier(.4,0,.2,1)}
.proc-img-pat{position:absolute;inset:0;opacity:.1}
.proc-img-overlay{position:absolute;inset:0;background:linear-gradient(to right,transparent 60%,rgba(0,0,0,.15)),linear-gradient(to top,rgba(0,0,0,.5) 0%,rgba(0,0,0,.05) 40%)}
.proc-img-num{position:absolute;top:32px;left:32px;z-index:2;font-family:'Fraunces',serif;font-size:120px;font-weight:400;color:rgba(255,255,255,.07);line-height:.85;transition:all .5s}
@media(max-width:640px){.proc-img-num{font-size:80px;top:20px;left:20px}}
.proc-img-icon{position:absolute;top:50%;left:50%;z-index:3;transform:translate(-50%,-50%);width:100px;height:100px;border-radius:28px;background:rgba(255,255,255,.08);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;transition:all .4s}
@media(max-width:640px){.proc-img-icon{width:72px;height:72px;border-radius:20px}}
.proc-show:hover .proc-img-icon{transform:translate(-50%,-50%) scale(1.06)}
.proc-img-info{position:absolute;bottom:0;left:0;right:0;z-index:2;padding:28px 32px}
@media(max-width:640px){.proc-img-info{padding:20px}}
.proc-img-step{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,.45);font-weight:600;margin-bottom:6px}
.proc-img-title{font-family:'Fraunces',serif;font-size:32px;font-weight:400;color:#fff;line-height:1.15}
@media(max-width:640px){.proc-img-title{font-size:24px}}
.proc-content{flex:1;padding:40px 44px;display:flex;flex-direction:column;justify-content:center;transition:opacity .3s}
@media(max-width:640px){.proc-content{padding:28px 20px}}
.proc-content-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:100px;font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px;align-self:flex-start}
.proc-content-title{font-family:'Fraunces',serif;font-size:26px;font-weight:400;color:var(--ink);margin-bottom:16px;line-height:1.3}
.proc-content-desc{font-size:15px;color:var(--ink2);line-height:1.8;font-weight:300;margin-bottom:28px}
.proc-stats{display:flex;gap:32px;margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border)}
@media(max-width:500px){.proc-stats{gap:20px}}
.proc-stat{display:flex;flex-direction:column;gap:3px}
.proc-stat-val{font-family:'Fraunces',serif;font-size:28px;font-weight:400;line-height:1}
.proc-stat-lbl{font-size:10px;color:var(--ink4);font-weight:400;letter-spacing:.3px}
.proc-fact{display:flex;align-items:flex-start;gap:12px;padding:16px 18px;border-radius:12px;background:var(--bg);border:1px solid var(--border)}
.proc-fact-icon{flex-shrink:0;margin-top:2px;width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center}
.proc-fact-text{font-size:13px;color:var(--ink3);line-height:1.6;font-weight:300}
.proc-fact-text b{color:var(--ink2);font-weight:600}
.proc-thumbs{display:grid;grid-template-columns:repeat(6,1fr);border-top:1px solid var(--border)}
@media(max-width:700px){.proc-thumbs{grid-template-columns:repeat(3,1fr)}}
.proc-thumb{padding:18px 16px;cursor:pointer;border-right:1px solid var(--border);transition:all .25s;display:flex;flex-direction:column;align-items:center;gap:8px;text-align:center;position:relative;background:transparent;border-bottom:none;border-left:none;border-top:none;font-family:'Libre Franklin',sans-serif}
.proc-thumb:last-child{border-right:none}
@media(max-width:700px){.proc-thumb:nth-child(3){border-right:none}.proc-thumb:nth-child(1),.proc-thumb:nth-child(2),.proc-thumb:nth-child(3){border-bottom:1px solid var(--border)}}
.proc-thumb:hover{background:var(--bg)}
.proc-thumb.on{background:var(--accent-bg)}
.proc-thumb-circle{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;transition:all .3s;border:2px solid var(--border)}
.proc-thumb.on .proc-thumb-circle{border-color:transparent;transform:scale(1.1);box-shadow:0 4px 12px rgba(26,23,21,.1)}
.proc-thumb-title{font-size:11.5px;font-weight:500;color:var(--ink3);transition:color .2s;line-height:1.25}
.proc-thumb.on .proc-thumb-title{font-weight:600}
.proc-thumb-sub{font-size:9.5px;font-weight:400;transition:color .2s}

/* ARTISANS */
.artisans{padding:56px 32px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.artisans{padding:36px 16px}}
.art-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
@media(max-width:900px){.art-grid{grid-template-columns:1fr;gap:16px}}
.art-card{background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all .35s cubic-bezier(.4,0,.2,1)}
.art-card:hover{transform:translateY(-4px);box-shadow:0 14px 44px rgba(26,23,21,.08);border-color:rgba(107,124,94,.18)}
.art-top{display:flex;align-items:center;gap:16px;padding:24px 24px 0}
.art-avatar{width:72px;height:72px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:24px;font-weight:400;border:2px solid var(--border)}
.art-info h4{font-family:'Fraunces',serif;font-size:19px;font-weight:400;color:var(--ink);margin-bottom:2px}
.art-info .art-role{font-size:11px;color:var(--accent);font-weight:600;letter-spacing:.5px;text-transform:uppercase}
.art-info .art-exp{font-size:11px;color:var(--ink4);font-weight:400;margin-top:2px}
.art-quote{padding:20px 24px;position:relative}
.art-quote::before{content:'\201C';font-family:'Fraunces',serif;font-size:48px;color:var(--accent);opacity:.2;line-height:1;position:absolute;top:10px;left:20px}
.art-quote p{font-size:14px;color:var(--ink2);line-height:1.7;font-style:italic;font-weight:300;padding-left:20px}
.art-footer{padding:0 24px 20px;display:flex;gap:6px;flex-wrap:wrap}
.art-tag{padding:4px 10px;border-radius:5px;font-size:9.5px;font-weight:600;background:var(--off);color:var(--ink3);letter-spacing:.3px}

/* BLOG — Magazine Layout */
.blog{padding:56px 32px 52px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.blog{padding:36px 16px 36px}}
.blog-hd{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:12px}
.blog-all{font-size:12.5px;font-weight:600;color:var(--accent);text-decoration:none;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:color .2s;border:none;background:none;font-family:'Libre Franklin',sans-serif}
.blog-all:hover{color:var(--ink)}
.blog-mag{display:grid;grid-template-columns:1.2fr 1fr;grid-template-rows:auto auto;gap:16px}
@media(max-width:900px){.blog-mag{grid-template-columns:1fr}}
.bl-hero{grid-row:1/3;border-radius:18px;overflow:hidden;position:relative;min-height:520px;cursor:pointer;transition:transform .4s cubic-bezier(.4,0,.2,1)}
@media(max-width:900px){.bl-hero{grid-row:auto;min-height:360px}}
.bl-hero:hover{transform:scale(.99)}
.bl-hero-bg{position:absolute;inset:0;transition:transform .7s cubic-bezier(.4,0,.2,1)}
.bl-hero:hover .bl-hero-bg{transform:scale(1.04)}
.bl-hero-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(26,23,21,.75) 0%,rgba(26,23,21,.2) 40%,rgba(26,23,21,.05) 100%)}
.bl-hero-content{position:absolute;bottom:0;left:0;right:0;z-index:2;padding:36px}
@media(max-width:640px){.bl-hero-content{padding:24px}}
.bl-hero-cat{display:inline-block;padding:5px 12px;border-radius:6px;font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;background:rgba(255,255,255,.12);color:rgba(255,255,255,.85);backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.1);margin-bottom:14px}
.bl-hero-title{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:#fff;line-height:1.25;margin-bottom:10px;max-width:480px}
@media(max-width:640px){.bl-hero-title{font-size:22px}}
.bl-hero-excerpt{font-size:14px;color:rgba(255,255,255,.6);line-height:1.6;font-weight:300;margin-bottom:18px;max-width:420px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.bl-hero-meta{display:flex;align-items:center;gap:14px}
.bl-hero-av{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;background:rgba(255,255,255,.15);color:rgba(255,255,255,.8);backdrop-filter:blur(4px)}
.bl-hero-author{font-size:12px;color:rgba(255,255,255,.6);font-weight:400}
.bl-hero-dot{width:3px;height:3px;border-radius:50%;background:rgba(255,255,255,.3)}
.bl-hero-date{font-size:11px;color:rgba(255,255,255,.4)}
.bl-hero-read{margin-left:auto;font-size:12px;font-weight:600;color:rgba(255,255,255,.75);display:flex;align-items:center;gap:5px;transition:gap .25s}
.bl-hero:hover .bl-hero-read{gap:8px}
.bl-side{display:flex;background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden;cursor:pointer;transition:all .3s cubic-bezier(.4,0,.2,1)}
.bl-side:hover{transform:translateY(-3px);box-shadow:0 10px 32px rgba(26,23,21,.08);border-color:rgba(107,124,94,.18)}
.bl-side-img{flex:0 0 40%;position:relative;overflow:hidden;min-height:160px}
.bl-side-img .bl-bg{position:absolute;inset:0;transition:transform .5s cubic-bezier(.4,0,.2,1)}
.bl-side:hover .bl-bg{transform:scale(1.05)}
.bl-side-img .bl-cat{position:absolute;top:10px;left:10px;z-index:2;padding:3px 8px;border-radius:4px;font-size:9px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;background:rgba(255,255,255,.88);color:var(--ink2);backdrop-filter:blur(4px)}
.bl-side-body{flex:1;padding:20px;display:flex;flex-direction:column;justify-content:center}
.bl-side-date{font-size:10px;color:var(--ink4);margin-bottom:6px;font-weight:400;letter-spacing:.3px}
.bl-side-title{font-family:'Fraunces',serif;font-size:16px;font-weight:400;color:var(--ink);line-height:1.35;margin-bottom:8px;transition:color .2s;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.bl-side:hover .bl-side-title{color:var(--accent)}
.bl-side-excerpt{font-size:12px;color:var(--ink3);line-height:1.55;font-weight:300;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.bl-side-foot{display:flex;align-items:center;justify-content:space-between;margin-top:auto}
.bl-side-author{display:flex;align-items:center;gap:6px}
.bl-side-av{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:8px;font-weight:600}
.bl-side-name{font-size:10.5px;font-weight:500;color:var(--ink2)}
.bl-side-link{font-size:10.5px;font-weight:600;color:var(--accent);display:inline-flex;align-items:center;gap:4px;transition:gap .2s}
.bl-side:hover .bl-side-link{gap:7px}
.blog-row{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:16px}
@media(max-width:900px){.blog-row{grid-template-columns:1fr}}
.bl-mini{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:20px;cursor:pointer;transition:all .3s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;position:relative;overflow:hidden}
.bl-mini:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(26,23,21,.07);border-color:rgba(107,124,94,.15)}
.bl-mini-accent{position:absolute;top:0;left:0;right:0;height:3px;border-radius:0 0 2px 2px}
.bl-mini-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.bl-mini-cat{font-size:9px;font-weight:600;letter-spacing:1px;text-transform:uppercase;padding:3px 8px;border-radius:4px}
.bl-mini-time{font-size:9px;color:var(--ink4)}
.bl-mini-title{font-family:'Fraunces',serif;font-size:15px;font-weight:400;color:var(--ink);line-height:1.35;margin-bottom:8px;transition:color .2s;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:40px}
.bl-mini:hover .bl-mini-title{color:var(--accent)}
.bl-mini-excerpt{font-size:11.5px;color:var(--ink3);line-height:1.55;font-weight:300;margin-bottom:14px;flex:1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.bl-mini-foot{display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid var(--border);margin-top:auto}
.bl-mini-author{display:flex;align-items:center;gap:6px;font-size:10.5px;color:var(--ink2);font-weight:500}
.bl-mini-av{width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:7.5px;font-weight:600}
.bl-mini-link{font-size:10.5px;font-weight:600;color:var(--accent);display:inline-flex;align-items:center;gap:4px;transition:gap .2s}
.bl-mini:hover .bl-mini-link{gap:7px}

/* TESTIMONIALS */
.testi{padding:56px 32px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.testi{padding:36px 16px}}
.testi-scroll{display:flex;gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;-webkit-overflow-scrolling:touch;padding-bottom:4px}
.testi-scroll::-webkit-scrollbar{display:none}
.testi-card{flex:0 0 360px;scroll-snap-align:start;background:var(--white);border:1px solid var(--border);border-radius:14px;padding:28px 24px;transition:all .3s cubic-bezier(.4,0,.2,1);position:relative}
@media(max-width:640px){.testi-card{flex:0 0 300px;padding:22px 18px}}
.testi-card:hover{transform:translateY(-3px);box-shadow:0 10px 32px rgba(26,23,21,.07);border-color:rgba(107,124,94,.15)}
.testi-stars{font-size:13px;color:#C4993B;letter-spacing:1px;margin-bottom:14px}
.testi-text{font-size:14px;color:var(--ink2);line-height:1.7;font-weight:300;font-style:italic;margin-bottom:18px;min-height:72px}
.testi-author{display:flex;align-items:center;gap:12px;padding-top:16px;border-top:1px solid var(--border)}
.testi-av{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;flex-shrink:0}
.testi-info h5{font-size:13px;font-weight:600;color:var(--ink);margin-bottom:1px}
.testi-info span{font-size:11px;color:var(--ink4);font-weight:400}
.testi-product{margin-top:12px;padding:8px 12px;border-radius:8px;background:var(--bg);font-size:11px;color:var(--ink3);display:flex;align-items:center;gap:6px}
.testi-product b{color:var(--ink2);font-weight:500}

/* LOOKBOOK */
.lookbook{padding:60px 32px 56px;max-width:1400px;margin:0 auto}
@media(max-width:640px){.lookbook{padding:36px 16px 32px}}
.look-sub{text-align:center;font-size:14.5px;color:var(--ink3);font-weight:300;max-width:520px;margin:0 auto 36px;line-height:1.7}
.look-row-top{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:14px}
@media(max-width:800px){.look-row-top{grid-template-columns:1fr 1fr;gap:10px}}
@media(max-width:500px){.look-row-top{grid-template-columns:1fr;gap:10px}}
.look-row-bot{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:14px}
@media(max-width:800px){.look-row-bot{grid-template-columns:repeat(2,1fr);gap:10px}}
@media(max-width:500px){.look-row-bot{grid-template-columns:1fr;gap:10px}}
.look-card{position:relative;border-radius:14px;overflow:hidden;cursor:pointer}
.look-card.tall{height:320px}
.look-card.short{height:220px}
@media(max-width:800px){.look-card.tall{height:260px}.look-card.short{height:200px}}
@media(max-width:500px){.look-card.tall,.look-card.short{height:220px}}
.look-card-bg{position:absolute;inset:0;transition:transform .7s cubic-bezier(.4,0,.2,1)}
.look-card:hover .look-card-bg{transform:scale(1.05)}
.look-card-grad{position:absolute;inset:0;background:linear-gradient(to top,rgba(26,23,21,.55) 0%,rgba(26,23,21,.08) 40%,rgba(26,23,21,0) 60%)}
.look-card-info{position:absolute;bottom:0;left:0;right:0;padding:18px 20px;z-index:2}
.look-card.short .look-card-info{padding:14px 16px}
.look-card-cat{display:inline-block;padding:3px 8px;border-radius:4px;font-size:8.5px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;background:rgba(255,255,255,.12);color:rgba(255,255,255,.65);backdrop-filter:blur(4px);margin-bottom:7px}
.look-card-title{font-family:'Fraunces',serif;font-weight:400;color:#fff;line-height:1.2}
.look-card.tall .look-card-title{font-size:18px}
.look-card.short .look-card-title{font-size:14.5px}
.look-card-credit{font-size:10px;color:rgba(255,255,255,.4);font-weight:300;margin-top:4px;opacity:0;transform:translateY(4px);transition:all .3s}
.look-card:hover .look-card-credit{opacity:1;transform:translateY(0)}
.look-card::after{content:'';position:absolute;inset:0;background:rgba(26,23,21,0);transition:background .35s;border-radius:14px;pointer-events:none}
.look-card:hover::after{background:rgba(26,23,21,.08)}
.look-card-expand{position:absolute;top:14px;right:14px;z-index:3;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.1);backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);opacity:0;transform:scale(.85);transition:all .3s}
.look-card:hover .look-card-expand{opacity:1;transform:scale(1)}
.look-card-expand:hover{background:rgba(255,255,255,.2);color:#fff}
.look-stats{display:flex;justify-content:center;gap:40px;padding:24px 0;margin-bottom:8px}
@media(max-width:640px){.look-stats{gap:24px;padding:18px 0}}
.look-stat{text-align:center}
.look-stat-val{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--ink);line-height:1;margin-bottom:3px}
@media(max-width:640px){.look-stat-val{font-size:22px}}
.look-stat-lbl{font-size:10px;color:var(--ink4);letter-spacing:.5px;font-weight:400}
.look-cta-wrap{text-align:center;margin-top:4px}
.look-cta{display:inline-flex;align-items:center;gap:8px;padding:12px 28px;border-radius:var(--r);font-size:13px;font-weight:600;color:var(--ink);background:var(--white);border:1.5px solid var(--border2);cursor:pointer;font-family:'Libre Franklin',sans-serif;transition:all .25s}
.look-cta:hover{border-color:var(--accent);color:var(--accent);box-shadow:0 4px 16px rgba(107,124,94,.1);transform:translateY(-1px)}

/* PRESS */
.press{background:var(--off);padding:60px 32px 56px;border-top:1px solid var(--border)}
@media(max-width:640px){.press{padding:36px 16px 32px}}
.press-inner{max-width:1400px;margin:0 auto}
.press-hd{text-align:center;margin-bottom:36px}
.press-label{font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:var(--accent);font-weight:600;margin-bottom:6px}
.press-title{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--ink);line-height:1.25;margin-bottom:6px}
@media(max-width:640px){.press-title{font-size:22px}}
.press-title em{font-style:italic;color:var(--accent)}
.press-sub{font-size:13px;color:var(--ink4);font-weight:300}
.press-layout{display:grid;grid-template-columns:1.1fr 1fr;gap:16px}
@media(max-width:900px){.press-layout{grid-template-columns:1fr;gap:14px}}
.press-feat{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:32px 28px;display:flex;flex-direction:column;position:relative;overflow:hidden;transition:all .35s}
.press-feat:hover{box-shadow:0 10px 36px rgba(26,23,21,.06);border-color:rgba(107,124,94,.18);transform:translateY(-2px)}
.press-feat::before{content:'\201C';position:absolute;top:-10px;right:16px;font-family:'Fraunces',serif;font-size:140px;font-weight:400;color:var(--accent);opacity:.06;line-height:1;pointer-events:none}
.press-feat-source{display:flex;align-items:center;gap:12px;margin-bottom:18px}
.press-feat-logo{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;letter-spacing:-.3px;flex-shrink:0}
.press-feat-info h4{font-size:15px;font-weight:600;color:var(--ink);margin-bottom:1px}
.press-feat-info span{font-size:11px;color:var(--ink4);font-weight:400}
.press-feat-quote{font-family:'Fraunces',serif;font-size:20px;font-weight:300;color:var(--ink2);line-height:1.65;font-style:italic;flex:1;margin-bottom:20px}
@media(max-width:640px){.press-feat-quote{font-size:17px}}
.press-feat-foot{display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid var(--border);margin-top:auto}
.press-feat-date{font-size:11px;color:var(--ink4)}
.press-feat-link{font-size:12px;font-weight:600;color:var(--accent);display:inline-flex;align-items:center;gap:5px;cursor:pointer;transition:gap .2s}
.press-feat:hover .press-feat-link{gap:8px}
.press-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:500px){.press-grid{grid-template-columns:1fr;gap:10px}}
.press-card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:20px 18px;display:flex;flex-direction:column;transition:all .3s}
.press-card:hover{box-shadow:0 8px 28px rgba(26,23,21,.05);border-color:rgba(107,124,94,.15);transform:translateY(-2px)}
.press-card-source{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.press-card-logo{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:800;flex-shrink:0}
.press-card-name{font-size:12.5px;font-weight:600;color:var(--ink)}
.press-card-type{font-size:9.5px;color:var(--ink4);display:block;margin-top:1px}
.press-card-quote{font-size:13px;color:var(--ink3);line-height:1.65;font-weight:300;font-style:italic;flex:1;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.press-card-link{font-size:11px;font-weight:600;color:var(--accent);display:inline-flex;align-items:center;gap:4px;cursor:pointer;transition:gap .2s;margin-top:auto}
.press-card:hover .press-card-link{gap:7px}

/* FOOTER */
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
.ft-soc{width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .25s;color:rgba(255,255,255,.5)}
.ft-soc:hover{background:rgba(107,124,94,.3);border-color:rgba(107,124,94,.4);color:var(--white);transform:translateY(-2px)}
.ft-col h5{font-size:10.5px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);font-weight:600;margin-bottom:16px}
.ft-col a{display:block;font-size:13px;color:rgba(255,255,255,.55);text-decoration:none;padding:5px 0;font-weight:400;transition:all .2s;position:relative}
.ft-col a:hover{color:var(--white);padding-left:6px}
.ft-col a::before{content:'';position:absolute;left:-2px;top:50%;width:0;height:1px;background:var(--accent2);transition:width .25s;transform:translateY(-50%)}
.ft-col a:hover::before{width:10px;left:-14px}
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

/* Back to top */
.ft-btt{position:fixed;bottom:24px;right:24px;z-index:80;width:40px;height:40px;border-radius:12px;background:var(--ink);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;cursor:pointer;color:rgba(255,255,255,.5);transition:all .25s;box-shadow:0 4px 16px rgba(0,0,0,.15);opacity:0;pointer-events:none}
.ft-btt.show{opacity:1;pointer-events:auto}
.ft-btt:hover{background:var(--accent);color:var(--white);border-color:var(--accent);transform:translateY(-2px)}

/* MOBILE MENU */
.mob-ov{position:fixed;inset:0;z-index:999;background:rgba(26,23,21,.35);backdrop-filter:blur(3px);animation:fadeIn .2s}
.mob-p{position:absolute;top:0;left:0;bottom:0;width:300px;max-width:85vw;background:var(--white);padding:28px 24px;overflow-y:auto;box-shadow:4px 0 24px rgba(0,0,0,.06);animation:slideRight .3s ease}
@keyframes slideRight{from{transform:translateX(-100%)}to{transform:translateX(0)}}
.mob-hd{display:flex;justify-content:space-between;align-items:center;margin-bottom:32px}
.mob-hd h2{font-family:'Fraunces',serif;font-size:22px;font-weight:400;color:var(--ink)}
.mob-cl{background:none;border:none;font-size:18px;cursor:pointer;color:var(--ink3)}
.mob-lk{display:block;padding:14px 0;font-size:14px;color:var(--ink);font-weight:500;border-bottom:1px solid var(--border);text-decoration:none;letter-spacing:.5px}
.mob-lk:last-of-type{border-bottom:none}
.mob-cta{margin-top:24px;padding:13px;border-radius:var(--r);background:var(--accent);color:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;width:100%;font-family:'Libre Franklin',sans-serif}

@keyframes card{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
@endsection

@section('content')
<div x-data="{ scrolled: false, searchOpen: false, query: '', mob: false, procStep: 0 }"
     x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 10)"
     @keydown.escape.window="searchOpen = false; mob = false">

    @include('home._header')
    @include('home._heritage')
    @include('home._hero')
    @include('home._process')
    @include('home._artisans')
    @include('home._blog_section')
    @include('home._testimonials')
    @include('home._lookbook')
    @include('home._press')
    @include('home._footer')

</div>
@endsection

@section('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
