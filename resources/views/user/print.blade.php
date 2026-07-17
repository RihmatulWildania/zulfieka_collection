<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan - {{ $order->order_code }}</title>
    
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            background-color: #f9fafb;
            padding: 40px 20px;
            color: #1f2937;
            line-height: 1.6;
        }

        /* Main Wrapper */
        .main-wrapper {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Struk Container */
        .struk-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Header */
        .struk-header {
            background: linear-gradient(135deg, #15803d 0%, #065f46 100%);
            padding: 30px 35px;
            text-align: center;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .struk-header::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -15%;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            pointer-events: none;
        }

        .struk-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            pointer-events: none;
        }

        .struk-logo {
            font-size: 2rem;
            font-weight: 900;
            letter-spacing: 3px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
            margin-bottom: 5px;
        }

        .struk-logo span {
            color: #d4af37;
        }

        .struk-title {
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            z-index: 1;
            margin-bottom: 3px;
            color: #d4af37;
        }

        .struk-subtitle {
            font-size: 0.85rem;
            opacity: 0.85;
            position: relative;
            z-index: 1;
            font-weight: 300;
            letter-spacing: 1px;
        }

        /* Body */
        .struk-body {
            padding: 30px 35px;
        }

        /* Divider */
        .struk-divider {
            border: none;
            height: 2px;
            background: repeating-linear-gradient(
                90deg,
                #15803d 0px,
                #15803d 8px,
                transparent 8px,
                transparent 16px
            );
            margin: 25px 0;
            opacity: 0.3;
        }

        .struk-divider-dot {
            border: none;
            border-top: 2px dashed rgba(21, 128, 61, 0.2);
            margin: 20px 0;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 30px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-item.full {
            grid-column: 1 / -1;
        }

        .info-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6b7280;
        }

        .info-value {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.95rem;
        }

        .info-value.code {
            font-family: 'Courier New', monospace;
            font-size: 1.05rem;
            font-weight: 700;
            color: #15803d;
            background: #f0fdf4;
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
            letter-spacing: 1px;
        }

        .info-value.highlight {
            font-size: 1.4rem;
            font-weight: 800;
            color: #15803d;
        }

        /* Status */
        .status-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 1px;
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

        /* Address */
        .address-box {
            background: #f9fbf9;
            border: 1px solid rgba(21, 128, 61, 0.1);
            border-radius: 10px;
            padding: 16px 20px;
            margin-top: 10px;
        }

        .address-box .info-label {
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .address-box .info-label i {
            color: #d4af37;
        }

        .address-box .info-value {
            line-height: 1.7;
        }

        /* Table */
        .struk-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 10px;
        }

        .struk-table thead th {
            background: #1f2937;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.75rem;
            padding: 12px 14px;
            border: none;
            text-align: center;
        }

        .struk-table thead th:first-child {
            border-radius: 8px 0 0 0;
            text-align: left;
        }

        .struk-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .struk-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid rgba(21, 128, 61, 0.08);
            font-size: 0.9rem;
            color: #374151;
            text-align: center;
            vertical-align: middle;
        }

        .struk-table tbody td:first-child {
            text-align: left;
            font-weight: 600;
            color: #1f2937;
        }

        .struk-table tbody tr:last-child td {
            border-bottom: none;
        }

        .struk-table tbody tr:last-child td:first-child {
            border-radius: 0 0 0 8px;
        }

        .struk-table tbody tr:last-child td:last-child {
            border-radius: 0 0 8px 0;
        }

        .struk-table .qty-badge {
            display: inline-block;
            background: rgba(21, 128, 61, 0.08);
            color: #15803d;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .struk-table .subtotal-cell {
            font-weight: 700;
            color: #15803d;
        }

        /* Total Section */
        .total-section {
            margin-top: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #f9fbf9 0%, #eef7f0 100%);
            border-radius: 12px;
            border: 1px solid rgba(21, 128, 61, 0.12);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .total-label {
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #6b7280;
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 900;
            color: #15803d;
            letter-spacing: 1px;
        }

        /* Footer */
        .struk-footer {
            padding: 20px 35px 30px;
            text-align: center;
            font-size: 0.8rem;
            color: #9ca3af;
            line-height: 1.8;
        }

        .struk-footer .thanks {
            font-size: 1rem;
            font-weight: 700;
            color: #15803d;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        /* ============================================
           ACTION BAR - DI BAWAH CARD
           ============================================ */
        .action-bar {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            width: 100%;
        }

        /* Kedua tombol lebar & tinggi SAMA PERSIS */
        .btn-back,
        .btn-print {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            height: 54px;
            white-space: nowrap;
        }

        /* Tombol Kembali - KIRI */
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
            text-decoration: none;
        }

        .btn-back i {
            font-size: 1.1rem;
            transition: transform 0.3s ease;
        }

        .btn-back:hover i {
            transform: translateX(-4px);
        }

        /* Tombol Cetak - KANAN */
        .btn-print {
            background: linear-gradient(135deg, #16a34a 0%, #059669 100%);
            color: #ffffff;
            border: none;
            box-shadow: 0 6px 20px rgba(21, 128, 61, 0.25);
            position: relative;
            overflow: hidden;
        }

        .btn-print::before {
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

        .btn-print:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(21, 128, 61, 0.35);
            color: #ffffff;
        }

        .btn-print:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-print i,
        .btn-print span {
            position: relative;
            z-index: 1;
        }

        .btn-print i {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .btn-print:hover i {
            transform: scale(1.15);
        }

        /* Print Styles */
        @media print {
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .main-wrapper {
                max-width: 100% !important;
            }

            .struk-container {
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            .action-bar {
                display: none !important;
            }

            .struk-header {
                background: #15803d !important;
            }

            .struk-table thead th {
                background: #1f2937 !important;
            }

            @page {
                margin: 15mm;
                size: A4;
            }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .struk-header {
                padding: 22px 20px;
            }

            .struk-body {
                padding: 20px;
            }

            .struk-footer {
                padding: 15px 20px 25px;
            }

            .total-amount {
                font-size: 1.5rem;
            }

            .struk-logo {
                font-size: 1.5rem;
            }

            .action-bar {
                flex-direction: column;
                gap: 10px;
            }

            .btn-back,
            .btn-print {
                width: 100%;
                height: 50px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

    {{-- Main Wrapper --}}
    <div class="main-wrapper">

        {{-- Struk --}}
        <div class="struk-container">
            
            {{-- Header --}}
            <div class="struk-header">
                <div class="struk-logo">
                    ZULFIEKA <span>COLLECTION</span>
                </div>
                <div class="struk-title">Struk Pesanan</div>
                <div class="struk-subtitle">Terima kasih telah berbelanja di toko kami</div>
            </div>

            {{-- Body --}}
            <div class="struk-body">
                
                {{-- Informasi Pesanan --}}
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Kode Pesanan</span>
                        <span class="info-value code">{{ $order->order_code }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Tanggal Pesan</span>
                        <span class="info-value">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Nama Pembeli</span>
                        <span class="info-value">{{ $order->nama_pembeli }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Telepon</span>
                        <span class="info-value">{{ $order->phone }}</span>
                    </div>

                    @if($order->email)
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $order->email }}</span>
                    </div>
                    @endif

                    @if($order->nomor_resi)
                    <div class="info-item">
                        <span class="info-label">Nomor Resi</span>
                        <span class="info-value code">{{ $order->nomor_resi }}</span>
                    </div>
                    @endif
                </div>

                <div class="struk-divider"></div>

                {{-- Status --}}
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Status Pesanan</span>
                        <span>
                            @if($order->status == 'pending')
                                <span class="status-item status-pending">
                                    <i class="bi bi-clock-fill"></i> Pending
                                </span>
                            @elseif($order->status == 'processing')
                                <span class="status-item status-processing">
                                    <i class="bi bi-gear-fill"></i> Diproses
                                </span>
                            @elseif($order->status == 'shipped')
                                <span class="status-item status-shipped">
                                    <i class="bi bi-truck"></i> Dikirim
                                </span>
                            @elseif($order->status == 'completed')
                                <span class="status-item status-completed">
                                    <i class="bi bi-check-circle-fill"></i> Selesai
                                </span>
                            @elseif($order->status == 'cancelled')
                                <span class="status-item status-cancelled">
                                    <i class="bi bi-x-circle-fill"></i> Dibatalkan
                                </span>
                            @endif
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Status Pembayaran</span>
                        <span>
                            @if($order->payment_status == 'paid')
                                <span class="status-item payment-paid">
                                    <i class="bi bi-check-circle-fill"></i> Lunas
                                </span>
                            @elseif($order->payment_status == 'unpaid')
                                <span class="status-item payment-unpaid">
                                    <i class="bi bi-clock-fill"></i> Belum Bayar
                                </span>
                            @elseif($order->payment_status == 'verified')
                                <span class="status-item payment-verified">
                                    <i class="bi bi-shield-check"></i> Terverifikasi
                                </span>
                            @else
                                <span class="status-item payment-unpaid">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            @endif
                        </span>
                    </div>
                </div>

                <div class="struk-divider-dot"></div>

                {{-- Alamat Pengiriman --}}
                <div class="address-box">
                    <div class="info-label">
                        <i class="bi bi-geo-alt-fill"></i> Alamat Pengiriman
                    </div>
                    <div class="info-value">{{ $order->alamat }}</div>
                </div>

                <div class="struk-divider"></div>

                {{-- Tabel Produk --}}
                <table class="struk-table">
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
                                <td>{{ $item->nama_produk }}</td>
                                <td>
                                    <span style="font-family: 'Courier New', monospace; font-size: 0.85rem;">
                                        {{ $item->sku }}
                                    </span>
                                </td>
                                <td>{{ $item->ukuran }}</td>
                                <td>{{ $item->warna }}</td>
                                <td>
                                    <span class="qty-badge">{{ $item->qty }}</span>
                                </td>
                                <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="subtotal-cell">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Total --}}
                <div class="total-section">
                    <span class="total-label">Total Pembayaran</span>
                    <span class="total-amount">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                </div>

            </div>

            {{-- Footer --}}
            <div class="struk-footer">
                <div class="thanks">Terima Kasih</div>
                <p>Simpan struk ini sebagai bukti pembayaran yang sah.</p>
                <p>Untuk informasi lebih lanjut, hubungi kami melalui WhatsApp atau email.</p>
                <p style="margin-top: 8px; font-size: 0.75rem;">
                    Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB
                </p>
            </div>

        </div>

        {{-- ACTION BAR - DI BAWAH CARD --}}
        <div class="action-bar no-print">
            {{-- Tombol Kembali mengarah ke halaman detail pesanan --}}
            <a href="{{ route('orders.show', $order->id) }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn-print">
                <i class="bi bi-printer-fill"></i> Cetak Struk
            </button>
        </div>

    </div>

</body>
</html>