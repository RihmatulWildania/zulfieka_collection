@extends('layouts.admin')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    :root {
        --primary: #15803d;
        --primary-hover: #166534;
        --accent: #d4af37;
        --bg-body: #f8fafc;
        --border: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --radius-lg: 16px;
        --radius-md: 10px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        
        --error-bg: #fdf2f8; /* Merah muda */
        --error-text: #9d174d;
        --error-border: #fbcfe8;
    }

    /* Base Typography */
    .premium-wrapper {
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
    .premium-breadcrumb span.active { color: var(--primary); font-weight: 600; }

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
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    }
    .card-premium-header {
        border-bottom: 1px solid var(--border);
        padding: 1.25rem 1.5rem;
        background: #ffffff;
    }

    /* Component: Summary Cards */
    .summary-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-md);
        font-size: 1.5rem;
    }
    .bg-primary-soft { background: #dcfce7; color: var(--primary); }
    .bg-accent-soft { background: #fef08a; color: #a16207; }
    .bg-blue-soft { background: #e0f2fe; color: #0369a1; }
    .bg-purple-soft { background: #f3e8ff; color: #7e22ce; }

    /* Component: Form Elements */
    .form-label {
        font-weight: 500;
        color: var(--text-main);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    .form-control-premium, .form-select-premium {
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        color: var(--text-main);
        transition: var(--transition);
        background-color: #fbfbfc;
    }
    .form-control-premium:hover, .form-select-premium:hover {
        border-color: #cbd5e1;
    }
    .form-control-premium:focus, .form-select-premium:focus {
        border-color: var(--primary);
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.15);
        outline: none;
    }
    
    /* Input Groups & Steppers */
    .input-group-premium {
        display: flex;
        align-items: stretch;
    }
    .btn-stepper {
        border: 1px solid var(--border);
        background: #f1f5f9;
        padding: 0 1rem;
        color: var(--text-muted);
        transition: var(--transition);
        font-weight: bold;
    }
    .btn-stepper:hover { background: #e2e8f0; color: var(--text-main); }
    .stepper-left { border-radius: var(--radius-md) 0 0 var(--radius-md); border-right: none;}
    .stepper-right { border-radius: 0 var(--radius-md) var(--radius-md) 0; border-left: none;}
    .input-stepper { border-radius: 0 !important; text-align: center; }

    /* Component: Buttons */
    .btn-premium {
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        border-radius: var(--radius-md);
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }
    .btn-primary-custom {
        background-color: var(--primary);
        color: #ffffff;
        border: 1px solid var(--primary);
    }
    .btn-primary-custom:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(21, 128, 61, 0.3);
        color: white;
    }
    .btn-outline-custom {
        background-color: transparent;
        color: var(--primary);
        border: 1px solid var(--primary);
    }
    .btn-outline-custom:hover {
        background-color: var(--primary);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* Component: Error Card */
    .error-card-premium {
        background-color: var(--error-bg);
        border: 1px solid var(--error-border);
        border-radius: var(--radius-md);
        color: var(--error-text);
        padding: 1rem 1.5rem;
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }
    .error-card-premium ul { margin: 0; padding-left: 1.25rem; font-size: 0.9rem; }
    
    /* Component: Realtime Preview List */
    .preview-list { list-style: none; padding: 0; margin: 0; }
    .preview-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px dashed var(--border);
    }
    .preview-item:last-child { border-bottom: none; }
    .preview-label { color: var(--text-muted); font-size: 0.9rem; }
    .preview-value { font-weight: 600; color: var(--text-main); text-align: right; }

    /* Loading Spinner */
    .spinner-border-sm { width: 1rem; height: 1rem; border-width: 0.15em; display: none; }
    .is-loading .spinner-border-sm { display: inline-block; }
    .is-loading .bi-save { display: none; }
</style>

<div class="premium-wrapper">

    <div class="premium-breadcrumb">
        <span>Dashboard</span>
        <i class="bi bi-chevron-right"></i>
        <span>Produk</span>
        <i class="bi bi-chevron-right"></i>
        <span>Varian Produk</span>
        <i class="bi bi-chevron-right"></i>
        <span class="active">Edit Varian</span>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-main);">Edit Varian Produk</h2>
            <p class="mb-0" style="color: var(--text-muted); font-size: 0.95rem;">
                Perbarui informasi varian produk seperti ukuran, warna, SKU, dan stok.
            </p>
        </div>
        <div>
            <a href="/varian-produk" class="btn btn-premium btn-outline-custom text-decoration-none">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if ($errors->any())
    <div class="error-card-premium">
        <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
        <div>
            <h6 class="fw-bold mb-2">Terdapat beberapa kesalahan:</h6>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-premium p-3 d-flex align-items-center gap-3">
                <div class="summary-icon bg-primary-soft">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">ID Varian</div>
                    <div class="fw-bold text-truncate" style="max-width: 150px;">#VAR-{{ $varian->id }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-premium p-3 d-flex align-items-center gap-3">
                <div class="summary-icon bg-accent-soft">
                    <i class="bi bi-upc-scan"></i>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">SKU Saat Ini</div>
                    <div class="fw-bold text-truncate" style="max-width: 150px;">{{ $varian->sku }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-premium p-3 d-flex align-items-center gap-3">
                <div class="summary-icon bg-blue-soft">
                    <i class="bi bi-inboxes"></i>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Stok Tersedia</div>
                    <div class="fw-bold fs-5">{{ $varian->stok }} <span class="fs-6 fw-normal text-muted">Item</span></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-premium p-3 d-flex align-items-center gap-3">
                <div class="summary-icon bg-purple-soft">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Status Varian</div>
                    <div class="fw-bold {{ $varian->stok > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $varian->stok > 0 ? 'Tersedia' : 'Habis' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-8">
            <div class="card-premium">
                <div class="card-premium-header">
                    <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-muted"></i> Form Edit Varian</h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="/varian-produk/{{ $varian->id }}" method="POST" id="editVarianForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label" for="produk_id">Produk Induk</label>
                            <select name="produk_id" id="produk_id" class="form-select-premium w-100 d-block">
                                @foreach($produk as $p)
                                    <option value="{{ $p->id }}" {{ $varian->produk_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="ukuran">Ukuran</label>
                                <div class="input-group-premium">
                                    <span class="btn-stepper stepper-left d-flex align-items-center"><i class="bi bi-arrows-angle-expand"></i></span>
                                    <input type="text" name="ukuran" id="ukuran" class="form-control-premium flex-grow-1" style="border-radius: 0 var(--radius-md) var(--radius-md) 0;" value="{{ $varian->ukuran }}" placeholder="Contoh: XL, 42, All Size">
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="warna">Warna</label>
                                <div class="input-group-premium">
                                    <span class="btn-stepper stepper-left d-flex align-items-center"><i class="bi bi-palette"></i></span>
                                    <input type="text" name="warna" id="warna" class="form-control-premium flex-grow-1" style="border-radius: 0 var(--radius-md) var(--radius-md) 0;" value="{{ $varian->warna }}" placeholder="Contoh: Hitam, Navy, Merah">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="sku">SKU (Stock Keeping Unit)</label>
                            <div class="input-group-premium">
                                <input type="text" name="sku" id="sku" class="form-control-premium flex-grow-1" style="border-radius: var(--radius-md) 0 0 var(--radius-md);" value="{{ $varian->sku }}" placeholder="Contoh: PRD-XL-HTM-001">
                                <button type="button" class="btn btn-secondary btn-stepper stepper-right" id="btnGenerateSku" style="border-left: 1px solid var(--border);">
                                    <i class="bi bi-lightning-charge me-1"></i> Generate SKU
                                </button>
                            </div>
                            <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle"></i> Gunakan kode unik untuk mempermudah pelacakan inventaris.</small>
                        </div>

                        <div class="mb-5">
                            <label class="form-label" for="stok">Jumlah Stok</label>
                            <div class="input-group-premium" style="max-width: 250px;">
                                <button type="button" class="btn btn-stepper stepper-left" id="btnMinStok"><i class="bi bi-dash-lg"></i></button>
                                <input type="number" name="stok" id="stok" class="form-control-premium flex-grow-1 input-stepper" value="{{ $varian->stok }}" min="0">
                                <button type="button" class="btn btn-stepper stepper-right" id="btnAddStok"><i class="bi bi-plus-lg"></i></button>
                            </div>
                        </div>

                        <hr style="border-color: var(--border);">

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="/varian-produk" class="btn btn-premium btn-outline-custom text-decoration-none">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-premium btn-primary-custom border-0" id="btnSubmit">
                                <i class="bi bi-save"></i>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span class="btn-text">Simpan Perubahan</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-premium sticky-top" style="top: 2rem;">
                <div class="card-premium-header bg-primary-soft border-0">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-eye me-2"></i> Ringkasan Varian</h6>
                </div>
                <div class="card-body p-4">
                    
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px; border: 2px dashed var(--border);">
                            <i class="bi bi-tags text-muted fs-1"></i>
                        </div>
                        <h6 class="fw-bold" id="prev_nama_produk">Memuat...</h6>
                    </div>

                    <ul class="preview-list">
                        <li class="preview-item">
                            <span class="preview-label">Ukuran</span>
                            <span class="preview-value" id="prev_ukuran">-</span>
                        </li>
                        <li class="preview-item">
                            <span class="preview-label">Warna</span>
                            <span class="preview-value" id="prev_warna">-</span>
                        </li>
                        <li class="preview-item">
                            <span class="preview-label">SKU</span>
                            <span class="preview-value text-primary" style="font-family: monospace;" id="prev_sku">-</span>
                        </li>
                        <li class="preview-item border-0 pb-0">
                            <span class="preview-label">Stok</span>
                            <span class="preview-value">
                                <span id="prev_stok" class="badge bg-success fs-6 rounded-pill px-3 py-2">-</span>
                            </span>
                        </li>
                    </ul>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Definisi Elemen Form
    const elProduk = document.getElementById('produk_id');
    const elUkuran = document.getElementById('ukuran');
    const elWarna = document.getElementById('warna');
    const elSku = document.getElementById('sku');
    const elStok = document.getElementById('stok');

    // Definisi Elemen Preview
    const prevProduk = document.getElementById('prev_nama_produk');
    const prevUkuran = document.getElementById('prev_ukuran');
    const prevWarna = document.getElementById('prev_warna');
    const prevSku = document.getElementById('prev_sku');
    const prevStok = document.getElementById('prev_stok');
    
    // Fungsi Update Preview Realtime
    function updatePreview() {
        prevProduk.textContent = elProduk.options[elProduk.selectedIndex]?.text || 'Pilih Produk';
        prevUkuran.textContent = elUkuran.value || '-';
        prevWarna.textContent = elWarna.value || '-';
        prevSku.textContent = elSku.value || '-';
        
        const stokVal = parseInt(elStok.value) || 0;
        prevStok.textContent = stokVal + ' Pcs';
        
        // Update warna badge stok
        if (stokVal <= 0) {
            prevStok.className = 'badge bg-danger fs-6 rounded-pill px-3 py-2';
        } else if (stokVal <= 10) {
            prevStok.className = 'badge bg-warning text-dark fs-6 rounded-pill px-3 py-2';
        } else {
            prevStok.className = 'badge bg-success fs-6 rounded-pill px-3 py-2';
        }
    }

    // Trigger update awal & Event Listener Form Input
    updatePreview();
    elProduk.addEventListener('change', updatePreview);
    ['input', 'keyup'].forEach(evt => {
        elUkuran.addEventListener(evt, updatePreview);
        elWarna.addEventListener(evt, updatePreview);
        elSku.addEventListener(evt, updatePreview);
        elStok.addEventListener(evt, updatePreview);
    });

    // Stepper Stok Logic
    document.getElementById('btnMinStok').addEventListener('click', function() {
        let val = parseInt(elStok.value) || 0;
        if (val > 0) elStok.value = val - 1;
        updatePreview();
    });
    document.getElementById('btnAddStok').addEventListener('click', function() {
        let val = parseInt(elStok.value) || 0;
        elStok.value = val + 1;
        updatePreview();
    });

    // Generate SKU Logic
    document.getElementById('btnGenerateSku').addEventListener('click', function() {
        // Format: [3 Huruf Produk]-[Ukuran]-[Warna]-[Random 3 Digit]
        let prd = prevProduk.textContent.substring(0, 3).toUpperCase().replace(/[^A-Z]/g, 'PRD');
        let uk = elUkuran.value.substring(0, 2).toUpperCase() || 'XX';
        let wrn = elWarna.value.substring(0, 3).toUpperCase() || 'XXX';
        let rnd = Math.floor(Math.random() * 900) + 100;
        
        let newSku = `${prd}-${uk}-${wrn}-${rnd}`;
        elSku.value = newSku;
        
        // Animasi button generate sedikit
        this.innerHTML = '<i class="bi bi-check2"></i> Generated';
        this.classList.replace('btn-secondary', 'btn-success');
        this.classList.add('text-white');
        setTimeout(() => {
            this.innerHTML = '<i class="bi bi-lightning-charge me-1"></i> Generate SKU';
            this.classList.replace('btn-success', 'btn-secondary');
            this.classList.remove('text-white');
        }, 1500);
        
        updatePreview();
    });

    // Loading Spinner on Submit
    document.getElementById('editVarianForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        const btnText = btn.querySelector('.btn-text');
        
        btn.classList.add('is-loading');
        btn.setAttribute('disabled', 'disabled');
        btnText.textContent = 'Menyimpan...';
    });
});
</script>
@endsection