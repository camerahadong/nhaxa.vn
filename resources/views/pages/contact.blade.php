@extends('layouts.app')

@section('title', __('contact.title'))
@section('meta_description', __('contact.meta_desc'))

@section('styles')
/* Header, Lang, Search CSS loaded from _header partial */

/* FOOTER */
.footer{background:var(--ink);position:relative;overflow:hidden}
.footer::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(135deg,transparent,transparent 80px,rgba(255,255,255,.008) 80px,rgba(255,255,255,.008) 81px);pointer-events:none}
.ft-top{max-width:1400px;margin:0 auto;padding:56px 32px 44px;display:grid;grid-template-columns:1.4fr 1fr 1fr 1.1fr;gap:40px;position:relative;z-index:1}
@media(max-width:960px){.ft-top{grid-template-columns:1fr 1fr;gap:32px}}
@media(max-width:600px){.ft-top{grid-template-columns:1fr;gap:28px;padding:40px 20px 32px}}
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

/* CONTACT PAGE */
.ct-hero{background:var(--ink);padding:100px 32px 64px;text-align:center;position:relative;overflow:hidden}
.ct-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 30% 80%,rgba(184,150,62,.08),transparent 60%),radial-gradient(circle at 70% 20%,rgba(184,150,62,.05),transparent 50%)}
.ct-hero-label{font-size:10px;letter-spacing:3px;text-transform:uppercase;font-weight:600;color:var(--gold-light);margin-bottom:16px;position:relative;z-index:1}
.ct-hero h1{font-family:'Fraunces',serif;font-size:clamp(32px,5vw,48px);font-weight:400;color:#fff;line-height:1.2;margin-bottom:10px;position:relative;z-index:1}
.ct-hero h1 em{font-style:italic;color:var(--gold-light)}
.ct-hero p{font-size:15px;color:rgba(255,255,255,.5);font-weight:300;max-width:520px;margin:0 auto;line-height:1.7;position:relative;z-index:1}

.ct-body{max-width:1100px;margin:0 auto;padding:56px 32px 72px;display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
@media(max-width:768px){.ct-body{grid-template-columns:1fr;gap:40px;padding:40px 16px 56px}}

/* Left: Contact Info */
.ct-info{display:flex;flex-direction:column;gap:28px}
.ct-info-title{font-family:'Fraunces',serif;font-size:24px;font-weight:400;color:var(--ink);margin-bottom:4px}
.ct-info-sub{font-size:14px;color:var(--ink3);font-weight:300;line-height:1.7;margin-bottom:8px}

.ct-item{display:flex;gap:16px;align-items:flex-start}
.ct-item-icon{width:44px;height:44px;border-radius:12px;background:var(--accent-bg);border:1px solid rgba(184,150,62,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--gold)}
.ct-item-body h4{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:3px}
.ct-item-body p{font-size:13px;color:var(--ink3);font-weight:300;line-height:1.6}
.ct-item-body a{color:var(--gold);font-weight:500;transition:color .2s}
.ct-item-body a:hover{color:var(--gold-dark)}

.ct-hours{background:var(--accent-bg);border:1px solid rgba(184,150,62,.12);border-radius:14px;padding:20px 24px}
.ct-hours h4{font-size:13px;font-weight:600;color:var(--gold-dark);margin-bottom:10px;display:flex;align-items:center;gap:8px}
.ct-hours-row{display:flex;justify-content:space-between;font-size:13px;color:var(--ink2);padding:5px 0;font-weight:300}
.ct-hours-row span:last-child{font-weight:500;color:var(--ink)}

.ct-socials{display:flex;gap:10px;margin-top:4px}
.ct-soc{width:42px;height:42px;border-radius:12px;background:var(--off);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--ink3);transition:all .25s}
.ct-soc:hover{background:var(--accent-bg);border-color:var(--gold-light);color:var(--gold);transform:translateY(-2px)}

/* Right: Contact Form */
.ct-form-wrap{background:var(--white);border:1px solid var(--border);border-radius:20px;padding:36px;box-shadow:0 4px 24px rgba(26,23,21,.04)}
.ct-form-title{font-family:'Fraunces',serif;font-size:22px;font-weight:400;color:var(--ink);margin-bottom:4px}
.ct-form-sub{font-size:13px;color:var(--ink3);font-weight:300;margin-bottom:24px}

.ct-field{margin-bottom:18px}
.ct-field label{display:block;font-size:12px;font-weight:600;color:var(--ink2);margin-bottom:6px;letter-spacing:.3px}
.ct-field label .req{color:#C0392B;margin-left:2px}
.ct-field input,.ct-field textarea,.ct-field select{width:100%;padding:12px 16px;border:1.5px solid var(--border2);border-radius:10px;font-family:inherit;font-size:14px;color:var(--ink);background:var(--bg);transition:all .2s;outline:none;font-weight:400}
.ct-field input:focus,.ct-field textarea:focus,.ct-field select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(184,150,62,.1);background:var(--white)}
.ct-field input::placeholder,.ct-field textarea::placeholder{color:var(--ink4);font-weight:300}
.ct-field textarea{resize:vertical;min-height:130px}
.ct-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:480px){.ct-row{grid-template-columns:1fr}}

