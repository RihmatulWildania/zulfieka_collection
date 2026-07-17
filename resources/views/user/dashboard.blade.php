@extends('layouts.app')

@section('title', 'Dashboard Akun Saya')

@push('styles')
<style>
    /* ==========================================
       1. CORE DASHBOARD VARIABLE SYSTEM
       ========================================== */
    :root {
        --d-green-deep:   #051c0e;
        --d-green-forest: #0f6830;
        --d-green-mid:    #15803d;
        --d-green-glow:   rgba(21, 128, 61, 0.12);
        --d-gold:         #d4af37;
        --d-gold-light:   #f3da7b;
        --d-gold-dark:    #aa841c;
        --d-gold-glow:    rgba(212, 175, 55, 0.2);
        --d-white:        #ffffff;
        --d-gray-premium: #475569;
        --d-gray-light:   #f8fafc;
        --d-border-color: #e2e8f0;
        
        --d-font-display: 'Bebas Neue', sans-serif;
        --d-font-label:   'Barlow Condensed', sans-serif;
        --d-font-body:    'Inter', sans-serif;
        --d-ease-premium: cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* ── Premium Hero Profile Section ── */
    .z-hero-profile-card {
        background: linear-gradient(135deg, var(--d-green-deep) 0%, #082613 100%);
        border-radius: 16px;
        border: 1px solid rgba(212, 175, 55, 0.25);
        box-shadow: 0 15px 35px rgba(5, 28, 14, 0.15);
        position: relative;
        overflow: hidden;
    }

    .z-hero-profile-card::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.05) 0%, transparent 70%);
        top: -100px;
        right: -50px;
        pointer-events: none;
    }

    .z-hero-avatar-frame {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        padding: 3px;
        border: 2px solid var(--d-gold);
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        flex-shrink: 0;
        overflow: hidden;
    }

    .z-hero-avatar-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        transition: transform 0.5s var(--d-ease-premium);
    }

    .z-hero-profile-card:hover .z-hero-avatar-frame img {
        transform: scale(1.08) rotate(2deg);
    }

    .z-hero-name {
        font-family: var(--d-font-body);
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--d-white);
        letter-spacing: -0.3px;
    }

    .z-hero-meta-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 16px 28px;
        margin-top: 12px;
        font-family: var(--d-font-body);
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.65);
    }

    .z-hero-meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .z-hero-meta-item i {
        color: var(--d-gold-light);
        font-size: 1rem;
    }

    .z-badge-tier {
        font-family: var(--d-font-label);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        background: linear-gradient(135deg, var(--d-gold) 0%, var(--d-gold-dark) 100%);
        color: var(--d-green-deep);
        padding: 5px 16px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.25);
    }

    /* ── High-Performance Stats Grid ── */
    .z-stat-box-card {
        background: var(--d-white);
        border: 1px solid var(--d-border-color);
        border-radius: 12px;
        padding: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(5, 28, 14, 0.02);
        transition: all 0.4s var(--d-ease-premium);
    }

    .z-stat-box-card:hover {
        transform: translateY(-5px);
        border-color: rgba(212, 175, 55, 0.3);
        box-shadow: 0 12px 30px rgba(5, 28, 14, 0.08);
    }

    .z-stat-card-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 1.5rem;
        color: var(--d-border-color);
        transition: color 0.3s, transform 0.4s var(--d-ease-premium);
    }

    .z-stat-box-card:hover .z-stat-card-icon {
        color: rgba(212, 175, 55, 0.25);
        transform: scale(1.1) rotate(6deg);
    }

    .stat-number {
        font-family: var(--d-font-display);
        font-size: 3.5rem;
        color: var(--d-green-deep);
        line-height: 1;
        margin-bottom: 6px;
        letter-spacing: 0.5px;
    }
    
    .stat-label {
        font-family: var(--d-font-label);
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: 0.78rem;
        color: var(--d-gray-premium);
    }

    /* ── Quick Action Container ── */
    .z-actions-panel-card {
        background: var(--d-white);
        border: 1px solid var(--d-border-color);
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(5, 28, 14, 0.02);
    }

    /* ── Modern Orders Row Architecture ── */
    .z-dashboard-block-card {
        background: var(--d-white);
        border: 1px solid var(--d-border-color);
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(5, 28, 14, 0.02);
    }

    .order-list-item {
        border: 1px solid var(--d-gray-light);
        background-color: var(--d-white);
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s var(--d-ease-premium);
    }

    .order-list-item:hover {
        border-color: rgba(212, 175, 55, 0.3);
        box-shadow: 0 4px 15px rgba(5, 28, 14, 0.04);
        transform: translateX(3px);
    }

    .order-list-item:last-child {
        margin-bottom: 0;
    }

    .z-order-media-slot {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .z-order-icon-frame {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        background-color: var(--d-gray-light);
        border: 1px solid var(--d-border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--d-green-forest);
        font-size: 1.25rem;
        flex-shrink: 0;
        overflow: hidden;
    }

    .z-order-icon-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .z-order-card-code {
        font-family: var(--d-font-label);
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--d-green-deep);
        letter-spacing: 0.5px;
    }

    .z-order-card-price {
        font-family: var(--d-font-body);
        font-size: 0.85rem;
        color: var(--d-green-mid);
        font-weight: 600;
    }

    .z-order-action-link {
        font-family: var(--d-font-label);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--d-gold-dark);
        text-decoration: none;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
        transition: color 0.2s, gap 0.2s;
    }

    .z-order-action-link:hover {
        color: var(--d-green-forest);
        gap: 7px;
    }

    /* Status Badge Overrides inside Dashboard */
    .z-dashboard-badge {
        font-family: var(--d-font-label);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 5px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .z-badge-active-status { background-color: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .z-badge-process-status { background-color: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }

    /* ── Default Address Box Architecture ── */
    .address-box {
        background: var(--d-white);
        border: 1.5px solid var(--d-border-color);
        border-radius: 10px;
        padding: 20px;
        position: relative;
        transition: border-color 0.3s;
    }

    .address-box:hover {
        border-color: var(--d-gold);
    }

    .z-address-box-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: var(--d-font-label);
        font-size: 1.05rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--d-green-deep);
    }

    .z-address-box-heading i {
        color: var(--d-green-forest);
    }

    .z-address-details-body {
        font-family: var(--d-font-body);
        font-size: 0.88rem;
        color: var(--d-green-deep);
        margin: 14px 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .z-address-detail-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        line-height: 1.4;
    }

    .z-address-detail-row i {
        color: var(--d-gray-premium);
        font-size: 1rem;
        margin-top: 1px;
        flex-shrink: 0;
    }

    /* ── Empty State Elements ── */
    .z-dashboard-empty-box {
        padding: 32px 16px;
        text-align: center;
        border: 1.5px dashed var(--d-border-color);
        border-radius: 10px;
        background-color: var(--d-gray-light);
    }

    .z-dashboard-empty-box i {
        font-size: 2.2rem;
        color: var(--d-gray-premium);
        display: block;
        margin-bottom: 12px;
    }
