@extends('layouts.admin')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    :root {
        --primary: #15803d;
        --danger: #dc2626;
        --danger-soft: #fee2e2;
        --danger-dark: #991b1b;
        --bg-body: #f8fafc;
        --border: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --radius-lg: 16px;
        --radius-md: 10px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Base Typography */
    .inventory-wrapper {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-body);
        color: var(--text-main);
        padding-bottom: 2rem;
    }

    /* Component: Breadcrumb */
    .premium-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
    }
    .premium-breadcrumb i { font-size: 0.75rem; }
    .premium-breadcrumb span.active { color: var(--text-main); font-weight: 600; }

    /* Component: Card Premium */
    .card-premium {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
        transition: var(--transition);
        overflow: hidden;
    }
    .card-premium:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    }
    .card-premium-header {
        border-bottom: 1px solid var(--border);
        padding: 1.25rem 1.5rem;
        background: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Component: Table Premium */
    .table-responsive-custom {
        max-height: 600px;
        overflow-y: auto;
    }
    .table-premium {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-premium thead th {
        position: sticky;
        top: 0;
        background: #f1f5f9;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        z-index: 10;
    }
    .table-premium tbody td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--border);
        transition: var(--transition);
    }
    .table-premium tbody tr:nth-child(even) { background-color: #fafbfc; }
    .table-premium tbody tr:hover td { background-color: #f1f5f9; }
    .table-premium tbody tr:last-child td { border-bottom: none; }

    /* Component: Badges */
    .badge-jumlah {
        background-color: #fdf2f8;
        color: #9f1239;
        font-weight: 700;
        padding: 0.5rem 0.8rem;
        border-radius: 8px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        border: 1px solid #fbcfe8;
    }
    .badge-status {
        background-color: var(--danger-soft);
        color: var(--danger-dark);
        padding: 0.4rem 0.8rem;
        border-radius: 50rem;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-variant {
        background-color: #e2e8f0;
        color: #475569;
        padding: 0.2rem 0.6rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    /* Component: Form & Buttons */
    .btn-premium {
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        border-radius: var(--radius-md);
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-primary-custom {
        background-color: var(--primary);
        color: #ffffff;
        border: 1px solid var(--primary);
    }
    .btn-primary-custom:hover { background-color: #166534; color: white; transform: translateY(-2px); }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }
    .empty-state-icon {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

    /* Utilities */
    .font-monospace-custom { font-family: 'Courier New', Courier, monospace; font-weight: 600; color: #475569; }
    
    /* Mobile View */
    @media (max-width: 767.98px) {
        .desktop-table-wrapper { display: none; }
        .mobile-card-wrapper { display: block; }
    }
    @media (min-width: 768px) {
        .desktop-table-wrapper { display: block; }
        .mobile-card-wrapper { display: none; }
    }
</style>

<div class="inventory-wrapper">

    <div class="premium-breadcrumb">
        <span>Dashboard</span>
        <i class="bi bi-chevron-right"></i>
        <span>Inventori</span>
        <i class="bi bi-chevron-right"></i>
        <span class="active">Barang Keluar</span>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-main);">Riwayat Barang Keluar</h2>
            <p class="mb-0" style="color: var(--text-muted); font-size: 0.95rem;">
                Kelola seluruh histori transaksi barang keluar.
            </p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill fs-6 shadow-sm">
                <i class="bi bi-receipt me-1 text-danger"></i> Total: {{ $data->count() }} Transaksi
            </span>
            <a href="{{ url()->current() }}" class="btn btn-premium btn-light border shadow-sm text-decoration-none">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>
    </div>

    <div class="card-premium">
        <div class="card-premium-header">
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-table me-2 text-muted"></i> Riwayat Transaksi</h5>
            <div class="text-muted small">
                Menampilkan <span class="fw-bold text-dark">{{ $data->count() }}</span> entri terbaru
            </div>
        </div>

        <div class="card-body p-0">
            
            @if($data->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-inboxes empty-state-icon"></i>
                    <h5 class="fw-bold mt-3">Tidak Ada Data Barang Keluar</h5>
                    <p class="text-muted mb-4">
                        Belum ada histori transaksi barang keluar yang tercatat di sistem.
                    </p>
                    
                    <a href="{{ url('/barang-keluar/create') }}" class="btn btn-premium btn-primary-custom text-decoration-none">
                        <i class="bi bi-plus-lg"></i> Tambah Barang Keluar
                    </a>
                </div>
            @else

            <div class="desktop-table-wrapper table-responsive-custom">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Tanggal</th>
                            <th style="width: 40%;">Informasi Produk</th>
                            <th style="width: 20%;">Jumlah Keluar</th>
                            <th style="width: 20%;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $d)
                        <tr>
                            <td class="text-muted fw-medium">{{ $loop->iteration }}</td>
                            
                            <td>
                                <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}</div>
                            </td>
                            
                            <td>
                                <div class="fw-bold text-main fs-6 mb-1">{{ $d->varianProduk->produk->nama_produk }}</div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mt-2">
                                    <span class="badge-variant"><i class="bi bi-arrows-angle-expand me-1"></i>{{ $d->varianProduk->ukuran }}</span>
                                    <span class="badge-variant"><i class="bi bi-palette me-1"></i>{{ $d->varianProduk->warna }}</span>
                                    <span class="badge bg-light text-secondary border font-monospace-custom">
                                        <i class="bi bi-upc-scan me-1"></i>{{ $d->varianProduk->sku }}
                                    </span>
                                </div>
                            </td>
                            
                            <td>
                                <span class="badge-jumlah">
                                    <i class="bi bi-dash-circle-fill"></i> {{ $d->jumlah }} Barang
                                </span>
                            </td>
                            
                            <td>
                                <span class="badge-status">
                                    <i class="bi bi-arrow-up-right-circle-fill"></i> Barang Keluar
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-card-wrapper p-3 bg-light">
                @foreach($data as $d)
                <div class="card-premium p-3 mb-3 border-0 shadow-sm">
                    <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-2">
                        <div>
                            <span class="badge-status mb-2">
                                <i class="bi bi-arrow-up-right-circle-fill"></i> Keluar
                            </span>
                            <div class="small text-muted fw-medium"><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</div>
                        </div>
                        <span class="badge-jumlah">
                            -{{ $d->jumlah }}
                        </span>
                    </div>
                    
                    <div class="fw-bold text-dark fs-6">{{ $d->varianProduk->produk->nama_produk }}</div>
                    
                    <div class="d-flex gap-2 mt-2">
                        <span class="badge-variant">{{ $d->varianProduk->ukuran }}</span>
                        <span class="badge-variant">{{ $d->varianProduk->warna }}</span>
                    </div>
                    
                    <div class="mt-3 pt-2 border-top">
                        <div class="small text-muted">SKU Produk:</div>
                        <div class="font-monospace-custom fs-6">{{ $d->varianProduk->sku }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            
            @endif

        </div>

        @if($data->isNotEmpty())
        <div class="card-footer bg-white border-top p-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="text-muted small">
                Menampilkan <span class="fw-bold text-dark">1-{{ $data->count() }}</span> dari <span class="fw-bold text-dark">{{ $data->count() }}</span> transaksi
            </div>
            
            <div class="btn-group">
                <button class="btn btn-sm btn-light border" disabled>Previous</button>
                <button class="btn btn-sm btn-primary" disabled>1</button>
                <button class="btn btn-sm btn-light border" disabled>Next</button>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection