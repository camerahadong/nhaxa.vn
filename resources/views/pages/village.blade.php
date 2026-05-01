@extends('layouts.app')

@section('title', __('village.title'))
@section('meta_description', __('village.meta_desc'))

@section('styles')
/* Header, Lang, Search CSS loaded from _header partial */

/* HERO */
.vg-hero{position:relative;min-height:85vh;display:flex;align-items:flex-end;justify-content:center;background:url('{{ asset($villageImages['village_hero_image'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-1.jpg') }}') center/cover no-repeat;overflow:hidden}
.vg-hero::before{content:'';position:absolute;inset:0;background:linear-gradient(0deg,rgba(26,23,21,.85) 0%,rgba(26,23,21,.4) 40%,rgba(26,23,21,.15) 100%)}
.vg-hero-content{position:relative;z-index:1;text-align:center;padding:0 32px 80px;max-width:800px}
.vg-hero-loc{font-size:11px;letter-spacing:4px;text-transform:uppercase;color:rgba(255,255,255,.5);font-weight:500;margin-bottom:20px}
.vg-hero-title{font-family:'Fraunces',serif;font-size:52px;font-weight:400;color:#fff;line-height:1.15;margin-bottom:8px}
.vg-hero-title em{font-style:italic;color:var(--gold-light);display:block;font-size:64px}
.vg-hero-sub{font-size:16px;color:rgba(255,255,255,.6);font-weight:300;line-height:1.7;max-width:580px;margin:0 auto 16px}
.vg-hero-quote{font-family:'Fraunces',serif;font-style:italic;font-size:18px;color:var(--gold-light);opacity:.8;margin-bottom:28px}
.vg-hero-scroll{width:36px;height:36px;border:1.5px solid rgba(255,255,255,.25);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;cursor:pointer;transition:all .3s;animation:heroFloat 2s ease-in-out infinite}
.vg-hero-scroll:hover{border-color:rgba(255,255,255,.6);background:rgba(255,255,255,.08)}
@keyframes heroFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(6px)}}
@media(max-width:640px){.vg-hero{min-height:70vh}.vg-hero-title{font-size:32px}.vg-hero-title em{font-size:40px}.vg-hero-content{padding-bottom:48px}.vg-hero-sub{font-size:14px}}

/* SECTION COMMON */
.vg-section{padding:72px 32px;max-width:1200px;margin:0 auto}
.vg-label{text-align:center;margin-bottom:12px}
.vg-label span{display:inline-block;font-size:10px;letter-spacing:3px;text-transform:uppercase;font-weight:600;color:var(--accent);padding:6px 16px;border:1px solid rgba(184,150,62,.2);border-radius:100px;background:var(--accent-bg)}
.vg-heading{text-align:center;font-family:'Fraunces',serif;font-size:34px;font-weight:400;color:var(--ink);margin-bottom:6px;line-height:1.2}
.vg-sub{text-align:center;font-size:14px;color:var(--ink3);font-weight:300;margin-bottom:48px;max-width:640px;margin-left:auto;margin-right:auto;line-height:1.7}
.vg-divider{max-width:1200px;margin:0 auto;padding:0 32px}
.vg-divider-line{height:1px;background:linear-gradient(90deg,transparent,var(--border) 20%,var(--border) 80%,transparent)}
@media(max-width:640px){.vg-section{padding:48px 16px}.vg-heading{font-size:26px}}

/* ABOUT */
.vg-about-row{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.vg-about-text p{font-size:15px;color:var(--ink2);line-height:1.8;font-weight:300;margin-bottom:16px}
.vg-about-stats{display:flex;gap:24px;margin:24px 0}
.vg-about-stat{padding:16px 20px;border-radius:12px;background:var(--accent-bg);border:1px solid rgba(184,150,62,.15);flex:1}
.vg-about-stat strong{display:block;font-family:'Fraunces',serif;font-size:28px;color:var(--gold);font-weight:400;line-height:1}
.vg-about-stat span{font-size:12px;color:var(--ink3);font-weight:400}
.vg-about-badge{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:8px;background:var(--warm-bg);border:1px solid rgba(139,105,20,.1);font-size:12.5px;font-weight:600;color:var(--warm)}
.vg-about-img{border-radius:16px;overflow:hidden;aspect-ratio:4/3}
.vg-about-img img{width:100%;height:100%;object-fit:cover}
@media(max-width:768px){.vg-about-row{grid-template-columns:1fr;gap:32px}.vg-about-img{order:-1}}

/* TIMELINE */
.vg-tl{position:relative;max-width:700px;margin:0 auto}
.vg-tl::before{content:'';position:absolute;left:50%;top:0;bottom:0;width:2px;background:linear-gradient(var(--border),var(--gold-light),var(--border));transform:translateX(-50%)}
.vg-tl-item{position:relative;display:flex;align-items:flex-start;margin-bottom:48px}
.vg-tl-item:last-child{margin-bottom:0}
.vg-tl-item:nth-child(odd){flex-direction:row-reverse;text-align:right}
.vg-tl-item:nth-child(odd) .vg-tl-card{padding-right:48px;padding-left:0}
.vg-tl-item:nth-child(even) .vg-tl-card{padding-left:48px;padding-right:0}
.vg-tl-dot{position:absolute;left:50%;top:6px;width:14px;height:14px;background:var(--gold);border:3px solid var(--bg);border-radius:50%;transform:translateX(-50%);z-index:2;box-shadow:0 0 0 3px var(--gold-light)}
.vg-tl-card{width:50%;padding:0}
.vg-tl-year{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--gold);margin-bottom:4px}
.vg-tl-title{font-family:'Fraunces',serif;font-size:18px;font-weight:400;color:var(--ink);margin-bottom:6px}
.vg-tl-desc{font-size:13.5px;color:var(--ink3);line-height:1.7;font-weight:300}
@media(max-width:640px){
.vg-tl::before{left:16px}
.vg-tl-dot{left:16px;top:2px}
.vg-tl-item,.vg-tl-item:nth-child(odd){flex-direction:row;text-align:left}
.vg-tl-card,.vg-tl-item:nth-child(odd) .vg-tl-card,.vg-tl-item:nth-child(even) .vg-tl-card{width:100%;padding-left:48px;padding-right:0}
}

