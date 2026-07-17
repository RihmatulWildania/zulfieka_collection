@extends('layouts.app')

@section('content')

<style>
    /* === BACKGROUND HALAMAN HIJAU MUDA === */
    body {
        background-color: #f0f7f2; /* Hijau muda banget */
        background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Styling Khusus Halaman Tentang Kami */
    .about-title {
        font-family: var(--font-display, 'Arial', sans-serif);
        color: var(--green-deep, #15803d);
        font-size: 3.2rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 800;
    }

    .about-subtitle {
        font-family: var(--font-label, sans-serif);
        font-size: 1.1rem;
        color: var(--gold, #d4af37);
        letter-spacing: 3px;
        text-transform: uppercase;
        font-weight: 600;
    }

    .section-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--gold, #d4af37), var(--green-deep, #15803d));
        margin: 1.5rem auto 3rem;
        border-radius: 4px;
    }

    .about-text {
        font-family: var(--font-body, sans-serif);
        line-height: 1.9;
        font-size: 1.05rem;
        color: #4b5563;
        text-align: justify;
    }

    /* Styling Card Interaktif dengan Tema Hijau */
    .hover-card {
        background: #ffffff;
        border: 1px solid rgba(21, 128, 61, 0.1);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(21, 128, 61, 0.06);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        padding: 2.5rem;
        height: 100%;
    }

    .hover-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(21, 128, 61, 0.15);
        border-color: rgba(21, 128, 61, 0.3);
    }

    /* Ikon Box dengan Efek Interaktif */
    .icon-box {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(21, 128, 61, 0.08) 0%, rgba(21, 128, 61, 0.15) 100%);
        color: var(--green-deep, #15803d);
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin-bottom: 1.5rem;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }

    .icon-box::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, var(--green-deep, #15803d) 0%, var(--green-forest, #16a34a) 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        border-radius: 20px;
    }

    .icon-box i {
        position: relative;
        z-index: 1;
        transition: all 0.4s ease;
    }

    .hover-card:hover .icon-box::before {
        opacity: 1;
    }

    .hover-card:hover .icon-box {
        transform: scale(1.1) rotate(-5deg);
        box-shadow: 0 10px 25px rgba(21, 128, 61, 0.25);
    }

    .hover-card:hover .icon-box i {
        color: #ffffff;
    }

    /* Icon Box Kecil untuk Visi & Misi */
    .icon-box-sm {
        width: 65px;
        height: 65px;
        font-size: 1.8rem;
        border-radius: 16px;
        margin: 0;
    }

    /* List Misi Custom */
    .custom-list {
        list-style: none;
        padding-left: 0;
    }

    .custom-list li {
        position: relative;
        padding-left: 38px;
        margin-bottom: 16px;
        font-size: 1.05rem;
        color: #4b5563;
        line-height: 1.6;
        transition: all 0.3s ease;
    }

    .custom-list li i {
        position: absolute;
        left: 0;
        top: 3px;
        color: var(--gold, #d4af37);
        font-size: 1.3rem;
        transition: all 0.3s ease;
    }

    .custom-list li:hover {
        transform: translateX(8px);
        color: var(--green-deep, #15803d);
    }

    .custom-list li:hover i {
        color: var(--green-forest, #16a34a);
        transform: scale(1.2);
    }

    /* Divider Horizontal */
    .divider-line {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(21, 128, 61, 0.2), transparent);
        margin: 3rem 0;
    }

    /* Image Container */
    .image-frame {
        position: relative;
    }

    .image-frame .accent-box {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 24px;
        background: linear-gradient(135deg, var(--gold, #d4af37), var(--green-forest, #16a34a));
        top: 18px;
        left: -18px;
        z-index: 0;
        opacity: 0.25;
        transition: all 0.4s ease;
    }

    .image-frame:hover .accent-box {
        top: 22px;
        left: -22px;
        opacity: 0.35;
    }

    .image-frame .main-image {
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(21, 128, 61, 0.15);
        position: relative;
        z-index: 1;
        transition: all 0.4s ease;
    }

    .image-frame:hover .main-image {
        box-shadow: 0 20px 45px rgba(21, 128, 61, 0.25);
    }

    .image-frame img {
        width: 100%;
        height: 480px;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .image-frame:hover img {
        transform: scale(1.08);
    }

    /* Card Heading */
    .card-heading {
        color: var(--green-deep, #15803d);
        font-weight: 700;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .about-title {
            font-size: 2.3rem;
        }
        
        .hover-card {
            padding: 1.8rem;
        }
        
        .image-frame img {
            height: 350px;
        }
        
        .image-frame .accent-box {
            top: 12px;
            left: -12px;
        }
    }
</style>

<div class="text-center mb-5 animate-fade-up">
    <h1 class="about-title fw-bold mb-2">
        Tentang Kami
    </h1>
    <p class="about-subtitle">
        Mengenal Lebih Dekat Zulfieka Collection
    </p>
    <div class="section-divider"></div>
</div>

<div class="row align-items-center g-5 mb-5 animate-fade-up" style="animation-delay: 0.1s;">
    <div class="col-lg-6">
        <div class="image-frame">
            <div class="accent-box"></div>
            <div class="main-image">
                <img
                    src="{{ asset('images/banner.webp') }}"
                    alt="Tentang Zulfieka Collection"
                    loading="lazy">
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <h2 class="fw-bold mb-4 card-heading" style="font-family: var(--font-display); font-size: 2.2rem;">
            Zulfieka Collection
        </h2>
        <p class="about-text">
            Zulfieka Collection merupakan toko yang menyediakan berbagai pilihan celana berkualitas dengan model yang modern, nyaman digunakan, dan dirancang khusus untuk memenuhi gaya hidup serta kebutuhan pelanggan masa kini.
        </p>
        <p class="about-text">
            Kami berkomitmen untuk selalu menghadirkan produk terbaik dengan harga yang sangat terjangkau, serta mengutamakan pelayanan yang ramah, responsif, dan terpercaya kepada setiap pelanggan yang berbelanja di tempat kami.
        </p>
    </div>
</div>

<div class="divider-line"></div>

<div class="row g-4 mb-5 animate-fade-up" style="animation-delay: 0.2s;">
    <div class="col-md-6">
        <div class="hover-card d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="icon-box icon-box-sm">
                    <i class="bi bi-eye-fill"></i>
                </div>
                <h3 class="fw-bold m-0 card-heading">Visi Kami</h3>
            </div>
            <p class="about-text flex-grow-1">
                Menjadi toko pilihan utama dan terpercaya dalam menyediakan produk celana berkualitas tinggi, dengan senantiasa memberikan pengalaman berbelanja dan pelayanan terbaik di kelasnya.
            </p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="hover-card d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="icon-box icon-box-sm">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                </div>
                <h3 class="fw-bold m-0 card-heading">Misi Kami</h3>
            </div>
            <ul class="custom-list mb-0">
                <li><i class="bi bi-check-circle-fill"></i> Menyediakan produk pakaian berkualitas tinggi.</li>
                <li><i class="bi bi-check-circle-fill"></i> Memberikan pelayanan prima dan responsif.</li>
                <li><i class="bi bi-check-circle-fill"></i> Menawarkan harga yang sangat kompetitif.</li>
                <li><i class="bi bi-check-circle-fill"></i> Menjaga penuh kepuasan dan kepercayaan pelanggan.</li>
            </ul>
        </div>
    </div>
</div>

<div class="divider-line"></div>

<div class="text-center mb-5 animate-fade-up" style="animation-delay: 0.3s;">
    <h2 class="fw-bold card-heading" style="font-family: var(--font-display); font-size: 2rem;">
        Mengapa Memilih Kami?
    </h2>
    <div class="section-divider" style="width: 60px;"></div>
</div>

<div class="row g-4 pb-5 animate-fade-up" style="animation-delay: 0.4s;">
    <div class="col-md-4">
        <div class="hover-card text-center">
            <div class="icon-box">
                <i class="bi bi-star-fill"></i>
            </div>
            <h4 class="fw-bold mb-3">Produk Berkualitas</h4>
            <p class="text-muted mb-0" style="line-height: 1.7;">
                Kami hanya menggunakan material bahan yang nyaman, kuat, dan tahan lama untuk pemakaian jangka panjang.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="hover-card text-center">
            <div class="icon-box">
                <i class="bi bi-tags-fill"></i>
            </div>
            <h4 class="fw-bold mb-3">Harga Terjangkau</h4>
            <p class="text-muted mb-0" style="line-height: 1.7;">
                Dapatkan koleksi produk premium berkualitas tinggi dengan harga yang tetap bersahabat di kantong.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="hover-card text-center">
            <div class="icon-box">
                <i class="bi bi-chat-heart-fill"></i>
            </div>
            <h4 class="fw-bold mb-3">Pelayanan Ramah</h4>
            <p class="text-muted mb-0" style="line-height: 1.7;">
                Tim kami selalu siap sedia membantu segala kebutuhan dan pertanyaan Anda dengan cepat dan sepenuh hati.
            </p>
        </div>
    </div>
</div>

@endsection