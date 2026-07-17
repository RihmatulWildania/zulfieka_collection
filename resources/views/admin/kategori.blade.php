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
        --accent: #d4af37;
        --dark: #0f172a;
        --bg: #f8fafc;
        --border-color: #e2e8f0;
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

    /* Utilitas Card & Komponen */
    .card-modern {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-xl);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: var(--transition);
    }
    .card-modern:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    }

    /* Warna Kustom */
    .text-primary-theme { color: var(--primary) !important; }
    .bg-primary-theme { background-color: var(--primary) !important; color: white; }
    .btn-primary-theme { background-color: var(--primary); color: white; border: none; transition: var(--transition); }
    .btn-primary-theme:hover { background-color: #166534; color: white; transform: translateY(-1px); }
    
    /* Tabel Desktop */
    .table-container { border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border-color); }
    .table-modern thead th {
        background: #f1f5f9;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        font-weight: 600;
        border-bottom: 2px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .table-modern tbody tr { transition: var(--transition); }
    .table-modern tbody tr:hover { background-color: #f8fafc; }
    .table-modern td { vertical-align: middle; border-bottom: 1px solid var(--border-color); padding: 1rem; }
    
    /* Pagination Kustom */
    .pagination .page-item .page-link { border-radius: 8px; margin: 0 3px; border: 1px solid var(--border-color); color: var(--dark); transition: var(--transition); }
    .pagination .page-item.active .page-link { background-color: var(--primary); border-color: var(--primary); color: white; }
    .pagination .page-item .page-link:hover:not(.active) { background-color: var(--primary-soft); color: var(--primary); }

    /* Tooltip Helper */
    [data-title]:hover::after {
        content: attr(data-title);
        position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%);
        background: var(--dark); color: white; padding: 4px 8px; border-radius: 4px;
        font-size: 12px; white-space: nowrap; margin-bottom: 5px; z-index: 100;
    }
    [data-title] { position: relative; }
</style>

<div class="container-fluid px-4 py-4">

    {{-- Breadcrumb & Header --}}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2" style="font-size: 0.85rem; font-weight: 500;">
            <li class="breadcrumb-item"><a href="{{ route('dashboard' ?? '#') }}" class="text-decoration-none text-muted">Dashboard</a></li>
            <li class="breadcrumb-item active text-primary-theme" aria-current="page">Kategori</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--dark);">Data Kategori</h3>
            <p class="text-muted mb-0 small">Kelola seluruh kategori produk yang digunakan pada website.</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.location.reload();" class="btn btn-light border shadow-sm rounded-3 px-3 py-2 fw-medium" data-title="Segarkan Data">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
            <a href="/kategori/create" class="btn btn-primary-theme shadow-sm rounded-3 px-4 py-2 fw-medium d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Tambah Kategori
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center mb-4" role="alert" style="background-color: var(--primary-soft); color: var(--primary);">
        <i class="bi bi-check-circle-fill fs-5 me-2"></i>
        <div class="fw-medium">{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-modern p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary-soft text-primary-theme" style="width: 50px; height: 50px; font-size: 1.5rem; background-color: var(--primary-soft);">
                    <i class="bi bi-tags-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Kategori</div>
                    <div class="fs-4 fw-bold" style="color: var(--dark);">{{ $kategori->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-modern p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.5rem; background-color: #fef08a; color: var(--accent);">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Kategori Aktif</div>
                    <div class="fs-4 fw-bold" style="color: var(--dark);">{{ $kategori->total() }}</div> {{-- Placeholder jika field status belum ada --}}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-modern p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center bg-light text-secondary" style="width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Terbaru Ditambahkan</div>
                    <div class="fs-6 fw-bold mt-1" style="color: var(--dark);">
                        @if($kategori->isNotEmpty() && isset($kategori->first()->created_at))
                            {{ \Carbon\Carbon::parse($kategori->first()->created_at)->diffForHumans() }}
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="card-modern mb-4">
        {{-- Jika Data Kosong --}}
        @if($kategori->isEmpty())
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="bi bi-folder-x text-muted" style="font-size: 4rem; opacity: 0.5;"></i>
            </div>
            <h5 class="fw-bold" style="color: var(--dark);">Belum Ada Kategori</h5>
            <p class="text-muted mx-auto" style="max-width: 400px;">Anda belum menambahkan data kategori apa pun. Silakan tambahkan kategori baru untuk mulai mengelola produk Anda.</p>
            <a href="/kategori/create" class="btn btn-primary-theme rounded-pill px-4 mt-2">
                <i class="bi bi-plus"></i> Tambah Kategori Pertama
            </a>
        </div>
        @else

        {{-- Desktop/Tablet View (Tabel) --}}
        <div class="d-none d-md-block p-0">
            <div class="table-responsive">
                <table class="table table-borderless table-modern mb-0 w-100">
                    <thead>
                        <tr>
                            <th class="text-center px-4" width="80">No</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Jumlah Produk</th>
                            <th class="text-center">Tanggal Dibuat</th>
                            <th class="text-end px-4" width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori as $item)
                        <tr>
                            <td class="text-center text-muted fw-medium px-4">
                                {{ ($kategori->currentPage() - 1) * $kategori->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="fw-bold" style="color: var(--dark);">{{ $item->nama_kategori }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-secondary border px-2 py-1">0 Produk</span> {{-- Placeholder Relasi --}}
                            </td>
                            <td class="text-center text-muted small">
                                @if(isset($item->created_at))
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-end px-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="/kategori/{{ $item->id }}/edit" class="btn btn-outline-warning btn-sm rounded-3 px-2 d-flex align-items-center" data-title="Edit Kategori">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="/kategori/{{ $item->id }}" method="POST" class="m-0 form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-2 d-flex align-items-center" data-title="Hapus Kategori">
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

        {{-- Mobile View (Card List) --}}
        <div class="d-block d-md-none p-3 bg-light">
            @foreach($kategori as $item)
            <div class="card bg-white border-0 shadow-sm mb-3 rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="fw-bold fs-6 text-truncate pe-3" style="color: var(--dark);">
                            {{ $item->nama_kategori }}
                        </div>
                        <span class="badge bg-light text-secondary border">No. {{ ($kategori->currentPage() - 1) * $kategori->perPage() + $loop->iteration }}</span>
                    </div>
                    
                    <div class="text-muted small mb-3 d-flex flex-column gap-1">
                        <div><i class="bi bi-box-seam me-1"></i> 0 Produk Terhubung</div>
                        <div><i class="bi bi-calendar-check me-1"></i> {{ isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : '-' }}</div>
                    </div>

                    <div class="d-flex gap-2 mt-auto border-top pt-3">
                        <a href="/kategori/{{ $item->id }}/edit" class="btn btn-outline-warning btn-sm rounded-3 flex-fill fw-medium">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <form action="/kategori/{{ $item->id }}" method="POST" class="m-0 flex-fill form-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 w-100 fw-medium">
                                <i class="bi bi-trash3 me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Pagination & Summary --}}
        @if($kategori->hasPages() || $kategori->count() > 0)
        <div class="p-4 border-top bg-white" style="border-radius: 0 0 var(--radius-xl) var(--radius-xl);">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="text-muted small fw-medium text-center text-md-start">
                    Menampilkan <span class="fw-bold text-dark">{{ $kategori->firstItem() ?? 0 }}</span> &ndash; 
                    <span class="fw-bold text-dark">{{ $kategori->lastItem() ?? 0 }}</span> dari 
                    <span class="fw-bold text-dark">{{ $kategori->total() }}</span> kategori.
                </div>
                
                @if($kategori->hasPages())
                <div>
                    {{ $kategori->links('pagination::bootstrap-5') }}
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
                e.preventDefault(); // Mencegah submit default
                
                Swal.fire({
                    title: 'Hapus Kategori?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444', // Danger Red
                    cancelButtonColor: '#64748b',  // Muted Slate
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
                        // Munculkan loading agar UX mulus
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Mohon tunggu sebentar.',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        // Submit form aktual
                        form.submit();
                    }
                });
            });
        });
    });
</script>

@endsection