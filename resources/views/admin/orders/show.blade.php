@extends('layouts.admin')

@section('content')

{{-- Import Font & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --theme-primary: #10b981; /* Hijau Utama */
        --theme-primary-soft: #d1fae5;
        --theme-accent: #d4af37; /* Gold Accent */
        --theme-accent-soft: #fef08a;
        --theme-bg: #f8fafc; /* Putih Abu-abu */
        --theme-border: #e2e8f0;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--theme-bg);
        color: #0f172a;
    }

    /* Minimalist Custom CSS (Sisanya menggunakan Bootstrap Utility) */
    .card-clean {
        background: #ffffff;
        border: 1px solid var(--theme-border);
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    
    .text-primary-theme { color: var(--theme-primary); }
    .btn-primary-theme { background-color: var(--theme-primary); color: white; border: none; }
    .btn-primary-theme:hover { background-color: #059669; color: white; }
    
    .img-product { 
        width: 40px; height: 40px; border-radius: 6px; 
        object-fit: cover; background: #f1f5f9; 
        display: flex; align-items: center; justify-content: center; 
    }
    
    .table-clean th { 
        font-size: 0.75rem; text-transform: uppercase; 
        color: #64748b; font-weight: 600; border-bottom: 2px solid var(--theme-border);
    }
    .table-clean td { vertical-align: middle; border-bottom: 1px solid var(--theme-border); }
    
    .form-control:focus, .form-select:focus { 
        border-color: var(--theme-primary); 
        box-shadow: 0 0 0 0.25rem var(--theme-primary-soft); 
    }

    .label-sm { font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 600; margin-bottom: 0.15rem; display: block; }
    .value-md { font-size: 0.9rem; font-weight: 500; color: #1e293b; }
</style>

<div class="container-fluid px-4 py-4">

    {{-- Alert Messages --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: var(--theme-primary-soft); color: #065f46;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Header Ringkas --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3 border-bottom pb-3">
        <div>
            <h4 class="fw-bold mb-2">Detail Pesanan</h4>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="fs-5 fw-bold text-primary-theme">#{{ $order->order_code }}</span>
                
                @php
                    $statusMap = [
                        'pending' => ['bg' => 'bg-warning text-dark', 'label' => 'Pending'],
                        'processing' => ['bg' => 'bg-info text-dark', 'label' => 'Diproses'],
                        'shipped' => ['bg' => 'bg-secondary text-white', 'label' => 'Dikirim'],
                        'completed' => ['bg' => 'bg-success text-white', 'label' => 'Selesai'],
                        'cancelled' => ['bg' => 'bg-danger text-white', 'label' => 'Batal'],
                    ];
                    $status = $statusMap[$order->status] ?? ['bg' => 'bg-secondary', 'label' => ucfirst($order->status)];
                @endphp
                
                <span class="badge {{ $status['bg'] }} px-2 py-1 rounded-2 fw-semibold">{{ $status['label'] }}</span>
                
                <span class="text-muted small">
                    <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y, H:i') }} WIB
                </span>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders') }}" class="btn btn-light border shadow-sm btn-sm px-3 rounded-2 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-dark shadow-sm btn-sm px-3 rounded-2 fw-medium">
                <i class="bi bi-printer me-1"></i> Invoice
            </a>
        </div>
    </div>

    {{-- Summary Cards (Kecil & Compact) --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-clean p-3 d-flex align-items-center gap-3 h-100">
                <div class="fs-4 text-primary-theme"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <span class="label-sm">Total Bayar</span>
                    <div class="fw-bold">Rp{{ number_format($order->total, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean p-3 d-flex align-items-center gap-3 h-100">
                <div class="fs-4 {{ $order->payment_status == 'paid' ? 'text-success' : 'text-danger' }}">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <span class="label-sm">Pembayaran</span>
                    <div class="fw-bold">{{ ucfirst($order->payment_status) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean p-3 d-flex align-items-center gap-3 h-100">
                <div class="fs-4 text-warning"><i class="bi bi-box-seam"></i></div>
                <div>
                    <span class="label-sm">Status Pesanan</span>
                    <div class="fw-bold">{{ $status['label'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean p-3 d-flex align-items-center gap-3 h-100">
                <div class="fs-4 text-secondary"><i class="bi bi-credit-card"></i></div>
                <div>
                    <span class="label-sm">Metode</span>
                    <div class="fw-bold">{{ strtoupper($order->payment_type ?? 'N/A') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- KOLOM KIRI: Informasi Utama --}}
        <div class="col-lg-8">
            
            {{-- Informasi Pesanan (Gabungan Pelanggan & Pengiriman) --}}
            <div class="card-clean mb-4">
                <div class="px-4 py-3 border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2 text-primary-theme"></i>Informasi Pesanan</h6>
                </div>
                <div class="p-4">
                    <div class="row g-4">
                        {{-- Info Pelanggan --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="label-sm">Kode Pesanan</span>
                                <span class="value-md">{{ $order->order_code }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="label-sm">Tanggal Pesanan</span>
                                <span class="value-md">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="label-sm">Nama Pembeli</span>
                                <span class="value-md">{{ $order->nama_pembeli }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="label-sm">Email</span>
                                <span class="value-md">{{ $order->email ?? '-' }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="label-sm">Nomor HP</span>
                                <span class="value-md">{{ $order->phone }}</span>
                            </div>
                            <div>
                                <span class="label-sm">Alamat Lengkap</span>
                                <span class="value-md d-block lh-sm">{{ $order->alamat }}</span>
                            </div>
                        </div>
                        
                        {{-- Info Pengiriman & Status --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="label-sm">Kurir</span>
                                <span class="value-md text-uppercase">{{ $order->kurir ?? '-' }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="label-sm">Layanan Kurir</span>
                                <span class="value-md text-uppercase">{{ $order->layanan_kurir ?? '-' }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="label-sm">Nomor Resi</span>
                                @if($order->nomor_resi)
                                    <span class="value-md user-select-all fw-bold">{{ $order->nomor_resi }}</span>
                                @else
                                    <span class="badge bg-light text-secondary border">Belum ada resi</span>
                                @endif
                            </div>
                            <div class="mb-3">
                                <span class="label-sm">Status Pembayaran</span>
                                <span class="value-md">{{ ucfirst($order->payment_status) }}</span>
                            </div>
                            <div>
                                <span class="label-sm">Status Pesanan</span>
                                <span class="value-md">{{ $status['label'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Item Pesanan --}}
            <div class="card-clean mb-4">
                <div class="px-4 py-3 border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bag-check-fill me-2 text-primary-theme"></i>Item Pesanan</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless table-clean mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3">Produk</th>
                                <th class="py-3">Variasi</th>
                                <th class="py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @if(isset($item->foto))
                                            <img src="{{ asset('storage/' . $item->foto) }}" class="img-product shadow-sm" alt="{{ $item->nama_produk }}">
                                        @else
                                            <div class="img-product text-muted"><i class="bi bi-image"></i></div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $item->nama_produk }}</div>
                                            <div class="text-muted" style="font-size: 0.8rem;">Rp{{ number_format($item->harga, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="text-muted" style="font-size: 0.85rem;">
                                        @if($item->ukuran) Ukuran: <span class="fw-medium text-dark">{{ $item->ukuran }}</span><br> @endif
                                        @if($item->warna) Warna: <span class="fw-medium text-dark">{{ $item->warna }}</span> @endif
                                        @if(!$item->ukuran && !$item->warna) - @endif
                                    </div>
                                </td>
                                <td class="py-3 text-center fw-medium">{{ $item->qty }}</td>
                                <td class="px-4 py-3 text-end fw-bold text-dark">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{-- Ringkasan Pembayaran Compact di bawah tabel --}}
                <div class="p-3 bg-light border-top d-flex justify-content-end">
                    <div style="width: 250px;">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem;">
                            <span class="text-muted">Subtotal Produk</span>
                            <span class="fw-medium">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" style="font-size: 0.85rem;">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span class="fw-medium">Rp{{ number_format($order->ongkir, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                            <span class="fw-bold text-dark">Total</span>
                            <span class="fw-bold text-primary-theme fs-6">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Accordion Informasi Teknis --}}
            <div class="accordion mb-4 shadow-sm" id="accordionTechnical" style="border-radius: 12px; overflow: hidden; border: 1px solid var(--theme-border);">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTech">
                            <i class="bi bi-terminal me-2 text-primary-theme"></i> Detail Transaksi Sistem
                        </button>
                    </h2>
                    <div id="collapseTech" class="accordion-collapse collapse" data-bs-parent="#accordionTechnical">
                        <div class="accordion-body bg-light">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <span class="label-sm">Transaction ID</span>
                                    <span class="value-md font-monospace" style="font-size: 0.8rem;">{{ $order->transaction_id ?? '-' }}</span>
                                </div>
                                <div class="col-md-4">
                                    <span class="label-sm">Fraud Status</span>
                                    <span class="value-md">{{ $order->fraud_status ? strtoupper($order->fraud_status) : '-' }}</span>
                                </div>
                                <div class="col-md-4">
                                    <span class="label-sm">Waktu Transaksi</span>
                                    <span class="value-md" style="font-size: 0.85rem;">
                                        {{ $order->transaction_time ? \Carbon\Carbon::parse($order->transaction_time)->format('d/m/Y H:i:s') : '-' }}<br>
                                        <span class="text-muted">(Settlement: {{ $order->settlement_time ? \Carbon\Carbon::parse($order->settlement_time)->format('d/m/Y H:i:s') : '-' }})</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN: Panel Admin --}}
        <div class="col-lg-4">
            <div class="card-clean position-sticky" style="top: 2rem;">
                <div class="px-4 py-3 border-bottom bg-white rounded-top" style="border-radius: 12px 12px 0 0;">
                    <h6 class="fw-bold mb-0"><i class="bi bi-gear-fill me-2 text-warning"></i>Panel Admin</h6>
                </div>
                
                <div class="p-4">
                    {{-- Form Update Status --}}
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Ubah status pesanan ini?');">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="label-sm text-dark mb-2">Update Status Pesanan</label>
                            <select name="status" class="form-select mb-2 shadow-sm">
                                <option value="pending" @selected($order->status == 'pending')>Pending (Menunggu)</option>
                                <option value="processing" @selected($order->status == 'processing')>Processing (Diproses)</option>
                                <option value="shipped" @selected($order->status == 'shipped')>Shipped (Dikirim)</option>
                                <option value="completed" @selected($order->status == 'completed')>Completed (Selesai)</option>
                                <option value="cancelled" @selected($order->status == 'cancelled')>Cancelled (Batal)</option>
                            </select>
                            <button type="submit" class="btn btn-primary-theme w-100 fw-medium shadow-sm">
                                Simpan Status
                            </button>
                        </div>
                    </form>

                    <hr class="border-secondary opacity-10">

                    {{-- Form Update Resi --}}
                    <form action="{{ route('admin.orders.updateResi', $order->id) }}" method="POST" class="mt-4" onsubmit="return confirm('Simpan nomor resi?');">
                        @csrf
                        <div>
                            <label class="label-sm text-dark mb-2">Update Nomor Resi</label>
                            <div class="input-group mb-2 shadow-sm rounded-2">
                                <input type="text" name="nomor_resi" class="form-control" placeholder="Masukkan resi..." value="{{ $order->nomor_resi }}">
                            </div>
                            <button type="submit" class="btn btn-dark w-100 fw-medium shadow-sm">
                                Simpan Resi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</div>

@endsection