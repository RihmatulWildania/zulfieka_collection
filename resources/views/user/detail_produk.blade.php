@extends('layouts.app')

@section('content')

<style>
    /* Styling khusus untuk halaman detail */
    .detail-card {
        background: var(--white);
        border-radius: 0px; 
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        position: relative;
    }
    
    .detail-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--gold), var(--primary), var(--gold));
        z-index: 2;
    }

    /* --- PERBAIKAN TOMBOL KEMBALI --- */
    .btn-back {
        font-family: var(--font-label, sans-serif);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
        color: var(--dark, #333);
        background: var(--off-white, #f8f9fa);
        border: 1px solid #cbd5e1;
        padding: 10px 20px;
        border-radius: 4px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back:hover {
        background: var(--dark, #1a1a1a);
        color: var(--white, #fff);
        border-color: var(--dark, #1a1a1a);
        transform: translateX(-4px); /* Efek bergeser ke kiri saat di-hover */
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* --- PERBAIKAN GAMBAR AGAR TIDAK TERPOTONG --- */
    .img-wrapper {
        width: 100%;
        aspect-ratio: 1 / 1; /* Memaksa kotak menjadi 1:1 */
        background-color: var(--off-white, #f8f9fa); /* Memberi warna latar belakang */
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .product-detail-img {
        border-radius: 0; 
        width: 100%;
        height: 100%;
        object-fit: contain; /* Contain memastikan seluruh gambar masuk tanpa terpotong */
        display: block;
        transition: transform 0.3s ease;
    }

    .img-wrapper:hover .product-detail-img {
        transform: scale(1.03); /* Opsional: sedikit efek zoom saat hover */
    }

    .prod-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        color: var(--dark);
        line-height: 1;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .prod-price {
        font-family: var(--font-label);
        font-size: 2rem;
        font-weight: 700;
        color: var(--gold);
        letter-spacing: 1px;
        margin-bottom: 30px;
    }

    .custom-select, .custom-qty {
        font-family: var(--font-body);
        border-radius: 0; 
        border: 1px solid #cbd5e1;
        padding: 14px 16px;
        font-size: 0.95rem;
        transition: var(--transition-smooth, all 0.3s ease);
    }
    
    .custom-select:focus, .custom-qty:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.12);
        outline: none;
    }

    .btn-add-cart {
        border-radius: 0; 
        padding: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>

<div class="mb-4 animate-fade-up">
    <a href="/produk-publik" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
    </a>
</div>

<div class="detail-card p-0 mb-5 animate-fade-up" style="animation-delay: 0.1s;">
    <div class="row g-0 align-items-stretch"> 
        <div class="col-lg-6 border-end">
            <div class="img-wrapper">
                @if($produk->gambar_utama)
                    <img src="{{ asset('storage/'.$produk->gambar_utama) }}"
                         class="product-detail-img"
                         alt="{{ $produk->nama_produk }}">
                @else
                    <img src="{{ asset('images/produk1.webp') }}"
                         class="product-detail-img"
                         alt="{{ $produk->nama_produk }}">
                @endif
            </div>
        </div>

        <div class="col-lg-6 d-flex flex-column justify-content-center">
            <div class="p-4 p-lg-5">
                <span class="z-badge-hot d-inline-block mb-3 bg-light text-dark px-2 py-1" style="letter-spacing: 2px; text-transform: uppercase; font-size: 0.75rem; border: 1px solid #ddd; border-radius: 0;">
                    {{ $produk->kategori->nama_kategori ?? 'Activewear' }}
                </span>
                
                <h2 class="prod-title">
                    {{ $produk->nama_produk }}
                </h2>

                <div class="prod-price">
                    Rp{{ number_format($produk->harga,0,',','.') }}
                </div>

                <form action="/cart/add" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold font-montserrat text-dark mb-2" style="letter-spacing: 1px; font-size: 0.85rem; text-transform: uppercase;">
                            Pilih Varian
                        </label>
                        <select name="varian_produk_id" class="custom-select w-100">
                            @foreach($produk->varians as $v)
                                <option value="{{ $v->id }}">
                                    {{ $v->ukuran }} - {{ $v->warna }} | SKU: {{ $v->sku }} | Stok: {{ $v->stok }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold font-montserrat text-dark mb-2" style="letter-spacing: 1px; font-size: 0.85rem; text-transform: uppercase;">
                            Jumlah
                        </label>
                        <input type="number"
                               name="qty"
                               value="1"
                               min="1"
                               class="custom-qty w-100">
                    </div>

                    <button type="submit" class="btn btn-warning btn-add-cart w-100 d-flex align-items-center justify-content-center gap-2 mt-2">
                        <i class="bi bi-cart-plus-fill fs-5"></i> Tambah ke Keranjang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="border-top p-4 bg-light">
        <h4 class="font-cinzel fw-bold text-premium-green mb-2" style="font-family: var(--font-cinzel); letter-spacing: 1.5px;">
            Deskripsi Produk
        </h4>
        <p class="text-secondary mb-0" style="font-family: var(--font-poppins); white-space: pre-line; line-height: 1.6; font-size: 0.95rem;">
            {{ $produk->deskripsi ?? 'Belum ada deskripsi produk.' }}
        </p>
    </div>
</div>

@endsection