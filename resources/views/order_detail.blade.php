@extends('layouts.app')

@section('content')

<style>
    /* === BACKGROUND HALAMAN HIJAU MUDA === */
    body {
        background-color: #f0f7f2;
        background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    .page-title {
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

    .page-title i {
        color: var(--gold, #d4af37);
        font-size: 2.2rem;
    }

    .btn-print-struk {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 24px;
        background: linear-gradient(135deg, var(--green-forest, #16a34a) 0%, #059669 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(21, 128, 61, 0.25);
        white-space: nowrap;
    }

    .btn-print-struk:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(21, 128, 61, 0.35);
        color: #ffffff;
    }

    .btn-back-history {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 24px;
        background: #ffffff;
        color: #6b7280;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .btn-back-history:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        color: #374151;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        text-decoration: none;
    }

    .bottom-action-bar {
        display: flex;
        gap: 15px;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .bottom-action-bar .btn-print-struk,
    .bottom-action-bar .btn-back-history {
        flex: 1;
        justify-content: center;
        min-width: 200px;
    }

    .detail-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(21, 128, 61, 0.1);
        box-shadow: 0 10px 30px rgba(21, 128, 61, 0.08);
        overflow: hidden;
        margin-bottom: 1.5rem;
        transition: all 0.4s ease;
    }

    .detail-card:hover {
        box-shadow: 0 15px 40px rgba(21, 128, 61, 0.15);
    }

    .detail-card-header {
        background: linear-gradient(135deg, var(--green-deep, #15803d) 0%, #065f46 100%);
        padding: 20px 28px;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        overflow: hidden;
    }

    .detail-card-header::before {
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

    .detail-card-header-icon {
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

    .detail-card-header-title {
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

    .detail-card-body {
        padding: 28px;
    }

    .info-item {
        margin-bottom: 16px;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 6px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.78rem;
        min-width: 140px;
        flex-shrink: 0;
    }

    .info-value {
        font-weight: 600;
        color: #1f2937;
        font-size: 0.95rem;
        word-break: break-word;
    }

    .info-value.mono {
        font-family: 'Courier New', monospace;
        letter-spacing: 1px;
        background: #f9fbf9;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .status-badge i {
        font-size: 0.9rem;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .status-processing {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .status-shipped {
        background: #e0e7ff;
        color: #3730a3;
        border: 1px solid #a5b4fc;
    }

    .status-completed {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .payment-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .payment-paid {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    .payment-unpaid {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .payment-verified {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .total-highlight {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--green-deep, #15803d);
        font-family: var(--font-display, sans-serif);
    }

    .address-section {
        background: linear-gradient(135deg, #f9fbf9 0%, #eef7f0 100%);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid rgba(21, 128, 61, 0.1);
        position: relative;
    }

    .address-section h5 {
        font-family: var(--font-label, sans-serif);
        font-weight: 700;
        color: var(--green-deep, #15803d);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.9rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .address-section h5 i {
        color: var(--gold, #d4af37);
    }

    .address-text {
        color: #374151;
        font-size: 0.95rem;
        line-height: 1.7;
        margin: 0;
    }

    .detail-divider {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(21, 128, 61, 0.2), transparent);
        margin: 24px 0;
    }

    .table-custom {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }

    .table-custom thead th {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        color: #ffffff;
        font-family: var(--font-label, sans-serif);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.8rem;
        padding: 14px 16px;
        border: none;
        vertical-align: middle;
        text-align: center;
    }

    .table-custom thead th:first-child {
        border-radius: 10px 0 0 0;
        text-align: left;
    }

    .table-custom thead th:last-child {
        border-radius: 0 10px 0 0;
    }

    .table-custom tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(21, 128, 61, 0.08);
        color: #374151;
        font-size: 0.9rem;
        background: #ffffff;
        transition: background 0.3s ease;
        text-align: center;
    }

    .table-custom tbody td:first-child {
        text-align: left;
        font-weight: 700;
        color: #1f2937;
    }

    .table-custom tbody tr:hover td {
        background: #f9fbf9;
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }

    .subtotal-highlight {
        font-weight: 700;
        color: var(--green-deep, #15803d);
    }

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
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert-success-custom {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .alert-success-custom i {
        color: #10b981;
        font-size: 1.2rem;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }

        .btn-print-struk,
        .btn-back-history {
            width: 100%;
            justify-content: center;
            padding: 13px;
            font-size: 0.85rem;
        }

        .detail-card-body {
            padding: 20px 16px;
        }

        .info-label {
            min-width: 110px;
            font-size: 0.72rem;
        }

        .bottom-action-bar {
            flex-direction: column;
        }

        .bottom-action-bar .btn-print-struk,
        .bottom-action-bar .btn-back-history {
            width: 100%;
        }

        .table-custom thead {
            display: none;
        }

        .table-custom tbody tr {
            display: block;
            margin-bottom: 12px;
            border: 1px solid rgba(21, 128, 61, 0.1);
            border-radius: 10px;
            padding: 12px;
            background: #ffffff;
        }

        .table-custom tbody td {
            display: block;
            text-align: right;
            padding: 6px 0;
            border: none;
        }

        .table-custom tbody td:first-child {
            text-align: right;
        }

        .table-custom tbody td::before {
            content: attr(data-label);
            float: left;
            font-weight: 700;
            color: var(--green-deep, #15803d);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .total-highlight {
            font-size: 1.3rem;
        }
    }
</style>

<div class="container py-4">

    <h2 class="page-title animate-fade-up">
        <i class="bi bi-clipboard-check-fill"></i> Detail Pesanan
    </h2>

    @if(session('success'))
        <div class="alert-custom alert-success-custom animate-fade-up">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Card Informasi Pesanan --}}
    <div class="detail-card animate-fade-up" style="animation-delay: 0.1s;">
        <div class="detail-card-header">
            <div class="detail-card-header-icon">
                <i class="bi bi-info-circle-fill"></i>
            </div>
            <h3 class="detail-card-header-title">Informasi Pesanan</h3>
        </div>

        <div class="detail-card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Kode Order</span>
                        <span class="info-value mono">{{ $order->order_code }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nomor Resi</span>
                        <span class="info-value {{ $order->nomor_resi ? 'mono' : '' }}">
                            {{ $order->nomor_resi ?? 'Belum tersedia' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nama Pembeli</span>
                        <span class="info-value">{{ $order->nama_pembeli }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Telepon</span>
                        <span class="info-value">{{ $order->phone }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $order->email ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Total</span>
                        <span class="total-highlight">
                            Rp{{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="detail-divider"></div>

            <div class="row">
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Status Pesanan</span>
                        <span>
                            @if($order->status == 'pending')
                                <span class="status-badge status-pending"><i class="bi bi-clock-fill"></i> Pending</span>
                            @elseif($order->status == 'processing')
                                <span class="status-badge status-processing"><i class="bi bi-gear-fill"></i> Diproses</span>
                            @elseif($order->status == 'shipped')
                                <span class="status-badge status-shipped"><i class="bi bi-truck"></i> Dikirim</span>
                            @elseif($order->status == 'completed')
                                <span class="status-badge status-completed"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                            @elseif($order->status == 'cancelled')
                                <span class="status-badge status-cancelled"><i class="bi bi-x-circle-fill"></i> Dibatalkan</span>
                            @endif
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Status Pembayaran</span>
                        <span>
                            @if($order->payment_status == 'paid')
                                <span class="payment-badge payment-paid"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                            @elseif($order->payment_status == 'unpaid')
                                <span class="payment-badge payment-unpaid"><i class="bi bi-clock-fill"></i> Belum Bayar</span>
                            @elseif($order->payment_status == 'verified')
                                <span class="payment-badge payment-verified"><i class="bi bi-shield-check"></i> Terverifikasi</span>
                            @else
                                <span class="payment-badge payment-unpaid"><i class="bi bi-question-circle-fill"></i> {{ ucfirst($order->payment_status) }}</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="detail-divider"></div>

            <div class="address-section">
                <h5><i class="bi bi-geo-alt-fill"></i> Alamat Pengiriman</h5>
                <p class="address-text">{{ $order->alamat }}</p>
            </div>
        </div>
    </div>

    {{-- Card Produk Dipesan --}}
    <div class="detail-card animate-fade-up" style="animation-delay: 0.2s;">
        <div class="detail-card-header">
            <div class="detail-card-header-icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <h3 class="detail-card-header-title">Produk Dipesan</h3>
        </div>

        <div class="detail-card-body">
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>SKU</th>
                            <th>Ukuran</th>
                            <th>Warna</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td data-label="Produk">{{ $item->nama_produk }}</td>
                                <td data-label="SKU">
                                    <span style="font-family: 'Courier New', monospace; font-size: 0.85rem;">{{ $item->sku }}</span>
                                </td>
                                <td data-label="Ukuran">{{ $item->ukuran }}</td>
                                <td data-label="Warna">{{ $item->warna }}</td>
                                <td data-label="Qty">
                                    <span style="display: inline-block; background: rgba(21, 128, 61, 0.08); color: var(--green-deep); padding: 3px 10px; border-radius: 20px; font-weight: 700;">{{ $item->qty }}</span>
                                </td>
                                <td data-label="Harga">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td data-label="Subtotal" class="subtotal-highlight">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bottom Action Bar --}}
    <div class="bottom-action-bar animate-fade-up" style="animation-delay: 0.3s;">
        <a href="{{ url()->previous() }}" class="btn-back-history">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('orders.print', $order->id) }}" class="btn-print-struk" target="_blank">
            <i class="bi bi-printer-fill"></i> Cetak Struk
        </a>
    </div>

</div>

@endsection