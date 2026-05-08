@extends('layouts.auth')

@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

<div class="lp-root">
    <div class="lp-bg" style="background-image: url('{{ $pengaturan->background_website ? asset($pengaturan->background_website) : asset("pengaturan/default-bg.jpg") }}')"></div>
    <div class="lp-overlay"></div>

    <div class="lp-split">

        {{-- LEFT PANEL --}}
        <div class="lp-brand">
            <div class="lp-brand-inner">
                <div class="lp-brand-logo">
                    @if($pengaturan && $pengaturan->logo_koperasi)
                        <img src="{{ asset($pengaturan->logo_koperasi) }}" alt="Logo" class="lp-logo-img">
                    @else
                        <div class="lp-logo-placeholder">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 2L29 9.5V22.5L16 30L3 22.5V9.5L16 2Z" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M16 8L23 12V20L16 24L9 20V12L16 8Z" fill="white" fill-opacity="0.3" stroke="white" stroke-width="1.5" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <div class="lp-brand-text">
                    <h1 class="lp-brand-name">{{ $pengaturan->nama_koperasi ?? 'Koperasi' }}</h1>
                    <p class="lp-brand-tagline">Sistem Pelaporan Keuangan</p>
                </div>

                <div class="lp-brand-divider"></div>

                <div class="lp-brand-features">
                    <div class="lp-feature">
                        <div class="lp-feature-icon">
                            <i class="bi bi-grid-1x2" style="font-size: 1rem;"></i>
                        </div>
                        <div>
                            <p class="lp-feature-title">Dashboard Terintegrasi</p>
                            <p class="lp-feature-desc">Pantau keuangan secara real-time</p>
                        </div>
                    </div>
                    <div class="lp-feature">
                        <div class="lp-feature-icon">
                            <i class="bi bi-bar-chart-line" style="font-size: 1rem;"></i>
                        </div>
                        <div>
                            <p class="lp-feature-title">Laporan Akurat</p>
                            <p class="lp-feature-desc">Pelaporan otomatis & terstruktur</p>
                        </div>
                    </div>
                    <div class="lp-feature">
                        <div class="lp-feature-icon">
                            <i class="bi bi-shield-check" style="font-size: 1rem;"></i>
                        </div>
                        <div>
                            <p class="lp-feature-title">Keamanan Terjamin</p>
                            <p class="lp-feature-desc">Data terenkripsi & terlindungi</p>
                        </div>
                    </div>
                </div>

                <p class="lp-copyright">&copy; {{ date('Y') }} {{ $pengaturan->nama_koperasi ?? 'Koperasi' }}. All rights reserved.</p>
            </div>
        </div>

        {{-- RIGHT PANEL --}}
        <div class="lp-form-panel">
            <div class="lp-form-card">

                <div class="lp-form-header">
                    <div class="lp-form-badge">Selamat Datang</div>
                    <h2 class="lp-form-title">Masuk ke Sistem</h2>
                    <p class="lp-form-subtitle">{{ $pengaturan->nama_website ?? 'Sistem Pelaporan Keuangan Koperasi' }}</p>
                </div>

                @if ($errors->any())
                    <div class="lp-alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}" class="lp-form">
                    @csrf

                    <div class="lp-field">
                        <label class="lp-label" for="login">Email atau Username</label>
                        <div class="lp-input-wrap">
                            <span class="lp-input-icon">
                                <i class="bi bi-person"></i>
                            </span>
                            <input
                                type="text"
                                name="login"
                                id="login"
                                class="lp-input @error('login') lp-input--error @enderror"
                                placeholder="nama@email.com"
                                value="{{ old('login') }}"
                                required
                                autofocus>
                        </div>
                        @error('login')
                            <p class="lp-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lp-field">
                        <div class="lp-label-row">
                            <label class="lp-label" for="password">Kata Sandi</label>
                        </div>
                        <div class="lp-input-wrap">
                            <span class="lp-input-icon">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="lp-input lp-input--pw @error('password') lp-input--error @enderror"
                                placeholder="••••••••"
                                required>
                            <button type="button" class="lp-pw-toggle" id="togglePassword" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                                <i class="bi bi-eye-slash" id="eyeOffIcon" style="display:none;"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="lp-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lp-remember">
                        <label class="lp-check-label">
                            <input type="checkbox" name="remember" id="remember" class="lp-check-input">
                            <span class="lp-check-custom"></span>
                            <span class="lp-check-text">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="lp-btn-submit">
                        <span>Masuk ke Sistem</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <div class="lp-form-footer">
                    <span>Butuh bantuan?</span>
                    <a href="mailto:{{ $pengaturan->email ?? '#' }}" class="lp-form-footer-link">Hubungi Administrator</a>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html, body {
    width: 100%;
    height: 100%;
    overflow: hidden;
}

