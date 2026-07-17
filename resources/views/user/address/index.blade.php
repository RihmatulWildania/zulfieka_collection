@extends('layouts.app')

@section('title', 'Alamat Saya')

@section('content')

<style>
    /* ==========================================
       1. RE-ENGINEERED PREMIUM DESIGN SYSTEM
       ========================================== */
    :root {
        --z-green-deep:   #051c0e;
        --z-green-forest: #0f6830;
        --z-green-mid:    #15803d;
        --z-green-glow:   rgba(15, 104, 48, 0.15);
        --z-gold:         #d4af37;
        --z-gold-light:   #f3da7b;
        --z-gold-glow:    rgba(212, 175, 55, 0.2);
        --z-white:        #ffffff;
        --z-gray-body:    #475569;
        --z-gray-light:   #f8fafc;
        --z-border-color: #e2e8f0;
        
        --z-font-display: 'Bebas Neue', sans-serif;
        --z-font-label:   'Barlow Condensed', sans-serif;
        --z-font-body:    'Inter', sans-serif;
        --z-ease-out:     cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Typography & Hierarchy Overrides */
    .z-page-title {
        font-family: var(--z-font-display);
        font-size: 2.5rem;
        color: var(--z-green-deep);
        letter-spacing: 1.5px;
        text-transform: uppercase;
        line-height: 1;
    }

    .z-page-subtitle {
        font-family: var(--z-font-body);
        font-size: 0.95rem;
        color: var(--z-gray-body);
        font-weight: 400;
    }

    .z-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        list-style: none;
        padding: 0;
        margin-bottom: 12px;
        font-family: var(--z-font-label);
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 600;
    }

    .z-breadcrumb a {
        color: var(--z-gray-body);
        text-decoration: none;
        transition: color 0.3s;
    }

    .z-breadcrumb a:hover { color: var(--z-green-forest); }
    .z-breadcrumb .separator { color: var(--z-gold); }
    .z-breadcrumb .active { color: var(--z-green-deep); }

    /* ── Premium Form Cards ── */
    .z-premium-card {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 12px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
        transition: all 0.4s var(--z-ease-out);
        overflow: hidden;
    }

    .z-premium-card:hover {
        box-shadow: 0 10px 35px rgba(5, 28, 14, 0.05);
    }

    .z-card-header-title {
        font-family: var(--z-font-label);
        font-size: 1.25rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--z-green-deep);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ── Advanced Form Fields ── */
    .z-form-group {
        margin-bottom: 20px;
    }

    .z-form-label {
        display: block;
        font-family: var(--z-font-label);
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--z-green-deep);
        margin-bottom: 8px;
    }

    .z-input-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .z-input-icon {
        position: absolute;
        left: 16px;
        color: var(--z-gray-body);
        font-size: 1.1rem;
        transition: color 0.3s var(--z-ease-out);
        pointer-events: none;
        z-index: 1;
    }

    .z-form-control {
        width: 100%;
        padding: 13px 16px 13px 48px;
        font-family: var(--z-font-body);
        font-size: 0.95rem;
        color: var(--z-green-deep);
        background-color: var(--z-gray-light);
        border: 1.5px solid var(--z-border-color);
        border-radius: 6px;
        transition: all 0.3s var(--z-ease-out);
        outline: none;
    }

    .z-form-control:focus {
        background-color: var(--z-white);
        border-color: var(--z-green-forest);
        box-shadow: 0 0 0 4px var(--z-green-glow);
    }

    .z-input-container:focus-within .z-input-icon {
        color: var(--z-green-forest);
    }

    textarea.z-form-control {
        padding-left: 16px;
    }

    /* ── Address Cards Grid ── */
    .z-address-item-card {
        background: var(--z-white);
        border: 1.5px solid var(--z-border-color);
        border-radius: 10px;
        padding: 24px;
        margin-bottom: 16px;
        position: relative;
        transition: all 0.35s var(--z-ease-out);
    }

    .z-address-item-card:hover {
        transform: translateY(-3px);
        border-color: rgba(212, 175, 55, 0.35);
        box-shadow: 0 12px 30px rgba(5, 28, 14, 0.06);
    }

    /* Active/Default Address Highlight Accent */
    .z-address-item-card.z-address-default {
        border-color: var(--z-gold);
        background: linear-gradient(180deg, var(--z-white) 0%, rgba(212, 175, 55, 0.01) 100%);
    }

    .z-address-item-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .z-address-label-group {
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: var(--z-font-label);
        font-size: 1.15rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--z-green-deep);
    }

    .z-address-label-group i {
        color: var(--z-green-forest);
    }

    .z-address-actions-box {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .z-address-body {
        margin: 16px 0;
        font-family: var(--z-font-body);
        font-size: 0.92rem;
        color: var(--z-green-deep);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .z-info-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        line-height: 1.5;
    }

    .z-info-row i {
        color: var(--z-gray-body);
        font-size: 1.05rem;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .z-info-row strong {
        font-weight: 600;
    }

    /* ── Signature Badges ── */
    .z-badge-gold {
        font-family: var(--z-font-label);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        background-color: rgba(212, 175, 55, 0.12);
        color: #b4890b;
        border: 1px solid rgba(212, 175, 55, 0.3);
        padding: 4px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Buttons Engine ── */
    .z-btn-gradient-green {
        font-family: var(--z-font-label);
        font-size: 0.88rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--z-white);
        background: linear-gradient(135deg, var(--z-green-deep) 0%, var(--z-green-forest) 100%);
        border: none;
        padding: 12px 28px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.35s var(--z-ease-out);
        box-shadow: 0 4px 15px rgba(5, 28, 14, 0.15);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .z-btn-gradient-green:hover {
        box-shadow: 0 6px 20px rgba(15, 104, 48, 0.3);
        color: var(--z-gold-light);
        transform: translateY(-1px);
    }

    .z-btn-gold-outline {
        font-family: var(--z-font-label);
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #a07803;
        background: transparent;
        border: 1.5px solid var(--z-gold);
        padding: 6px 14px;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.25s var(--z-ease-out);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .z-btn-gold-outline:hover {
        background: var(--z-gold);
        color: var(--z-green-deep);
        box-shadow: 0 4px 12px var(--z-gold-glow);
    }

    .z-btn-danger-premium {
        font-family: var(--z-font-label);
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #dc2626;
        background: rgba(220, 38, 38, 0.03);
        border: 1.5px solid rgba(220, 38, 38, 0.2);
        padding: 6px 14px;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.25s var(--z-ease-out);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .z-btn-danger-premium:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: var(--z-white);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }

    /* ── Empty State ── */
    .z-empty-state-card {
        padding: 48px 24px;
        text-align: center;
    }

    .z-empty-icon-box {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background-color: var(--z-gray-light);
        color: var(--z-gray-body);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 16px;
        border: 1px solid rgba(0,0,0,0.02);
    }

    /* ==========================================
       2. METICULOUS MOBILE OVERRIDES
       ========================================== */
    @media (max-width: 991px) {
        .z-address-item-card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .z-address-actions-box {
            width: 100%;
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .z-address-item-card {
            padding: 16px;
        }
        .z-address-label-group {
            font-size: 1rem;
        }
        .z-btn-gradient-green {
            width: 100%;
            justify-content: center;
        }
        .z-btn-gold-outline,
        .z-btn-danger-premium {
            font-size: 0.72rem;
            padding: 5px 10px;
        }
    }

    @media (max-width: 480px) {
        .z-page-title {
            font-size: 2rem;
        }
        .z-card-header-title {
            font-size: 1.1rem;
        }
        .z-address-actions-box {
            flex-direction: column;
            gap: 6px;
        }
        .z-address-actions-box form {
            width: 100%;
        }
        .z-btn-gold-outline,
        .z-btn-danger-premium {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container py-4 animate-fade-up">

    {{-- System Flash Notification (Full Width) --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" style="background-color: #f0fdf4; color: #16a34a;">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="row">

        {{-- Sidebar --}}
        <div class="col-lg-3 mb-4">
            @include('layouts.partials.user_sidebar')
        </div>

        {{-- Content Area --}}
        <div class="col-lg-9">

            {{-- Header Halaman (Dipindahkan ke dalam kolom konten) --}}
            <div class="mb-4">
                <ul class="z-breadcrumb">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="separator"><i class="bi bi-chevron-right"></i></li>
                    <li><a href="{{ route('user.dashboard') }}">Akun Saya</a></li>
                    <li class="separator"><i class="bi bi-chevron-right"></i></li>
                    <li class="active">Alamat</li>
                </ul>
                <h2 class="z-page-title mb-1">Alamat Saya</h2>
                <p class="z-page-subtitle mb-0">Kelola buku alamat tujuan pengiriman pesanan produk eksklusif Anda.</p>
            </div>

            {{-- Form Tambah Alamat Premium --}}
            <div class="card z-premium-card mb-4">
                <div class="card-body p-4">

                    <h5 class="z-card-header-title mb-4">
                        <i class="bi bi-plus-circle-fill" style="color: var(--z-green-forest);"></i> Tambah Alamat Baru
                    </h5>

                    <form action="{{ route('alamat.store') }}" method="POST">
                        @csrf

                        <div class="z-form-group">
                            <label class="z-form-label">Label Alamat</label>
                            <div class="z-input-container">
                                <input type="text"
                                       name="label"
                                       class="z-form-control"
                                       placeholder="Rumah / Kantor / Kos">
                                <i class="bi bi-tags z-input-icon"></i>
                            </div>
                        </div>

                        <div class="z-form-group">
                            <label class="z-form-label">Nama Penerima</label>
                            <div class="z-input-container">
                                <input type="text"
                                       name="nama_penerima"
                                       class="z-form-control"
                                       placeholder="Masukkan nama lengkap penerima">
                                <i class="bi bi-person z-input-icon"></i>
                            </div>
                        </div>

                        <div class="z-form-group">
                            <label class="z-form-label">Nomor Handphone</label>
                            <div class="z-input-container">
                                <input type="text"
                                       name="phone"
                                       class="z-form-control"
                                       placeholder="0812-3456-7890">
                                <i class="bi bi-telephone z-input-icon"></i>
                            </div>
                        </div>

                        <div class="z-form-group">
                            <label class="z-form-label">Alamat Lengkap Kargo</label>
                            <textarea
                                name="alamat"
                                class="z-form-control"
                                rows="4"
                                placeholder="Tulis alamat lengkap termasuk kode pos"></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="z-btn-gradient-green">
                                <i class="bi bi-shield-check"></i> Simpan Alamat
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            {{-- Daftar Alamat Panel --}}
            <div class="card z-premium-card">
                <div class="card-body p-4">

                    <h5 class="z-card-header-title mb-4">
                        <i class="bi bi-journal-text" style="color: var(--z-green-forest);"></i> Buku Alamat Pengiriman
                    </h5>

                    @forelse($addresses as $alamat)

                        <div class="z-address-item-card {{ $alamat->is_default ? 'z-address-default' : '' }}">

                            <div class="z-address-item-card-header">

                                <div class="z-address-label-group">
                                    <i class="bi bi-house-door-fill"></i>
                                    <span>{{ $alamat->label }}</span>

                                    @if($alamat->is_default)
                                        <span class="z-badge-gold">
                                            <i class="bi bi-star-fill"></i> Utama
                                        </span>
                                    @endif
                                </div>

                                <div class="z-address-actions-box">

                                    @if(!$alamat->is_default)
                                        <form action="{{ route('alamat.default',$alamat->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="z-btn-gold-outline">
                                                <i class="bi bi-pin-map"></i> Set Utama
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('alamat.destroy',$alamat->id) }}" method="POST" class="m-0"
                                          onsubmit="return confirm('Hapus alamat permanen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="z-btn-danger-premium">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>

                            <div class="z-address-body">
                                <div class="z-info-row">
                                    <i class="bi bi-person-bounding-box"></i>
                                    <div><strong>{{ $alamat->nama_penerima }}</strong></div>
                                </div>
                                
                                <div class="z-info-row">
                                    <i class="bi bi-phone-vibrate"></i>
                                    <div>{{ $alamat->phone }}</div>
                                </div>

                                <div class="z-info-row">
                                    <i class="bi bi-geo-alt-fill" style="color: var(--z-gold);"></i>
                                    <div>{{ $alamat->alamat }}</div>
                                </div>
                            </div>

                        </div>

                    @empty

                        {{-- Premium Empty State --}}
                        <div class="z-empty-state-card">
                            <div class="z-empty-icon-box">
                                <i class="bi bi-geo-fill"></i>
                            </div>
                            <h5 style="font-family: var(--z-font-label); font-weight: 700; color: var(--z-green-deep); letter-spacing: 0.5px;">
                                Buku Alamat Kosong
                            </h5>
                            <p class="text-muted mx-auto mb-0" style="max-width: 340px; font-size: 0.9rem;">
                                Anda belum memasukkan daftar alamat pengiriman kargo. Lengkapi form di atas untuk mempermudah pemesanan produk pakaian olahraga premium Anda.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>

        </div>

    </div>

</div>

@endsection