@extends('layouts.app')

@section('content')

<style>
    /* === BACKGROUND HALAMAN HIJAU MUDA === */
    body {
        background-color: #f0f7f2; /* Hijau muda banget */
        background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Styling Khusus Halaman Keranjang */
    .cart-title {
        font-family: var(--font-display, 'Arial', sans-serif);
        color: var(--green-deep, #15803d);
        font-size: 2.8rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 800;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cart-title i {
        color: var(--gold, #d4af37);
        font-size: 2.5rem;
    }

    .cart-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(21, 128, 61, 0.1);
        box-shadow: 0 8px 30px rgba(21, 128, 61, 0.08);
        overflow: hidden;
    }

    .cart-card .card-body {
        padding: 2rem;
    }

    /* Table Styling */
    .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, var(--green-deep, #15803d) 0%, #065f46 100%);
        color: #ffffff;
        font-family: var(--font-label, sans-serif);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        padding: 16px 20px;
        border: none;
        vertical-align: middle;
    }

    .table thead th:first-child {
        border-radius: 12px 0 0 0;
    }

    .table thead th:last-child {
        border-radius: 0 12px 0 0;
    }

    .table tbody td {
        padding: 20px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(21, 128, 61, 0.08);
        color: #374151;
        font-size: 0.95rem;
        background: #ffffff;
        transition: background 0.3s ease;
    }

    .table tbody tr:hover td {
        background: #f9fbf9;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Product Name */
    .product-name {
        font-weight: 700;
        color: #1f2937;
        font-size: 1rem;
    }

    /* Variant Badge */
    .variant-badge {
        display: inline-block;
        background: rgba(21, 128, 61, 0.08);
        color: var(--green-deep, #15803d);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .variant-badge .separator {
        color: var(--gold, #d4af37);
        margin: 0 4px;
        font-weight: 700;
    }

    /* Quantity Controls */
    .qty-control {
        display: inline-flex;
        align-items: center;
        gap: 0;
        border: 2px solid rgba(21, 128, 61, 0.15);
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
    }

    .qty-btn {
        width: 38px;
        height: 38px;
        border: none;
        background: transparent;
        color: var(--green-deep, #15803d);
        font-size: 1.2rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        line-height: 1;
    }

    .qty-btn:hover {
        background: rgba(21, 128, 61, 0.1);
    }

    .qty-btn.decrease:hover {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .qty-btn.increase:hover {
        background: rgba(21, 128, 61, 0.15);
        color: var(--green-forest, #16a34a);
    }

    .qty-value {
        min-width: 45px;
        text-align: center;
        font-weight: 700;
        font-size: 1.1rem;
        color: #1f2937;
        padding: 0 5px;
        user-select: none;
    }

    /* Price & Subtotal */
    .price-text {
        font-weight: 700;
        color: #374151;
        font-size: 0.95rem;
    }

    .subtotal-text {
        font-weight: 700;
        color: var(--green-deep, #15803d);
        font-size: 1rem;
    }

    /* Delete Button */
    .btn-delete {
        background: transparent;
        color: #9ca3af;
        border: 2px solid #e5e7eb;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-delete:hover {
        background: #fef2f2;
        color: #ef4444;
        border-color: #fecaca;
    }

    .btn-delete i {
        margin-right: 4px;
    }

    /* Total Section */
    .total-section {
        background: linear-gradient(135deg, #f9fbf9 0%, #eef7f0 100%);
        border-radius: 12px;
        padding: 20px 24px;
        margin-top: 24px;
        border: 1px solid rgba(21, 128, 61, 0.12);
        text-align: right;
    }

    .total-label {
        font-size: 0.9rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .total-amount {
        font-size: 2rem;
        font-weight: 800;
        color: var(--green-deep, #15803d);
        font-family: var(--font-display, sans-serif);
    }

    /* Action Buttons */
    .btn-continue-shopping {
        background: #ffffff;
        color: var(--green-deep, #15803d);
        border: 2px solid rgba(21, 128, 61, 0.2);
        padding: 14px 28px;
        border-radius: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-continue-shopping:hover {
        background: rgba(21, 128, 61, 0.05);
        border-color: var(--green-deep, #15803d);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(21, 128, 61, 0.12);
        color: var(--green-deep, #15803d);
    }

    .btn-checkout {
        background: linear-gradient(135deg, var(--gold, #d4af37) 0%, #b8960f 100%);
        color: #ffffff;
        border: none;
        padding: 14px 36px;
        border-radius: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.25);
    }

    .btn-checkout:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(212, 175, 55, 0.4);
        color: #ffffff;
    }

    /* Empty Cart */
    .empty-cart {
        background: #ffffff;
        border-radius: 16px;
        border: 2px dashed rgba(21, 128, 61, 0.2);
        padding: 60px 30px;
        text-align: center;
        box-shadow: 0 8px 30px rgba(21, 128, 61, 0.06);
    }

    .empty-cart-icon {
        font-size: 5rem;
        color: rgba(21, 128, 61, 0.2);
        margin-bottom: 20px;
    }

    .empty-cart h4 {
        color: var(--green-deep, #15803d);
        font-weight: 700;
        margin-bottom: 10px;
    }

    .empty-cart p {
        color: #6b7280;
        margin-bottom: 24px;
    }

    .btn-shop-now {
        background: var(--green-deep, #15803d);
        color: #ffffff;
        padding: 14px 32px;
        border-radius: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-shop-now:hover {
        background: #065f46;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(21, 128, 61, 0.25);
        color: #ffffff;
    }

    /* Alert Styling */
    .alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 12px;
        padding: 16px 20px;
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cart-title {
            font-size: 2rem;
        }

        .table thead {
            display: none;
        }

        .table tbody tr {
            display: block;
            margin-bottom: 20px;
            border: 1px solid rgba(21, 128, 61, 0.1);
            border-radius: 12px;
            padding: 15px;
            background: #ffffff;
        }

        .table tbody td {
            display: block;
            text-align: right;
            padding: 8px 0;
            border: none;
        }

        .table tbody td::before {
            content: attr(data-label);
            float: left;
            font-weight: 700;
            color: var(--green-deep, #15803d);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .table tbody td:last-child {
            border-bottom: none;
        }

        .total-section {
            text-align: center;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 12px;
        }

        .btn-continue-shopping,
        .btn-checkout {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container py-4">

    <h2 class="cart-title">
        <i class="bi bi-cart-fill"></i> Keranjang Belanja
    </h2>

    @if(session('success'))
        <div class="alert alert-success animate-fade-up">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($cart->count())
        <div class="cart-card animate-fade-up" style="animation-delay: 0.1s;">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Varian</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                            @endphp

                            @foreach($cart as $item)
                                @php
                                    $subtotal = $item->varianProduk->produk->harga * $item->qty;
                                    $total += $subtotal;
                                @endphp

                                <tr>
                                    <td data-label="Produk">
                                        <span class="product-name">
                                            {{ $item->varianProduk->produk->nama_produk }}
                                        </span>
                                    </td>
                                    <td data-label="Varian">
                                        <span class="variant-badge">
                                            {{ $item->varianProduk->ukuran }}
                                            <span class="separator">•</span>
                                            {{ $item->varianProduk->warna }}
                                        </span>
                                    </td>
                                    <td data-label="Harga">
                                        <span class="price-text">
                                            Rp{{ number_format($item->varianProduk->produk->harga, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td data-label="Qty">
                                        <div class="qty-control">
                                            <form action="/cart/decrease/{{ $item->id }}" method="POST">
                                                @csrf
                                                <button type="submit" class="qty-btn decrease">−</button>
                                            </form>
                                            <span class="qty-value">{{ $item->qty }}</span>
                                            <form action="/cart/increase/{{ $item->id }}" method="POST">
                                                @csrf
                                                <button type="submit" class="qty-btn increase">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td data-label="Subtotal">
                                        <span class="subtotal-text">
                                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td data-label="Aksi">
                                        <form action="/cart/{{ $item->id }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-delete"
                                                    onclick="return confirm('Hapus produk ini dari keranjang?')">
                                                <i class="bi bi-trash-fill"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="total-section">
                    <div class="total-label">Total Belanja</div>
                    <div class="total-amount">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="/produk-publik" class="btn-continue-shopping">
                        <i class="bi bi-arrow-left"></i> Lanjut Belanja
                    </a>
                    <a href="/checkout" class="btn-checkout">
                        Checkout <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="empty-cart animate-fade-up">
            <div class="empty-cart-icon">
                <i class="bi bi-cart-x"></i>
            </div>
            <h4>Keranjang Masih Kosong</h4>
            <p>Yuk, tambahkan produk favoritmu ke keranjang sekarang!</p>
            <a href="/produk-publik" class="btn-shop-now">
                <i class="bi bi-bag-fill"></i> Mulai Belanja
            </a>
        </div>
    @endif

</div>

@endsection