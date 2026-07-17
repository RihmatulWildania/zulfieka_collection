@extends('layouts.app')

@section('content')

<style>
    /* === STYLING BACKGROUND HALAMAN HIJAU MUDA === */
    body {
        background-color: #f0f7f2; /* Hijau muda banget */
        /* Pattern titik-titik hijau super halus */
        background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* CSS Khusus Beranda */
    .hero-section {
        background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-forest) 100%);
        border-radius: 16px;
        position: relative;
        overflow: hidden;
        min-height: 65vh;
        display: flex;
        align-items: center;
        box-shadow: 0 20px 40px rgba(21, 128, 61, 0.2);
    }
    
    .hero-pattern {
        position: absolute;
        top: -20%; right: -5%;
        font-size: 45rem;
        color: var(--gold);
        opacity: 0.05;
        transform: rotate(15deg);
        pointer-events: none;
    }

    .hero-title {
        font-size: clamp(3.5rem, 8vw, 6rem); 
        color: var(--white);
        margin-bottom: 10px;
        text-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .feature-icon-box {
        width: 65px; height: 65px;
        background: #e8f5e9; /* Hijau muda untuk icon box */
        color: var(--green-forest);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.8rem; border-radius: 12px; margin-bottom: 20px;
        transition: all 0.3s var(--ease-out);
        box-shadow: 0 4px 10px rgba(21, 128, 61, 0.08);
    }

    .feature-card {
        background-color: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(21, 128, 61, 0.1);
        box-shadow: 0 8px 25px rgba(21, 128, 61, 0.06);
        transition: all 0.3s var(--ease-out);
        height: 100%;
    }

    .feature-card:hover {
        border-color: rgba(21, 128, 61, 0.25);
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(21, 128, 61, 0.12);
    }

    .feature-card:hover .feature-icon-box {
        background: var(--green-forest);
        color: var(--gold);
        transform: scale(1.1) rotate(-5deg);
        box-shadow: 0 8px 20px rgba(21, 128, 61, 0.2);
    }

    /* === PERBAIKAN GAMBAR PRODUK - FIT SEMPURNA === */
    .z-card {
        background-color: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(21, 128, 61, 0.06);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(21, 128, 61, 0.08);
    }
    
    .z-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(21, 128, 61, 0.15);
        border-color: rgba(21, 128, 61, 0.2);
    }

    .z-card-img-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1; /* Rasio 1:1 yang sempurna */
        overflow: hidden;
        background: linear-gradient(135deg, #f9fbf9 0%, #eef7f0 100%); /* Background hijau muda gradient */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .z-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain !important; /* WAJIB: Gambar tidak terpotong */
        object-position: center;
        padding: 20px; /* Ruang bernapas untuk gambar */
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        background: transparent;
    }

    .z-card:hover .z-card-img-wrap img {
        transform: scale(1.1); /* Zoom halus saat hover */
    }

    /* Overlay dan Action Buttons */
    .z-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(21, 128, 61, 0.15) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .z-card:hover .z-card-overlay {
        opacity: 1;
    }

    .z-card-actions {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0.8);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 2;
        display: flex;
        gap: 10px;
    }

    .z-card:hover .z-card-actions {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }

    .z-card-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        background: #ffffff;
        color: var(--green-deep);
        border-radius: 50%;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        transition: all 0.3s ease;
        font-size: 1.2rem;
        border: none;
    }

    .z-card-action-btn:hover {
        background: var(--green-forest);
        color: #ffffff;
        transform: scale(1.15);
        box-shadow: 0 8px 25px rgba(21, 128, 61, 0.3);
    }

    /* Badge styling */
    .z-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 3;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .z-badge-hot {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .z-badge-new {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    /* Card body styling */
    .z-card-body {
        padding: 20px;
        background: #ffffff;
    }

    .z-card-category {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--green-forest);
        margin-bottom: 8px;
        opacity: 0.8;
    }

    .z-card-name {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 12px;
        font-size: 1.1rem;
        line-height: 1.4;
    }

    .z-card-price {
        font-weight: 800;
        color: var(--gold);
        font-size: 1.3rem;
        letter-spacing: 0.5px;
    }

    /* === SECTION STYLING === */
    .about-section {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(21, 128, 61, 0.1);
        box-shadow: 0 10px 30px rgba(21, 128, 61, 0.06);
    }

    .cta-section {
        background: linear-gradient(135deg, var(--green-deep) 0%, #065f46 100%);
        border-radius: 16px;
        border-bottom: 4px solid var(--gold);
        box-shadow: 0 20px 40px rgba(21, 128, 61, 0.25);
    }

    .z-btn-outline-green {
        display: inline-block;
        border: 2px solid var(--green-deep);
        color: var(--green-deep);
        padding: 12px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: all 0.3s ease;
        background: transparent;
    }

    .z-btn-outline-green:hover {
        background: var(--green-deep);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(21, 128, 61, 0.2);
    }

    /* === ANIMASI SCROLL REVEAL === */
    .reveal-element {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform; 
    }
    
    .reveal-element.active {
        opacity: 1;
        transform: translateY(0);
    }
    
    .delay-1 { transition-delay: 0.1s; }
    .delay-2 { transition-delay: 0.2s; }
    .delay-3 { transition-delay: 0.3s; }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .z-card-img-wrap img {
            padding: 15px;
        }
    }
</style>

<div class="hero-section p-4 p-md-5 mb-5 mt-3 animate-fade-up">
    <i class="bi bi-hexagon-fill hero-pattern"></i>
    
    <div class="row align-items-center position-relative z-1 w-100 mx-0">
        <div class="col-lg-6 text-center text-lg-start pe-lg-5">
            <span class="z-section-label text-white mb-3" style="letter-spacing: 4px;">Est. 2026</span>
            <h1 class="hero-title">
                ZULFIEKA <br>
                <span style="color: var(--gold-light, #fde047);">COLLECTION</span>
            </h1>
            <p class="text-white opacity-75 mb-5 fs-5" style="max-width: 500px; font-weight: 300;">
                Fashion • Jersey • Sportswear Berkualitas. Tingkatkan performa dan gaya Anda dengan material tekstil terdepan.
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                <a href="/produk-publik" class="z-btn z-btn-gold">
                    Lihat Koleksi <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="/kontak" class="z-btn z-btn-ghost">
                    Hubungi Kami
                </a>
            </div>
        </div>

        <div class="col-lg-6 d-none d-lg-block">
            <div class="position-relative p-2">
                <div class="position-absolute inset-0 rounded-3" style="border: 2px solid var(--gold, #d4af37); top: 15px; left: -10px; right: 20px; bottom: -15px; opacity: 0.5;"></div>
                <img src="{{ asset('images/banner.webp') }}"
                     class="img-fluid shadow-lg position-relative z-1"
                     style="height: 400px; width: 100%; object-fit: cover; border-radius: 8px;"
                     alt="Banner Zulfieka Collection">
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5 pb-4">
    <div class="col-md-4 reveal-element delay-1">
        <div class="feature-card text-center p-4">
            <div class="feature-icon-box">
                <i class="bi bi-shield-check"></i>
            </div>
            <h4 class="mb-2 fw-bold">Kualitas Premium</h4>
            <p class="text-muted small mb-0 lh-lg">Menggunakan bahan pilihan eksklusif yang lentur, tahan lama, dan nyaman digunakan sepanjang hari.</p>
        </div>
    </div>

    <div class="col-md-4 reveal-element delay-2">
        <div class="feature-card text-center p-4">
            <div class="feature-icon-box">
                <i class="bi bi-box-seam"></i>
            </div>
            <h4 class="mb-2 fw-bold">Pengiriman Cepat</h4>
            <p class="text-muted small mb-0 lh-lg">Sistem manajemen pesanan terintegrasi menjamin paket Anda dikemas dan dikirim dengan sangat aman.</p>
        </div>
    </div>

    <div class="col-md-4 reveal-element delay-3">
        <div class="feature-card text-center p-4">
            <div class="feature-icon-box">
                <i class="bi bi-tags"></i>
            </div>
            <h4 class="mb-2 fw-bold">Harga Terjangkau</h4>
            <p class="text-muted small mb-0 lh-lg">Dapatkan standar kualitas busana kelas atas dengan penawaran harga yang sangat bersahabat.</p>
        </div>
    </div>
</div>

<div class="mb-5 pb-4">
    <div class="d-flex flex-column align-items-center justify-content-center text-center mb-5 reveal-element">
        <span class="z-section-label" style="color: var(--gold, #d4af37); letter-spacing: 2px; font-weight: bold; text-transform: uppercase; font-size: 0.85rem;">Must Have Items</span>
        <h2 class="fw-bold mt-2">Koleksi Unggulan</h2>
    </div>

    <div class="row g-4">
        <div class="col-md-4 reveal-element delay-1">
            <div class="z-card h-100 d-flex flex-column">
                <div class="z-card-img-wrap">
                    <span class="z-badge z-badge-hot">TERLARIS</span>
                    <img src="{{ asset('images/produk1.webp') }}" alt="Celana Silat" loading="lazy">
                    <div class="z-card-overlay"></div>
                    <div class="z-card-actions">
                        <a href="/checkout" class="z-card-action-btn" title="Beli"><i class="bi bi-cart-plus"></i></a>
                        <a href="/produk-publik" class="z-card-action-btn" title="Detail"><i class="bi bi-eye"></i></a>
                    </div>
                </div>
                <div class="z-card-body text-center flex-grow-1 d-flex flex-column justify-content-center">
                    <div class="z-card-category">Sportswear</div>
                    <h5 class="z-card-name">Celana Silat Pro</h5>
                    <div class="z-card-price">Rp125.000</div>
                </div>
            </div>
        </div>

        <div class="col-md-4 reveal-element delay-2">
            <div class="z-card h-100 d-flex flex-column">
                <div class="z-card-img-wrap">
                    <img src="{{ asset('images/produk2.webp') }}" alt="Celana Joger Panjang" loading="lazy">
                    <div class="z-card-overlay"></div>
                    <div class="z-card-actions">
                        <a href="/checkout" class="z-card-action-btn" title="Beli"><i class="bi bi-cart-plus"></i></a>
                        <a href="/produk-publik" class="z-card-action-btn" title="Detail"><i class="bi bi-eye"></i></a>
                    </div>
                </div>
                <div class="z-card-body text-center flex-grow-1 d-flex flex-column justify-content-center">
                    <div class="z-card-category">Casual Wear</div>
                    <h5 class="z-card-name">Celana Joger Panjang</h5>
                    <div class="z-card-price">Rp185.000</div>
                </div>
            </div>
        </div>

        <div class="col-md-4 reveal-element delay-3">
            <div class="z-card h-100 d-flex flex-column">
                <div class="z-card-img-wrap">
                    <span class="z-badge z-badge-new">BARU</span>
                    <img src="{{ asset('images/produk3.webp') }}" alt="Celana Pendek Distro" loading="lazy">
                    <div class="z-card-overlay"></div>
                    <div class="z-card-actions">
                        <a href="/checkout" class="z-card-action-btn" title="Beli"><i class="bi bi-cart-plus"></i></a>
                        <a href="/produk-publik" class="z-card-action-btn" title="Detail"><i class="bi bi-eye"></i></a>
                    </div>
                </div>
                <div class="z-card-body text-center flex-grow-1 d-flex flex-column justify-content-center">
                    <div class="z-card-category">Streetwear</div>
                    <h5 class="z-card-name">Celana Pendek Distro</h5>
                    <div class="z-card-price">Rp95.000</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-5 reveal-element">
        <a href="/produk-publik" class="z-btn-outline-green">
            Lihat Semua Produk <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</div>

<div class="p-4 p-md-5 text-center mb-5 reveal-element about-section">
    <span class="z-section-label" style="color: var(--gold, #d4af37); font-weight: bold; letter-spacing: 2px; text-transform: uppercase; font-size: 0.85rem;">Profil Kami</span>
    <h2 class="mb-4 fw-bold mt-2">Tentang ZulfiEka</h2>
    <p class="text-muted mx-auto mb-0" style="max-width: 800px; font-size: 1.05rem; line-height: 1.9;">
        Kami berkomitmen menyediakan variasi produk busana, jersey olahraga, dan sportswear berkualitas tinggi. Kami memprioritaskan kepuasan pelanggan lewat keandalan material dan harga yang tetap bersahabat untuk menunjang performa gaya hidup aktif Anda setiap hari.
    </p>
</div>

<div class="p-5 text-center position-relative overflow-hidden mb-4 reveal-element cta-section">
    <i class="bi bi-quote position-absolute" style="font-size: 8rem; color: var(--gold, #d4af37); opacity: 0.1; top: -20px; left: 20px;"></i>
    <div class="position-relative z-1">
        <h2 class="text-white mb-3 fw-bold" style="font-size: clamp(2rem, 5vw, 3.5rem);">
            TERTARIK DENGAN KOLEKSI KAMI?
        </h2>
        <p class="text-white opacity-75 mb-4 mx-auto" style="max-width: 600px; font-size: 1.05rem; line-height: 1.6;">
            Konsultasikan kebutuhan spesifik Anda atau hubungi layanan konsumen kami sekarang untuk mendapatkan penawaran harga grosir khusus.
        </p>
        <div class="d-flex justify-content-center mt-2">
            <a href="/kontak" class="z-btn z-btn-gold" style="background-color: var(--gold, #d4af37); color: #fff; padding: 14px 30px; border-radius: 8px; text-decoration: none; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease;">
                Pesan Sekarang <i class="bi bi-whatsapp ms-2"></i>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const reveals = document.querySelectorAll('.reveal-element');

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            root: null,
            threshold: 0.15,
            rootMargin: "0px 0px -50px 0px"
        });

        reveals.forEach(reveal => {
            revealObserver.observe(reveal);
        });
    });
</script>
@endpush

@endsection