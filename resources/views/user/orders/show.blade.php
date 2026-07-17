@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')

<style>
    /* ==========================================
       1. LUXURY ORDER DETAILS DESIGN SYSTEM
       ========================================== */
    :root {
        --z-green-deep:   #051c0e;
        --z-green-forest: #0f6830;
        --z-green-mid:    #15803d;
        --z-green-glow:   rgba(21, 128, 61, 0.12);
        --z-gold:         #d4af37;
        --z-gold-light:   #f3da7b;
        --z-gold-glow:    rgba(212, 175, 55, 0.25);
        --z-white:        #ffffff;
        --z-gray-body:    #475569;
        --z-gray-light:   #f8fafc;
        --z-border-color: #e2e8f0;
        
        --z-font-display: 'Bebas Neue', sans-serif;
        --z-font-label:   'Barlow Condensed', sans-serif;
        --z-font-body:    'Inter', sans-serif;
        --z-ease:         cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Core Layout Foundations */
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

    /* ── Visual Timeline Tracker Component ── */
    .z-timeline-card {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 14px;
        padding: 32px 24px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
        margin-bottom: 24px;
    }

    .z-timeline-stepper {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 0 auto;
        padding: 0;
        list-style: none;
        width: 100%;
    }

    /* Track line background */
    .z-timeline-stepper::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 5%;
        right: 5%;
        height: 3px;
        background-color: var(--z-border-color);
        z-index: 1;
    }

    .z-step-item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        z-index: 2;
        text-align: center;
    }

    .z-step-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background-color: var(--z-white);
        border: 3px solid var(--z-border-color);
        color: var(--z-gray-body);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        transition: all 0.4s var(--z-ease);
        box-shadow: 0 0 0 4px var(--z-white);
    }

    .z-step-label {
        font-family: var(--z-font-label);
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--z-gray-body);
        margin-top: 12px;
        transition: color 0.4s;
    }

    /* Active & Completed Stepper Node Highlights */
    .z-step-item.z-done .z-step-circle,
    .z-step-item.z-active .z-step-circle {
        border-color: var(--z-green-forest);
        background-color: var(--z-green-deep);
        color: var(--z-gold);
        box-shadow: 0 0 15px rgba(15, 104, 48, 0.35), 0 0 0 4px var(--z-white);
    }

    .z-step-item.z-done .z-step-label,
    .z-step-item.z-active .z-step-label {
        color: var(--z-green-deep);
    }

    /* ── Split Information Layout ── */
    .z-info-grid-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        margin-bottom: 24px;
    }

    .z-details-block-card {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 12px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
        overflow: hidden;
    }

    .z-card-premium-header {
        background-color: var(--z-gray-light);
        padding: 18px 24px;
        border-bottom: 1px solid var(--z-border-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .z-card-premium-header h5 {
        font-family: var(--z-font-label);
        font-size: 1.15rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--z-green-deep);
        margin: 0;
    }

    .z-card-premium-header i {
        color: var(--z-green-forest);
        font-size: 1.2rem;
    }

    .z-grid-data-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .z-data-row {
        display: flex;
        flex-direction: column;
        gap: 4px;
        border-bottom: 1px dashed var(--z-gray-light);
        padding-bottom: 10px;
    }
    
    .z-data-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .z-data-label {
        font-family: var(--z-font-label);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--z-gray-body);
    }

    .z-data-value {
        font-family: var(--z-font-body);
        font-size: 0.95rem;
        color: var(--z-green-deep);
        font-weight: 500;
    }

    /* ── Resi Copy Button Wrapper ── */
    .z-resi-interactive-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: var(--z-gray-light);
        border: 1px solid var(--z-border-color);
        padding: 6px 14px;
        border-radius: 6px;
        font-family: monospace;
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--z-green-deep);
    }

    .z-btn-copy-resi {
        background: transparent;
        border: none;
        color: var(--z-gold);
        cursor: pointer;
        font-size: 1rem;
        padding: 0 2px;
        transition: transform 0.2s, color 0.2s;
        display: flex;
        align-items: center;
    }

    .z-btn-copy-resi:hover {
        transform: scale(1.15);
        color: #b4890b;
    }

    /* ── Premium Status Badges ── */
    .z-badge-premium {
        font-family: var(--z-font-label);
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 6px 14px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
        width: fit-content;
    }

    .z-badge-paid { background-color: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
    .z-badge-failed { background-color: #fef2f2; color: #dc2626; border-color: #fecaca; }
    .z-badge-pending { background-color: #fffbeb; color: #d97706; border-color: #fef3c7; }

    .z-badge-completed { background-color: rgba(22, 163, 74, 0.1); color: #16a34a; border-color: rgba(22, 163, 74, 0.2); }
    .z-badge-shipped { background-color: rgba(14, 165, 233, 0.1); color: #0284c7; border-color: rgba(14, 165, 233, 0.2); }
    .z-badge-processing { background-color: rgba(79, 70, 229, 0.1); color: #4f46e5; border-color: rgba(79, 70, 229, 0.2); }
    .z-badge-cancelled { background-color: rgba(220, 38, 38, 0.1); color: #dc2626; border-color: rgba(220, 38, 38, 0.2); }
    .z-badge-secondary { background-color: rgba(100, 116, 139, 0.1); color: #475569; border-color: rgba(100, 116, 139, 0.2); }

    /* ── Products Ordered Table Redesign ── */
    .z-table-premium-wrap {
        background: var(--z-white);
        border: 1px solid var(--z-border-color);
        border-radius: 12px;
        box-shadow: 0 4px 25px rgba(5, 28, 14, 0.02);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .z-table-premium {
        margin-bottom: 0 !important;
    }

    .z-table-premium thead {
        background-color: var(--z-green-deep);
    }

    .z-table-premium thead th {
        font-family: var(--z-font-label);
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--z-white);
        padding: 16px 20px;
        border: none;
    }

    .z-table-premium tbody td {
        padding: 20px;
        font-family: var(--z-font-body);
        font-size: 0.92rem;
        color: var(--z-green-deep);
        border-bottom: 1px solid var(--z-gray-light);
        transition: background-color 0.25s;
    }

    .z-table-premium tbody tr:hover td {
        background-color: var(--z-gray-light);
    }

    /* Product Thumbnail Slot Integration */
    .z-product-media-cell {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .z-product-thumb-frame {
        width: 50px;
        height: 50px;
        border-radius: 6px;
        background-color: var(--z-gray-light);
        border: 1px solid var(--z-border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--z-gray-body);
        font-size: 1.2rem;
        flex-shrink: 0;
        overflow: hidden;
    }

    .z-product-thumb-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .z-product-inline-title {
        font-weight: 600;
        color: var(--z-green-deep);
    }

    /* Bill Breakdown Layout Panel */
    .z-receipt-footer-grid {
        padding: 24px;
        background-color: var(--z-gray-light);
        display: flex;
        justify-content: flex-end;
    }

    .z-receipt-box {
        width: 320px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .z-receipt-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: var(--z-font-body);
        font-size: 0.92rem;
        color: var(--z-gray-body);
    }

    .z-receipt-row.z-grand-total {
        margin-top: 6px;
        padding-top: 12px;
        border-top: 1.5px solid var(--z-border-color);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--z-green-forest);
    }

    /* ── Action Control Buttons ── */
    .z-btn-invoice {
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
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.35s var(--z-ease);
        box-shadow: 0 4px 15px rgba(5, 28, 14, 0.15);
    }

    .z-btn-invoice:hover {
        color: var(--z-gold-light);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(15, 104, 48, 0.3);
    }

    .z-btn-back-outline {
        font-family: var(--z-font-label);
        font-size: 0.88rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--z-gray-body);
        background: transparent;
        border: 1.5px solid var(--z-border-color);
        padding: 11px 28px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.35s var(--z-ease);
    }

    .z-btn-back-outline:hover {
        background-color: var(--z-white);
        color: var(--z-green-deep);
        border-color: var(--z-gray-600);
    }

    /* ==========================================
       2. FLUID RESPONSIVE GRID ISOLATION
       ========================================== */
    @media (max-width: 991px) {
        .z-info-grid-row {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .z-timeline-stepper::before {
            display: none;
        }
        .z-timeline-stepper {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
            padding-left: 10px;
        }
        .z-step-item {
            flex-direction: row;
            gap: 16px;
            text-align: left;
        }
        .z-step-label {
            margin-top: 0;
        }
    }

    @media (max-width: 575px) {
        .z-receipt-footer-grid {
            justify-content: center;
        }
        .z-receipt-box {
            width: 100%;
        }
        .z-btn-invoice, .z-btn-back-outline {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container py-4 animate-fade-up">

    {{-- Breadcrumb & Header Halaman --}}
    <div class="mb-4">
        <ul class="z-breadcrumb">
            <li><a href="{{ route('home') }}">Beranda</a></li>
            <li class="separator"><i class="bi bi-chevron-right"></i></li>
            <li><a href="{{ route('orders.index') }}">Pesanan Saya</a></li>
            <li class="separator"><i class="bi bi-chevron-right"></i></li>
            <li class="active">Detail #{{ $order->order_code }}</li>
        </ul>
        <h2 class="z-page-title mb-1">Detail Pesanan</h2>
        <p class="z-page-subtitle mb-0">Rincian invoice, status pengiriman logistik, dan item produk kargo kustom Anda.</p>
    </div>

    <div class="row">

        {{-- Sidebar --}}
        <div class="col-lg-3 mb-4">
            @include('layouts.partials.user_sidebar')
        </div>

        {{-- Content Area Hub --}}
        <div class="col-lg-9">

            {{-- Timeline Visual Tracker (Stepper) --}}
            <div class="z-timeline-card">
                <ul class="z-timeline-stepper">
                    {{-- Step 1: Dibuat --}}
                    <li class="z-step-item z-done">
                        <div class="z-step-circle"><i class="bi bi-file-earmark-plus"></i></div>
                        <span class="z-step-label">Pesanan Dibuat</span>
                    </li>

                    {{-- Step 2: Pembayaran --}}
                    <li class="z-step-item {{ $order->payment_status == 'paid' ? 'z-done' : 'z-active' }}">
                        <div class="z-step-circle"><i class="bi bi-credit-card"></i></div>
                        <span class="z-step-label">Pembayaran</span>
                    </li>

                    {{-- Step 3: Diproses --}}
                    <li class="z-step-item {{ ($order->status == 'processing' || $order->status == 'shipped' || $order->status == 'completed') ? 'z-done' : '' }}">
                        <div class="z-step-circle"><i class="bi bi-layers"></i></div>
                        <span class="z-step-label">Diproses</span>
                    </li>

                    {{-- Step 4: Dikirim --}}
                    <li class="z-step-item {{ ($order->status == 'shipped' || $order->status == 'completed') ? 'z-done' : '' }}">
                        <div class="z-step-circle"><i class="bi bi-truck"></i></div>
                        <span class="z-step-label">Dikirim</span>
                    </li>

                    {{-- Step 5: Selesai --}}
                    <li class="z-step-item {{ $order->status == 'completed' ? 'z-done' : '' }}">
                        <div class="z-step-circle"><i class="bi bi-shield-check"></i></div>
                        <span class="z-step-label">Selesai</span>
                    </li>
                </ul>
            </div>

            {{-- Informasi Pesanan Dua Kolom --}}
            <div class="z-info-grid-row">
                
                {{-- Block Kiri: Identitas & Alamat Pengiriman --}}
                <div class="z-details-block-card">
                    <div class="z-card-premium-header">
                        <i class="bi bi-geo-alt"></i>
                        <h5>Tujuan Pengiriman</h5>
                    </div>
                    <div class="z-grid-data-body">
                        <div class="z-data-row">
                            <span class="z-data-label">Nama Penerima</span>
                            <span class="z-data-value">{{ $order->nama_pembeli }}</span>
                        </div>
                        <div class="z-data-row">
                            <span class="z-data-label">Kontak Seluler</span>
                            <span class="z-data-value">{{ $order->phone }}</span>
                        </div>
                        <div class="z-data-row">
                            <span class="z-data-label">Surat Elektronik (Email)</span>
                            <span class="z-data-value">{{ $order->email ?? '-' }}</span>
                        </div>
                        <div class="z-data-row">
                            <span class="z-data-label">Alamat Lengkap Kargo</span>
                            <span class="z-data-value" style="font-size: 0.88rem; line-height: 1.5; font-weight: 400;">{{ $order->alamat }}</span>
                        </div>
                    </div>
                </div>

                {{-- Block Kanan: Finansial & Logistik Kurir --}}
                <div class="z-details-block-card">
                    <div class="z-card-premium-header">
                        <i class="bi bi-info-circle"></i>
                        <h5>Status Transaksi</h5>
                    </div>
                    <div class="z-grid-data-body">
                        <div class="z-data-row">
                            <span class="z-data-label">Kode Pesanan</span>
                            <span class="z-data-value" style="font-family: var(--z-font-label); font-size: 1.2rem; letter-spacing: 0.5px;">{{ $order->order_code }}</span>
                        </div>
                        <div class="z-data-row">
                            <span class="z-data-label">Status Pesanan</span>
                            @if($order->status == 'completed')
                                <span class="z-badge-premium z-badge-completed"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                            @elseif($order->status == 'processing')
                                <span class="z-badge-premium z-badge-processing"><i class="bi bi-activity"></i> Diproses</span>
                            @elseif($order->status == 'shipped')
                                <span class="z-badge-premium z-badge-shipped"><i class="bi bi-box-seam"></i> Dikirim</span>
                            @elseif($order->status == 'cancelled')
                                <span class="z-badge-premium z-badge-cancelled"><i class="bi bi-x-circle"></i> Dibatalkan</span>
                            @else
                                <span class="z-badge-premium z-badge-secondary"><i class="bi bi-clock-history"></i> Pending</span>
                            @endif
                        </div>
                        <div class="z-data-row">
                            <span class="z-data-label">Status Pembayaran</span>
                            @if($order->payment_status == 'paid')
                                <span class="z-badge-premium z-badge-paid"><i class="bi bi-shield-check"></i> Lunas</span>
                            @elseif($order->payment_status == 'failed')
                                <span class="z-badge-premium z-badge-failed"><i class="bi bi-exclamation-octagon"></i> Gagal</span>
                            @else
                                <span class="z-badge-premium z-badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                            @endif
                        </div>
                        <div class="z-data-row">
                            <span class="z-data-label">Nomor Resi Pengiriman</span>
                            @if($order->nomor_resi)
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <div class="z-resi-interactive-badge">
                                        <span id="resiText">{{ $order->nomor_resi }}</span>
                                        <button type="button" class="z-btn-copy-resi" id="btnCopyResi" title="Salin nomor resi">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                </div>
                            @else
                                <span class="z-data-value text-muted" style="font-size: 0.9rem; font-style: italic;">Resi belum diterbitkan</span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- Produk Dipesan Premium Card Table --}}
            <div class="z-table-premium-wrap">
                <div class="z-card-premium-header" style="background-color: var(--z-white);">
                    <i class="bi bi-bag"></i>
                    <h5>Item Dalam Pesanan</h5>
                </div>
                <div class="table-responsive">
                    <table class="table z-table-premium align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>SKU</th>
                                <th>Ukuran</th>
                                <th>Warna</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="z-product-media-cell">
                                            <div class="z-product-thumb-frame">
                                                @if(isset($item->gambar))
                                                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama_produk }}">
                                                @elseif(isset($item->foto))
                                                    <img src="{{ asset($item->foto) }}" alt="{{ $item->nama_produk }}">
                                                @else
                                                    <i class="bi bi-tag-fill"></i>
                                                @endif
                                            </div>
                                            <span class="z-product-inline-title">{{ $item->nama_produk }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted" style="font-size: 0.85rem;">{{ $item->sku }}</td>
                                    <td><span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;">{{ $item->ukuran }}</span></td>
                                    <td><span class="text-capitalize">{{ $item->warna }}</span></td>
                                    <td class="text-center fw-bold">{{ $item->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($item->harga,0,',','.') }}</td>
                                    <td class="text-end fw-bold text-dark">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox d-block mb-2" style="font-size: 1.8rem;"></i> Tidak ada produk terlampir.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Ringkasan Pembayaran (Receipt Footer Breakdown) --}}
                <div class="z-receipt-footer-grid">
                    <div class="z-receipt-box">
                        <div class="z-receipt-row">
                            <span>Subtotal Produk</span>
                            <strong>Rp {{ number_format(($order->total - ($order->ongkir ?? 0) + ($order->diskon ?? 0)), 0, ',', '.') }}</strong>
                        </div>
                        <div class="z-receipt-row">
                            <span>Biaya Pengiriman (Ongkir)</span>
                            <strong>Rp {{ number_format(($order->ongkir ?? 0), 0, ',', '.') }}</strong>
                        </div>
                        @if(isset($order->diskon) && $order->diskon > 0)
                            <div class="z-receipt-row" style="color: #dc2626;">
                                <span>Potongan Diskon</span>
                                <strong>-Rp {{ number_format($order->diskon, 0, ',', '.') }}</strong>
                            </div>
                        @endif
                        <div class="z-receipt-row z-grand-total">
                            <span>Total Pembayaran</span>
                            <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Controls Menu --}}
            <div class="d-flex flex-wrap align-items-center gap-3">
                <a href="{{ route('orders.print', $order->id) }}" class="z-btn-invoice">
                    <i class="bi bi-printer"></i> Cetak Invoice
                </a>
                <a href="{{ route('orders.index') }}" class="z-btn-back-outline">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Klik untuk menyalin nomor resi kurir
        const btnCopy = document.getElementById('btnCopyResi');
        const resiText = document.getElementById('resiText');

        if (btnCopy && resiText) {
            btnCopy.addEventListener('click', () => {
                navigator.clipboard.writeText(resiText.textContent.trim())
                    .then(() => {
                        const icon = btnCopy.querySelector('i');
                        icon.className = 'bi bi-check2 text-success';
                        setTimeout(() => {
                            icon.className = 'bi bi-clipboard';
                        }, 2000);
                    })
                    .catch(err => {
                        console.error('Gagal menyalin text resi: ', err);
                    });
            });
        }
    });
</script>

@endsection