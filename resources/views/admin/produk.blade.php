@extends('layouts.admin')

@section('content')

{{-- Import Font, Icons & SweetAlert2 --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --primary: #15803d;
        --primary-soft: #dcfce7;
        --primary-hover: #166534;
        --accent: #d4af37;
        --dark: #0f172a;
        --bg: #f8fafc;
        --border-color: #e5e7eb;
        --text-muted: #64748b;
        --radius-xl: 16px;
        --radius-md: 12px;
        --transition: all 0.3s ease;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg);
        color: var(--dark);
    }

    /* Cards */
    .card-modern {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-xl);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
        transition: var(--transition);
    }
    .card-modern:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.06), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    }

    /* Table Customization */
    .table-container { border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border-color); }
    .table-modern thead th {
        background: #f8fafc;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        font-weight: 600;
        border-bottom: 2px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 10;
        padding: 1rem;
    }
    .table-modern tbody tr { transition: var(--transition); }
    .table-modern tbody tr:hover { background-color: #f1f5f9; }
    .table-modern td { vertical-align: middle; border-bottom: 1px solid var(--border-color); padding: 1rem; font-size: 0.95rem; }

    /* Button Utilities */
    .btn-action-top {
        border-radius: 10px; padding: 0.6rem 1.25rem; font-weight: 600; font-size: 0.9rem;
        display: inline-flex; align-items: center; gap: 0.5rem; transition: var(--transition);
    }
    .btn-primary-theme { background-color: var(--primary); color: white; border: 1px solid var(--primary); }
    .btn-primary-theme:hover { background-color: var(--primary-hover); border-color: var(--primary-hover); color: white; transform: translateY(-1px); }
    
    .btn-outline-danger-theme { color: #dc2626; background-color: white; border: 1px solid #fca5a5; }
    .btn-outline-danger-theme:hover { background-color: #fef2f2; border-color: #dc2626; transform: translateY(-1px); }

    .btn-light-theme { background-color: white; color: var(--dark); border: 1px solid var(--border-color); }
    .btn-light-theme:hover { background-color: #f8fafc; border-color: #cbd5e1; transform: translateY(-1px); }

    /* Forms & Inputs */
    .form-control-modern, .form-select-modern {
        border-radius: 8px; border: 1px solid var(--border-color); font-size: 0.9rem; padding: 0.5rem 1rem;
        background-color: #f8fafc; color: var(--dark); transition: var(--transition);
    }
    .form-control-modern:focus, .form-select-modern:focus {
        background-color: white; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(21,128,61,0.1); outline: none;
    }

    /* Product Image */
    .product-img-wrapper {
        width: 80px; height: 80px; border-radius: 8px; overflow: hidden; background: #f1f5f9;
        display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-color);
    }
    .product-img {
        width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;
    }
    .table-modern tbody tr:hover .product-img { transform: scale(1.1); }

    /* Text Truncation */
    .text-truncate-2 {
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        white-space: normal; line-height: 1.4; color: var(--text-muted); font-size: 0.85rem;
    }

    /* Tooltips */
    [data-title]:hover::after {
        content: attr(data-title);
        position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%);
        background: var(--dark); color: white; padding: 4px 8px; border-radius: 4px;
        font-size: 11px; white-space: nowrap; margin-bottom: 6px; z-index: 100; font-weight: 500;
    }
    [data-title] { position: relative; }

    /* Pagination */
    .pagination .page-link { border-radius: 8px; margin: 0 3px; border: 1px solid var(--border-color); color: var(--dark); }
    .pagination .active .page-link { background-color: var(--primary); border-color: var(--primary); color: white; }
</style>

<div class="container-fluid px-4 py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2" style="font-size: 0.85rem; font-weight: 500;">
            <li class="breadcrumb-item"><a href="{{ route('dashboard' ?? '#') }}" class="text-decoration-none text-muted">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: var(--primary);">Produk</li>
        </ol>
    </nav>

    {{-- Header --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--dark);">Data Produk</h3>
            <p class="text-muted mb-0 small">Kelola seluruh produk yang dijual pada website.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/produk" class="btn btn-light-theme btn-action-top" data-title="Segarkan Data">
                <i class="bi bi-arrow-clockwise"></i> <span class="d-none d-sm-inline">Refresh</span>
            </a>
            <a href="/laporan-pdf" class="btn btn-outline-danger-theme btn-action-top">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
            <a href="/produk/create" class="btn btn-primary-theme btn-action-top shadow-sm">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a>
        </div>
    </div>

    {{-- Session Alert (Optional, jika ada fungsi success) --}}
    @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center mb-4" role="alert" style="background-color: var(--primary-soft); color: var(--primary);">
        <i class="bi bi-check-circle-fill fs-5 me-2"></i>
        <div class="fw-medium">{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card-modern p-3 d-flex align-items-center gap-3 h-100">
                <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary-soft text-primary-theme" style="width: 48px; height: 48px; font-size: 1.25rem;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Total Produk</div>
                    <div class="fs-5 fw-bold text-dark">{{ $produk->total() ?? $produk->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card-modern p-3 d-flex align-items-center gap-3 h-100">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.25rem; background-color: #fef08a; color: var(--accent);">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Produk Aktif</div>
                    <div class="fs-5 fw-bold text-dark">{{ $produk->total() ?? $produk->count() }}</div> {{-- Placeholder backend status --}}
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card-modern p-3 d-flex align-items-center gap-3 h-100">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.25rem; background-color: #fee2e2; color: #dc2626;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Stok Menipis</div>
                    <div class="fs-5 fw-bold text-dark">0</div> {{-- Placeholder backend logic --}}
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card-modern p-3 d-flex align-items-center gap-3 h-100">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.25rem; background-color: #f1f5f9; color: #64748b;">
                    <i class="bi bi-tags-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Nilai Inventori</div>
                    <div class="fs-5 fw-bold text-dark">-</div> {{-- Placeholder backend logic --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="card-modern mb-4">
        
        @if(isset($produk) && $produk->count() == 0)
            {{-- EMPTY STATE --}}
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-box-seam text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                </div>
                <h5 class="fw-bold text-dark">Produk Tidak Ditemukan</h5>
                <p class="text-muted mx-auto mb-4" style="max-width: 400px;">
                    Belum ada data produk yang tersedia.
                </p>
                <a href="/produk/create" class="btn btn-primary-theme rounded-pill px-4 py-2 fw-medium">
                    <i class="bi bi-plus"></i> Tambah Produk Baru
                </a>
            </div>
        @else
            {{-- DESKTOP/TABLET VIEW (Table) --}}
            <div class="d-none d-lg-block p-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-modern mb-0 w-100">
                        <thead>
                            <tr>
                                <th class="text-center px-4" width="60">No</th>
                                <th width="100">Foto</th>
                                <th>Informasi Produk</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Status</th>
                                <th class="text-center px-4" width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk as $index => $p)
                            <tr>
                                <td class="text-center text-muted fw-medium px-4">
                                    {{ $produk->firstItem() + $index }}
                                </td>
                                <td>
                                    <div class="product-img-wrapper shadow-sm">
                                        @if($p->gambar_utama)
                                            <img src="{{ asset('storage/' . $p->gambar_utama) }}" class="product-img" alt="{{ $p->nama_produk }}">
                                        @else
                                            <i class="bi bi-image text-muted fs-3"></i>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-1">{{ $p->nama_produk }}</div>
                                    <div class="text-truncate-2" title="{{ $p->deskripsi }}">
                                        {{ $p->deskripsi ?? 'Tidak ada deskripsi.' }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-secondary border px-2 py-1 fw-medium">Umum</span> {{-- Placeholder Kategori --}}
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp{{ number_format($p->harga, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="fw-semibold">10</span> {{-- Placeholder Stok --}}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Aktif</span>
                                </td>
                                <td class="px-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- Detail (Placeholder UI) --}}
                                        <button type="button" class="btn btn-outline-info btn-sm rounded-3 px-2 text-info" data-title="Lihat Detail" style="border-color: #bae6fd;">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        {{-- Edit --}}
                                        <a href="/produk/{{ $p->id }}/edit" class="btn btn-outline-warning btn-sm rounded-3 px-2 text-warning" data-title="Edit Produk" style="border-color: #fde047;">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        {{-- Hapus --}}
                                        <form action="/produk/{{ $p->id }}" method="POST" class="m-0 form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-2 text-danger" data-title="Hapus Produk" style="border-color: #fca5a5;">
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
            </div>

            {{-- MOBILE VIEW (Cards) --}}
            <div class="d-block d-lg-none p-3 bg-light" style="border-radius: 0 0 var(--radius-xl) var(--radius-xl);">
                @foreach ($produk as $index => $p)
                <div class="card bg-white border-0 shadow-sm mb-3 rounded-4">
                    <div class="card-body p-3">
                        <div class="d-flex gap-3 mb-3">
                            <div class="product-img-wrapper shadow-sm" style="width: 70px; height: 70px; flex-shrink: 0;">
                                @if($p->gambar_utama)
                                    <img src="{{ asset('storage/' . $p->gambar_utama) }}" class="product-img" alt="{{ $p->nama_produk }}">
                                @else
                                    <i class="bi bi-image text-muted fs-4"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold text-dark text-truncate mb-0 pe-2">{{ $p->nama_produk }}</h6>
                                    <span class="badge bg-light text-secondary border">#{{ $produk->firstItem() + $index }}</span>
                                </div>
                                <div class="fw-bold text-primary mb-1">Rp{{ number_format($p->harga, 0, ',', '.') }}</div>
                                <div class="d-flex gap-2 text-muted" style="font-size: 0.75rem;">
                                    <span><i class="bi bi-folder2"></i> Umum</span>
                                    <span><i class="bi bi-box-seam"></i> 10 Stok</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-auto border-top pt-3">
                            <button type="button" class="btn btn-outline-info btn-sm rounded-3 flex-fill fw-medium">
                                <i class="bi bi-eye"></i>
                            </button>
                            <a href="/produk/{{ $p->id }}/edit" class="btn btn-outline-warning btn-sm rounded-3 flex-fill fw-medium">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="/produk/{{ $p->id }}" method="POST" class="m-0 flex-fill form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 w-100 fw-medium">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            {{-- PAGINATION --}}
            <div class="p-4 border-top bg-white" style="border-radius: 0 0 var(--radius-xl) var(--radius-xl);">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="text-muted small fw-medium text-center text-md-start">
                        Menampilkan <span class="fw-bold text-dark">{{ $produk->firstItem() ?? 0 }}</span> &ndash; 
                        <span class="fw-bold text-dark">{{ $produk->lastItem() ?? 0 }}</span> dari 
                        <span class="fw-bold text-dark">{{ $produk->total() ?? 0 }}</span> produk.
                    </div>
                    
                    @if(method_exists($produk, 'hasPages') && $produk->hasPages())
                    <div class="pagination-modern">
                        {{ $produk->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>

{{-- SweetAlert2 Setup Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteForms = document.querySelectorAll('.form-delete');
        
        deleteForms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault(); 
                
                Swal.fire({
                    title: 'Hapus Produk?',
                    text: "Data produk ini beserta gambarnya akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444', // Danger
                    cancelButtonColor: '#64748b',  // Muted
                    confirmButtonText: '<i class="bi bi-check-lg me-1"></i> Ya, hapus!',
                    cancelButtonText: '<i class="bi bi-x-lg me-1"></i> Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-4',
                        confirmButton: 'rounded-3 px-4',
                        cancelButton: 'rounded-3 px-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Mohon tunggu sebentar.',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        form.submit();
                    }
                });
            });
        });
    });
</script>

@endsection