/* PROCESS */
.vg-proc-banner{border-radius:16px;overflow:hidden;height:280px;margin-bottom:40px;position:relative}
.vg-proc-banner img{width:100%;height:100%;object-fit:cover}
.vg-proc-banner::after{content:'';position:absolute;inset:0;background:linear-gradient(0deg,rgba(26,23,21,.5) 0%,transparent 60%)}
.vg-proc-banner-text{position:absolute;bottom:24px;left:28px;z-index:1;font-size:13px;color:rgba(255,255,255,.7);font-weight:300;font-style:italic}
.vg-proc-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:16px}
.vg-proc-card{position:relative;padding:24px 18px 20px;border-radius:14px;background:var(--off);border:1px solid var(--border);text-align:center;transition:all .3s}
.vg-proc-card:hover{border-color:var(--gold-light);transform:translateY(-4px);box-shadow:0 8px 24px rgba(26,23,21,.06)}
.vg-proc-num{position:absolute;top:-12px;left:50%;transform:translateX(-50%);width:28px;height:28px;border-radius:50%;background:var(--gold);color:#fff;font-family:'Fraunces',serif;font-size:13px;font-weight:400;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(184,150,62,.3)}
.vg-proc-icon{margin:8px auto 10px;color:var(--accent);opacity:.7}
.vg-proc-name{font-family:'Fraunces',serif;font-size:14px;font-weight:400;color:var(--ink);margin-bottom:5px;line-height:1.3}
.vg-proc-desc{font-size:11.5px;color:var(--ink3);font-weight:300;line-height:1.5}
.vg-proc-arrow{display:flex;align-items:center;justify-content:center;color:var(--gold-light);align-self:center;opacity:.5}
.vg-proc-duration{text-align:center;margin-top:28px;font-size:13px;color:var(--ink3);font-weight:300}
.vg-proc-duration strong{color:var(--gold);font-weight:600;font-family:'Fraunces',serif;font-size:18px}
@media(max-width:1024px){.vg-proc-grid{grid-template-columns:repeat(3,1fr)}.vg-proc-arrow{display:none}}
@media(max-width:640px){.vg-proc-grid{grid-template-columns:repeat(2,1fr)}.vg-proc-banner{height:200px}}

/* TECHNIQUES */
.vg-tech-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.vg-tech-card{padding:22px 18px;border-radius:14px;background:var(--off);border:1px solid var(--border);text-align:center;transition:all .3s}
.vg-tech-card:hover{border-color:var(--gold-light);transform:translateY(-3px);box-shadow:0 8px 24px rgba(26,23,21,.06)}
.vg-tech-icon{width:44px;height:44px;border-radius:12px;background:var(--accent-bg);display:flex;align-items:center;justify-content:center;margin:0 auto 10px;color:var(--accent)}
.vg-tech-name{font-family:'Fraunces',serif;font-size:15px;font-weight:400;color:var(--ink);margin-bottom:5px}
.vg-tech-desc{font-size:12px;color:var(--ink3);line-height:1.6;font-weight:300;margin-bottom:10px}
.vg-tech-meta{font-size:11px;color:var(--ink3);line-height:1.5;text-align:left;border-top:1px solid var(--border);padding-top:10px;margin-top:auto}
.vg-tech-meta span{display:block;padding:3px 0}
.vg-tech-meta strong{color:var(--ink2);font-weight:600}
.vg-tech-note{margin-top:24px;padding:18px 22px;border-radius:12px;background:var(--accent-bg);border:1px solid rgba(184,150,62,.15);font-size:13px;color:var(--ink2);font-weight:300;line-height:1.7}
.vg-tech-note strong{color:var(--ink);font-weight:600}
@media(max-width:768px){.vg-tech-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:400px){.vg-tech-grid{grid-template-columns:1fr}}

/* PRODUCTS */
.vg-prod-bg{background:var(--off);border-top:1px solid var(--border);border-bottom:1px solid var(--border)}
.vg-prod-hero{display:grid;grid-template-columns:1fr 1.2fr;gap:0;margin-bottom:32px;border-radius:16px;overflow:hidden;background:var(--white);border:1px solid var(--border);min-height:320px}
.vg-prod-hero-img{overflow:hidden}
.vg-prod-hero-img img{width:100%;height:100%;object-fit:cover}
.vg-prod-hero-text{padding:36px 32px;display:flex;flex-direction:column;justify-content:center}
.vg-prod-hero-text h3{font-family:'Fraunces',serif;font-size:24px;font-weight:400;color:var(--ink);margin-bottom:12px;line-height:1.3}
.vg-prod-hero-text p{font-size:13.5px;color:var(--ink3);font-weight:300;line-height:1.7;margin-bottom:14px}
.vg-prod-hero-specs{display:flex;gap:16px;flex-wrap:wrap;padding-top:14px;border-top:1px solid var(--border)}
.vg-prod-hero-spec{text-align:center;padding:8px 12px;border-radius:8px;background:var(--accent-bg)}
.vg-prod-hero-spec strong{display:block;font-family:'Fraunces',serif;font-size:20px;color:var(--gold);font-weight:400}
.vg-prod-hero-spec span{font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:1px}
.vg-prod-trio{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:24px}
.vg-prod-trio-card{padding:28px 24px;border-radius:14px;background:var(--white);border:1px solid var(--border);position:relative;overflow:hidden;transition:all .3s}
.vg-prod-trio-card:hover{border-color:var(--gold-light);box-shadow:0 6px 20px rgba(26,23,21,.06)}
.vg-prod-trio-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--gold)}
.vg-prod-trio-card h4{font-family:'Fraunces',serif;font-size:18px;font-weight:400;color:var(--ink);margin-bottom:8px}
.vg-prod-trio-card>p{font-size:13px;color:var(--ink3);font-weight:300;line-height:1.7;margin-bottom:14px}
.vg-prod-trio-details{list-style:none;padding:0;margin:0;border-top:1px solid var(--border);padding-top:12px}
.vg-prod-trio-details li{font-size:12px;color:var(--ink3);font-weight:300;padding:4px 0;display:flex;gap:8px;align-items:baseline}
.vg-prod-trio-details li::before{content:'·';color:var(--gold);font-weight:700;font-size:16px;line-height:1}
.vg-prod-trio-details strong{color:var(--ink2);font-weight:600}
.vg-prod-cta{padding:20px 24px;border-radius:12px;background:var(--accent-bg);border:1px solid rgba(184,150,62,.15);display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap}
.vg-prod-cta p{font-size:13.5px;color:var(--ink2);font-weight:300;line-height:1.6}
.vg-prod-cta strong{color:var(--ink);font-weight:600}
.vg-prod-cta a{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--gold);text-decoration:none;padding:10px 20px;border-radius:var(--r);border:1.5px solid var(--gold);transition:all .25s;white-space:nowrap}
.vg-prod-cta a:hover{background:var(--gold);color:#fff}
@media(max-width:768px){.vg-prod-hero{grid-template-columns:1fr}.vg-prod-hero-text{padding:28px 24px}.vg-prod-cta{flex-direction:column;text-align:center}}
@media(max-width:400px){.vg-prod-trio{grid-template-columns:1fr}}

/* AUTHENTICATE */
.vg-auth-banner{border-radius:16px;overflow:hidden;margin-bottom:28px;max-height:280px}
.vg-auth-banner img{width:100%;height:100%;object-fit:cover;object-position:center center;display:block}
.vg-auth-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:20px}
.vg-auth-card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:22px;position:relative}
.vg-auth-icon{width:42px;height:42px;border-radius:10px;background:rgba(184,150,62,.08);color:var(--gold);display:flex;align-items:center;justify-content:center;margin-bottom:12px}
.vg-auth-num{position:absolute;top:18px;right:20px;font-family:'Fraunces',serif;font-size:28px;font-weight:300;color:rgba(184,150,62,.15);line-height:1}
.vg-auth-card h4{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:6px}
.vg-auth-card p{font-size:13px;color:var(--ink3);font-weight:300;line-height:1.7}
.vg-auth-note{padding:16px 20px;border-radius:12px;background:var(--accent-bg);border-left:3px solid var(--gold);font-size:13px;color:var(--ink2);font-weight:300;line-height:1.7;font-style:italic}
@media(max-width:768px){
.vg-auth-grid{grid-template-columns:1fr 1fr}
.vg-auth-grid .vg-auth-card:last-child{grid-column:1/-1}
}
@media(max-width:480px){
.vg-auth-grid{grid-template-columns:1fr}
.vg-auth-grid .vg-auth-card:last-child{grid-column:auto}
.vg-auth-banner{max-height:180px}
}