/* ── ROOT ──────────────────────────────────────────── */
.lp-root {
    position: fixed;
    inset: 0;
    z-index: 1;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
}

.lp-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    z-index: -2;
    transform: scale(1.04);
    transition: transform 20s ease;
}

.lp-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(236,232,255,0.82) 0%, rgba(224,231,255,0.78) 50%, rgba(232,240,254,0.80) 100%);
    z-index: -1;
}

/* ── SPLIT LAYOUT ──────────────────────────────────── */
.lp-split {
    display: flex;
    height: 100%;
    width: 100%;
}

/* ── LEFT BRAND PANEL ──────────────────────────────── */
.lp-brand {
    flex: 0 0 420px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem;
    position: relative;
    border-right: 1px solid rgba(167,139,250,0.2);
}

.lp-brand::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255,255,255,0.35);
    backdrop-filter: blur(4px);
}

.lp-brand-inner {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 300px;
}

.lp-brand-logo {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 1.75rem;
}

.lp-logo-img {
    height: 44px;
    object-fit: contain;
}

.lp-logo-placeholder {
    width: 44px;
    height: 44px;
    background: rgba(167,139,250,0.2);
    border: 1px solid rgba(167,139,250,0.4);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lp-brand-name {
    font-size: 1.35rem;
    font-weight: 700;
    color: #4c3d8a;
    letter-spacing: 0.02em;
    line-height: 1.2;
}

.lp-brand-tagline {
    font-size: 0.78rem;
    color: rgba(109,77,183,0.6);
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-top: 2px;
}

.lp-brand-divider {
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, #c4b5fd, transparent);
    margin-bottom: 2rem;
    border-radius: 2px;
}

.lp-brand-features {
    display: flex;
    flex-direction: column;
    gap: 1.4rem;
    margin-bottom: 3rem;
}

.lp-feature {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.lp-feature-icon {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    background: rgba(196,181,253,0.25);
    border: 1px solid rgba(167,139,250,0.35);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #7c3aed;
    margin-top: 2px;
}

.lp-feature-title {
    font-size: 0.88rem;
    font-weight: 600;
    color: #3b2f6e;
    margin-bottom: 2px;
}

.lp-feature-desc {
    font-size: 0.78rem;
    color: rgba(100,80,160,0.6);
    line-height: 1.4;
}

.lp-copyright {
    font-size: 0.72rem;
    color: rgba(109,77,183,0.4);
    letter-spacing: 0.03em;
}

/* ── RIGHT FORM PANEL ──────────────────────────────── */
.lp-form-panel {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.lp-form-card {
    width: 100%;
    max-width: 420px;
    background: rgba(255,255,255,0.72);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);
    border: 1px solid rgba(196,181,253,0.4);
    border-radius: 20px;
    padding: 2.5rem 2.25rem;
    box-shadow: 0 20px 60px rgba(109,77,183,0.12), 0 0 0 1px rgba(255,255,255,0.8) inset;
}

/* ── FORM HEADER ───────────────────────────────────── */
.lp-form-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #6d28d9;
    background: rgba(196,181,253,0.25);
    border: 1px solid rgba(167,139,250,0.4);
    padding: 4px 12px;
    border-radius: 100px;
    margin-bottom: 1rem;
}

.lp-form-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #2e1a6e;
    margin-bottom: 6px;
    letter-spacing: -0.02em;
}

.lp-form-subtitle {
    font-size: 0.83rem;
    color: rgba(100,80,160,0.65);
    margin-bottom: 1.75rem;
    line-height: 1.5;
}

/* ── ALERT ─────────────────────────────────────────── */
.lp-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(254,202,202,0.4);
    border: 1px solid rgba(252,165,165,0.5);
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 0.82rem;
    color: #b91c1c;
    margin-bottom: 1.5rem;
}

.lp-alert i {
    font-size: 1rem;
    flex-shrink: 0;
    color: #dc2626;
}

/* ── FIELDS ────────────────────────────────────────── */
.lp-form { display: flex; flex-direction: column; gap: 1.1rem; }

.lp-field { display: flex; flex-direction: column; gap: 7px; }

.lp-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.lp-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: rgba(76,61,138,0.8);
    letter-spacing: 0.02em;
}

.lp-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.lp-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(139,92,246,0.5);
    display: flex;
    align-items: center;
    pointer-events: none;
    z-index: 2;
    font-size: 1rem;
    line-height: 1;
}

.lp-input {
    width: 100%;
    height: 48px;
    background: rgba(255,255,255,0.8) !important;
    border: 1px solid rgba(196,181,253,0.5) !important;
    border-radius: 10px !important;
    color: #2e1a6e !important;
    font-size: 0.88rem;
    padding: 0 14px 0 44px !important;
    outline: none;
    transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    -webkit-appearance: none;
    box-shadow: none !important;
}

