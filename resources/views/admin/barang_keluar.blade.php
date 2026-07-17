@extends('layouts.admin')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    :root {
        --primary: #15803d;
        --danger: #dc2626;
        --danger-hover: #b91c1c;
        --danger-soft: #fef2f2;
        --danger-dark: #991b1b;
        --bg-body: #f8fafc;
        --border: #e2e8f0;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --radius-lg: 16px;
        --radius-md: 10px;
        --transition: all 0.2s ease-in-out;
        
        --success-bg: #f0fdf4;
        --success-text: #166534;
        --success-border: #bbf7d0;
    }

    /* Base Typography & Layout */
    .erp-wrapper {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-body);
        color: var(--text-main);
        padding-bottom: 3rem;
    }

    /* Component: Breadcrumb */
    .erp-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
    }
    .erp-breadcrumb i { font-size: 0.75rem; }
    .erp-breadcrumb span.active { color: var(--text-main); font-weight: 600; }

    /* Component: Modern Card */
    .card-erp {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
    }
    .card-erp-header {
        border-bottom: 1px solid var(--border);
        padding: 1.5rem 2rem;
        background: #ffffff;
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    }

    /* Component: Form Elements */
    .form-label {
        font-weight: 600;
        color: var(--text-main);
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
    .form-control-erp, .form-select-erp {
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        color: var(--text-main);
        transition: var(--transition);
        background-color: #ffffff;
        box-shadow: 0 1px 2px rgba(0,0,0,0.01) inset;
    }
    .form-control-erp:hover, .form-select-erp:hover {
        border-color: #cbd5e1;
    }
    .form-control-erp:focus, .form-select-erp:focus {
        border-color: var(--danger);
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
        outline: none;
    }
    
    /* Input Stepper Group */
    .input-group-erp { 
        display: flex; 
        align-items: stretch; 
    }
    .btn-stepper {
        border: 1px solid var(--border);
        background: #f8fafc;
        padding: 0 1.25rem;
        color: var(--text-muted);
        transition: var(--transition);
        font-weight: bold;
    }
    .btn-stepper:hover { background: #f1f5f9; color: var(--text-main); }
    .stepper-left { border-radius: var(--radius-md) 0 0 var(--radius-md); border-right: none;}
    .stepper-right { border-radius: 0 var(--radius-md) var(--radius-md) 0; border-left: none;}
    .input-stepper { border-radius: 0 !important; text-align: center; font-weight: 600; font-size: 1rem;}

    /* Component: Alert Cards */
    .alert-card {
        border-radius: var(--radius-md);
        padding: 1rem 1.5rem;
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .alert-error {
        background-color: var(--danger-soft);
        border: 1px solid #fecaca;
        color: var(--danger-dark);
    }
    .alert-success {
        background-color: var(--success-bg);
        border: 1px solid var(--success-border);
        color: var(--success-text);
    }

    /* Component: Buttons */
    .btn-erp {
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: var(--radius-md);
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        cursor: pointer;
    }
    .btn-danger-custom {
        background-color: var(--danger);
        color: #ffffff;
        border: 1px solid var(--danger);
    }
    .btn-danger-custom:hover {
        background-color: var(--danger-hover);
        border-color: var(--danger-hover);
        box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.2);
    }
    .btn-outline-custom {
        background-color: #ffffff;
        color: var(--text-main);
        border: 1px solid var(--border);
    }
    .btn-outline-custom:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
    }
    .empty-state-icon { font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem; }

    /* Loading Spinner */
    .spinner-border-sm { width: 1rem; height: 1rem; border-width: 0.15em; display: none; }
    .is-loading .spinner-border-sm { display: inline-block; }
    .is-loading .bi-save { display: none; }
</style>

<div class="erp-wrapper">

    <div class="erp-breadcrumb">
        <span>Dashboard</span>
        <i class="bi bi-chevron-right"></i>
        <span>Inventori</span>
        <i class="bi bi-chevron-right"></i>
        <span class="active">Barang Keluar</span>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Input Barang Keluar</h2>
            <p class="mb-0 text-muted" style="font-size: 0.95rem;">
                Catat transaksi pengurangan stok sistem secara akurat.
            </p>
        </div>
        <div>
            <a href="/riwayat-barang-keluar" class="btn btn-erp btn-outline-custom text-decoration-none shadow-sm">
                <i class="bi bi-clock-history text-muted"></i> Riwayat Transaksi
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            @if(session('error'))
            <div class="alert-card alert-error">
                <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
                <div>
                    <h6 class="fw-bold mb-1">Gagal Menyimpan</h6>
                    <span class="fs-6">{{ session('error') }}</span>
                </div>
            </div>
            @endif

            @if(session('success'))
            <div class="alert-card alert-success">
                <i class="bi bi-check-circle-fill fs-5 mt-1"></i>
                <div>
                    <h6 class="fw-bold mb-1">Berhasil Disimpan</h6>
                    <span class="fs-6">{{ session('success') }}</span>
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            
            @if($varians->isEmpty())
                <div class="card-erp">
                    <div class="empty-state">
                        <i class="bi bi-box-seam empty-state-icon"></i>
                        <h4 class="fw-bold text-dark">Data Varian Kosong</h4>
                        <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">
                            Sistem tidak menemukan data varian produk. Anda harus menambahkan varian produk terlebih dahulu sebelum mencatat transaksi.
                        </p>
                        <a href="/varian-produk" class="btn btn-erp btn-outline-custom text-decoration-none">
                            <i class="bi bi-plus-lg"></i> Kelola Varian Produk
                        </a>
                    </div>
                </div>
            @else
                <div class="card-erp">
                    <div class="card-erp-header">
                        <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-arrow-up-right-square me-2 text-danger"></i> Form Barang Keluar</h5>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form action="/barang-keluar" method="POST" id="formTransaksi">
                            @csrf

                            <div class="mb-4 pb-2">
                                <label class="form-label" for="varian_produk_id">Pilih Varian Produk <span class="text-danger">*</span></label>
                                <select name="varian_produk_id" id="varian_produk_id" class="form-select-erp w-100 d-block select-searchable" required>
                                    <option value="" disabled selected>-- Ketik atau Pilih Varian Produk --</option>
                                    @foreach($varians as $v)
                                        <option value="{{ $v->id }}">
                                            {{ $v->produk->nama_produk ?? 'Produk' }} | {{ $v->ukuran }} | {{ $v->warna }} (Stok Aktif: {{ $v->stok }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label" for="jumlah">Jumlah Pengurangan <span class="text-danger">*</span></label>
                                    <div class="input-group-erp">
                                        <button type="button" class="btn btn-stepper stepper-left" id="btnMin"><i class="bi bi-dash-lg"></i></button>
                                        <input type="number" name="jumlah" id="jumlah" class="form-control-erp flex-grow-1 input-stepper" placeholder="0" min="1" required>
                                        <button type="button" class="btn btn-stepper stepper-right" id="btnAdd"><i class="bi bi-plus-lg"></i></button>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="tanggal">Tanggal Transaksi <span class="text-danger">*</span></label>
                                    <div class="input-group-erp">
                                        <span class="btn-stepper stepper-left d-flex align-items-center bg-light border-end-0"><i class="bi bi-calendar-event"></i></span>
                                        <input type="date" name="tanggal" id="tanggal" class="form-control-erp flex-grow-1 stepper-right border-start-0 ps-0" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                            </div>

                            <hr style="border-color: var(--border); margin: 2.5rem 0 1.5rem 0;">

                            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end align-items-sm-center gap-3">
                                <a href="/riwayat-barang-keluar" class="btn btn-erp btn-outline-custom text-decoration-none justify-content-center">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-erp btn-danger-custom border-0 justify-content-center" id="btnSubmit">
                                    <i class="bi bi-save"></i>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    <span class="btn-text">Simpan Transaksi</span>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            @endif
            
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const elJumlah = document.getElementById('jumlah');
    
    // UI Logic: Input Stepper
    const btnMin = document.getElementById('btnMin');
    const btnAdd = document.getElementById('btnAdd');

    if (btnMin && btnAdd && elJumlah) {
        btnMin.addEventListener('click', function() {
            let val = parseInt(elJumlah.value) || 0;
            if (val > 1) { 
                elJumlah.value = val - 1;
            }
        });
        
        btnAdd.addEventListener('click', function() {
            let val = parseInt(elJumlah.value) || 0;
            elJumlah.value = val + 1;
        });
    }

    // UI Logic: Loading State on Submit
    const form = document.getElementById('formTransaksi');
    if (form) {
        form.addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            const btnText = btn.querySelector('.btn-text');
            
            btn.classList.add('is-loading');
            btn.setAttribute('disabled', 'disabled');
            btnText.textContent = 'Memproses...';
        });
    }
});
</script>

@endsection