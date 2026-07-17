@extends('layouts.app')

@section('content')

<style>
    /* === BACKGROUND HALAMAN HIJAU MUDA === */
    body {
        background-color: #f0f7f2; /* Hijau muda banget */
        background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Styling Khusus Halaman Galeri */
    .gallery-header {
        font-family: var(--font-display, 'Arial', sans-serif);
        color: var(--green-deep, #15803d);
        font-size: 3rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 800;
        margin-bottom: 0;
    }

    .gallery-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--gold, #d4af37), var(--green-deep, #15803d));
        margin: 1.2rem auto 1.5rem;
        border-radius: 4px;
    }

    .gallery-desc {
        font-family: var(--font-body, sans-serif);
        font-size: 1.05rem;
        color: #6b7280;
        max-width: 650px;
        margin: 0 auto;
        line-height: 1.7;
    }

    /* Card Styling dengan Tema Hijau */
    .gallery-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(21, 128, 61, 0.1);
        box-shadow: 0 4px 20px rgba(21, 128, 61, 0.06);
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
    }

    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(21, 128, 61, 0.15);
        border-color: rgba(21, 128, 61, 0.25);
    }

    /* Image Wrapper dengan Sentuhan Hijau */
    .gallery-img-wrapper {
        width: 100%;
        height: 280px; /* Sedikit ditinggikan agar lebih proporsional */
        overflow: hidden;
        position: relative;
        background: linear-gradient(135deg, #f9fbf9 0%, #eef7f0 100%); /* Background hijau muda gradient */
    }

    .gallery-img-wrapper::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(21, 128, 61, 0.2) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 1;
    }

    .gallery-card:hover .gallery-img-wrapper::after {
        opacity: 1;
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .gallery-card:hover .gallery-img {
        transform: scale(1.12); /* Gambar membesar saat di-hover */
    }

    /* Card Body */
    .gallery-card .card-body {
        background: #ffffff;
        padding: 20px !important;
    }

    /* Label Text dengan Hover Effect */
    .gallery-label {
        font-family: var(--font-label, sans-serif);
        font-weight: 700;
        font-size: 1.05rem;
        color: #1f2937;
        letter-spacing: 0.5px;
        margin: 0;
        transition: all 0.3s ease;
        position: relative;
        padding-bottom: 10px;
    }

    .gallery-label::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--gold, #d4af37), var(--green-deep, #15803d));
        transition: width 0.4s ease;
        border-radius: 2px;
    }

    .gallery-card:hover .gallery-label {
        color: var(--green-deep, #15803d); /* Teks berubah hijau saat di-hover */
    }

    .gallery-card:hover .gallery-label::after {
        width: 50px; /* Underline animasi muncul saat hover */
    }

    /* Icon kecil untuk menambah kesan premium */
    .gallery-icon {
        display: inline-block;
        margin-right: 6px;
        color: var(--green-forest, #16a34a);
        font-size: 0.9rem;
        transition: transform 0.3s ease;
    }

    .gallery-card:hover .gallery-icon {
        transform: rotate(15deg) scale(1.1);
        color: var(--gold, #d4af37);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .gallery-header {
            font-size: 2.2rem;
        }
        
        .gallery-img-wrapper {
            height: 240px;
        }
        
        .gallery-desc {
            font-size: 0.95rem;
            padding: 0 15px;
        }
    }
</style>

<div class="text-center mb-5 animate-fade-up">
    <h1 class="gallery-header fw-bold mb-0">
        Galeri Kami
    </h1>
    <div class="gallery-divider"></div>
    <p class="gallery-desc">
        Dokumentasi produk, aktivitas operasional, dan dedikasi pelayanan Zulfieka Collection untuk Anda.
    </p>
</div>

<div class="row g-4 pb-5 animate-fade-up" style="animation-delay: 0.1s;">
    
    <div class="col-lg-4 col-md-6">
        <div class="gallery-card d-flex flex-column">
            <div class="gallery-img-wrapper">
                <img src="{{ asset('images/galeri1.webp') }}" class="gallery-img" alt="Koleksi Jeans Premium" loading="lazy">
            </div>
            <div class="card-body text-center">
                <h6 class="gallery-label">
                    <span class="gallery-icon">👖</span> Koleksi Jeans Premium
                </h6>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="gallery-card d-flex flex-column">
            <div class="gallery-img-wrapper">
                <img src="{{ asset('images/galeri2.webp') }}" class="gallery-img" alt="Koleksi Chino Casual" loading="lazy">
            </div>
            <div class="card-body text-center">
                <h6 class="gallery-label">
                    <span class="gallery-icon">👔</span> Koleksi Chino Casual
                </h6>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="gallery-card d-flex flex-column">
            <div class="gallery-img-wrapper">
                <img src="{{ asset('images/galeri3.webp') }}" class="gallery-img" alt="Koleksi Cargo Modern" loading="lazy">
            </div>
            <div class="card-body text-center">
                <h6 class="gallery-label">
                    <span class="gallery-icon">🎒</span> Koleksi Cargo Modern
                </h6>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="gallery-card d-flex flex-column">
            <div class="gallery-img-wrapper">
                <img src="{{ asset('images/galeri4.webp') }}" class="gallery-img" alt="Detail Produk Berkualitas" loading="lazy">
            </div>
            <div class="card-body text-center">
                <h6 class="gallery-label">
                    <span class="gallery-icon">✨</span> Detail Produk Berkualitas
                </h6>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="gallery-card d-flex flex-column">
            <div class="gallery-img-wrapper">
                <img src="{{ asset('images/galeri5.webp') }}" class="gallery-img" alt="Proses Pengemasan" loading="lazy">
            </div>
            <div class="card-body text-center">
                <h6 class="gallery-label">
                    <span class="gallery-icon">📦</span> Proses Pengemasan
                </h6>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="gallery-card d-flex flex-column">
            <div class="gallery-img-wrapper">
                <img src="{{ asset('images/galeri6.webp') }}" class="gallery-img" alt="Siap Melayani Pengiriman" loading="lazy">
            </div>
            <div class="card-body text-center">
                <h6 class="gallery-label">
                    <span class="gallery-icon">🚚</span> Siap Melayani Pengiriman
                </h6>
            </div>
        </div>
    </div>

</div>

@endsection