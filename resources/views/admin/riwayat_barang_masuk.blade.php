@extends('layouts.admin')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary: #15803d;
        --primary-hover: #166534;
        --primary-light: #dcfce7;
        --accent: #d4af37;
        --accent-light: #fef08a;
        --bg-color: #f8fafc;
        --bg-white: #ffffff;
        --border-color: #e2e8f0;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --radius: 16px;
        --radius-sm: 10px;
        --transition: all 0.3s ease;
        --shadow-modern: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
        --shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-color);
        color: var(--text-main);
    }

    /* Card Utilities */
    .card-modern {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: var(--shadow-modern);
        transition: var(--transition);
        overflow: hidden;
    }
    .card-modern:hover {
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }
    .card-header-modern {
        background-color: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Breadcrumb */
    .breadcrumb-text {
        font-size: 0.875rem;
        color: var(--text-muted);
        font-weight: 500;
    }
    .breadcrumb-text span {
        color: var(--primary);
        font-weight: 600;
    }

    /* Buttons */
    .btn-custom {
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        border-radius: var(--radius-sm);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }
    .btn-primary-custom {
        background-color: var(--primary);
        color: white;
        border: none;
    }
    .btn-primary-custom:hover {
        background-color: var(--primary-hover);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(21, 128, 61, 0.3);
    }
    .btn-outline-custom {
        background-color: transparent;
        color: var(--primary);
        border: 2px solid var(--primary);
    }
    .btn-outline-custom:hover {
        background-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    /* Badges */
    .badge-modern {
        padding: 0.5rem 1rem;
        border-radius: 50rem;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: var(--transition);
    }
    .badge-modern:hover {
        transform: scale(1.05);
    }
    .badge-total {
        background-color: var(--accent-light);
        color: #854d0e;
        border: 1px solid #fde047;
    }
    .badge-qty {
        background-color: var(--primary-light);
        color: var(--primary-hover);
    }
    .badge-status {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .badge-size, .badge-color {
        background-color: #f1f5f9;
        color: var(--text-muted);
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid var(--border-color);
    }

    /* Table Premium */
    .table-container {
        padding: 0;
        margin: 0;
    }
    .table-premium {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }
    .table-premium th {
        background-color: #f8fafc;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1.2rem 1.5rem;
        border-bottom: 2px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .table-premium td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
        transition: var(--transition);
    }
    .table-premium tbody tr {
        transition: var(--transition);
    }
    .table-premium tbody tr:nth-child(even) {
        background-color: rgba(248, 250, 252, 0.4);
    }
    .table-premium tbody tr:hover {
        background-color: #f1f5f9;
    }
    .table-premium tbody tr:last-child td {
        border-bottom: none;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }
    .empty-state-icon {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1.5rem;
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">

    <div class="mb-3 breadcrumb-text">
        Dashboard <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        Inventori <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        <span>Barang Masuk</span>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h1 class="fw-bold mb-1" style="color: var(--text-main); font-size: 1.75rem;">Riwayat Barang Masuk</h1>
            <p class="text-muted mb-0">Lihat seluruh histori transaksi penambahan stok barang berdasarkan tanggal.</p>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-3 align-items-center">
            <span class="badge-modern badge-total shadow-sm">
                <i class="bi bi-bar-chart-fill"></i> Total: {{ $data->count() }} Transaksi
            </span>
            <a href="{{ url()->current() }}" class="btn btn-outline-custom">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>
    </div>

    <div class="card-modern d-none d-lg-block mb-4">
        <div class="card-header-modern">
            <h5 class="fw-bold mb-0 text-main">
                <i class="bi bi-table text-primary me-2"></i> Data Riwayat Transaksi
            </h5>
            <span class="text-muted small">Menampilkan {{ $data->count() }} Riwayat</span>
        </div>
        
        <div class="table-container">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Tanggal</th>
                        <th width="40%">Detail Produk</th>
                        <th width="20%" class="text-center">Jumlah Stok</th>
                        <th width="20%" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                        <tr>
                            <td class="text-center text-muted fw-semibold">
                                {{ $loop->iteration }}
                            </td>
                            <td>
                                <div class="fw-semibold text-main">
                                    {{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}
                                </div>
                                <div class="small text-muted">
                                    {{ \Carbon\Carbon::parse($d->tanggal)->format('H:i') }} WIB
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-main fs-6 mb-2">
                                    {{ $d->varianProduk->produk->nama_produk ?? 'Produk Tidak Diketahui' }}
                                </div>
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <span class="badge-size"><i class="bi bi-arrows-angle-expand me-1"></i> {{ $d->varianProduk->ukuran ?? '-' }}</span>
                                    <span class="badge-color"><i class="bi bi-palette me-1"></i> {{ $d->varianProduk->warna ?? '-' }}</span>
                                    <span class="font-monospace text-primary bg-primary bg-opacity-10 px-2 py-1 rounded small border">
                                        <i class="bi bi-upc-scan me-1"></i> {{ $d->varianProduk->sku ?? '-' }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge-modern badge-qty">
                                    <i class="bi bi-plus-circle-fill"></i> +{{ $d->jumlah }} Barang
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge-modern badge-status">
                                    <i class="bi bi-arrow-down-circle-fill"></i> Masuk
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-box-seam empty-state-icon"></i>
                                    <h4 class="fw-bold text-main">Tidak Ada Transaksi</h4>
                                    <p class="text-muted mb-4">
                                        {{ request('tanggal') ? 'Tidak ada riwayat barang masuk pada tanggal yang Anda pilih.' : 'Belum ada data barang masuk yang tercatat di sistem.' }}
                                    </p>
                                    @if(request('tanggal'))
                                        <a href="{{ url()->current() }}" class="btn btn-outline-custom">
                                            <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                                        </a>
                                    @else
                                        <button class="btn btn-primary-custom" disabled>
                                            <i class="bi bi-plus-lg"></i> Tambah Barang Masuk
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white border-top p-4 d-flex justify-content-between align-items-center">
            <span class="text-muted small fw-semibold">
                Menampilkan data ke-1 dari total {{ $data->count() }} transaksi.
            </span>
        </div>
    </div>

    <div class="d-block d-lg-none mb-4">
        @forelse($data as $d)
            <div class="card-modern mb-3 p-3">
                <div class="d-flex justify-content-between border-bottom pb-2 mb-3">
                    <span class="text-muted small"><i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</span>
                    <span class="badge-modern badge-status" style="padding: 0.3rem 0.6rem;"><i class="bi bi-arrow-down-circle-fill"></i> Masuk</span>
                </div>
                <h5 class="fw-bold text-main mb-2">{{ $d->varianProduk->produk->nama_produk ?? 'Produk Tidak Diketahui' }}</h5>
                
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge-size">{{ $d->varianProduk->ukuran ?? '-' }}</span>
                    <span class="badge-color">{{ $d->varianProduk->warna ?? '-' }}</span>
                    <span class="font-monospace text-primary small">{{ $d->varianProduk->sku ?? '-' }}</span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
                    <span class="text-muted small fw-semibold">Jumlah Ditambahkan</span>
                    <span class="badge-modern badge-qty py-1 px-2">
                        <i class="bi bi-plus-circle-fill"></i> +{{ $d->jumlah }}
                    </span>
                </div>
            </div>
        @empty
            <div class="card-modern p-4 text-center">
                <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                <h6 class="fw-bold">Data Kosong</h6>
                <p class="text-muted small mb-0">Belum ada riwayat transaksi.</p>
            </div>
        @endforelse
        
        <div class="text-center mt-3 text-muted small fw-semibold">
            Menampilkan total {{ $data->count() }} transaksi.
        </div>
    </div>

</div>

@endsection