/* HEALTH */
.vg-health-row{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.vg-health-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.vg-health-card{padding:20px;border-radius:12px;background:var(--off);border:1px solid var(--border)}
.vg-health-card h4{font-size:13.5px;font-weight:600;color:var(--ink);margin-bottom:4px}
.vg-health-card p{font-size:12.5px;color:var(--ink3);font-weight:300;line-height:1.6}
.vg-health-img{border-radius:16px;overflow:hidden;aspect-ratio:4/3}
.vg-health-img img{width:100%;height:100%;object-fit:cover}
@media(max-width:768px){.vg-health-row{grid-template-columns:1fr;gap:32px}.vg-health-img{order:-1}}

/* COMPARISON */
.vg-cmp-bg{background:var(--off);border-top:1px solid var(--border);border-bottom:1px solid var(--border)}
.vg-cmp-wrap{background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden}
.vg-cmp-table{width:100%;border-collapse:collapse}
.vg-cmp-table thead th{padding:16px 20px;font-family:'Fraunces',serif;font-size:15px;font-weight:600;color:var(--ink);text-align:left;border-bottom:2px solid var(--border)}
.vg-cmp-table thead th:first-child{width:130px}
.vg-cmp-table thead .vg-cmp-th-nx{color:var(--gold);background:rgba(184,150,62,.05)}
.vg-cmp-table tbody tr{border-bottom:1px solid var(--border)}
.vg-cmp-table tbody tr:last-child{border-bottom:none}
.vg-cmp-table tbody tr:hover{background:rgba(184,150,62,.02)}
.vg-cmp-table td{padding:14px 20px;font-size:14px;color:var(--ink3);font-weight:300;line-height:1.6;vertical-align:top}
.vg-cmp-td-label{font-weight:600;color:var(--ink);font-size:13px}
.vg-cmp-td-nx{background:rgba(184,150,62,.03)}
.vg-cmp-tip{margin-top:20px;padding:16px 20px;border-radius:12px;background:var(--white);border-left:3px solid var(--gold);font-size:13px;color:var(--ink2);font-weight:300;line-height:1.8;font-style:italic}
@media(max-width:640px){
.vg-cmp-table thead th{padding:12px 14px;font-size:13px}
.vg-cmp-table thead th:first-child{width:90px}
.vg-cmp-table td{padding:10px 14px;font-size:12px}
}

/* TOUR */
.vg-tour-row{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
.vg-tour-schedule{display:flex;flex-direction:column;gap:20px;margin-bottom:24px}
.vg-tour-slot{display:flex;gap:14px}
.vg-tour-time{min-width:120px;font-size:12px;font-weight:600;color:var(--gold);padding-top:2px;letter-spacing:.5px}
.vg-tour-slot-text h4{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:3px}
.vg-tour-slot-text p{font-size:13px;color:var(--ink3);font-weight:300;line-height:1.6}
.vg-tour-festival{padding:18px;border-radius:12px;background:var(--accent-bg);border:1px solid rgba(184,150,62,.15);margin-bottom:24px}
.vg-tour-festival h4{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:6px}
.vg-tour-festival p{font-size:13px;color:var(--ink3);font-weight:300;line-height:1.7}
.vg-tour-tips{padding:18px;border-radius:12px;background:var(--bg);border:1px solid var(--border);margin-bottom:24px}
.vg-tour-tips h4{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:10px}
.vg-tour-tips ul{list-style:none;padding:0;margin:0}
.vg-tour-tips li{font-size:13px;color:var(--ink3);font-weight:300;line-height:1.7;padding:4px 0 4px 20px;position:relative}
.vg-tour-tips li::before{content:'→';position:absolute;left:0;color:var(--gold)}
.vg-tour-btns{display:flex;gap:12px}
.vg-btn{display:inline-flex;align-items:center;gap:8px;padding:13px 28px;border-radius:var(--r);font-size:13px;font-weight:600;cursor:pointer;transition:all .25s;text-decoration:none;border:none;font-family:'Libre Franklin',sans-serif}
.vg-btn-primary{background:var(--gold);color:#fff}
.vg-btn-primary:hover{background:var(--gold-dark);transform:translateY(-1px);box-shadow:0 4px 16px rgba(184,150,62,.3)}
.vg-btn-outline{background:transparent;color:var(--ink);border:1.5px solid var(--border2)}
.vg-btn-outline:hover{border-color:var(--gold);color:var(--gold)}
.vg-tour-img{border-radius:16px;overflow:hidden;aspect-ratio:3/4}
.vg-tour-img img{width:100%;height:100%;object-fit:cover}
@media(max-width:768px){.vg-tour-row{grid-template-columns:1fr;gap:32px}.vg-tour-btns{flex-direction:column}.vg-tour-time{min-width:auto}}

/* SHOPPING */
.vg-shop-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
.vg-shop-card{background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden;display:flex;flex-direction:column}
.vg-shop-card--featured{grid-row:1/3}
.vg-shop-card-img{width:100%;height:200px;object-fit:cover}
.vg-shop-card-body{padding:20px 22px;flex:1}
.vg-shop-icon{width:40px;height:40px;border-radius:10px;background:rgba(184,150,62,.08);display:flex;align-items:center;justify-content:center;margin-bottom:12px}
.vg-shop-card h4{font-size:15px;font-weight:600;color:var(--ink);margin-bottom:8px}
.vg-shop-card p{font-size:13px;color:var(--ink3);font-weight:300;line-height:1.7}
.vg-shop-tip{padding:16px 20px;border-radius:12px;background:var(--accent-bg);border-left:3px solid var(--gold);font-size:13px;color:var(--ink2);font-weight:300;line-height:1.7}
@media(max-width:768px){
.vg-shop-grid{grid-template-columns:1fr}
.vg-shop-card--featured{grid-row:auto}
}

/* STATS */
.vg-stats-bg{background:var(--ink);padding:64px 32px}
.vg-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:32px;max-width:900px;margin:0 auto;text-align:center}
.vg-stat-val{font-family:'Fraunces',serif;font-size:44px;font-weight:400;color:var(--gold-light);line-height:1;margin-bottom:6px}
.vg-stat-label{font-size:12px;color:rgba(255,255,255,.4);font-weight:400;letter-spacing:.5px}
@media(max-width:640px){.vg-stats-grid{grid-template-columns:repeat(2,1fr);gap:28px}.vg-stat-val{font-size:36px}}

/* FAQ */
.vg-faq{max-width:720px;margin:0 auto}
.vg-faq-item{border-bottom:1px solid var(--border);padding:20px 0}
.vg-faq-item:first-child{border-top:1px solid var(--border)}
.vg-faq-q{font-family:'Fraunces',serif;font-size:17px;font-weight:400;color:var(--ink);cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:16px}
.vg-faq-q svg{flex-shrink:0;transition:transform .3s;color:var(--ink3)}
.vg-faq-a{font-size:14px;color:var(--ink3);font-weight:300;line-height:1.7;padding-top:12px}

/* CTA */
.vg-contact-bg{background:var(--off);border-top:1px solid var(--border)}
.vg-contact-layout{display:grid;grid-template-columns:1fr 1.2fr;gap:48px;align-items:start}
.vg-contact-heading{font-family:'Fraunces',serif;font-size:28px;font-weight:400;color:var(--ink);margin-bottom:10px}
.vg-contact-sub{font-size:14px;color:var(--ink3);font-weight:300;line-height:1.7;margin-bottom:28px}
.vg-contact-channels{display:flex;flex-direction:column;gap:16px;margin-bottom:24px}
.vg-contact-ch{display:flex;gap:14px;align-items:flex-start}
.vg-contact-ch svg{flex-shrink:0;margin-top:2px}
.vg-contact-ch strong{display:block;font-size:13px;font-weight:600;color:var(--ink);margin-bottom:2px}
.vg-contact-ch span{font-size:13px;color:var(--ink3);font-weight:300}
.vg-cta-link{font-size:13px;color:var(--accent);font-weight:500;text-decoration:none;transition:color .2s;display:inline-block;margin-top:8px}
.vg-cta-link:hover{color:var(--ink)}
.vg-contact-form-wrap{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:28px 32px}
.vg-contact-form-title{font-family:'Fraunces',serif;font-size:18px;font-weight:500;color:var(--ink);margin-bottom:20px}
.vg-contact-form{display:flex;flex-direction:column;gap:14px}
.vg-form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.vg-form-group{display:flex;flex-direction:column;gap:5px}
.vg-form-group label{font-size:12px;font-weight:600;color:var(--ink2);letter-spacing:.3px}
.vg-form-group input,.vg-form-group textarea{padding:10px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;font-family:'Libre Franklin',sans-serif;color:var(--ink);background:var(--bg);transition:border-color .2s;outline:none;resize:vertical}
.vg-form-group input:focus,.vg-form-group textarea:focus{border-color:var(--gold)}
.vg-form-group input::placeholder,.vg-form-group textarea::placeholder{color:var(--ink3);font-weight:300}
.vg-btn-submit{align-self:flex-start;padding:12px 32px;font-size:14px;cursor:pointer;margin-top:4px}
.vg-btn-submit:disabled{opacity:.6;cursor:not-allowed}
@media(max-width:768px){
.vg-contact-layout{grid-template-columns:1fr;gap:32px}
.vg-form-row{grid-template-columns:1fr}
}

/* FOOTER */
.footer{background:var(--ink);position:relative;overflow:hidden}
.footer::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(135deg,transparent,transparent 80px,rgba(255,255,255,.008) 80px,rgba(255,255,255,.008) 81px);pointer-events:none}
.ft-top{max-width:1400px;margin:0 auto;padding:56px 32px 44px;display:grid;grid-template-columns:1.4fr 1fr 1fr 1.1fr;gap:40px;position:relative;z-index:1}
@media(max-width:900px){.ft-top{grid-template-columns:1fr 1fr;gap:28px}}
@media(max-width:600px){.ft-top{grid-template-columns:1fr;gap:24px}}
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
.ft-copy{font-size:11.5px;color:rgba(255,255,255,.25);font-weight:300}
.ft-copy a{color:rgba(255,255,255,.35);text-decoration:none;transition:color .2s}
.ft-copy a:hover{color:rgba(255,255,255,.6)}
.ft-bot-links{display:flex;gap:20px}
.ft-bot-links a{font-size:11px;color:rgba(255,255,255,.3);text-decoration:none;font-weight:400;transition:color .2s}
.ft-bot-links a:hover{color:rgba(255,255,255,.6)}
.ft-btt{position:fixed;bottom:24px;right:24px;width:44px;height:44px;border-radius:50%;background:var(--gold);color:#fff;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(184,150,62,.3);transition:all .3s;opacity:0;transform:translateY(20px);pointer-events:none;z-index:50}
.ft-btt.show{opacity:1;transform:translateY(0);pointer-events:auto}
.ft-btt:hover{transform:translateY(-3px);box-shadow:0 6px 20px rgba(184,150,62,.4)}
.mob-ov{position:fixed;inset:0;z-index:999;background:rgba(26,23,21,.35);backdrop-filter:blur(3px);animation:fadeIn .2s}
.mob-p{position:absolute;top:0;left:0;bottom:0;width:300px;max-width:85vw;background:var(--white);padding:28px 24px;overflow-y:auto;box-shadow:4px 0 24px rgba(0,0,0,.06);animation:slideRight .3s ease}
@keyframes slideRight{from{transform:translateX(-100%)}to{transform:translateX(0)}}
.mob-hd{display:flex;justify-content:space-between;align-items:center;margin-bottom:32px}
.mob-hd h2{font-family:'Fraunces',serif;font-size:22px;font-weight:400;color:var(--ink)}
.mob-cl{background:none;border:none;font-size:18px;cursor:pointer;color:var(--ink3)}
.mob-lk{display:block;padding:14px 0;font-size:14px;color:var(--ink);font-weight:500;border-bottom:1px solid var(--border);text-decoration:none;letter-spacing:.5px}
.mob-lk:last-of-type{border-bottom:none}
.mob-cta{margin-top:24px;padding:13px;border-radius:var(--r);background:var(--gold);color:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;width:100%;font-family:'Libre Franklin',sans-serif}
@endsection

@section('content')
<div x-data="{ searchOpen: false, query: '', mob: false }"
     @keydown.escape.window="searchOpen = false; mob = false">

    @include('home._header')

    {{-- 1. HERO --}}
    <section class="vg-hero">
        <div class="vg-hero-content">
            <div class="vg-hero-loc">{{ __('village.hero_location') }}</div>
            <h1 class="vg-hero-title">
                {{ __('village.hero_title') }}
                <em>{{ __('village.hero_village') }}</em>
            </h1>
            <p class="vg-hero-sub">{{ __('village.hero_sub') }}</p>
            <div class="vg-hero-quote">{{ __('village.hero_quote') }}</div>
            <div class="vg-hero-scroll" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
            </div>
        </div>
    </section>

    {{-- 2. ABOUT --}}
    <section class="vg-section" id="about">
        <div class="vg-label"><span>{{ __('village.about_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.about_heading') }}</h2>

        <div class="vg-about-row">
            <div class="vg-about-text">
                <p>{{ __('village.about_p1') }}</p>
                <p>{{ __('village.about_p2') }}</p>
                <div class="vg-about-stats">
                    <div class="vg-about-stat">
                        <strong>{{ __('village.about_stat1') }}</strong>
                        <span>{{ __('village.about_stat1l') }}</span>
                    </div>
                    <div class="vg-about-stat">
                        <strong>{{ __('village.about_stat2') }}</strong>
                        <span>{{ __('village.about_stat2l') }}</span>
                    </div>
                </div>
                <div class="vg-about-badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    {{ __('village.about_heritage') }}
                </div>
            </div>
            <div class="vg-about-img">
                <img src="{{ asset($villageImages['village_about_image'] ?? 'images/cong-lang-nha-xa.jpg') }}" alt="{{ __('village.about_img_alt') }}" loading="lazy">
            </div>
        </div>
    </section>

    <div class="vg-divider"><div class="vg-divider-line"></div></div>

    {{-- 3. TIMELINE --}}
    <section class="vg-section" id="timeline">
        <div class="vg-label"><span>{{ __('village.tl_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.tl_heading') }}</h2>
        <p class="vg-sub">{{ __('village.tl_sub') }}</p>

        <div class="vg-tl">
            @foreach(range(1,6) as $i)
            <div class="vg-tl-item">
                <div class="vg-tl-dot"></div>
                <div class="vg-tl-card">
                    <div class="vg-tl-year">{{ __("village.tl{$i}_year") }}</div>
                    <div class="vg-tl-title">{{ __("village.tl{$i}_title") }}</div>
                    <div class="vg-tl-desc">{{ __("village.tl{$i}_desc") }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <div class="vg-divider"><div class="vg-divider-line"></div></div>

    {{-- 5. PROCESS — 10 steps --}}
    <section class="vg-section">
        <div class="vg-label"><span>{{ __('village.proc_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.proc_heading') }}</h2>
        <p class="vg-sub">{{ __('village.proc_sub') }}</p>

        <div class="vg-proc-banner">
            <img src="{{ asset($villageImages['village_process_image'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-2.jpg') }}" alt="{{ __('village.proc_img_alt') }}" loading="lazy">
            <div class="vg-proc-banner-text">{{ __('village.proc_img_alt') }}</div>
        </div>

        @php
        $procIcons = [
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 20l4-16m2 16l4-16M3 8h18M3 16h18"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22c-4-3-8-7-8-12a8 8 0 0116 0c0 5-4 9-8 12z"/><circle cx="12" cy="10" r="3"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M8 12s1.5 4 4 4 4-4 4-4-1.5-4-4-4-4 4-4 4z"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v6l3-3M12 2v6l-3-3"/><rect x="3" y="10" width="18" height="11" rx="2"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="18" rx="2"/><line x1="2" y1="9" x2="22" y2="9"/><line x1="2" y1="15" x2="22" y2="15"/><line x1="8" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="16" y2="21"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/></svg>',
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
        ];
        @endphp

        <div class="vg-proc-grid">
            @foreach(range(1,10) as $i)
            <div class="vg-proc-card">
                <div class="vg-proc-num">{{ $i }}</div>
                <div class="vg-proc-icon">{!! $procIcons[$i-1] !!}</div>
                <div class="vg-proc-name">{{ __("village.proc{$i}_name") }}</div>
                <div class="vg-proc-desc">{{ __("village.proc{$i}_desc") }}</div>
            </div>
            @endforeach
        </div>

        <div class="vg-proc-duration">Toàn bộ quy trình: <strong>7–15 ngày</strong> · Không có hai tấm lụa nào giống nhau hoàn toàn</div>
    </section>

    <div class="vg-divider"><div class="vg-divider-line"></div></div>

    {{-- 6. TECHNIQUES --}}
    <section class="vg-section">
        <div class="vg-label"><span>{{ __('village.tech_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.tech_heading') }}</h2>
        <p class="vg-sub">{{ __('village.tech_sub') }}</p>

        <div class="vg-tech-grid">
            <div class="vg-tech-card">
                <div class="vg-tech-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3c2 5 2 11 0 18"/><path d="M12 2c1 6 1 12 0 19"/><path d="M18 3c-2 5-2 11 0 18"/></svg>
                </div>
                <div class="vg-tech-name">Dệt trơn</div>
                <div class="vg-tech-desc">Mặt lụa mịn màng, bóng đều hai mặt. Sợi dọc và sợi ngang đan xen đều, tạo bề mặt trơn láng rũ tự nhiên.</div>
                <div class="vg-tech-meta">
                    <span><strong>Bề mặt:</strong> Mịn, bóng tự nhiên</span>
                    <span><strong>Trọng lượng:</strong> 35–80 g/m²</span>
                    <span><strong>Ứng dụng:</strong> Áo dài, váy dạ hội, khăn choàng</span>
                    <span><strong>Độ khó:</strong> Trung bình</span>
                </div>
            </div>
            <div class="vg-tech-card">
                <div class="vg-tech-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v16H4z"/><path d="M4 8h16M4 12h16M4 16h16M8 4v16M12 4v16M16 4v16"/></svg>
                </div>
                <div class="vg-tech-name">Dệt vân</div>
                <div class="vg-tech-desc">Hoa văn nổi trực tiếp trên mặt lụa nhờ thay đổi cách đan sợi, không cần in hay thêu. Sang trọng hơn lụa trơn.</div>
                <div class="vg-tech-meta">
                    <span><strong>Bề mặt:</strong> Hoa văn nổi, phản quang</span>
                    <span><strong>Trọng lượng:</strong> 60–120 g/m²</span>
                    <span><strong>Ứng dụng:</strong> Trang phục dạ tiệc, quà tặng cao cấp</span>
                    <span><strong>Độ khó:</strong> Cao</span>
                </div>
            </div>
            <div class="vg-tech-card">
                <div class="vg-tech-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5"/><line x1="12" y1="22" x2="12" y2="15.5"/><polyline points="22 8.5 12 15.5 2 8.5"/></svg>
                </div>
                <div class="vg-tech-name">Dệt jacquard</div>
                <div class="vg-tech-desc">Hoa văn tinh xảo, nhiều chi tiết phức tạp. Đòi hỏi tay nghề cao nhất, mỗi thợ chỉ dệt được 1–2 mét/ngày.</div>
                <div class="vg-tech-meta">
                    <span><strong>Bề mặt:</strong> Chi tiết tinh xảo, nhiều lớp</span>
                    <span><strong>Trọng lượng:</strong> 100–180 g/m²</span>
                    <span><strong>Ứng dụng:</strong> Gấm lễ phục, trang trí nội thất</span>
                    <span><strong>Độ khó:</strong> Rất cao</span>
                </div>
            </div>
            <div class="vg-tech-card">
                <div class="vg-tech-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22c-4-3-8-7-8-12a8 8 0 0116 0c0 5-4 9-8 12z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div class="vg-tech-name">Nhuộm tự nhiên</div>
                <div class="vg-tech-desc">Sử dụng củ nâu, lá chàm, vỏ cây và thảo mộc. Màu trầm ấm, thân thiện với da, không phai loang lổ như nhuộm công nghiệp.</div>
                <div class="vg-tech-meta">
                    <span><strong>Nguyên liệu:</strong> Củ nâu, lá chàm, thảo mộc</span>
                    <span><strong>Tông màu:</strong> Nâu, chàm, vàng tự nhiên</span>
                    <span><strong>Ưu điểm:</strong> An toàn da, không hóa chất</span>
                    <span><strong>Độ bền màu:</strong> Phai đều theo thời gian</span>
                </div>
            </div>
        </div>

        <div class="vg-tech-note">
            <strong>Thông số chung:</strong> Mật độ 80–120 sợi/cm · Khổ vải 90cm &amp; 110cm · 100% tơ tằm Bombyx mori · Đơn vị tơ 20/22 denier. Nha Xá vẫn duy trì nhuộm tự nhiên song song với thuốc nhuộm công nghiệp đạt chuẩn an toàn để đáp ứng nhu cầu đa dạng màu sắc hiện đại.
        </div>
    </section>

    <div class="vg-divider"><div class="vg-divider-line"></div></div>

    {{-- 7. PRODUCTS --}}
    <div class="vg-prod-bg">
        <section class="vg-section">
            <div class="vg-label"><span>{{ __('village.prod_label') }}</span></div>
            <h2 class="vg-heading">{{ __('village.prod_heading') }}</h2>
            <p class="vg-sub">{{ __('village.prod_sub') }}</p>

            {{-- Featured product --}}
            <div class="vg-prod-hero">
                <div class="vg-prod-hero-img">
                    <img src="{{ asset($villageImages['village_product_image'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-3.jpg') }}" alt="Showroom lụa Nha Xá" loading="lazy">
                </div>
                <div class="vg-prod-hero-text">
                    <h3>Lụa cắt mét — Sản phẩm chủ lực</h3>
                    <p>Sản phẩm chủ lực của làng nghề với ba dòng chính: <strong style="color:var(--gold)">lụa trơn</strong> mặt mịn bóng đều, rũ tự nhiên cho áo dài và váy; <strong style="color:var(--gold)">lụa vân</strong> hoa văn nổi trực tiếp trên mặt vải nhờ kỹ thuật đan sợi phức tạp; và <strong style="color:var(--gold)">lụa đũi</strong> texture mộc mạc, thoáng mát cho trang phục mùa hè.</p>
                    <p>Tất cả dệt từ 100% tơ tằm tự nhiên Bombyx mori, nhuộm từ củ nâu, lá chàm hoặc thuốc nhuộm công nghiệp đạt chuẩn an toàn. Mỗi tấm lụa đều mang dấu tay của người thợ — không có hai tấm nào giống nhau hoàn toàn.</p>
                    <div class="vg-prod-hero-specs">
                        <div class="vg-prod-hero-spec">
                            <strong>3</strong>
                            <span>Loại dệt</span>
                        </div>
                        <div class="vg-prod-hero-spec">
                            <strong>80–120</strong>
                            <span>sợi/cm</span>
                        </div>
                        <div class="vg-prod-hero-spec">
                            <strong>90–110</strong>
                            <span>cm khổ vải</span>
                        </div>
                        <div class="vg-prod-hero-spec">
                            <strong>35–180</strong>
                            <span>g/m²</span>
                        </div>
                        <div class="vg-prod-hero-spec">
                            <strong>20/22</strong>
                            <span>denier</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Other products --}}
            <div class="vg-prod-trio">
                <div class="vg-prod-trio-card">
                    <h4>Trang phục lụa</h4>
                    <p>Áo dài truyền thống, cách tân, cô dâu — mềm rũ, ôm dáng tự nhiên. Cùng thiết kế đương đại: váy dạ hội, đầm suông, sơ mi, blazer. May đo theo số đo riêng.</p>
                    <ul class="vg-prod-trio-details">
                        <li><strong>Áo dài:</strong> Truyền thống, cách tân, cô dâu</li>
                        <li><strong>Thời trang:</strong> Váy, đầm, sơ mi, blazer</li>
                        <li><strong>May đo:</strong> Theo số đo riêng từng khách</li>
                        <li><strong>Xu hướng:</strong> Thời trang bền vững, eco-fashion</li>
                    </ul>
                </div>
                <div class="vg-prod-trio-card">
                    <h4>Chăn & Nội thất lụa</h4>
                    <p>Ruột chăn 100% tơ tằm — nhẹ, ôm người, điều hòa nhiệt độ cả bốn mùa. Kháng khuẩn tự nhiên, hút ẩm đến 11%, đặc biệt tốt cho người hen suyễn và viêm mũi dị ứng.</p>
                    <ul class="vg-prod-trio-details">
                        <li><strong>Chăn:</strong> Tơ tằm nguyên chất, 0.5–2kg</li>
                        <li><strong>Gối:</strong> Vỏ gối lụa, giảm nếp nhăn da</li>
                        <li><strong>Hút ẩm:</strong> Đến 11% — cao nhất sợi tự nhiên</li>
                        <li><strong>Đặc biệt:</strong> Kháng khuẩn, hypoallergenic</li>
                    </ul>
                </div>
                <div class="vg-prod-trio-card">
                    <h4>Khăn lụa & Quà tặng</h4>
                    <p>Khăn choàng 100% tơ tằm mềm mát, ví lụa, túi lụa, hộp quà — sản phẩm tinh tế mang hồn Việt. Đóng gói hộp lụa cao cấp, phù hợp biếu tặng và lưu niệm.</p>
                    <ul class="vg-prod-trio-details">
                        <li><strong>Khăn:</strong> 50×180cm, 70×200cm, nhiều màu</li>
                        <li><strong>Quà tặng:</strong> Ví, túi, bookmark, hộp quà</li>
                        <li><strong>Đóng gói:</strong> Hộp lụa in thương hiệu</li>
                        <li><strong>Phù hợp:</strong> Sinh nhật, đối tác, quà DN</li>
                    </ul>
                </div>
            </div>

            <div class="vg-prod-cta">
                <p><strong>Đặt hàng sỉ & may theo yêu cầu</strong> — Nhiều nhà thiết kế thời trang đã kết hợp lụa Nha Xá trong bộ sưu tập: lụa trơn cho thân áo mềm rũ, lụa vân cho phần cổ và tay áo cần hoa văn.</p>
                <a href="https://nhaxa.vn">Liên hệ báo giá →</a>
            </div>
        </section>
    </div>

    {{-- 8. AUTHENTICATE --}}
    <section class="vg-section">
        <div class="vg-label"><span>{{ __('village.auth_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.auth_heading') }}</h2>
        <p class="vg-sub">{{ __('village.auth_sub') }}</p>

        <div class="vg-auth-banner">
            <img src="{{ asset($villageImages['village_auth_image'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-4.jpg') }}" alt="{{ __('village.auth_img_alt') }}" loading="lazy">
        </div>

        <div class="vg-auth-grid">
            <div class="vg-auth-card">
                <div class="vg-auth-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                </div>
                <div class="vg-auth-num">01</div>
                <h4>{{ __('village.auth1_title') }}</h4>
                <p>{{ __('village.auth1_desc') }}</p>
            </div>
            <div class="vg-auth-card">
                <div class="vg-auth-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 11V6a2 2 0 00-2-2H4a2 2 0 00-2 2v5"/><path d="M14 22H2v-3a5 5 0 015-5h2a5 5 0 015 5v3z"/><circle cx="17" cy="15.5" r="3.5"/><path d="M22 19l-1.5-1.5"/></svg>
                </div>
                <div class="vg-auth-num">02</div>
                <h4>{{ __('village.auth2_title') }}</h4>
                <p>{{ __('village.auth2_desc') }}</p>
            </div>
            <div class="vg-auth-card">
                <div class="vg-auth-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </div>
                <div class="vg-auth-num">03</div>
                <h4>{{ __('village.auth3_title') }}</h4>
                <p>{{ __('village.auth3_desc') }}</p>
            </div>
            <div class="vg-auth-card">
                <div class="vg-auth-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 14.899A7 7 0 1115.71 8h1.79a4.5 4.5 0 012.5 8.242"/><path d="M12 12v9"/><path d="M8 17h8"/></svg>
                </div>
                <div class="vg-auth-num">04</div>
                <h4>{{ __('village.auth4_title') }}</h4>
                <p>{{ __('village.auth4_desc') }}</p>
            </div>
            <div class="vg-auth-card">
                <div class="vg-auth-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
                <div class="vg-auth-num">05</div>
                <h4>{{ __('village.auth5_title') }}</h4>
                <p>{{ __('village.auth5_desc') }}</p>
            </div>
        </div>

        <div class="vg-auth-note">{{ __('village.auth_note') }}</div>
    </section>

    <div class="vg-divider"><div class="vg-divider-line"></div></div>

    {{-- 9. HEALTH BENEFITS --}}
    <section class="vg-section">
        <div class="vg-label"><span>{{ __('village.health_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.health_heading') }}</h2>
        <p class="vg-sub">{{ __('village.health_sub') }}</p>

        <div class="vg-health-row">
            <div class="vg-health-img">
                <img src="{{ asset($villageImages['village_health_image'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-5.jpg') }}" alt="{{ __('village.health_img_alt') }}" loading="lazy">
            </div>
            <div>
                <div class="vg-health-grid">
                    @foreach(range(1,4) as $i)
                    <div class="vg-health-card">
                        <h4>{{ __("village.health{$i}_title") }}</h4>
                        <p>{{ __("village.health{$i}_desc") }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="vg-divider"><div class="vg-divider-line"></div></div>

    {{-- 10. COMPARISON --}}
    <div class="vg-cmp-bg">
        <section class="vg-section">
            <div class="vg-label"><span>{{ __('village.cmp_label') }}</span></div>
            <h2 class="vg-heading">{{ __('village.cmp_heading') }}</h2>
            <p class="vg-sub">{{ __('village.cmp_sub') }}</p>

            <div class="vg-cmp-wrap">
                <table class="vg-cmp-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th class="vg-cmp-th-nx">{{ __('village.cmp_nhaxa') }}</th>
                            <th>{{ __('village.cmp_vanphuc') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(range(1,6) as $i)
                        <tr>
                            <td class="vg-cmp-td-label">{{ __("village.cmp_r{$i}") }}</td>
                            <td class="vg-cmp-td-nx">{{ __("village.cmp_r{$i}a") }}</td>
                            <td>{{ __("village.cmp_r{$i}b") }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="vg-cmp-tip">{{ __('village.cmp_tip') }}</div>
        </section>
    </div>

    {{-- 11. TOUR & EXPERIENCE --}}
    <section class="vg-section">
        <div class="vg-label"><span>{{ __('village.tour_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.tour_heading') }}</h2>
        <p class="vg-sub">{{ __('village.tour_sub') }}</p>

        <div class="vg-tour-row">
            <div>
                <div class="vg-tour-schedule">
                    <div class="vg-tour-slot">
                        <div class="vg-tour-time">{{ __('village.tour_am') }}</div>
                        <div class="vg-tour-slot-text">
                            <p>{{ __('village.tour_am_desc') }}</p>
                        </div>
                    </div>
                    <div class="vg-tour-slot">
                        <div class="vg-tour-time">{{ __('village.tour_noon') }}</div>
                        <div class="vg-tour-slot-text">
                            <p>{{ __('village.tour_noon_desc') }}</p>
                        </div>
                    </div>
                    <div class="vg-tour-slot">
                        <div class="vg-tour-time">{{ __('village.tour_pm') }}</div>
                        <div class="vg-tour-slot-text">
                            <p>{{ __('village.tour_pm_desc') }}</p>
                        </div>
                    </div>
                </div>

                <div class="vg-tour-festival">
                    <h4>{{ __('village.tour_festival_title') }}</h4>
                    <p>{{ __('village.tour_festival_desc') }}</p>
                </div>

                <div class="vg-tour-tips">
                    <h4>{{ __('village.tour_tips_title') }}</h4>
                    <ul>
                        <li>{{ __('village.tour_tip1') }}</li>
                        <li>{{ __('village.tour_tip2') }}</li>
                        <li>{{ __('village.tour_tip3') }}</li>
                    </ul>
                </div>

                <div class="vg-tour-btns">
                    <a href="#" class="vg-btn vg-btn-primary">{{ __('village.tour_book') }}</a>
                    <a href="#" class="vg-btn vg-btn-outline">{{ __('village.tour_call') }}</a>
                </div>
            </div>

            <div class="vg-tour-img">
                <img src="{{ asset($villageImages['village_tour_image'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-7.jpg') }}" alt="{{ __('village.tour_img_alt') }}" loading="lazy">
            </div>
        </div>
    </section>

    <div class="vg-divider"><div class="vg-divider-line"></div></div>

    {{-- 12. SHOPPING --}}
    <section class="vg-section">
        <div class="vg-label"><span>{{ __('village.shop_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.shop_heading') }}</h2>
        <p class="vg-sub">{{ __('village.shop_sub') }}</p>

        <div class="vg-shop-grid">
            <div class="vg-shop-card vg-shop-card--featured">
                <img src="{{ asset($villageImages['village_shop_image'] ?? 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-8.jpg') }}" alt="{{ __('village.shop_img_alt') }}" loading="lazy" class="vg-shop-card-img">
                <div class="vg-shop-card-body">
                    <h4>{{ __('village.shop_offline') }}</h4>
                    <p>{{ __('village.shop_offline_desc') }}</p>
                </div>
            </div>
            <div class="vg-shop-card">
                <div class="vg-shop-card-body">
                    <div class="vg-shop-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                    <h4>{{ __('village.shop_online') }}</h4>
                    <p>{{ __('village.shop_online_desc') }}</p>
                </div>
            </div>
            <div class="vg-shop-card">
                <div class="vg-shop-card-body">
                    <div class="vg-shop-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    <h4>{{ __('village.shop_wholesale') }}</h4>
                    <p>{{ __('village.shop_wholesale_desc') }}</p>
                </div>
            </div>
        </div>
        <div class="vg-shop-tip">{{ __('village.shop_tip') }}</div>
    </section>

    {{-- 13. STATS --}}
    <div class="vg-stats-bg">
        <div class="vg-stats-grid">
            @foreach(range(1,4) as $i)
            <div>
                <div class="vg-stat-val">{{ __("village.stat{$i}") }}</div>
                <div class="vg-stat-label">{{ __("village.stat{$i}l") }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 14. FAQ --}}
    <section class="vg-section">
        <div class="vg-label"><span>{{ __('village.faq_label') }}</span></div>
        <h2 class="vg-heading">{{ __('village.faq_heading') }}</h2>

        <div class="vg-faq" x-data="{ open: null }">
            @foreach(range(1,5) as $i)
            <div class="vg-faq-item">
                <div class="vg-faq-q" @click="open = open === {{ $i }} ? null : {{ $i }}">
                    {{ __("village.faq{$i}_q") }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" :style="open === {{ $i }} ? 'transform:rotate(180deg)' : ''"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="vg-faq-a" x-show="open === {{ $i }}" x-collapse>
                    {{ __("village.faq{$i}_a") }}
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- 15. CONTACT FORM --}}
    <div class="vg-contact-bg">
        <section class="vg-section">
            <div class="vg-contact-layout">
                <div class="vg-contact-info">
                    <h2 class="vg-contact-heading">{{ __('village.cta_heading') }}</h2>
                    <p class="vg-contact-sub">{{ __('village.cta_sub') }}</p>

                    <div class="vg-contact-channels">
                        <div class="vg-contact-ch">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            <div>
                                <strong>{{ __('village.contact_phone_label') }}</strong>
                                <span>{{ __('village.contact_phone') }}</span>
                            </div>
                        </div>
                        <div class="vg-contact-ch">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <div>
                                <strong>{{ __('village.contact_email_label') }}</strong>
                                <span>{{ __('village.contact_email') }}</span>
                            </div>
                        </div>
                        <div class="vg-contact-ch">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <div>
                                <strong>{{ __('village.contact_address_label') }}</strong>
                                <span>{{ __('village.contact_address') }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="vg-contact-form-wrap">
                    <h3 class="vg-contact-form-title">{{ __('village.contact_form_title') }}</h3>
                    <form class="vg-contact-form" x-data="{ sending: false, sent: false, error: '' }" @submit.prevent="
                        sending = true; error = '';
                        fetch('{{ route('contact.store') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                            body: JSON.stringify(Object.fromEntries(new FormData($el)))
                        }).then(r => r.json()).then(d => { sending = false; if(d.success){ sent = true; $el.reset(); } else { error = d.message || 'Có lỗi xảy ra'; } }).catch(() => { sending = false; error = 'Có lỗi xảy ra, vui lòng thử lại.'; })
                    ">
                        <input type="hidden" name="source" value="village">
                        {{-- Honeypot fields --}}
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">
                        <input type="text" name="url" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">
                        <input type="email" name="email_confirm" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">
                        <div class="vg-form-error" x-show="error" x-text="error" x-cloak style="color:#c0392b;font-size:13px;margin-bottom:8px"></div>
                        <div class="vg-form-row">
                            <div class="vg-form-group">
                                <label>{{ __('village.contact_name') }} *</label>
                                <input type="text" name="name" required placeholder="{{ __('village.contact_name_ph') }}">
                            </div>
                            <div class="vg-form-group">
                                <label>{{ __('village.contact_email_field') }} *</label>
                                <input type="email" name="email" required placeholder="{{ __('village.contact_email_ph') }}">
                            </div>
                        </div>
                        <div class="vg-form-row">
                            <div class="vg-form-group">
                                <label>{{ __('village.contact_phone_field') }}</label>
                                <input type="tel" name="phone" placeholder="{{ __('village.contact_phone_ph') }}">
                            </div>
                            <div class="vg-form-group">
                                <label>{{ __('village.contact_subject') }}</label>
                                <input type="text" name="subject" placeholder="{{ __('village.contact_subject_ph') }}">
                            </div>
                        </div>
                        <div class="vg-form-group">
                            <label>{{ __('village.contact_message') }} *</label>
                            <textarea name="message" rows="4" required placeholder="{{ __('village.contact_message_ph') }}"></textarea>
                        </div>
                        <button type="submit" class="vg-btn vg-btn-primary vg-btn-submit" :disabled="sending">
                            <span x-show="!sending && !sent">{{ __('village.contact_send') }}</span>
                            <span x-show="sending" x-cloak>{{ __('village.contact_sending') }}</span>
                            <span x-show="sent" x-cloak>{{ __('village.contact_sent') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    @include('home._footer')

</div>
@endsection

@section('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
