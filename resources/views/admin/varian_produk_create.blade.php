@extends('layouts.admin')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary: #15803d;
        --primary-hover: #166534;
        --accent: #d4af37;
        --bg-color: #f8fafc;
        --border-color: #e2e8f0;
        --radius: 16px;
        --transition: all 0.3s ease;
        --shadow-modern: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
        --shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --error-bg: #fdf2f8;
        --error-text: #9d174d;
        --error-border: #fbcfe8;
        --text-main: #0f172a;
        --text-muted: #64748b;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-color);
        color: var(--text-main);
    }

    /* Card Utilities */
    .card-modern {
        background: #ffffff;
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

    /* Typography */
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .text-accent {
        color: var(--accent);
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
        border-radius: 10px;
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        transition: var(--transition);
        background-color: #f9fafb;
    }
    .form-control-modern:focus, .form-select-modern:focus {
        background-color: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
        outline: none;
    }
    
    /* Input Group / Stepper */
    .input-group-custom .btn {
        border-color: var(--border-color);
        background-color: #f1f5f9;
        color: var(--text-main);
        transition: var(--transition);
    }
    .input-group-custom .btn:hover {
        background-color: #e2e8f0;
    }
    .input-group-custom .form-control-modern {
        text-align: center;
        font-weight: 600;
    }

    /* Buttons */
    .btn-custom {
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        border-radius: 10px;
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
    .btn-sm-custom {
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        border-radius: 8px;
    }

    /* Error Card */
    .error-card {
        background-color: var(--error-bg);
        border: 1px solid var(--error-border);
        border-radius: 12px;
        padding: 1.25rem;
        color: var(--error-text);
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .error-card ul { margin: 0; padding-left: 1.5rem; }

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

    /* Preview Card Utilities */
    .preview-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px dashed var(--border-color);
    }
    .preview-item:last-child {
        border-bottom: none;
    }
    .preview-label {
        color: var(--text-muted);
        font-size: 0.9rem;
    }
    .preview-value {
        font-weight: 600;
        color: var(--text-main);
        text-align: right;
    }
    .tips-box {
        background-color: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 1rem;
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">

    <div class="mb-3 breadcrumb-text">
        Dashboard <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        Produk <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        Varian Produk <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        <span>Tambah Varian</span>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h1 class="fw-bold mb-1" style="color: var(--text-main); font-size: 1.75rem;">Tambah Varian Produk</h1>
            <p class="text-muted mb-0">Tambahkan ukuran, warna, SKU, dan stok untuk setiap produk.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="/varian-produk" class="btn btn-outline-custom">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card-modern p-3 d-flex align-items-center h-100">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="bi bi-box-seam text-primary fs-4"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 fw-semibold" style="font-size: 0.85rem;">Total Produk</p>
                    <h4 class="fw-bold mb-0">{{ count($produk) ?? '0' }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card-modern p-3 d-flex align-items-center h-100">
                <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="bi bi-layers text-success fs-4"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 fw-semibold" style="font-size: 0.85rem;">Total Varian</p>
                    <h4 class="fw-bold mb-0">Aktif</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 mb-md-0">
            <div class="card-modern p-3 d-flex align-items-center h-100">
                <div class="bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="bi bi-exclamation-octagon text-danger fs-4"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 fw-semibold" style="font-size: 0.85rem;">Stok Rendah</p>
                    <h4 class="fw-bold mb-0">Monitor</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card-modern p-3 d-flex align-items-center h-100">
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="bi bi-tags text-warning fs-4"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 fw-semibold" style="font-size: 0.85rem;">Kategori</p>
                    <h4 class="fw-bold mb-0">Tersinkron</h4>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
    <div class="error-card mb-4">
        <i class="bi bi-exclamation-triangle-fill fs-4 mt-1"></i>
        <div>
            <h6 class="fw-bold mb-2">Perhatian! Ada kesalahan pada input Anda:</h6>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="/varian-produk" method="POST" id="formVarian">
        @csrf
        <div class="row">
            
            <div class="col-lg-7 mb-4">
                <div class="card-modern h-100">
                    <div class="card-header-custom">
                        <h5 class="section-title mb-0">
                            <i class="bi bi-info-circle text-accent"></i> Informasi Varian
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-box me-1 text-muted"></i> Produk Induk <span class="text-danger">*</span>
                            </label>
                            <select name="produk_id" id="inputProduk" class="form-select form-select-modern" required>
                                <option value="" disabled selected>-- Cari & Pilih Produk --</option>
                                @foreach($produk as $p)
                                    <option value="{{ $p->id }}" data-name="{{ $p->nama_produk }}">
                                        {{ $p->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="bi bi-arrows-angle-expand me-1 text-muted"></i> Ukuran
                                </label>
                                <input type="text" name="ukuran" id="inputUkuran" class="form-control form-control-modern" placeholder="Contoh: M, L, XL, 42">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="bi bi-palette me-1 text-muted"></i> Warna
                                </label>
                                <input type="text" name="warna" id="inputWarna" class="form-control form-control-modern" placeholder="Contoh: Hitam, Putih, Navy">
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">
                                    <i class="bi bi-upc-scan me-1 text-muted"></i> SKU (Stock Keeping Unit)
                                </label>
                                <button type="button" class="btn btn-outline-custom btn-sm-custom" id="btnGenerateSKU">
                                    <i class="bi bi-magic"></i> Generate SKU
                                </button>
                            </div>
                            <input type="text" name="sku" id="inputSKU" class="form-control form-control-modern text-uppercase" placeholder="Contoh: TSH-BLK-XL-001">
                            <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle"></i> Biarkan kosong atau generate otomatis jika tidak memiliki SKU khusus.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-4">
                
                <div class="card-modern mb-4">
                    <div class="card-header-custom">
                        <h5 class="section-title mb-0">
                            <i class="bi bi-box-seam text-accent"></i> Manajemen Stok
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <label class="form-label">Stok Awal <span class="text-danger">*</span></label>
                        <div class="input-group input-group-custom w-75">
                            <button class="btn" type="button" id="btnMinusStock"><i class="bi bi-dash-lg"></i></button>
                            <input type="number" name="stok" id="inputStok" class="form-control form-control-modern" value="0" min="0" required>
                            <button class="btn" type="button" id="btnPlusStock"><i class="bi bi-plus-lg"></i></button>
                        </div>
                        
                        <div class="tips-box mt-4">
                            <h6 class="fw-bold mb-2 text-success"><i class="bi bi-lightbulb"></i> Tips Pembuatan SKU</h6>
                            <p class="small text-muted mb-0">Gunakan format yang mudah dikenali. Kombinasi <strong>Singkatan Produk - Warna - Ukuran</strong>.<br>Contoh: <code>TSH-BLK-XL</code></p>
                        </div>
                    </div>
                </div>

                <div class="card-modern">
                    <div class="card-header-custom">
                        <h5 class="section-title mb-0">
                            <i class="bi bi-eye text-accent"></i> Ringkasan Varian
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="preview-item">
                            <span class="preview-label">Produk</span>
                            <span class="preview-value" id="prevProduk">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Ukuran</span>
                            <span class="preview-value" id="prevUkuran">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Warna</span>
                            <span class="preview-value" id="prevWarna">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">SKU</span>
                            <span class="preview-value font-monospace text-primary" id="prevSKU">-</span>
                        </div>
                        <div class="preview-item border-bottom-0 pb-0">
                            <span class="preview-label">Stok Awal</span>
                            <span class="preview-value fs-5" id="prevStok">0</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 mt-2 border-top pt-4">
            <a href="/varian-produk" class="btn btn-outline-custom px-4">
                Batal
            </a>
            <button type="submit" class="btn btn-primary-custom px-4" id="btnSubmit">
                <i class="bi bi-save" id="btnIcon"></i> 
                <span id="btnText">Simpan Varian</span>
                <span class="spinner-border spinner-border-sm d-none" id="btnSpinner" role="status" aria-hidden="true"></span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Elements
    const inputProduk = document.getElementById('inputProduk');
    const inputUkuran = document.getElementById('inputUkuran');
    const inputWarna = document.getElementById('inputWarna');
    const inputSKU = document.getElementById('inputSKU');
    const inputStok = document.getElementById('inputStok');
    
    const prevProduk = document.getElementById('prevProduk');
    const prevUkuran = document.getElementById('prevUkuran');
    const prevWarna = document.getElementById('prevWarna');
    const prevSKU = document.getElementById('prevSKU');
    const prevStok = document.getElementById('prevStok');

    // Realtime Preview Logic
    function updatePreview() {
        const selectedOption = inputProduk.options[inputProduk.selectedIndex];
        prevProduk.textContent = selectedOption && selectedOption.value !== "" ? selectedOption.getAttribute('data-name') : '-';
        
        prevUkuran.textContent = inputUkuran.value.trim() || '-';
        prevWarna.textContent = inputWarna.value.trim() || '-';
        prevSKU.textContent = inputSKU.value.trim().toUpperCase() || '-';
        prevStok.textContent = inputStok.value || '0';
    }

    // Event Listeners for Preview
    inputProduk.addEventListener('change', updatePreview);
    inputUkuran.addEventListener('input', updatePreview);
    inputWarna.addEventListener('input', updatePreview);
    inputSKU.addEventListener('input', updatePreview);
    inputStok.addEventListener('input', updatePreview);

    // Stepper Stok Logic
    document.getElementById('btnMinusStock').addEventListener('click', () => {
        let currentVal = parseInt(inputStok.value) || 0;
        if (currentVal > 0) {
            inputStok.value = currentVal - 1;
            updatePreview();
        }
    });

    document.getElementById('btnPlusStock').addEventListener('click', () => {
        let currentVal = parseInt(inputStok.value) || 0;
        inputStok.value = currentVal + 1;
        updatePreview();
    });

    // Ensure stok is never negative on manual input
    inputStok.addEventListener('change', function() {
        if(parseInt(this.value) < 0 || isNaN(this.value)) {
            this.value = 0;
            updatePreview();
        }
    });

    // Generate SKU Logic
    document.getElementById('btnGenerateSKU').addEventListener('click', () => {
        const selectedOption = inputProduk.options[inputProduk.selectedIndex];
        const prodName = selectedOption && selectedOption.value !== "" ? selectedOption.getAttribute('data-name') : 'PRD';
        const ukuran = inputUkuran.value.trim() || 'X';
        const warna = inputWarna.value.trim() || 'X';
        
        // Take first 3 letters or handle short names
        const getPrefix = (str) => str.replace(/[^a-zA-Z0-9]/g, '').substring(0, 3).toUpperCase();
        
        let skuParts = [];
        if(prodName !== 'PRD') skuParts.push(getPrefix(prodName));
        else skuParts.push('PRD');
        
        if(warna !== 'X') skuParts.push(getPrefix(warna));
        if(ukuran !== 'X') skuParts.push(getPrefix(ukuran));
        
        // Add random 3 digits to ensure uniqueness
        const randomNum = Math.floor(Math.random() * 900) + 100;
        skuParts.push(randomNum);

        inputSKU.value = skuParts.join('-');
        updatePreview();
    });

    // Loading Spinner on Submit
    const form = document.getElementById('formVarian');
    const btnSubmit = document.getElementById('btnSubmit');
    const btnIcon = document.getElementById('btnIcon');
    const btnText = document.getElementById('btnText');
    const btnSpinner = document.getElementById('btnSpinner');

    form.addEventListener('submit', function() {
        btnSubmit.disabled = true;
        btnSubmit.style.opacity = '0.8';
        btnIcon.classList.add('d-none');
        btnSpinner.classList.remove('d-none');
        btnText.textContent = 'Menyimpan...';
    });
});
</script>

@endsection