.lp-input:-webkit-autofill,
.lp-input:-webkit-autofill:hover,
.lp-input:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0px 1000px rgba(245,243,255,0.95) inset !important;
    -webkit-text-fill-color: #2e1a6e !important;
    caret-color: #2e1a6e;
}

.lp-input::placeholder { color: rgba(139,92,246,0.3); }

.lp-input:focus {
    border-color: rgba(139,92,246,0.6) !important;
    background: rgba(255,255,255,0.95) !important;
    box-shadow: 0 0 0 3px rgba(196,181,253,0.25) !important;
}

.lp-input--error {
    border-color: rgba(239,68,68,0.5) !important;
    box-shadow: 0 0 0 3px rgba(254,202,202,0.4) !important;
}

.lp-input--pw { padding-right: 46px !important; }

.lp-pw-toggle {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: rgba(139,92,246,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 4px;
    border-radius: 6px;
    font-size: 1rem;
    line-height: 1;
    transition: color 0.2s, background 0.2s;
    z-index: 2;
}

.lp-pw-toggle:hover {
    color: #7c3aed;
    background: rgba(196,181,253,0.2);
}

.lp-field-error {
    font-size: 0.75rem;
    color: #dc2626;
    padding-left: 2px;
}

/* ── REMEMBER ──────────────────────────────────────── */
.lp-remember { margin: 0.25rem 0; }

.lp-check-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.lp-check-input { display: none; }

.lp-check-custom {
    width: 18px;
    height: 18px;
    border: 1.5px solid rgba(167,139,250,0.45);
    border-radius: 5px;
    background: rgba(255,255,255,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.2s;
    position: relative;
}

.lp-check-input:checked + .lp-check-custom {
    background: #8b5cf6;
    border-color: #8b5cf6;
}

.lp-check-input:checked + .lp-check-custom::after {
    content: '';
    display: block;
    width: 5px;
    height: 9px;
    border: 2px solid #fff;
    border-top: none;
    border-left: none;
    transform: rotate(45deg) translate(-1px, -1px);
}

.lp-check-text {
    font-size: 0.8rem;
    color: rgba(100,80,160,0.6);
}

/* ── SUBMIT BUTTON ─────────────────────────────────── */
.lp-btn-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    height: 50px;
    background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);
    border: 1px solid rgba(167,139,250,0.4);
    border-radius: 10px;
    color: #fff;
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    cursor: pointer;
    margin-top: 0.5rem;
    transition: all 0.2s;
    position: relative;
    overflow: hidden;
}

.lp-btn-submit::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.18) 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.2s;
}

.lp-btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(139,92,246,0.35);
}

.lp-btn-submit:hover::before { opacity: 1; }

.lp-btn-submit:active { transform: translateY(0); }

/* ── FOOTER ────────────────────────────────────────── */
.lp-form-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 1.5rem;
    font-size: 0.78rem;
    color: rgba(100,80,160,0.45);
}

.lp-form-footer-link {
    color: #7c3aed;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}

.lp-form-footer-link:hover { color: #6d28d9; text-decoration: underline; }

/* ── RESPONSIVE ────────────────────────────────────── */
@media (max-width: 900px) {
    .lp-brand { display: none; }
    .lp-form-panel { padding: 1.25rem; }
    .lp-form-card { padding: 2rem 1.5rem; }
}

@media (max-width: 480px) {
    .lp-form-card { padding: 1.75rem 1.25rem; border-radius: 16px; }
    .lp-form-title { font-size: 1.35rem; }
}

/* ── ANIMATIONS ────────────────────────────────────── */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}

.lp-form-card { animation: fadeInUp 0.5s cubic-bezier(0.16,1,0.3,1) both; }
.lp-brand-inner { animation: fadeInUp 0.6s 0.1s cubic-bezier(0.16,1,0.3,1) both; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('togglePassword');
    const input  = document.getElementById('password');
    const eyeOn  = document.getElementById('eyeIcon');
    const eyeOff = document.getElementById('eyeOffIcon');

    if (toggle && input) {
        toggle.addEventListener('click', function () {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            eyeOn.style.display  = isHidden ? 'none'  : '';
            eyeOff.style.display = isHidden ? ''      : 'none';
        });
    }

    /* Subtle BG parallax on mouse move */
    const bg = document.querySelector('.lp-bg');
    document.addEventListener('mousemove', function (e) {
        if (!bg) return;
        const x = (e.clientX / window.innerWidth - 0.5) * 8;
        const y = (e.clientY / window.innerHeight - 0.5) * 8;
        bg.style.transform = `scale(1.04) translate(${x}px, ${y}px)`;
    });
});
</script>
@endsection