</style>
@endpush

@section('content')

<div class="row animate-fade-up">
    
    {{-- Sidebar (Kiri) --}}
    <div class="col-lg-3 mb-4">
        @include('layouts.partials.user_sidebar')
    </div>

    {{-- Content Area Hub (Kanan) --}}
    <div class="col-lg-9">

        {{-- Header Profil Premium (Hero Area) --}}
        <div class="z-hero-profile-card mb-4">
            <div class="d-flex flex-column flex-md-row align-items-center gap-4 p-4 p-lg-5">
                
                <div class="z-hero-avatar-frame">
                    @if(auth()->user()->photo)
                        <img src="{{ asset(auth()->user()->photo) }}" alt="Foto Profil {{ auth()->user()->name }}">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0f6830&color=fff&size=128" alt="Avatar {{ auth()->user()->name }}">
                    @endif
                </div>

                <div class="text-center text-md-start flex-grow-1">
                    <div class="mb-1">
                        <span class="z-badge-tier">
                            <i class="bi bi-shield-check"></i> {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Premium Member' }}
                        </span>
                    </div>
                    <h3 class="z-hero-name mb-2">Halo, {{ auth()->user()->name }}</h3>
                    <p class="mb-0 text-white-50" style="font-size: 0.92rem; max-width: 520px; font-weight: 300; line-height: 1.5;">
                        Selamat datang di area eksklusif <strong style="color: var(--d-gold-light); font-weight: 600;">ZulfiEka Collection</strong>. Kelola pesanan Anda dan nikmati produk kustom kargo berkualitas tinggi.
                    </p>
                    
                    <div class="z-hero-meta-grid">
                        <div class="z-hero-meta-item">
                            <i class="bi bi-calendar3"></i>
                            <span>Bergabung: {{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : '-' }}</span>
                        </div>
                        <div class="z-hero-meta-item">
                            <i class="bi bi-shield-lock"></i>
                            <span>ID Terverifikasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik Grid Panel --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="z-stat-box-card">
                    <i class="bi bi-receipt z-stat-card-icon"></i>
                    <div class="stat-number">{{ $totalOrder ?? 0 }}</div>
                    <div class="stat-label">Total Pesanan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="z-stat-box-card">
                    <i class="bi bi-wallet2 z-stat-card-icon"></i>
                    <div class="stat-number" style="color: #dc2626;">{{ $pendingPayment ?? 0 }}</div>
                    <div class="stat-label">Belum Bayar</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="z-stat-box-card">
                    <i class="bi bi-truck z-stat-card-icon"></i>
                    <div class="stat-number" style="color: var(--d-gold-dark);">{{ $shipping ?? 0 }}</div>
                    <div class="stat-label">Dikirim</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="z-stat-box-card">
                    <i class="bi bi-geo-alt z-stat-card-icon"></i>
                    <div class="stat-number" style="color: var(--d-green-forest);">{{ $addressCount ?? 0 }}</div>
                    <div class="stat-label">Buku Alamat</div>
                </div>
            </div>
        </div>

        {{-- Akses Cepat Premium Nav --}}
        <div class="z-actions-panel-card mb-4">
            <div class="z-section-label mb-3">Akses Layanan Cepat</div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('produk.publik') }}" class="z-btn z-btn-gold">
                    <i class="bi bi-bag"></i> Belanja Sekarang
                </a>
                <a href="{{ route('orders.index') }}" class="z-btn z-btn-primary">
                    <i class="bi bi-box-seam"></i> Riwayat Pesanan
                </a>
                <a href="{{ route('alamat') }}" class="z-btn z-btn-outline">
                    <i class="bi bi-geo"></i> Kelola Alamat Buku
                </a>
            </div>
        </div>

        <div class="row g-4">
            {{-- Pesanan Terbaru Section --}}
            <div class="col-lg-7">
                <div class="z-dashboard-block-card h-100">
                    <div class="z-section-label mb-4">Transaksi Terakhir</div>
                    
                    @forelse($latestOrders ?? [] as $order)
                        <div class="order-list-item">
                            <div class="z-order-media-slot">
                                <div class="z-order-icon-frame">
                                    {{-- Menggunakan foto thumbnail produk jika relasi terdaftar di backend --}}
                                    @if(isset($order->items) && $order->items->first() && isset($order->items->first()->gambar))
                                        <img src="{{ asset($order->items->first()->gambar) }}" alt="Produk">
                                    @elseif(isset($order->items) && $order->items->first() && isset($order->items->first()->foto))
                                        <img src="{{ asset($order->items->first()->foto) }}" alt="Produk">
                                    @else
                                        <i class="bi bi-box-seam-fill"></i>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="z-order-card-code mb-0">#{{ $order->order_code }}</h6>
                                    <div class="z-order-card-price">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </div>
                                    <a href="{{ route('orders.show', $order->id) }}" class="z-order-action-link">
                                        Detail Ringkasan <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div>
                                <span class="z-dashboard-badge {{ $order->status == 'selesai' || $order->status == 'completed' ? 'z-badge-active-status' : 'z-badge-process-status' }}">
                                    <i class="bi bi-info-circle-fill"></i> {{ $order->status }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="z-dashboard-empty-box">
                            <i class="bi bi-inbox-fill"></i>
                            <h6 class="mb-1" style="font-family: var(--d-font-label); font-weight: 700; color: var(--d-green-deep);">Tidak Ada Aktivitas</h6>
                            <p class="text-muted mb-0" style="font-size: 0.85rem;">Belum ada jejak riwayat pesanan terbaru Anda.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Alamat Default Section --}}
            <div class="col-lg-5">
                <div class="z-dashboard-block-card h-100">
                    <div class="z-section-label mb-4">Lokasi Pengiriman Utama</div>

                    @if($defaultAddress ?? false)
                        <div class="address-box">
                            <div class="z-address-box-heading mb-3">
                                <i class="bi bi-building-up"></i>
                                <span>{{ $defaultAddress->label }}</span>
                            </div>
                            
                            <div class="z-address-details-body">
                                <div class="z-address-detail-row">
                                    <i class="bi bi-person-circle"></i>
                                    <div><strong>{{ $defaultAddress->nama_penerima }}</strong></div>
                                </div>
                                <div class="z-address-detail-row">
                                    <i class="bi bi-phone-vibrate"></i>
                                    <div>{{ $defaultAddress->phone }}</div>
                                </div>
                                <div class="z-address-detail-row">
                                    <i class="bi bi-geo-alt-fill" style="color: var(--d-gold);"></i>
                                    <div style="font-size: 0.82rem; line-height: 1.4;">{{ $defaultAddress->alamat }}</div>
                                </div>
                            </div>

                            <a href="{{ route('alamat') }}" class="z-btn z-btn-outline w-100 mt-2" style="padding: 10px; font-size: 0.8rem;">
                                <i class="bi bi-pencil-square"></i> Ubah Alamat Utama
                            </a>
                        </div>
                    @else
                        <div class="z-dashboard-empty-box">
                            <i class="bi bi-geo-alt"></i>
                            <h6 class="mb-2" style="font-family: var(--d-font-label); font-weight: 700; color: var(--d-green-deep);">Alamat Belum Diatur</h6>
                            <p class="text-muted mb-3" style="font-size: 0.85rem;">Anda belum menentukan lokasi alamat kargo utama.</p>
                            <a href="{{ route('alamat') }}" class="z-btn z-btn-primary" style="padding: 9px 18px; font-size: 0.8rem;">
                                <i class="bi bi-plus-lg"></i> Atur Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

@endsection