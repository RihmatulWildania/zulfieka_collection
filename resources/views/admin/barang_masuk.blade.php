@extends('layouts.admin')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary: #15803d;
        --primary-hover: #166534;
        --primary-light: #dcfce7;
        --accent: #d4af37;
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
        --error-bg: #fdf2f8;
        --error-text: #9d174d;
        --error-border: #fbcfe8;
        --success-bg: #f0fdf4;
        --success-text: #166534;
        --success-border: #bbf7d0;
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
    .card-header-custom {
        background-color: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 1.5rem;
    }
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 0.5rem;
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

    /* Form Controls */
    .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    .form-control-modern, .form-select-modern {
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        transition: var(--transition);
        background-color: #f9fafb;
    }
    .form-control-modern:focus, .form-select-modern:focus {
        background-color: var(--bg-white);
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
        outline: none;
    }

    /* Stepper Input */
    .input-group-stepper {
        display: flex;
        align-items: center;
    }
    .input-group-stepper .btn-stepper {
        background-color: #f1f5f9;
        border: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 0.6rem 1rem;
        transition: var(--transition);
        z-index: 1;
    }
    .input-group-stepper .btn-stepper:hover {
        background-color: #e2e8f0;
    }
    .input-group-stepper .form-control-modern {
        text-align: center;
        font-weight: 700;
        border-radius: 0;
        border-left: none;
        border-right: none;
    }
    .btn-stepper-left { border-radius: var(--radius-sm) 0 0 var(--radius-sm); }
    .btn-stepper-right { border-radius: 0 var(--radius-sm) var(--radius-sm) 0; }
    
    /* Input Group Custom */
    .input-group-text-custom {
        background-color: #f1f5f9;
        border: 1px solid var(--border-color);
        border-right: none;
        color: var(--text-muted);
        border-top-left-radius: var(--radius-sm);
        border-bottom-left-radius: var(--radius-sm);
    }
    .input-group-with-icon .form-control-modern {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    /* Buttons */
    .btn-custom {
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: var(--radius-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    /* Alerts / Validation Cards */
    .alert-card {
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }
    .alert-error {
        background-color: var(--error-bg);
        border: 1px solid var(--error-border);
        color: var(--error-text);
    }
    .alert-success {
        background-color: var(--success-bg);
        border: 1px solid var(--success-border);
        color: var(--success-text);
    }
    .alert-card ul { margin: 0; padding-left: 1.5rem; }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
    }
    .empty-state-icon {
        font-size: 5rem;
        color: #cbd5e1;
        margin-bottom: 1.5rem;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">

    <div class="mb-3 breadcrumb-text">
        Dashboard <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        Inventori <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        <span>Barang Keluar</span>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h1 class="fw-bold mb-1" style="color: var(--text-main); font-size: 1.75rem;">Barang Keluar</h1>
            <p class="text-muted mb-0">Catat dan keluarkan stok barang dari gudang berdasarkan varian produk.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ url('/riwayat-barang-keluar') }}" class="btn btn-outline-custom">
                <i class="bi bi-clock-history"></i> Riwayat Barang Keluar
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert-card alert-error">
            <i class="bi bi-exclamation-octagon-fill fs-4 mt-1"></i>
            <div>
                <h6 class="fw-bold mb-1">Gagal Menyimpan Data</h6>
                <p class="mb-0 small">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="alert-card alert-success">
            <i class="bi bi-check-circle-fill fs-4 mt-1"></i>
            <div>
                <h6 class="fw-bold mb-1">Berhasil!</h6>
                <p class="mb-0 small">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-card alert-error">
            <i class="bi bi-exclamation-triangle-fill fs-4 mt-1"></i>
            <div>
                <h6 class="fw-bold mb-2">Perhatian! Ada kesalahan pada input Anda:</h6>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if($varians->isEmpty())
        <div class="card-modern">
            <div class="empty-state">
                <i class="bi bi-box-seam empty-state-icon"></i>
                <h3 class="fw-bold text-main">Data Stok Kosong</h3>
                <p class="text-muted mb-4">Anda harus menambahkan varian produk dan stok terlebih dahulu sebelum dapat mencatat barang keluar.</p>
                <a href="{{ url('/varian-produk/create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-plus-lg"></i> Tambah Varian Produk
                </a>
            </div>
        </div>
    @else
        <form action="{{ route('barang-keluar.store') }}" method="POST" id="formBarangKeluar">
            @csrf
            
            <div class="row">
                <div class="col-lg-8 mx-auto mb-4">
                    <div class="card-modern h-100">
                        <div class="card-header-custom">
                            <h5 class="section-title mb-0">
                                <i class="bi bi-box-arrow-up text-accent"></i> Form Input Barang Keluar
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="mb-4">
                                <label class="form-label">
                                    Varian Produk <span class="text-danger">*</span>
                                </label>
                                <select name="varian_produk_id" id="inputVarian" class="form-select @error('varian_produk_id') is-invalid @enderror" required autocomplete="off">
                                    <option value="" disabled @selected(!old('varian_produk_id'))>Ketik untuk mencari produk...</option>
                                    @foreach ($varians as $v)
                                        <option 
                                            value="{{ $v->id }}" 
                                            @selected(old('varian_produk_id') == $v->id)
                                        >
                                            {{ $v->produk->nama_produk ?? 'Produk' }} - {{ $v->ukuran ?? '-' }} - {{ $v->warna ?? '-' }} (Stok Tersedia: {{ $v->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('varian_produk_id')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Jumlah Keluar <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-with-icon">
                                    <span class="input-group-text input-group-text-custom">
                                        <i class="bi bi-cart-dash"></i>
                                    </span>
                                    <div class="input-group-stepper flex-grow-1">
                                        <button type="button" class="btn btn-stepper btn-stepper-left" id="btnMinus"><i class="bi bi-dash-lg"></i></button>
                                        <input 
                                            type="number" 
                                            name="jumlah" 
                                            id="inputJumlah" 
                                            class="form-control form-control-modern @error('jumlah') is-invalid @enderror" 
                                            value="{{ old('jumlah', 1) }}" 
                                            placeholder="0" 
                                            required 
                                            min="1"
                                        >
                                        <button type="button" class="btn btn-stepper btn-stepper-right" id="btnPlus"><i class="bi bi-plus-lg"></i></button>
                                    </div>
                                </div>
                                @error('jumlah')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Tanggal Transaksi <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    name="tanggal" 
                                    class="form-control form-control-modern @error('tanggal') is-invalid @enderror" 
                                    value="{{ old('tanggal', now()->format('Y-m-d')) }}" 
                                    required
                                >
                                @error('tanggal')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-custom">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom px-4" id="btnSubmit">
                            <i class="bi bi-save" id="btnIcon"></i> 
                            <span id="btnText">Simpan Barang Keluar</span>
                            <span class="spinner-border spinner-border-sm d-none" id="btnSpinner" role="status" aria-hidden="true"></span>
                        </button>
                    </div>

                </div>
            </div>
            
        </form>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const inputVarian = document.getElementById('inputVarian');
    const inputJumlah = document.getElementById('inputJumlah');
    const form = document.getElementById('formBarangKeluar');

    if (inputVarian && inputJumlah) {
        
        // 1. Inisialisasi Searchable Select (TomSelect)
        let tomSelect = new TomSelect(inputVarian, {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "Ketik untuk mencari varian produk..."
        });

        // 2. Stepper Buttons Logic
        document.getElementById('btnMinus').addEventListener('click', () => {
            let val = parseInt(inputJumlah.value) || 0;
            if (val > 1) {
                inputJumlah.value = val - 1;
            }
        });

        document.getElementById('btnPlus').addEventListener('click', () => {
            let val = parseInt(inputJumlah.value) || 0;
            inputJumlah.value = val + 1;
        });
        
        // Prevent negative manual input
        inputJumlah.addEventListener('change', function() {
            if(parseInt(this.value) < 1 || isNaN(this.value)) {
                this.value = 1;
            }
        });
    }

    // 3. Loading Spinner on Submit
    if(form) {
        form.addEventListener('submit', function() {
            const btnSubmit = document.getElementById('btnSubmit');
            const btnIcon = document.getElementById('btnIcon');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');
            
            btnSubmit.disabled = true;
            btnSubmit.style.opacity = '0.8';
            btnIcon.classList.add('d-none');
            btnSpinner.classList.remove('d-none');
            btnText.textContent = 'Menyimpan...';
        });
    }
});
</script>

@endsection