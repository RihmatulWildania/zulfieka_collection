@extends('layouts.app')

@section('title', 'Profil Saya')

@push('styles')
<style>
    /* ==========================================
       1. CORE PROFILE VARIABLE DESIGN SYSTEM
       ========================================== */
    :root {
        --p-green-deep:   #051c0e;
        --p-green-forest: #0f6830;
        --p-green-mid:    #15803d;
        --p-green-glow:   rgba(15, 104, 48, 0.12);
        --p-gold:         #d4af37;
        --p-gold-light:   #f3da7b;
        --p-gold-glow:    rgba(212, 175, 55, 0.25);
        --p-white:        #ffffff;
        --p-gray-body:    #475569;
        --p-gray-light:   #f8fafc;
        --p-border-color: #e2e8f0;
        
        --p-font-display: 'Bebas Neue', sans-serif;
        --p-font-label:   'Barlow Condensed', sans-serif;
        --p-font-body:    'Inter', sans-serif;
        --p-ease:         cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Hierarchy Layout Components */
    .z-page-title {
        font-family: var(--p-font-display);
        font-size: 2.5rem;
        color: var(--p-green-deep);
        letter-spacing: 1.5px;
        text-transform: uppercase;
        line-height: 1;
    }

    .z-page-subtitle {
        font-family: var(--p-font-body);
        font-size: 0.95rem;
        color: var(--p-gray-body);
    }

    .z-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        list-style: none;
        padding: 0;
        margin-bottom: 12px;
        font-family: var(--p-font-label);
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 600;
    }

    .z-breadcrumb a {
        color: var(--p-gray-body);
        text-decoration: none;
        transition: color 0.3s;
    }

    .z-breadcrumb a:hover { color: var(--p-green-forest); }
    .z-breadcrumb .separator { color: var(--p-gold); }
    .z-breadcrumb .active { color: var(--p-green-deep); }

    /* ── High-End Profile Container ── */
    .z-premium-card {
        background: var(--p-white);
        border: 1px solid var(--p-border-color);
        border-radius: 14px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
    }

    .z-form-label {
        display: block;
        font-family: var(--p-font-label);
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--p-green-deep);
        margin-bottom: 8px;
    }

    /* ── Icon Integrated Form Control ── */
    .z-input-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .z-input-icon {
        position: absolute;
        left: 16px;
        color: var(--p-gray-body);
        font-size: 1.1rem;
        transition: color 0.3s var(--p-ease);
        pointer-events: none;
        z-index: 3;
    }

    .z-form-control {
        width: 100%;
        padding: 13px 16px 13px 48px;
        font-family: var(--p-font-body);
        font-size: 0.95rem;
        color: var(--p-green-deep);
        background-color: var(--p-gray-light);
        border: 1.5px solid var(--p-border-color);
        border-radius: 6px;
        transition: all 0.3s var(--p-ease);
        outline: none;
    }

    .z-form-control:focus {
        background-color: var(--p-white);
        border-color: var(--p-green-forest);
        box-shadow: 0 0 0 4px var(--p-green-glow);
    }

    .z-form-control:focus + .z-input-icon {
        color: var(--p-green-forest);
    }

    /* Password Specific Suffix Field Toggle */
    .z-input-password-padded {
        padding-right: 48px;
    }

    .z-password-toggle-trigger {
        position: absolute;
        right: 16px;
        color: var(--p-gray-body);
        cursor: pointer;
        font-size: 1.1rem;
        transition: color 0.2s;
        z-index: 4;
        background: transparent;
        border: none;
        padding: 0;
    }

    .z-password-toggle-trigger:hover {
        color: var(--p-green-deep);
    }

    /* Password Strength Gauge Visual bar */
    .z-strength-meter-bar {
        height: 4px;
        width: 100%;
        background-color: var(--p-border-color);
        border-radius: 2px;
        margin-top: 8px;
        overflow: hidden;
        display: none;
    }

    .z-strength-fill {
        height: 100%;
        width: 0;
        background-color: #dc2626;
        transition: width 0.4s ease, background-color 0.4s;
    }

    /* ── Luxury Drop-Zone Avatar Upload Components ── */
    .z-avatar-uploader-center {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 32px;
    }

    .z-avatar-circle-wrapper {
        width: 140px;
        height: 140px;
        position: relative;
        border-radius: 50%;
        background-color: var(--p-gray-light);
        padding: 4px;
        border: 2px solid var(--p-gold);
        box-shadow: 0 8px 24px rgba(5, 28, 14, 0.08);
        overflow: hidden;
        cursor: pointer;
    }

    .z-avatar-image-render {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        transition: transform 0.6s var(--p-ease);
    }

    .z-avatar-interactive-overlay {
        position: absolute;
        inset: 4px;
        border-radius: 50%;
        background: rgba(5, 28, 14, 0.75);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.35s var(--p-ease);
        color: var(--p-white);
        text-align: center;
        padding: 8px;
    }

    .z-avatar-circle-wrapper:hover .z-avatar-image-render {
        transform: scale(1.1);
    }

    .z-avatar-circle-wrapper:hover .z-avatar-interactive-overlay {
        opacity: 1;
    }

    .z-avatar-interactive-overlay i {
        font-size: 1.5rem;
        color: var(--p-gold-light);
        margin-bottom: 4px;
    }

    .z-avatar-interactive-overlay span {
        font-family: var(--p-font-label);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .z-hidden-file-input {
        display: none !important;
    }

    /* ── Unified Feedback Alerts ── */
    .z-alert-success {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #16a34a;
        border-radius: 8px;
        padding: 16px 20px;
        font-weight: 500;
        font-size: 0.92rem;
        box-shadow: 0 4px 15px rgba(22, 163, 74, 0.02);
    }

    /* Section Separator Accent Line */
    .section-divider {
        height: 1px;
        background: linear-gradient(90deg, var(--p-border-color) 0%, rgba(226, 232, 240, 0.1) 100%);
        margin: 36px 0;
    }

    /* ── Action Form Control Button ── */
    .z-btn-gold-submit {
        font-family: var(--p-font-label);
        font-size: 0.88rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--p-green-deep);
        background: linear-gradient(135deg, var(--p-gold) 0%, #aa841c 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 6px;
        transition: all 0.35s var(--p-ease);
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .z-btn-gold-submit:hover {
        color: var(--p-white);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.35);
    }

    .z-btn-gold-submit .z-spinner {
        display: none;
        width: 16px;
        height: 16px;
        border: 2.5px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        border-top-color: var(--p-white);
        animation: zSpinSpeed 0.65s linear infinite;
    }

    @keyframes zSpinSpeed {
        to { transform: rotate(360deg); }
    }

    /* Custom Informative Box Panel */
    .z-premium-info-panel {
        background-color: rgba(212, 175, 55, 0.05);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 10px;
        padding: 20px;
        color: var(--p-green-deep);
    }
</style>
@endpush

@section('content')

<div class="row animate-fade-up">
    
    {{-- Sidebar Menu (Kiri) --}}
    <div class="col-lg-3 mb-4">
        @include('layouts.partials.user_sidebar')
    </div>

    {{-- Content Area Hub (Kanan) --}}
    <div class="col-lg-9">

        {{-- Header Halaman --}}
        <div class="mb-4">
            <ul class="z-breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="separator"><i class="bi bi-chevron-right"></i></li>
                <li><a href="{{ route('user.dashboard') }}">Akun Saya</a></li>
                <li class="separator"><i class="bi bi-chevron-right"></i></li>
                <li class="active">Profil</li>
            </ul>
            <h2 class="z-page-title mb-1">Profil Saya</h2>
            <p class="z-page-subtitle mb-0">Kelola identitas utama, kredensial surat elektronik, dan gerbang otentikasi akun Anda.</p>
        </div>

        {{-- Success Session Alert feedback --}}
        @if(session('success'))
            <div class="z-alert-success mb-4 d-flex align-items-center gap-3">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Error Validation Alert Feedback --}}
        @if($errors->any())
            <div class="alert alert-danger mb-4 rounded-3 border-0 shadow-sm p-3" style="background: #fef2f2; border: 1px solid #fecaca !important; color: #dc2626;">
                <div class="d-flex align-items-center gap-2 mb-2 fw-bold" style="font-size: 0.95rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i> Gagal menyimpan perubahan:
                </div>
                <ul class="mb-0 ps-4" style="font-size: 0.88rem; line-height: 1.5;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Container Form Utama --}}
        <div class="card z-premium-card">
            <div class="card-body p-4 p-lg-5">
                
                <div class="z-section-label mb-4">Informasi Identitas</div>

                <form 
                    action="{{ route('profile.update') }}" 
                    method="POST" 
                    enctype="multipart/form-data"
                    id="profileSubmitForm">

                    @csrf
                    @method('PUT')

                    {{-- Section Unggah Foto Model Drop-Zone Lingkar --}}
                    <div class="z-avatar-uploader-center">
                        <div class="z-avatar-circle-wrapper" id="avatarClickFrame">
                            @if(isset($user) && $user->photo)
                                <img src="{{ asset($user->photo) }}" class="z-avatar-image-render" id="avatarPreviewImg" alt="Foto Profil">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'User') }}&background=061f10&color=d4af37&size=200" class="z-avatar-image-render" id="avatarPreviewImg" alt="Avatar">
                            @endif
                            <div class="z-avatar-interactive-overlay">
                                <i class="bi bi-camera"></i>
                                <span>Ubah Foto</span>
                            </div>
                        </div>
                        
                        {{-- Input fungsional tersembunyi, name="photo" dipertahankan secara utuh --}}
                        <input 
                            type="file" 
                            name="photo" 
                            id="hiddenProfileInput"
                            class="z-hidden-file-input" 
                            accept="image/*">
                            
                        <div class="text-center mt-2">
                            <span class="text-muted d-block" style="font-size: 0.78rem; font-weight: 400; letter-spacing: 0.2px;">
                                Format yang didukung: <strong style="color: var(--p-green-deep);">JPG, JPEG, PNG</strong> (Maksimal berkas: 2MB)
                            </span>
                        </div>
                    </div>

                    {{-- Form Baris Identitas Diri --}}
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="z-form-label">Nama Lengkap</label>
                            <div class="z-input-container">
                                <input 
                                    type="text" 
                                    name="name" 
                                    class="z-form-control" 
                                    value="{{ old('name', $user->name ?? '') }}"
                                    placeholder="Masukkan nama lengkap Anda">
                                <i class="bi bi-person z-input-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="z-form-label">Alamat Email</label>
                            <div class="z-input-container">
                                <input 
                                    type="email" 
                                    name="email" 
                                    class="z-form-control" 
                                    value="{{ old('email', $user->email ?? '') }}"
                                    placeholder="nama@email.com">
                                <i class="bi bi-envelope z-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <div class="z-section-label mb-4">Gerbang Keamanan Sandi</div>

                    {{-- Form Baris Kredensial Sandi Otentikasi --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="z-form-label">Password Baru</label>
                            <div class="z-input-container">
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="inputPassField"
                                    class="z-form-control z-input-password-padded"
                                    placeholder="Biarkan kosong jika tidak diubah"
                                    autocomplete="new-password">
                                <i class="bi bi-shield-lock z-input-icon"></i>
                                <button type="button" class="z-password-toggle-trigger" data-target="inputPassField">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="z-strength-meter-bar" id="meterBarWrap">
                                <div class="z-strength-fill" id="meterFillLine"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="z-form-label">Konfirmasi Password Baru</label>
                            <div class="z-input-container">
                                <input 
                                    type="password" 
                                    name="password_confirmation" 
                                    id="inputConfirmField"
                                    class="z-form-control z-input-password-padded"
                                    placeholder="Ketik ulang password baru"
                                    autocomplete="new-password">
                                <i class="bi bi-shield-check z-input-icon"></i>
                                <button type="button" class="z-password-toggle-trigger" data-target="inputConfirmField">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Kendali Aksi Form dengan Loading State --}}
                    <div class="text-end mt-2 mb-5">
                        <button type="submit" class="z-btn-gold-submit" id="btnFormSubmit">
                            <span class="z-spinner" id="btnActionSpinner"></span>
                            <i class="bi bi-check2-all" id="btnActionIcon"></i> 
                            <span id="btnActionText">Simpan Perubahan</span>
                        </button>
                    </div>

                </form>

                {{-- Informasi Manajemen Logistik Alamat Turunan --}}
                <div class="z-premium-info-panel d-flex gap-3">
                    <i class="bi bi-info-circle-fill fs-4 mt-1" style="color: var(--p-green-forest);"></i>
                    <div>
                        <strong class="d-block mb-1" style="font-family: var(--p-font-label); font-size: 0.95rem; letter-spacing: 1px; text-transform: uppercase;">Pusat Manajemen Logistik Pengiriman</strong>
                        <span style="font-size: 0.88rem; line-height: 1.5; font-weight: 400; color: var(--p-gray-premium);">
                            Nomor Handphone dan rincian pemetaan lokasi kargo pengiriman Anda saat ini dikelola secara independen demi keamanan pengiriman terpadu melalui panel 
                            <a href="{{ route('alamat') }}" style="color: var(--p-green-forest); font-weight: 600; text-decoration: underline;">
                                Alamat Saya
                            </a>.
                        </span>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Trigger Klik Input File lewat klik Bingkai Lingkar Foto Profil
        const avatarFrame = document.getElementById('avatarClickFrame');
        const hiddenInput = document.getElementById('hiddenProfileInput');
        const previewImg = document.getElementById('avatarPreviewImg');

        if (avatarFrame && hiddenInput) {
            avatarFrame.addEventListener('click', () => {
                hiddenInput.click();
            });
        }

        // 2. FileReader Live Preview Engine (UX Otomatis)
        if (hiddenInput && previewImg) {
            hiddenInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewImg.style.transform = 'scale(1.03)';
                        setTimeout(() => { previewImg.style.transform = 'scale(1)'; }, 300);
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }

        // 3. Show/Hide Password Engine
        const toggleButtons = document.querySelectorAll('.z-password-toggle-trigger');
        toggleButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const field = document.getElementById(targetId);
                const icon = this.querySelector('i');
                
                if (field && icon) {
                    if (field.type === 'password') {
                        field.type = 'text';
                        icon.className = 'bi bi-eye-slash text-dark';
                    } else {
                        field.type = 'password';
                        icon.className = 'bi bi-eye';
                    }
                }
            });
        });

        // 4. Client Side Password Strength Bar Tracker Indicator
        const passField = document.getElementById('inputPassField');
        const meterBar = document.getElementById('meterBarWrap');
        const meterFill = document.getElementById('meterFillLine');

        if (passField && meterBar && meterFill) {
            passField.addEventListener('input', function() {
                const val = this.value;
                if (val.length === 0) {
                    meterBar.style.display = 'none';
                    return;
                }
                
                meterBar.style.display = 'block';
                let score = 0;
                if (val.length >= 6) score += 25;
                if (val.length >= 10) score += 25;
                if (/[A-Z]/.test(val)) score += 25;
                if (/[0-9]/.test(val) || /[^A-Za-z0-9]/.test(val)) score += 25;

                meterFill.style.width = score + '%';
                if (score <= 25) {
                    meterFill.style.backgroundColor = '#dc2626'; // Lemah
                } else if (score <= 75) {
                    meterFill.style.backgroundColor = '#d97706'; // Sedang
                } else {
                    meterFill.style.backgroundColor = '#16a34a'; // Kuat
                }
            });
        }

        // 5. Submit Form Loading State Animation Trigger
        const profileForm = document.getElementById('profileSubmitForm');
        const btnSubmit = document.getElementById('btnFormSubmit');
        const spinner = document.getElementById('btnActionSpinner');
        const actionIcon = document.getElementById('btnActionIcon');
        const actionText = document.getElementById('btnActionText');

        if (profileForm && btnSubmit) {
            profileForm.addEventListener('submit', () => {
                btnSubmit.disabled = true;
                if (spinner) spinner.style.display = 'inline-block';
                if (actionIcon) actionIcon.style.display = 'none';
                if (actionText) actionText.textContent = 'Memproses Berkas...';
                btnSubmit.style.opacity = '0.85';
            });
        }
    });
</script>

@endsection