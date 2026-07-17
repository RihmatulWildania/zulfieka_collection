@extends('layouts.app')

@section('content')

{{-- Import Font & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary: #15803d;
        --primary-hover: #166534;
        --accent: #d4af37;
        --dark: #0f172a;
        --bg: #f8fafc;
        --border-color: #e5e7eb;
        --text-muted: #6b7280;
        --radius-xl: 16px;
        --transition: all 0.3s ease;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg);
        color: var(--dark);
    }

    /* Card & Container */
    .form-container {
        max-width: 750px;
        margin: 0 auto;
    }
    .card-modern {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-xl);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }

    /* Input Styling */
    .form-control-custom {
        padding: 0.75rem 1rem 0.75rem 2.5rem; /* Padding kiri untuk icon */
        border-radius: 10px;
        border: 1px solid var(--border-color);
        font-size: 0.95rem;
        transition: var(--transition);
        color: var(--dark);
        background-color: #ffffff;
    }
    .form-control-custom:hover:not(:focus):not(.is-invalid) {
        border-color: #d1d5db;
    }
    .form-control-custom:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
        outline: none;
    }
    .form-control-custom.is-invalid {
        border-color: #dc2626;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
        padding-right: 2.5rem; /* Padding kanan untuk icon error default bootstrap */
    }
    
    /* Icon Inside Input */
    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        z-index: 4;
        transition: var(--transition);
    }
    .form-control-custom:focus + .input-icon {
        color: var(--primary);
    }

    /* Buttons Unified Class (Memastikan Ukuran & Layout 100% Identik) */
    .btn-action {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-size: 0.95rem;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    /* Tombol Utama (Kanan) */
    .btn-primary-theme {
        background-color: var(--primary);
        color: #ffffff;
        border: 1px solid var(--primary); /* Wajib ada border agar tinggi sama dengan tombol kembali */
    }
    .btn-primary-theme:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #ffffff;
        transform: translateY(-1px);
    }
    .btn-primary-theme:disabled {
        background-color: #9ca3af;
        border-color: #9ca3af;
        cursor: not-allowed;
        transform: none;
    }

    /* Tombol Sekunder (Kiri) */
    .btn-outline-theme {
        background-color: #ffffff;
        color: #4b5563;
        border: 1px solid var(--border-color);
    }
    .btn-outline-theme:hover {
        background-color: #f9fafb;
        color: var(--dark);
        border-color: #d1d5db;
        transform: translateY(-1px);
    }

    /* Animations */
    .animate-fade-in {
        animation: fadeIn 0.4s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container-fluid px-4 py-5">
    <div class="form-container animate-fade-in">
        
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3" style="font-size: 0.85rem; font-weight: 500;">
                <li class="breadcrumb-item"><a href="{{ route('dashboard' ?? '#') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/kategori" class="text-decoration-none text-muted">Kategori</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: var(--primary);">Tambah</li>
            </ol>
        </nav>

        {{-- Main Form Card --}}
        <div class="card card-modern border-0">
            
            {{-- Header --}}
            <div class="card-header bg-transparent border-bottom px-4 py-4">
                <h4 class="fw-bold mb-1" style="color: var(--dark);">Tambah Kategori</h4>
                <p class="text-muted mb-0 small">Tambahkan kategori baru untuk mengelompokkan produk.</p>
            </div>

            {{-- Body --}}
            <div class="card-body p-4 p-md-5">
                <form action="/kategori" method="POST" id="formTambahKategori">
                    @csrf

                    {{-- Input Nama Kategori --}}
                    <div class="mb-4">
                        <label for="nama_kategori" class="form-label fw-semibold" style="font-size: 0.9rem; color: var(--dark);">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        
                        <div class="position-relative d-flex align-items-center">
                            {{-- Icon Left --}}
                            <i class="bi bi-tag input-icon"></i>
                            
                            {{-- Input Field --}}
                            <input 
                                type="text" 
                                name="nama_kategori" 
                                id="nama_kategori"
                                class="form-control form-control-custom @error('nama_kategori') is-invalid @enderror" 
                                placeholder="Contoh: Sepatu Sneakers" 
                                value="{{ old('nama_kategori') }}" 
                                required 
                                autocomplete="off"
                            >
                            
                            {{-- Error Message Modern --}}
                            @error('nama_kategori')
                                <div class="invalid-feedback fw-medium d-flex align-items-center gap-1 mt-2">
                                    <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        {{-- Helper Text --}}
                        <div class="form-text mt-2" style="font-size: 0.8rem; color: var(--text-muted);">
                            Nama kategori harus unik dan mudah dipahami oleh pelanggan.
                        </div>
                    </div>

                    {{-- Actions Button (Grid Layout Responsive) --}}
                    <div class="row g-3 mt-5">
                        {{-- Tombol Kembali (Kiri pada Desktop, Atas pada Mobile) --}}
                        <div class="col-12 col-md-6">
                            <a href="/kategori" class="btn btn-outline-theme btn-action w-100">
                                <i class="bi bi-arrow-left fs-6"></i> Kembali
                            </a>
                        </div>
                        
                        {{-- Tombol Simpan (Kanan pada Desktop, Bawah pada Mobile) --}}
                        <div class="col-12 col-md-6">
                            <button type="submit" class="btn btn-primary-theme btn-action w-100" id="btnSubmit">
                                <i class="bi bi-check-circle fs-6"></i>
                                <span id="btnText">Simpan Kategori</span>
                                <span class="spinner-border spinner-border-sm d-none" id="btnSpinner" role="status" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        
    </div>
</div>

{{-- Script for Loading State --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formTambahKategori');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');

        form.addEventListener('submit', function (e) {
            // Hindari double submit
            if (btnSubmit.disabled) {
                e.preventDefault();
                return;
            }

            // Ubah state button
            btnSubmit.disabled = true;
            btnText.textContent = 'Menyimpan...';
            btnSpinner.classList.remove('d-none');
            btnSubmit.querySelector('.bi-check-circle').classList.add('d-none');
        });
    });
</script>

@endsection