.ct-submit{width:100%;padding:14px 24px;border:none;border-radius:12px;background:var(--ink);color:var(--white);font-size:14px;font-weight:600;letter-spacing:.3px;transition:all .3s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:6px}
.ct-submit:hover{background:var(--gold);box-shadow:0 4px 16px rgba(184,150,62,.25);transform:translateY(-1px)}
.ct-submit:active{transform:translateY(0)}
.ct-submit:disabled{opacity:.5;cursor:not-allowed;transform:none}

.ct-success{background:rgba(46,125,50,.08);border:1px solid rgba(46,125,50,.2);border-radius:12px;padding:16px 20px;display:flex;align-items:center;gap:12px;margin-bottom:20px}
.ct-success-icon{width:36px;height:36px;border-radius:10px;background:rgba(46,125,50,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#2E7D32}
.ct-success p{font-size:14px;color:#2E7D32;font-weight:500}

/* Map */
.ct-map{max-width:1100px;margin:0 auto;padding:0 32px 72px}
@media(max-width:768px){.ct-map{padding:0 16px 56px}}
.ct-map-wrap{border-radius:20px;overflow:hidden;border:1px solid var(--border);box-shadow:0 4px 24px rgba(26,23,21,.04);aspect-ratio:21/9}
@media(max-width:768px){.ct-map-wrap{aspect-ratio:16/10}}
.ct-map-wrap iframe{width:100%;height:100%;border:none}
@endsection

@section('content')
@include('home._header')

{{-- Hero --}}
<section class="ct-hero">
    <div class="ct-hero-label">{{ __('contact.hero_label') }}</div>
    <h1>{{ $s['contact_hero_title'] ?? 'Kết nối cùng Nha Xá' }}</h1>
    <p>{{ $s['contact_hero_desc'] ?? '' }}</p>
</section>

{{-- Body: Info + Form --}}
<div class="ct-body">
    {{-- Left: Contact Info --}}
    <div class="ct-info">
        <div>
            <h2 class="ct-info-title">{{ __('contact.info_title') }}</h2>
            <p class="ct-info-sub">{{ __('contact.info_sub') }}</p>
        </div>

        <div class="ct-item">
            <div class="ct-item-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div class="ct-item-body">
                <h4>{{ __('contact.address') }}</h4>
                <p>{!! nl2br(e($s['contact_address'] ?? '')) !!}</p>
            </div>
        </div>

        <div class="ct-item">
            <div class="ct-item-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.81.37 1.61.7 2.36a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.75.33 1.55.57 2.36.7A2 2 0 0122 16.92z"/></svg>
            </div>
            <div class="ct-item-body">
                <h4>{{ __('contact.phone') }}</h4>
                <p><a href="tel:{{ $s['contact_phone'] ?? '' }}">{{ $s['contact_phone'] ?? '' }}</a></p>
            </div>
        </div>

        <div class="ct-item">
            <div class="ct-item-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div class="ct-item-body">
                <h4>{{ __('contact.email') }}</h4>
                <p><a href="mailto:{{ $s['contact_email'] ?? '' }}">{{ $s['contact_email'] ?? '' }}</a></p>
            </div>
        </div>

        <div class="ct-item">
            <div class="ct-item-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
            </div>
            <div class="ct-item-body">
                <h4>{{ __('contact.zalo') }}</h4>
                <p>{{ $s['contact_zalo'] ?? '' }}</p>
            </div>
        </div>

        <div class="ct-hours">
            <h4>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                {{ __('contact.hours') }}
            </h4>
            <div class="ct-hours-row"><span>{{ __('contact.weekday') }}</span><span>{{ $s['contact_hours_weekday'] ?? '' }}</span></div>
            <div class="ct-hours-row"><span>{{ __('contact.saturday') }}</span><span>{{ $s['contact_hours_saturday'] ?? '' }}</span></div>
            <div class="ct-hours-row"><span>{{ __('contact.sunday') }}</span><span>{{ $s['contact_hours_sunday'] ?? '' }}</span></div>
        </div>

        <div>
            <div style="font-size:12px;font-weight:600;color:var(--ink2);margin-bottom:10px;letter-spacing:.3px">{{ __('contact.follow_us') }}</div>
            <div class="ct-socials">
                @if($s['contact_facebook'] ?? '')
                <a class="ct-soc" href="{{ $s['contact_facebook'] }}" target="_blank" title="Facebook">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                </a>
                @endif
                @if($s['contact_instagram'] ?? '')
                <a class="ct-soc" href="{{ $s['contact_instagram'] }}" target="_blank" title="Instagram">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1.5" fill="currentColor" stroke="none"/></svg>
                </a>
                @endif
                @if($s['contact_youtube'] ?? '')
                <a class="ct-soc" href="{{ $s['contact_youtube'] }}" target="_blank" title="YouTube">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23 9.71a8.5 8.5 0 00-.91-4.13 2.92 2.92 0 00-1.72-1A78.4 78.4 0 0012 4.27a78.5 78.5 0 00-8.34.3 2.87 2.87 0 00-1.72 1A8.5 8.5 0 001 9.71a57.5 57.5 0 000 4.58 8.5 8.5 0 00.91 4.13 2.92 2.92 0 001.72 1A78.4 78.4 0 0012 19.73a78.4 78.4 0 008.34-.3 2.87 2.87 0 001.72-1 8.5 8.5 0 00.91-4.13 57.5 57.5 0 000-4.58zM9.74 14.85V8.55l5.53 3.15-5.53 3.15z"/></svg>
                </a>
                @endif
                @if($s['contact_tiktok'] ?? '')
                <a class="ct-soc" href="{{ $s['contact_tiktok'] }}" target="_blank" title="TikTok">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.8.1V9.01a6.27 6.27 0 00-.8-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V9.39a8.16 8.16 0 004.77 1.53V7.47a4.85 4.85 0 01-1-.78z"/></svg>
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Right: Form --}}
    <div class="ct-form-wrap" x-data="contactForm()">
        <h3 class="ct-form-title">{{ __('contact.form_title') }}</h3>
        <p class="ct-form-sub">{{ __('contact.form_sub') }}</p>

        <template x-if="success">
            <div class="ct-success">
                <div class="ct-success-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <p>{{ __('contact.form_success') }}</p>
            </div>
        </template>

        <form @submit.prevent="submit">
            <input type="hidden" name="_token" :value="token">
            <input type="hidden" name="source" value="contact-page">
            {{-- Honeypot fields (ẩn, chỉ bot fill) --}}
            <input type="text" name="website" x-model="form.website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">
            <input type="text" name="url" x-model="form.url" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">
            <input type="email" name="email_confirm" x-model="form.email_confirm" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">

            <div class="ct-row">
                <div class="ct-field">
                    <label>{{ __('contact.name') }} <span class="req">*</span></label>
                    <input type="text" name="name" x-model="form.name" placeholder="{{ __('contact.name_ph') }}" required>
                </div>
                <div class="ct-field">
                    <label>Email</label>
                    <input type="email" name="email" x-model="form.email" placeholder="email@example.com">
                </div>
            </div>

            <div class="ct-row">
                <div class="ct-field">
                    <label>{{ __('contact.phone_field') }}</label>
                    <input type="tel" name="phone" x-model="form.phone" placeholder="{{ __('contact.phone_ph') }}">
                </div>
                <div class="ct-field">
                    <label>{{ __('contact.subject') }}</label>
                    <select name="subject" x-model="form.subject">
                        <option value="">{{ __('contact.subject_ph') }}</option>
                        <option value="{{ __('contact.subject_order') }}">{{ __('contact.subject_order') }}</option>
                        <option value="{{ __('contact.subject_business') }}">{{ __('contact.subject_business') }}</option>
                        <option value="{{ __('contact.subject_tour') }}">{{ __('contact.subject_tour') }}</option>
                        <option value="{{ __('contact.subject_aodai') }}">{{ __('contact.subject_aodai') }}</option>
                        <option value="{{ __('contact.subject_press') }}">{{ __('contact.subject_press') }}</option>
                        <option value="{{ __('contact.subject_other') }}">{{ __('contact.subject_other') }}</option>
                    </select>
                </div>
            </div>

            <div class="ct-field">
                <label>{{ __('contact.message') }} <span class="req">*</span></label>
                <textarea name="message" x-model="form.message" placeholder="{{ __('contact.message_ph') }}" required></textarea>
            </div>

            <button type="submit" class="ct-submit" :disabled="loading">
                <template x-if="loading">
                    <svg class="animate-spin" width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                </template>
                <span x-text="loading ? '{{ __('contact.sending') }}' : '{{ __('contact.send') }}'"></span>
                <template x-if="!loading">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </template>
            </button>
        </form>

        <template x-if="error">
            <p style="color:#C0392B;font-size:13px;margin-top:12px" x-text="error"></p>
        </template>
    </div>
</div>

{{-- Map --}}
<div class="ct-map">
    <div class="ct-map-wrap">
        @if($s['contact_map_embed'] ?? '')
        <iframe src="{{ $s['contact_map_embed'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        @endif
    </div>
</div>

@include('home._footer')

@endsection

@section('scripts')
<script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>@keyframes spin{to{transform:rotate(360deg)}}.animate-spin{animation:spin 1s linear infinite}</style>
<script>
function contactForm() {
    return {
        token: '{{ csrf_token() }}',
        form: { name: '', email: '', phone: '', subject: '', message: '', website: '', url: '', email_confirm: '' },
        loading: false,
        success: false,
        error: null,
        async submit() {
            this.loading = true;
            this.error = null;
            try {
                const res = await fetch('{{ route("contact.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.token
                    },
                    body: JSON.stringify({...this.form, source: 'contact-page'})
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    this.success = true;
                    this.form = { name: '', email: '', phone: '', subject: '', message: '', website: '', url: '', email_confirm: '' };
                    setTimeout(() => this.success = false, 8000);
                } else {
                    const msgs = data.errors ? Object.values(data.errors).flat() : [];
                    this.error = msgs.length ? msgs[0] : '{{ __('contact.error_generic') }}';
                }
            } catch (e) {
                this.error = '{{ __('contact.error_network') }}';
            }
            this.loading = false;
        }
    }
}
</script>
@endsection
