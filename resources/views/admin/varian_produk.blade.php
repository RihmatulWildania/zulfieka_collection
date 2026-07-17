@extends('layouts.admin')

@section('content')

<style>
    /* Import Font & Icons */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    @import url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css');

    /* CSS Variables */
    :root {
        --primary: #15803d;
        --primary-soft: #dcfce7;
        --accent: #d4af37;
        --background: #f8fafc;
        --border: #e2e8f0;
        --dark-text: #0f172a;
        --muted-text: #64748b;
        --radius: 16px;
        --transition: 0.3s ease;
    }

    /* Global Typography & Layout */
    body {
        background-color: var(--background);
        font-family: 'Inter', sans-serif;
        color: var(--dark-text);
    }

    /* Modern Cards */
    .card-modern {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: transform var(--transition), box-shadow var(--transition);
        margin-bottom: 1.5rem;
    }

    .card-modern:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    }

    /* Summary Cards */
    .summary-card {
        display: flex;
        align-items: center;
        padding: 1.5rem;
    }
    .summary-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-right: 1.25rem;
        flex-shrink: 0;
    }
    .summary-info h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        color: var(--dark-text);
    }
    .summary-info p {
        margin: 0;
        font-size: 0.875rem;
        color: var(--muted-text);
        font-weight: 500;
    }

    /* Buttons */
    .btn-modern {
        border-radius: 12px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        transition: all var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-primary-custom {
        background-color: var(--primary);
        color: #ffffff;
        border: none;
    }
    .btn-primary-custom:hover {
        background-color: #166534;
        color: #ffffff;
        transform: translateY(-2px);
    }
    .btn-outline-custom {
        border: 1px solid var(--border);
        background: #ffffff;
        color: var(--dark-text);
    }
    .btn-outline-custom:hover {
        background: var(--background);
        border-color: var(--muted-text);
    }
    .btn-icon {
        width: 36px;
        height: 36px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all var(--transition);
    }
    .btn-icon.edit {
        color: #b45309;
        border: 1px solid #fde68a;
        background: #fffbeb;
    }
    .btn-icon.edit:hover {
        background: #fde68a;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }
    .btn-icon.delete {
        color: #b91c1c;
        border: 1px solid #fecaca;
        background: #fef2f2;
    }
    .btn-icon.delete:hover {
        background: #fecaca;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }

    /* Modern Table */
    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern thead th {
        background-color: var(--background);
        color: var(--muted-text);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
        padding: 1rem;
        border-bottom: 2px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .table-modern tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--border);
        color: var(--dark-text);
        font-size: 0.875rem;
        transition: background-color var(--transition);
    }
    .table-modern tbody tr:hover td {
        background-color: var(--background);
    }
    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badges */
    .badge-soft {
        padding: 0.4rem 0.75rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all var(--transition);
    }
    .badge-soft:hover {
        transform: scale(1.05);
    }
    .badge-safe {
        background-color: var(--primary-soft);
        color: var(--primary);
    }
    .badge-warning {
        background-color: #fef3c7;
        color: #b45309;
    }
    .badge-danger {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
    }
    .empty-state-icon {
        font-size: 4rem;
        color: var(--border);
        margin-bottom: 1rem;
    }

    /* Custom Pagination */
    .pagination-wrapper .pagination {
        margin-bottom: 0;
    }
    .pagination-wrapper .page-link {
        border-radius: 8px;
        margin: 0 2px;
        color: var(--dark-text);
        border: 1px solid var(--border);
    }
    .pagination-wrapper .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
        color: #ffffff;
    }

    /* Mobile View Overrides */
    @media (max-width: 767.98px) {
        .desktop-view {
            display: none !important;
        }
        .mobile-view {
            display: block !important;
        }
    }
    @media (min-width: 768px) {
        .mobile-view {
            display: none !important;
        }
        .desktop-view {
            display: block !important;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-4">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Produk</a></li>
                    <li class="breadcrumb-item active fw-medium" aria-current="page">Varian Produk</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-1" style="font-size: 1.75rem; color: var(--dark-text);">Varian Produk</h1>
            <p class="mb-0 text-muted">Kelola seluruh varian produk seperti ukuran, warna, SKU, dan stok.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ request()->url() }}" class="btn btn-modern btn-outline-custom" data-bs-toggle="tooltip" title="Refresh Data">
                <i class="bi bi-arrow-clockwise"></i>
            </a>
            <a href="/varian-produk/create" class="btn btn-modern btn-primary-custom">
                <i class="bi bi-plus-lg"></i> Tambah Varian
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-modern summary-card mb-0">
                <div class="summary-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="summary-info">
                    <h3>{{ $varians->total() ?? $varians->count() }}</h3>
                    <p>Total Varian</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-modern summary-card mb-0">
                <div class="summary-icon" style="background: var(--primary-soft); color: var(--primary);">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div class="summary-info">
                    <h3>{{ collect($varians->items())->where('stok', '>', 5)->count() }}</h3>
                    <p>Varian Stok Aman</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-modern summary-card mb-0">
                <div class="summary-icon" style="background: #fef3c7; color: #b45309;">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="summary-info">
                    <h3>{{ collect($varians->items())->where('stok', '>', 2)->where('stok', '<=', 5)->count() }}</h3>
                    <p>Varian Stok Menipis</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-modern summary-card mb-0">
                <div class="summary-icon" style="background: #fee2e2; color: #b91c1c;">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div class="summary-info">
                    <h3>{{ collect($varians->items())->where('stok', '<=', 2)->count() }}</h3>
                    <p>Varian Hampir Habis</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card-modern">
        <div class="card-body p-4">

            @if(count($varians) > 0)
                
                <div class="desktop-view table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Produk</th>
                                <th width="10%">Ukuran</th>
                                <th width="10%">Warna</th>
                                <th width="15%">SKU</th>
                                <th width="15%">Stok</th>
                                <th width="10%">Tanggal Dibuat</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($varians as $v)
                                <tr>
                                    <td class="text-muted fw-medium">{{ $loop->iteration + ($varians->currentPage() - 1) * $varians->perPage() }}</td>
                                    
                                    <td>
                                        <div class="fw-semibold">{{ $v->produk->nama_produk ?? 'Unknown Product' }}</div>
                                    </td>
                                    
                                    <td>{{ $v->ukuran ?? '-' }}</td>
                                    
                                    <td>
                                        <span class="d-inline-flex align-items-center gap-2">
                                            {{ $v->warna ?? '-' }}
                                        </span>
                                    </td>
                                    
                                    <td class="text-muted font-monospace small">{{ $v->sku }}</td>
                                    
                                    <td>
                                        @if($v->stok <= 2)
                                            <span class="badge-soft badge-danger" data-bs-toggle="tooltip" title="Segera restock!">
                                                <i class="bi bi-x-circle-fill"></i> {{ $v->stok }} Tersisa
                                            </span>
                                        @elseif($v->stok <= 5)
                                            <span class="badge-soft badge-warning">
                                                <i class="bi bi-exclamation-triangle-fill"></i> {{ $v->stok }} Tersisa
                                            </span>
                                        @else
                                            <span class="badge-soft badge-safe">
                                                <i class="bi bi-check-circle-fill"></i> {{ $v->stok }} Aman
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <td class="text-muted small">
                                        {{ $v->created_at ? \Carbon\Carbon::parse($v->created_at)->format('d M Y') : '-' }}
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="/varian-produk/{{ $v->id }}/edit" class="btn-icon edit" data-bs-toggle="tooltip" title="Edit Varian">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            
                                            <form action="/varian-produk/{{ $v->id }}" method="POST" class="d-inline" id="delete-form-{{ $v->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn-icon delete" data-bs-toggle="tooltip" title="Hapus Varian" onclick="confirmDelete({{ $v->id }})">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mobile-view">
                    <div class="row g-3">
                        @foreach($varians as $v)
                            <div class="col-12">
                                <div class="card-modern mb-0 p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">{{ $v->produk->nama_produk ?? 'Unknown Product' }}</h5>
                                            <span class="text-muted small font-monospace">SKU: {{ $v->sku }}</span>
                                        </div>
                                        <div>
                                            @if($v->stok <= 2)
                                                <span class="badge-soft badge-danger"><i class="bi bi-x-circle-fill"></i> {{ $v->stok }}</span>
                                            @elseif($v->stok <= 5)
                                                <span class="badge-soft badge-warning"><i class="bi bi-exclamation-triangle-fill"></i> {{ $v->stok }}</span>
                                            @else
                                                <span class="badge-soft badge-safe"><i class="bi bi-check-circle-fill"></i> {{ $v->stok }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex flex-wrap gap-3 mb-3 text-muted small">
                                        <div><strong>Ukuran:</strong> {{ $v->ukuran ?? '-' }}</div>
                                        <div><strong>Warna:</strong> {{ $v->warna ?? '-' }}</div>
                                        <div><strong>Dibuat:</strong> {{ $v->created_at ? \Carbon\Carbon::parse($v->created_at)->format('d M Y') : '-' }}</div>
                                    </div>
                                    
                                    <div class="d-flex gap-2 border-top pt-3">
                                        <a href="/varian-produk/{{ $v->id }}/edit" class="btn btn-modern btn-outline-custom flex-grow-1 text-center" style="color: #b45309; border-color: #fde68a;">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-modern btn-outline-custom flex-grow-1 text-center" style="color: #b91c1c; border-color: #fecaca;" onclick="confirmDelete({{ $v->id }})">
                                            <i class="bi bi-trash3 me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 border-top pt-4">
                    <p class="text-muted small mb-3 mb-md-0">
                        Menampilkan <span class="fw-semibold text-dark">{{ $varians->firstItem() ?? 0 }}</span> - <span class="fw-semibold text-dark">{{ $varians->lastItem() ?? 0 }}</span> dari total <span class="fw-semibold text-dark">{{ $varians->total() ?? 0 }}</span> data.
                    </p>
                    <div class="pagination-wrapper">
                        {{ $varians->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            @else
                
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Belum Ada Varian Produk</h3>
                    <p class="text-muted mb-4">Anda belum memiliki data varian produk. Silakan tambahkan varian pertama Anda.</p>
                    <a href="/varian-produk/create" class="btn btn-modern btn-primary-custom">
                        <i class="bi bi-plus-lg"></i> Tambah Varian Pertama
                    </a>
                </div>

            @endif

        </div>
    </div>
</div>

<script>
    // Inisialisasi Tooltip Bootstrap
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });

    // Fungsi Hapus dengan SweetAlert2
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Varian?',
            text: "Data yang dihapus tidak dapat dikembalikan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c', 
            cancelButtonColor: '#64748b', 
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            borderRadius: '16px'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menghapus Data...',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>

@endsection