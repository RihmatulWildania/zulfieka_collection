@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')

<style>
    /* ==========================================
       1. VARIABLES & PREMIUM DESIGN SYSTEM
       ========================================== */
    :root {
        --z-green-deep:   #051c0e;
        --z-green-forest: #0f6830;
        --z-green-mid:    #15803d;
        --z-green-glow:   rgba(21, 128, 61, 0.12);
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
        --z-ease:         cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Base Utility Classes Overrides */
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

    /* ── Breadcrumb Styling ── */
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

    .z-breadcrumb a:hover {
        color: var(--z-green-forest);
    }

    .z-breadcrumb .separator {
        color: var(--z-gold);
    }

    .z-breadcrumb .active {
        color: var(--z-green-deep);
    }

    /* ── Overview Statistics Cards ── */
    .z-stat-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .z-stat-card {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 10px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 4px 20px rgba(5, 28, 14, 0.02);
        transition: all 0.35s var(--z-ease);
    }

    .z-stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(212, 175, 55, 0.3);
        box-shadow: 0 8px 25px rgba(5, 28, 14, 0.06);
    }

    .z-stat-icon-wrap {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: var(--z-gray-light);
        color: var(--z-green-deep);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        border: 1px solid rgba(0,0,0,0.02);
    }

    .z-stat-card:hover .z-stat-icon-wrap {
        background: var(--z-green-deep);
        color: var(--z-gold);
    }

    .z-stat-info {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .z-stat-label {
        font-family: var(--z-font-label);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--z-gray-body);
        margin-bottom: 2px;
    }

    .z-stat-value {
        font-family: var(--z-font-body);
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--z-green-deep);
    }

    /* ── Premium Status Filters ── */
    .z-filter-container {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 12px;
        padding: 10px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
        margin-bottom: 20px;
    }

    .z-filter-scroller {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none; /* Firefox */
    }

    .z-filter-scroller::-webkit-scrollbar {
        display: none; /* Safari & Chrome */
    }

    .z-filter-pill {
        font-family: var(--z-font-label);
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--z-gray-body);
        background: transparent;
        border: 1px solid transparent;
        padding: 10px 22px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.35s var(--z-ease);
    }

    .z-filter-pill:hover {
        background: var(--z-gray-light);
        color: var(--z-green-deep);
    }

    .z-filter-pill.active {
        background: linear-gradient(135deg, var(--z-green-deep) 0%, var(--z-green-forest) 100%);
        color: var(--z-white) !important;
        border-color: transparent;
        box-shadow: 0 4px 15px var(--z-green-glow);
    }

    /* ── Order List Card Structure ── */
    .z-order-card {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 16px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
        transition: all 0.4s var(--z-ease);
        position: relative;
        overflow: hidden;
    }

    .z-order-card:hover {
        transform: translateY(-4px);
        border-color: rgba(212, 175, 55, 0.35);
        box-shadow: 0 12px 35px rgba(5, 28, 14, 0.08);
    }

    .z-order-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--z-gray-light);
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .z-order-code-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .z-order-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: var(--z-green-glow);
        color: var(--z-green-forest);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .z-order-code {
        font-family: var(--z-font-label);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--z-green-deep);
        letter-spacing: 0.5px;
    }

    .z-order-date {
        font-family: var(--z-font-body);
        font-size: 0.82rem;
        color: var(--z-gray-body);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .z-order-card-body {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .z-order-meta-info {
        display: flex;
        gap: 32px;
        flex-wrap: wrap;
    }

    .z-meta-block {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .z-meta-label {
        font-family: var(--z-font-label);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--z-gray-body);
    }

    .z-order-total {
        font-family: var(--z-font-body);
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--z-green-forest);
    }

    /* ── Premium Status Badges ── */
    .z-badge-premium {
        font-family: var(--z-font-label);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 6px 14px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
    }

    /* Payment Status Variants */
    .z-badge-paid { background-color: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
    .z-badge-failed { background-color: #fef2f2; color: #dc2626; border-color: #fecaca; }
    .z-badge-pending { background-color: #fffbeb; color: #d97706; border-color: #fef3c7; }

    /* Order Status Variants */
    .z-badge-completed { background-color: rgba(22, 163, 74, 0.1); color: #16a34a; border-color: rgba(22, 163, 74, 0.2); }
    .z-badge-shipped { background-color: rgba(14, 165, 233, 0.1); color: #0284c7; border-color: rgba(14, 165, 233, 0.2); }
    .z-badge-processing { background-color: rgba(79, 70, 229, 0.1); color: #4f46e5; border-color: rgba(79, 70, 229, 0.2); }
    .z-badge-cancelled { background-color: rgba(220, 38, 38, 0.1); color: #dc2626; border-color: rgba(220, 38, 38, 0.2); }
    .z-badge-secondary { background-color: rgba(100, 116, 139, 0.1); color: #475569; border-color: rgba(100, 116, 139, 0.2); }

    /* ── Action Buttons ── */
    .z-btn-detail {
        font-family: var(--z-font-label);
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--z-green-deep);
        background: transparent;
        border: 1px solid var(--z-green-deep);
        padding: 10px 24px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s var(--z-ease);
    }

    .z-btn-detail i {
        transition: transform 0.3s var(--z-ease);
        font-size: 0.95rem;
    }

    .z-btn-detail:hover {
        background: var(--z-green-deep);
        color: var(--z-gold-light);
        box-shadow: 0 4px 15px rgba(5, 28, 14, 0.15);
    }

    .z-btn-detail:hover i {
        transform: translateX(4px);
    }

    /* ── Empty State ── */
    .z-empty-state-card {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 14px;
        padding: 56px 24px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
    }

    .z-empty-icon-box {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--z-gray-light);
        color: var(--z-gray-600);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin: 0 auto 20px;
        border: 1px solid rgba(0,0,0,0.02);
    }

    .z-btn-shop {
        font-family: var(--z-font-label);
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--z-green-deep);
        background: linear-gradient(135deg, var(--z-gold) 0%, #aa841c 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s var(--z-ease);
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
    }

    .z-btn-shop:hover {
        color: var(--z-white);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.35);
    }

    /* ── Premium Pagination Redesign ── */
    .z-pagination-wrap nav {
        display: flex;
        justify-content: center;
    }

    .z-pagination-wrap .pagination {
        gap: 6px;
        margin: 20px 0 0;
    }

    .z-pagination-wrap .page-item .page-link {
        border-radius: 6px !important;
        border: 1px solid var(--z-border-color);
        color: var(--z-gray-body);
        font-family: var(--z-font-label);
        font-weight: 700;
        padding: 8px 16px;
        transition: all 0.25s;
    }

    .z-pagination-wrap .page-item:hover .page-link {
        background: var(--z-gray-light);
        color: var(--z-green-deep);
        border-color: var(--z-gray-400);
    }

    .z-pagination-wrap .page-item.active .page-link {
        background: var(--z-green-deep);
        border-color: var(--z-green-deep);
        color: var(--z-gold);
    }

    /* ==========================================
       2. HARDWARE RIGID RESPONSIVE PROTECTION
       ========================================== */
    @media (max-width: 1199px) {
        .z-stat-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 767px) {
        .z-stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .z-order-card {
            padding: 16px;
        }
        .z-order-meta-info {
            gap: 16px 24px;
            width: 100%;
        }
        .z-btn-detail {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .z-stat-grid {
            grid-template-columns: 1fr;
        }
        .z-page-title {
            font-size: 2.1rem;
        }
    }
</style>

<div class="container py-4 animate-fade-up">

    {{-- System Flash Alert --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" style="background-color: #f0fdf4; color: #16a34a;">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="row">

        {{-- Sidebar Menu --}}
        <div class="col-lg-3 mb-4">
            @include('layouts.partials.user_sidebar')
        </div>

        {{-- Main Content Hub --}}
        <div class="col-lg-9">

            {{-- Header Halaman --}}
            <div class="mb-4">
                <ul class="z-breadcrumb">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="separator"><i class="bi bi-chevron-right"></i></li>
                    <li><a href="{{ route('user.dashboard') }}">Akun Saya</a></li>
                    <li class="separator"><i class="bi bi-chevron-right"></i></li>
                    <li class="active">Pesanan</li>
                </ul>
                <h2 class="z-page-title mb-1">Pesanan Saya</h2>
                <p class="z-page-subtitle mb-0">Pantau status pembayaran dan riwayat pengiriman produk eksklusif Anda.</p>
            </div>

            {{-- Ringkasan Pesanan Panel (Statistik Tracker - Fungsionalitas UI dipertahankan) --}}
            <div class="z-stat-grid">
                <div class="z-stat-card">
                    <div class="z-stat-icon-wrap"><i class="bi bi-receipt"></i></div>
                    <div class="z-stat-info">
                        <span class="z-stat-label">Semua</span>
                        <span class="z-stat-value">Riwayat</span>
                    </div>
                </div>
                <div class="z-stat-card">
                    <div class="z-stat-icon-wrap"><i class="bi bi-wallet2"></i></div>
                    <div class="z-stat-info">
                        <span class="z-stat-label">Belum Bayar</span>
                        <span class="z-stat-value">Transaksi</span>
                    </div>
                </div>
                <div class="z-stat-card">
                    <div class="z-stat-icon-wrap"><i class="bi bi-gear-history"></i></div>
                    <div class="z-stat-info">
                        <span class="z-stat-label">Diproses</span>
                        <span class="z-stat-value">Produksi</span>
                    </div>
                </div>
                <div class="z-stat-card">
                    <div class="z-stat-icon-wrap"><i class="bi bi-truck"></i></div>
                    <div class="z-stat-info">
                        <span class="z-stat-label">Dikirim</span>
                        <span class="z-stat-value">Logistik</span>
                    </div>
                </div>
                <div class="z-stat-card">
                    <div class="z-stat-icon-wrap"><i class="bi bi-bag-check"></i></div>
                    <div class="z-stat-info">
                        <span class="z-stat-label">Selesai</span>
                        <span class="z-stat-value">Diterima</span>
                    </div>
                </div>
            </div>

            {{-- Fungsionalitas Diperbaiki: URL menggunakan except('page') agar filter selalu mereset pagination ke halaman 1, dan merge() agar query lain tidak hilang --}}
            <div class="z-filter-container">
                <div class="z-filter-scroller">
                    <a href="{{ route('orders.index', request()->except(['status', 'page'])) }}"
                        class="z-filter-pill {{ !request('status') ? 'active' : '' }}">
                        <i class="bi bi-collection"></i> Semua
                    </a>

                    <a href="{{ route('orders.index', array_merge(request()->except('page'), ['status'=>'belum-bayar'])) }}"
                        class="z-filter-pill {{ request('status')=='belum-bayar' ? 'active' : '' }}">
                        <i class="bi bi-hourglass-split"></i> Belum Bayar
                    </a>

                    <a href="{{ route('orders.index', array_merge(request()->except('page'), ['status'=>'diproses'])) }}"
                        class="z-filter-pill {{ request('status')=='diproses' ? 'active' : '' }}">
                        <i class="bi bi-cpu"></i> Diproses
                    </a>

                    <a href="{{ route('orders.index', array_merge(request()->except('page'), ['status'=>'dikirim'])) }}"
                        class="z-filter-pill {{ request('status')=='dikirim' ? 'active' : '' }}">
                        <i class="bi bi-truck"></i> Dikirim
                    </a>

                    <a href="{{ route('orders.index', array_merge(request()->except('page'), ['status'=>'selesai'])) }}"
                        class="z-filter-pill {{ request('status')=='selesai' ? 'active' : '' }}">
                        <i class="bi bi-check2-circle"></i> Selesai
                    </a>

                    <a href="{{ route('orders.index', array_merge(request()->except('page'), ['status'=>'dibatalkan'])) }}"
                        class="z-filter-pill {{ request('status')=='dibatalkan' ? 'active' : '' }}">
                        <i class="bi bi-x-circle"></i> Dibatalkan
                    </a>
                </div>
            </div>

            {{-- Conditional Loop Render Core --}}
            @if($orders->count() > 0)

                @foreach($orders as $order)
                    <div class="z-order-card">
                        
                        {{-- Atas Card --}}
                        <div class="z-order-card-header">
                            <div class="z-order-code-group">
                                <div class="z-order-icon-box">
                                    <i class="bi bi-bag-dash"></i>
                                </div>
                                <div>
                                    <div class="z-order-code">{{ $order->order_code }}</div>
                                    <div class="z-order-date">
                                        <i class="bi bi-calendar3"></i> {{ $order->created_at->format('d M Y H:i') }}
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Badge Status Render --}}
                            <div class="d-flex gap-2">
                                {{-- Pembayaran --}}
                                @if($order->payment_status == 'paid')
                                    <span class="z-badge-premium z-badge-paid">
                                        <i class="bi bi-cash-stack"></i> Lunas
                                    </span>
                                @elseif($order->payment_status == 'failed')
                                    <span class="z-badge-premium z-badge-failed">
                                        <i class="bi bi-exclamation-octagon"></i> Gagal
                                    </span>
                                @else
                                    <span class="z-badge-premium z-badge-pending">
                                        <i class="bi bi-clock-history"></i> Pending
                                    </span>
                                @endif

                                {{-- Status Proses --}}
                                @if($order->status == 'completed')
                                    <span class="z-badge-premium z-badge-completed">
                                        <i class="bi bi-shield-check"></i> Selesai
                                    </span>
                                @elseif($order->status == 'shipped')
                                    <span class="z-badge-premium z-badge-shipped">
                                        <i class="bi bi-box-seam"></i> Dikirim
                                    </span>
                                @elseif($order->status == 'processing')
                                    <span class="z-badge-premium z-badge-processing">
                                        <i class="bi bi-activity"></i> Diproses
                                    </span>
                                @elseif($order->status == 'cancelled')
                                    <span class="z-badge-premium z-badge-cancelled">
                                        <i class="bi bi-trash"></i> Dibatalkan
                                    </span>
                                @else
                                    <span class="z-badge-premium z-badge-secondary">
                                        <i class="bi bi-dash-circle"></i> Pending
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Bawah Card --}}
                        <div class="z-order-card-body">
                            <div class="z-order-meta-info">
                                <div class="z-meta-block">
                                    <span class="z-meta-label">Total Pembayaran</span>
                                    <span class="z-order-total">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            
                            <div>
                                {{-- Fungsionalitas Terjaga: href route Laravel tetap aman --}}
                                <a href="{{ route('orders.show', $order->id) }}" class="z-btn-detail">
                                    Detail Transaksi <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach

                {{-- Pagination Panel Wrap --}}
                <div class="z-pagination-wrap mt-4">
                    {{-- Fungsionalitas Diperbaiki: appends() ditambahkan untuk memastikan parameter filter (contoh: status=belum-bayar) ikut terbawa saat pindah page --}}
                    {{ $orders->appends(request()->query())->links() }}
                </div>

            @else

                {{-- Empty State Area --}}
                <div class="z-empty-state-card text-center">
                    <div class="z-empty-icon-box">
                        <i class="bi bi-bag-x"></i>
                    </div>
                    <h4 class="mb-2" style="font-family: var(--z-font-label); font-weight: 700; color: var(--z-green-deep); letter-spacing: 0.5px;">
                        Belum Ada Transaksi
                    </h4>
                    <p class="text-muted mx-auto mb-4" style="max-width: 380px; font-size: 0.9rem;">
                        Sepertinya Anda belum memiliki riwayat pesanan dengan status ini. Jelajahi katalog sportswear premium kami.
                    </p>
                    {{-- Fungsionalitas Diperbaiki: Menggunakan route asli yang Anda tentukan --}}
                    <a href="{{ route('produk.publik') }}" class="z-btn-shop">
                        <i class="bi bi-cart-plus"></i> Belanja Sekarang
                    </a>
                </div>

            @endif

        </div>

    </div>

</div>

@endsection