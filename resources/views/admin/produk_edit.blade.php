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
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-color);
    }

    /* Card & Container Styles */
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

    /* Typography & Inputs */
    .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .form-control-modern {
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        transition: var(--transition);
        background-color: #f9fafb;
    }

    .form-control-modern:focus {
        background-color: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
        outline: none;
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

    .error-card ul {
        margin: 0;
        padding-left: 1.5rem;
    }

    /* Upload Area */
    .upload-area {
        border: 2px dashed var(--border-color);
        border-radius: var(--radius);
        background-color: #f9fafb;
        text-align: center;
        padding: 2.5rem 1.5rem;
        cursor: pointer;
        transition: var(--transition);
        position: relative;
    }

    .upload-area:hover, .upload-area.dragover {
        border-color: var(--primary);
        background-color: #f0fdf4;
    }

    .upload-icon {
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 1rem;
        transition: var(--transition);
    }

    .upload-area:hover .upload-icon {
        transform: scale(1.1);
    }

    #preview-image {
        max-width: 100%;
        max-height: 250px;
        border-radius: 8px;
        margin-top: 1rem;
        object-fit: cover;
    }

    /* Buttons */
    .btn-custom {
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 10px;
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

    /* Breadcrumb & Header */
    .breadcrumb-text {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 500;
    }
    .breadcrumb-text span {
        color: var(--primary);
        font-weight: 600;
    }

    /* Utilities */
    .text-accent {
        color: var(--accent);
    }
    .char-counter {
        font-size: 0.8rem;
        color: #64748b;
        text-align: right;
        margin-top: 0.25rem;
    }

    /* Input Group Custom */
    .input-group-text-custom {
        background-color: #f1f5f9;
        border: 1px solid var(--border-color);
        border-right: none;
        color: #475569;
        font-weight: 600;
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }
    .input-group-price .form-control-modern {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        border-left: none;
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">

    <div class="mb-3 breadcrumb-text">
        Dashboard <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        Produk <i class="bi bi-chevron-right mx-1" style="font-size: 0.75rem;"></i> 
        <span>Edit Produk</span>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h1 class="fw-bold mb-1" style="color: #0f172a; font-size: 1.75rem;">Edit Produk</h1>
            <p class="text-muted mb-0">Perbarui informasi produk dalam katalog toko.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="/produk" class="btn btn-outline-custom">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if ($errors->any())
    <div class="error-card mb-4">
        <i class="bi bi-exclamation-triangle-fill fs-4 mt-1"></i>
        <div>
            <h6 class="fw-bold mb-2">Terjadi kesalahan pada input Anda:</h6>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="/produk/{{ $produk->id }}" method="POST" enctype="multipart/form-data" id="formEditProduk">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card-modern p-4 h-100">
                    <h5 class="fw-bold mb-4 border-bottom pb-2"><i class="bi bi-info-circle me-2 text-accent"></i> Informasi Produk</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select form-control-modern" required>
                                <option value="" disabled>-- Pilih Kategori --</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ $produk->kategori_id == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="nama_produk" class="form-control form-control-modern" value="{{ $produk->nama_produk }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga <span class="text-danger">*</span></label>
                        <div class="input-group input-group-price">
                            <span class="input-group-text input-group-text-custom">Rp</span>
                            <input type="text" id="harga_display" class="form-control form-control-modern" required>
                            <input type="hidden" name="harga" id="harga_actual" value="{{ $produk->harga }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" id="deskripsiInput" class="form-control form-control-modern" rows="5" required>{{ $produk->deskripsi }}</textarea>
                        <div class="char-counter" id="charCount">0 karakter</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card-modern p-4 h-100 d-flex flex-column">
                    <h5 class="fw-bold mb-4 border-bottom pb-2"><i class="bi bi-image me-2 text-accent"></i> Media Produk</h5>
                    
                    <div class="upload-area flex-grow-1 d-flex flex-column justify-content-center align-items-center" id="drop-zone" onclick="document.getElementById('gambarInput').click()">
                        
                        <div id="upload-placeholder" style="{{ $produk->gambar_utama ? 'display:none;' : '' }}">
                            <i class="bi bi-cloud-arrow-up upload-icon" id="upload-icon-state"></i>
                            <h6 class="fw-bold mb-1">Klik atau Drop Gambar Baru</h6>
                            <p class="text-muted small mb-0">Kosongkan jika tidak ingin mengubah gambar.</p>
                            <p class="text-muted small">Format: PNG, JPG, WEBP (Max: 2 MB)</p>
                        </div>
                        
                        <img id="preview-image" 
                             src="{{ $produk->gambar_utama ? asset('storage/'.$produk->gambar_utama) : '' }}" 
                             alt="Preview" 
                             style="{{ $produk->gambar_utama ? 'display:block;' : 'display:none;' }}" />
                        
                        <input type="file" name="gambar" id="gambarInput" class="form-control d-none" accept="image/png, image/jpeg, image/webp">
                    </div>
                    
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary-custom w-100 justify-content-center" id="btnSubmit">
                                <i class="bi bi-save" id="btnIcon"></i> 
                                <span id="btnText">Simpan Perubahan</span>
                                <span class="spinner-border spinner-border-sm d-none" id="btnSpinner" role="status" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. INISIALISASI CURRENCY PADA SAAT HALAMAN DIBUKA (Edit State)
    const hargaDisplay = document.getElementById('harga_display');
    const hargaActual = document.getElementById('harga_actual');

    if(hargaActual.value) {
        hargaDisplay.value = parseInt(hargaActual.value, 10).toLocaleString('id-ID');
    }

    // Handle saat user mengetik perubahan harga
    hargaDisplay.addEventListener('input', function(e) {
        let numericValue = this.value.replace(/[^0-9]/g, '');
        hargaActual.value = numericValue;
        
        if(numericValue) {
            this.value = parseInt(numericValue, 10).toLocaleString('id-ID');
        } else {
            this.value = '';
        }
    });

    // 2. INISIALISASI CHARACTER COUNTER (Tanpa batas karakter)
    const descInput = document.getElementById('deskripsiInput');
    const charCount = document.getElementById('charCount');
    
    function updateCharCount() {
        const currentLength = descInput.value.length;
        charCount.textContent = `${currentLength} karakter`;
    }
    
    // Jalankan saat load (karena textarea sudah berisi data deskripsi)
    updateCharCount();
    
    // Jalankan saat diketik
    descInput.addEventListener('input', updateCharCount);

    // 3. DRAG AND DROP & PREVIEW GAMBAR
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('gambarInput');
    const previewImage = document.getElementById('preview-image');
    const uploadPlaceholder = document.getElementById('upload-placeholder');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.add('dragover'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.remove('dragover'), false);
    });

    dropZone.addEventListener('drop', (e) => {
        let dt = e.dataTransfer;
        let files = dt.files;
        fileInput.files = files;
        handleFiles(files[0]);
    });

    fileInput.addEventListener('change', function() {
        handleFiles(this.files[0]);
    });

    function handleFiles(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
                // Sembunyikan tulisan & icon setelah user upload gambar baru
                if(uploadPlaceholder) {
                    uploadPlaceholder.style.display = 'none';
                }
            }
            reader.readAsDataURL(file);
        }
    }

    // 4. LOADING SPINNER SUBMIT
    const form = document.getElementById('formEditProduk');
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