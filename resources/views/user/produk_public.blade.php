@extends('layouts.app')

@section('content')

<style>
    /* === BACKGROUND HALAMAN HIJAU MUDA === */
    body {
        background-color: #f0f7f2; /* Hijau muda banget */
        background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Styling khusus untuk halaman katalog/koleksi agar selaras dengan tema premium sporty */
    .search-wrapper {
        background: #ffffff; /* Putih solid agar kontras dengan background hijau */
        border-radius: 16px;
        border: 1px solid rgba(21, 128, 61, 0.12); /* Border hijau subtle */
        box-shadow: 0 10px 30px rgba(21, 128, 61, 0.1); /* Shadow bernuansa hijau */
        padding: 24px;
        margin-bottom: 40px;
    }

    .catalog-title {
        font-family: var(--font-display);
        font-size: 2.8rem; /* Diperbaiki: dari 3.5rem menjadi 2.8rem agar lebih proporsional */
        color: var(--green-deep);
        letter-spacing: 2px;
        text-align: center;
        margin-bottom: 30px; /* Dikurangi sedikit */
        text-transform: uppercase;
        font-weight: 800;
        line-height: 1.2;
    }

    .search-input {
        font-family: var(--font-body);
        border-radius: 10px;
        border: 2px solid rgba(21, 128, 61, 0.15);
        padding: 15px 20px;
        background: #f9fbf9;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        border-color: var(--green-forest);
        box-shadow: 0 0 0 4px rgba(21,128,61,0.1);
        background: #ffffff;
        outline: none;
    }

    /* Button Cari - Warna Diperbaiki */
    .btn-search {
        width: 100%;
        padding: 15px 20px;
        background: linear-gradient(135deg, var(--gold, #d4af37) 0%, #b8960f 100%); /* Warna gold */
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.25);
        white-space: nowrap;
    }

    .btn-search:hover {
        background: linear-gradient(135deg, #c9a030 0%, #a8870d 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(212, 175, 55, 0.4);
        color: #ffffff;
    }

    .btn-search:active {
        transform: translateY(0);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
    }

    .btn-search i {
        font-size: 1.1rem;
    }

    /* Product Card Styling */
    .z-card {
        background: #ffffff !important;
        border-radius: 16px !important;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(21, 128, 61, 0.08) !important;
        border: 1px solid rgba(21, 128, 61, 0.1) !important;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    .z-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(21, 128, 61, 0.18) !important;
        border-color: rgba(21, 128, 61, 0.25) !important;
    }

    /* --- PERBAIKAN CARD IMAGE --- */
    .z-card-img-wrap {
        width: 100%;
        aspect-ratio: 1 / 1; /* Memaksa container menjadi kotak sempurna 1:1 */
        overflow: hidden;
        position: relative;
        background: linear-gradient(135deg, #f9fbf9 0%, #eef7f0 100%); /* Background hijau muda gradient */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .z-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain; /* Menggunakan contain agar gambar 1:1 utuh dan tidak terpotong */
        padding: 20px; /* Ruang bernapas untuk gambar */
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    /* Efek zoom saat card dihover */
    .z-card:hover .z-card-img-wrap img {
        transform: scale(1.08);
    }

    /* Overlay styling */
    .z-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(21, 128, 61, 0.1) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.4s ease;
        pointer-events: none;
    }

    .z-card:hover .z-card-overlay {
        opacity: 1;
    }

    /* Action button styling */
    .z-card-actions {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 10;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .z-card:hover .z-card-actions {
        opacity: 1;
        transform: translateY(0);
    }

    .z-card-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        background: #ffffff;
        color: var(--green-deep);
        border-radius: 50%;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        font-size: 1.1rem;
        border: none;
    }

    .z-card-action-btn:hover {
        background: var(--green-forest);
        color: #ffffff;
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(21, 128, 61, 0.25);
    }

    /* Card body styling */
    .z-card-body {
        padding: 20px !important;
        background: #ffffff;
    }

    .z-card-category {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--green-forest);
        margin-bottom: 6px;
        opacity: 0.8;
    }

    .z-card-name {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px !important;
        font-size: 1.1rem;
        line-height: 1.4;
    }

    .z-card-price {
        color: var(--gold, #d4af37) !important;
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .product-details-btn {
        font-family: var(--font-label);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.8rem;
        background: transparent;
        color: var(--green-deep);
        border: 2px solid var(--green-forest);
        padding: 12px;
        border-radius: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        width: 100%;
        text-align: center;
    }
    
    .product-details-btn:hover {
        background: var(--green-forest);
        color: var(--white);
        box-shadow: 0 8px 20px rgba(21, 128, 61, 0.2);
        transform: translateY(-2px);
    }

    /* Varian count styling */
    .variant-text {
        font-size: 0.85rem;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .variant-text strong {
        color: var(--green-deep);
        font-weight: 700;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .catalog-title {
            font-size: 2.3rem;
        }
    }

    @media (max-width: 768px) {
        .catalog-title {
            font-size: 2rem;
        }
        
        .z-card-img-wrap img {
            padding: 15px;
        }
        
        .z-card-body {
            padding: 15px !important;
        }

        .search-wrapper {
            padding: 18px;
        }

        .btn-search {
            padding: 13px 16px;
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        .catalog-title {
            font-size: 1.6rem;
            letter-spacing: 1px;
        }
    }
</style>

<h1 class="catalog-title animate-fade-up">
    Koleksi Produk
</h1>

<div class="search-wrapper animate-fade-up" style="animation-delay: 0.1s;">
    <form method="GET" action="/produk-publik">
        <div class="row g-3 align-items-center">
            <div class="col-md-10">
                <input type="text"
                       name="search"
                       class="search-input w-100"
                       placeholder="Cari koleksi celana, sportswear, atau casual wear..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-search">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </div>
    </form>
</div>

<div class="row g-4 animate-fade-up" style="animation-delay: 0.2s;">
    @foreach($produk as $p)
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="z-card h-100 d-flex flex-column">
            <div class="z-card-img-wrap">
                @if($p->gambar_utama)
                    <img src="{{ asset('storage/'.$p->gambar_utama) }}" 
                         alt="{{ $p->nama_produk }}"
                         loading="lazy">
                @else
                    <img src="{{ asset('images/produk1.webp') }}" 
                         alt="Default Image"
                         loading="lazy">
                @endif
                <div class="z-card-overlay"></div>
                <div class="z-card-actions">
                    <a href="/produk-publik/{{ $p->id }}" class="z-card-action-btn" title="Lihat Detail">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
            </div>
            
            <div class="z-card-body text-center d-flex flex-column flex-grow-1 justify-content-between">
                <div>
                    <div class="z-card-category">
                        {{ $p->kategori->nama_kategori ?? 'Sportswear' }}
                    </div>
                    <h3 class="z-card-name">
                        {{ $p->nama_produk }}
                    </h3>
                    @php
                        $stok = $p->varians->sum('stok');
                    @endphp

                    <p class="variant-text">
                        Stok:
                        <strong>{{ $stok }}</strong>
                    </p>
                </div>
                
                <div class="mt-auto">
                    <div class="z-card-price mb-3">
                        Rp{{ number_format($p->harga,0,',','.') }}
                    </div>
                    <a href="/produk-publik/{{ $p->id }}" class="product-details-btn">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection