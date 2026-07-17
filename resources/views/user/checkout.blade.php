@extends('layouts.app')

@section('content')

<style>
    /* === BACKGROUND HALAMAN HIJAU MUDA === */
    body {
        background-color: #f0f7f2;
        background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Checkout Title */
    .checkout-title {
        font-family: var(--font-display, 'Arial', sans-serif);
        color: var(--green-deep, #15803d);
        font-size: 2.5rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .checkout-title i {
        color: var(--gold, #d4af37);
        font-size: 2.2rem;
    }

    /* Card Styling */
    .checkout-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(21, 128, 61, 0.1);
        box-shadow: 0 10px 30px rgba(21, 128, 61, 0.08);
        overflow: hidden;
        height: 100%;
        transition: all 0.4s ease;
    }

    .checkout-card:hover {
        box-shadow: 0 15px 40px rgba(21, 128, 61, 0.15);
    }

    /* Card Header */
    .checkout-card-header {
        background: linear-gradient(135deg, var(--green-deep, #15803d) 0%, #065f46 100%);
        padding: 20px 28px;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        overflow: hidden;
    }

    .checkout-card-header::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 50%;
        pointer-events: none;
    }

    .checkout-card-header-icon {
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: var(--gold, #d4af37);
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    .checkout-card-header-title {
        font-family: var(--font-label, sans-serif);
        color: #ffffff;
        font-size: 1.1rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    /* Card Body */
    .checkout-card-body {
        padding: 28px;
    }

    /* Form Styling */
    .form-label-custom {
        font-family: var(--font-label, sans-serif);
        font-weight: 700;
        color: var(--green-deep, #15803d);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.8rem;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label-custom i {
        color: var(--gold, #d4af37);
        font-size: 1rem;
    }

    .form-input-custom {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid rgba(21, 128, 61, 0.15);
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 500;
        color: #1f2937;
        background: #f9fbf9;
        transition: all 0.3s ease;
        resize: vertical;
    }

    .form-input-custom:focus {
        outline: none;
        border-color: var(--green-forest, #16a34a);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
        background: #ffffff;
    }

    .form-input-custom::placeholder {
        color: #9ca3af;
        font-size: 0.9rem;
    }

    textarea.form-input-custom {
        min-height: 100px;
    }

    /* === BUTTON GROUP: Kembali (KIRI) & Buat Pesanan (KANAN) === */
    .btn-group-custom {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }

    /* Kedua button ukuran SAMA PERSIS */
    .btn-back,
    .btn-submit-order {
        flex: 1; /* Lebar sama */
        padding: 15px 24px; /* Padding sama persis */
        border-radius: 12px;
        font-weight: 800;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        line-height: 1.4;
        height: 52px; /* Tinggi sama persis */
    }

    /* Button Kembali - Kiri */
    .btn-back {
        background: #ffffff;
        color: #6b7280;
        border: 2px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .btn-back:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        color: #374151;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        color: #374151;
        text-decoration: none;
    }

    .btn-back:active {
        transform: translateY(0);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    .btn-back i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .btn-back:hover i {
        transform: translateX(-4px);
    }

    /* Button Buat Pesanan - Kanan */
    .btn-submit-order {
        background: linear-gradient(135deg, var(--gold, #d4af37) 0%, #b8960f 100%);
        color: #ffffff;
        border: none;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-submit-order::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-submit-order:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(212, 175, 55, 0.45);
        color: #ffffff;
    }

    .btn-submit-order:hover::before {
        width: 400px;
        height: 400px;
    }

    .btn-submit-order i,
    .btn-submit-order span {
        position: relative;
        z-index: 1;
    }

    .btn-submit-order i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .btn-submit-order:hover i {
        transform: translateX(5px);
    }

    /* Summary Items */
    .summary-item {
        padding: 14px 0;
        border-bottom: 1px solid rgba(21, 128, 61, 0.08);
        transition: all 0.3s ease;
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-item:hover {
        background: #f9fbf9;
        margin: 0 -12px;
        padding-left: 12px;
        padding-right: 12px;
        border-radius: 8px;
    }

    .summary-product-name {
        font-weight: 700;
        color: #1f2937;
        font-size: 0.95rem;
        display: block;
        margin-bottom: 4px;
    }

    .summary-product-detail {
        font-size: 0.85rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .summary-qty-badge {
        display: inline-block;
        background: rgba(21, 128, 61, 0.1);
        color: var(--green-deep, #15803d);
        padding: 2px 10px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .summary-price {
        font-weight: 600;
        color: #374151;
    }

    /* Total Section */
    .summary-total-section {
        background: linear-gradient(135deg, #f9fbf9 0%, #eef7f0 100%);
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
        border: 1px solid rgba(21, 128, 61, 0.12);
    }

    .summary-total-label {
        font-size: 0.85rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .summary-total-amount {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--green-deep, #15803d);
        font-family: var(--font-display, sans-serif);
    }

    .summary-divider {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(21, 128, 61, 0.2), transparent);
        margin: 18px 0;
    }

    /* Alert Styling */
    .alert-custom {
        border-radius: 12px;
        padding: 16px 20px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
        animation: slideDown 0.4s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-danger-custom {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .alert-danger-custom i {
        color: #ef4444;
        font-size: 1.2rem;
    }

    /* Empty Cart in Summary */
    .empty-summary {
        text-align: center;
        padding: 30px 20px;
        color: #9ca3af;
    }

    .empty-summary i {
        font-size: 3rem;
        color: rgba(21, 128, 61, 0.2);
        margin-bottom: 12px;
        display: block;
    }

    .empty-summary p {
        font-weight: 500;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .checkout-title {
            font-size: 2rem;
        }

        .checkout-card-body {
            padding: 22px 18px;
        }

        .checkout-card-header {
            padding: 16px 20px;
        }

        .checkout-card-header-title {
            font-size: 1rem;
        }

        .summary-total-amount {
            font-size: 1.5rem;
        }

        .btn-group-custom {
            flex-direction: column;
            gap: 12px;
        }

        .btn-back,
        .btn-submit-order {
            width: 100%;
            height: 50px;
            font-size: 0.9rem;
        }
    }
</style>

<div class="container py-4">

    <h2 class="checkout-title animate-fade-up">
        <i class="bi bi-cart-check-fill"></i> Checkout
    </h2>

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert-custom alert-danger-custom animate-fade-up">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="row g-4">
        
        {{-- Form Checkout (Kiri) --}}
        <div class="col-lg-7">
            <div class="checkout-card animate-fade-up" style="animation-delay: 0.1s;">
                <div class="checkout-card-header">
                    <div class="checkout-card-header-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h3 class="checkout-card-header-title">Data Pembeli</h3>
                </div>

                <div class="checkout-card-body">
                    <form action="/checkout" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label-custom">
                                    <i class="bi bi-person-badge-fill"></i> Nama Pembeli
                                </label>
                                <input
                                    type="text"
                                    name="nama_pembeli"
                                    class="form-input-custom"
                                    placeholder="Masukkan nama lengkap Anda"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label-custom">
                                    <i class="bi bi-envelope-fill"></i> Email
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-input-custom"
                                    placeholder="contoh@email.com">
                            </div>

                            @if($defaultAddress)

                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between">

                                        <strong>

                                            {{ $defaultAddress->label }}

                                            <span class="badge bg-success">

                                                Default

                                            </span>

                                        </strong>

                                        <a href="{{ route('alamat') }}">

                                            Ganti Alamat

                                        </a>

                                    </div>

                                    <hr>

                                    <strong>

                                        {{ $defaultAddress->nama_penerima }}

                                    </strong>

                                    <br>

                                    {{ $defaultAddress->phone }}

                                    <br>

                                    {{ $defaultAddress->alamat }}

                                </div>

                            </div>

                            <input
                                type="hidden"
                                name="address_id"
                                value="{{ $defaultAddress->id }}">

                            @else

                            <div class="alert alert-warning">

                                Anda belum memiliki alamat.

                                <a href="{{ route('alamat') }}">

                                    Tambah Alamat

                                </a>

                            </div>

                            @endif
                        </div>

                        {{-- BUTTON GROUP: Kembali (KIRI) & Buat Pesanan (KANAN) --}}
                        <div class="btn-group-custom">
                            <a href="/cart" class="btn-back">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn-submit-order">
                                <i class="bi bi-send-fill"></i>
                                <span>Buat Pesanan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Ringkasan Pesanan (Kanan) --}}
        <div class="col-lg-5">
            <div class="checkout-card animate-fade-up" style="animation-delay: 0.2s;">
                <div class="checkout-card-header">
                    <div class="checkout-card-header-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <h3 class="checkout-card-header-title">Ringkasan Pesanan</h3>
                </div>

                <div class="checkout-card-body">
                    @if($cart->count())
                        @php
                            $total = 0;
                        @endphp

                        @foreach($cart as $item)
                            @php
                                $subtotal = $item->qty * $item->varianProduk->produk->harga;
                                $total += $subtotal;
                            @endphp

                            <div class="summary-item">
                                <span class="summary-product-name">
                                    {{ $item->varianProduk->produk->nama_produk }}
                                </span>
                                <div class="summary-product-detail">
                                    <span class="summary-qty-badge">{{ $item->qty }}x</span>
                                    <span>×</span>
                                    <span class="summary-price">
                                        Rp{{ number_format($item->varianProduk->produk->harga, 0, ',', '.') }}
                                    </span>
                                    <span>=</span>
                                    <strong>
                                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>
                        @endforeach

                        <div class="summary-divider"></div>

                        <div class="summary-total-section">
                            <div class="summary-total-label">Total Pembayaran</div>
                            <div class="summary-total-amount">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </div>
                        </div>
                    @else
                        <div class="empty-summary">
                            <i class="bi bi-cart-x"></i>
                            <p>Keranjang masih kosong</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

@endsection