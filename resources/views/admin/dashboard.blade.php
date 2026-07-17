@extends('layouts.admin')

@section('content')

{{-- Import Google Fonts untuk tampilan Premium Fashion/Sportswear --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* ==========================================================
       MASTER DESIGN SYSTEM - CSS VARIABLES
       Gunakan variabel ini di seluruh halaman untuk konsistensi
       ========================================================== */
    :root {
        /* Color Palette */
        --brand-primary: #15803d;       /* Hijau Tua (Premium) */
        --brand-primary-hover: #166534;
        --brand-secondary: #22c55e;     /* Hijau Terang */
        --brand-accent: #d4af37;        /* Gold (Luxury) */
        --brand-accent-hover: #bda036;
        
        /* Backgrounds & Borders */
        --bg-main: #f8fafc;             /* Abu muda sangat bersih */
        --bg-card: #ffffff;
        --border-color: #e2e8f0;
        
        /* Typography Colors */
        --text-dark: #0f172a;           /* Hampir hitam, lebih elegan */
        --text-muted: #64748b;          /* Abu-abu untuk label */
        
        /* Structural */
        --radius-sm: 8px;
        --radius-md: 16px;
        --radius-lg: 24px;
        
        /* Shadows */
        --shadow-soft: 0 4px 24px rgba(0, 0, 0, 0.03);
        --shadow-hover: 0 12px 32px rgba(21, 128, 61, 0.08);
        
        /* Transitions */
        --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ==========================================================
       GLOBAL TYPOGRAPHY & BODY
       ========================================================== */
    body {
        background-color: var(--bg-main);
        font-family: 'Inter', sans-serif;
        color: var(--text-dark);
        /* Subtle pattern untuk kesan teknikal/sportswear */
        background-image: radial-gradient(rgba(21, 128, 61, 0.03) 1.5px, transparent 1.5px);
        background-size: 30px 30px;
    }

    h1, h2, h3, h4, h5, h6, .brand-heading {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    /* ==========================================================
       BREADCRUMB & HEADER
       ========================================================== */
    .brand-breadcrumb {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
    }
    
    .brand-breadcrumb span { color: var(--brand-primary); }

    .page-title {
        color: var(--text-dark);
        font-size: 1.75rem;
        font-weight: 800;
    }

    /* ==========================================================
       COMPONENTS: BUTTONS
       ========================================================== */
    .btn-brand-primary {
        background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-secondary) 100%);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        transition: var(--transition-smooth);
        box-shadow: 0 4px 12px rgba(21, 128, 61, 0.2);
        cursor: pointer;
    }
    .btn-brand-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(21, 128, 61, 0.3);
        color: white;
    }

    .btn-brand-secondary {
        background: transparent;
        color: var(--brand-primary);
        border: 2px solid var(--brand-primary);
        border-radius: var(--radius-sm);
        padding: 0.55rem 1.2rem;
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition-smooth);
        cursor: pointer;
    }
    .btn-brand-secondary:hover {
        background: rgba(21, 128, 61, 0.05);
        color: var(--brand-primary-hover);
        transform: translateY(-2px);
    }

    /* ==========================================================
       COMPONENTS: CARDS (Statistik & Panel)
       ========================================================== */
    .card-brand {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-soft);
        transition: var(--transition-smooth);
        overflow: hidden;
    }
    .card-brand.hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-hover);
        border-color: var(--brand-primary);
    }

    /* Varian Card Border Kiri */
    .border-left-gold { border-left: 4px solid var(--brand-accent); }
    .border-left-primary { border-left: 4px solid var(--brand-primary); }
    .border-left-dark { border-left: 4px solid var(--text-dark); }
    .border-left-danger { border-left: 4px solid #ef4444; }

    .stat-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.75rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1.2px;
        font-weight: 700;
        display: block;
        margin-bottom: 8px;
    }
    .stat-value {
        font-family: 'Montserrat', sans-serif;
        color: var(--text-dark);
        font-weight: 800;
    }

    /* ==========================================================
       COMPONENTS: PANELS & LISTS
       ========================================================== */
    .panel-row { display: flex; gap: 1.5rem; }
    .panel-col { flex: 1; min-width: 0; }
    .panel-card { height: 100%; display: flex; flex-direction: column; }

    .panel-header {
        background: var(--bg-card);
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 15px;
        flex-shrink: 0;
    }
    .panel-header-icon {
        width: 42px; height: 42px;
        background: rgba(21, 128, 61, 0.08);
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        color: var(--brand-primary);
        flex-shrink: 0;
    }
    .panel-header-icon.gold {
        background: rgba(212, 175, 55, 0.1);
        color: var(--brand-accent);
    }
    
    .panel-header-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-dark);
        margin: 0;
    }
    .panel-header-subtitle {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .panel-body {
        padding: 0;
        flex: 1;
        overflow-y: auto;
        overflow-x: auto;
        max-height: 450px;
    }

    /* Stock List */
    .list-item-brand {
        display: flex; align-items: center;
        padding: 16px 24px;
        border-bottom: 1px solid var(--border-color);
        gap: 16px;
        transition: var(--transition-smooth);
        min-width: 450px; /* Prevent shrinking */
    }
    .list-item-brand:last-child { border-bottom: none; }
    .list-item-brand:hover { background: #f8fafc; }

    .item-icon {
        width: 40px; height: 40px;
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .item-icon.danger { background: #fef2f2; color: #ef4444; }
    .item-icon.warning { background: #fffbeb; color: #f59e0b; }

    .item-info { flex: 1; }
    .item-title {
        font-weight: 700;
        color: var(--text-dark);
        font-size: 0.95rem;
        display: block;
    }
    .item-meta {
        font-size: 0.8rem;
        color: var(--text-muted);
        display: flex; align-items: center; gap: 8px;
        margin-top: 4px;
    }
    .item-meta .dot {
        width: 4px; height: 4px; background: #cbd5e1; border-radius: 50%;
    }

    /* ==========================================================
       COMPONENTS: TABLE
       ========================================================== */
    .table-brand {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
    }
    .table-brand th {
        background: var(--bg-main);
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.75rem;
        color: var(--text-muted);
        padding: 16px 24px;
        border-bottom: 2px solid var(--border-color);
        position: sticky; top: 0; z-index: 10;
        white-space: nowrap;
    }
    .table-brand td {
        padding: 16px 24px;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        font-size: 0.9rem;
        white-space: nowrap;
        color: var(--text-dark);
    }
    .table-brand tr { transition: var(--transition-smooth); }
    .table-brand tr:hover { background: #f8fafc; }
    .table-brand tr:last-child td { border-bottom: none; }

    /* ==========================================================
       COMPONENTS: BADGES
       ========================================================== */
    .badge-brand {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .badge-count { background: var(--bg-main); color: var(--text-dark); border: 1px solid var(--border-color); }
    .badge-count.danger { background: #fef2f2; color: #dc2626; border-color: #fca5a5; }
    .badge-count.warning { background: #fffbeb; color: #d97706; border-color: #fcd34d; }

    .status-pending { background: #fffbeb; color: #d97706; }
    .status-processing { background: #eff6ff; color: #2563eb; }
    .status-shipped { background: #faf5ff; color: #9333ea; }
    .status-completed { background: #f0fdf4; color: var(--brand-primary); }
    .status-cancelled { background: #fef2f2; color: #dc2626; }

    /* ==========================================================
       EMPTY STATE
       ========================================================== */
    .empty-state-brand {
        text-align: center;
        padding: 48px 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .empty-state-icon {
        font-size: 3.5rem;
        color: #cbd5e1;
        margin-bottom: 16px;
    }
    .empty-state-title { font-family: 'Montserrat', sans-serif; font-weight: 700; color: var(--text-dark); font-size: 1.1rem; }
    .empty-state-desc { color: var(--text-muted); font-size: 0.85rem; margin-top: 8px; }

    /* ==========================================================
       ANIMATIONS & RESPONSIVE
       ========================================================== */
    .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; opacity: 0; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-label {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 1.5px;
        color: var(--text-muted);
        text-transform: uppercase;
        margin-bottom: 1rem;
        display: flex; align-items: center; gap: 8px;
    }

    @media (max-width: 992px) {
        .panel-row { flex-direction: column; }
        
        /* Responsive Table (Card View) */
        .table-brand thead { display: none; }
        .table-brand tbody tr {
            display: block;
            border-bottom: 4px solid var(--bg-main) !important;
            padding: 12px;
        }
        .table-brand tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            border: none;
            white-space: normal;
        }
        .table-brand tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
        }
    }
</style>

<div class="container-fluid px-4 py-4">

    {{-- ==========================================================
         HEADER & BREADCRUMB
         ========================================================== --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 animate-fade-in">
        <div>
            <div class="brand-breadcrumb">
                Admin <i class="bi bi-chevron-right mx-1" style="font-size:0.6rem;"></i> <span>Inventori</span>
            </div>
            <h3 class="page-title mb-1">
                Dashboard Inventori
            </h3>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Ringkasan metrik dan aktivitas sistem toko.
            </p>
        </div>
        {{-- Header actions removed - no backend functions available --}}
    </div>

    {{-- ==========================================================
         STATISTIK UTAMA
         ========================================================== --}}
    <div class="section-label animate-fade-in delay-1">
        <i class="bi bi-grid-1x2-fill" style="color: var(--brand-accent);"></i> Ringkasan Utama
    </div>

    <div class="row g-3 mb-4 animate-fade-in delay-1">
        <div class="col-xl-4 col-md-6">
            <div class="card-brand hover-lift border-left-gold h-100 p-4">
                <span class="stat-label">Total Produk Kategori</span>
                <h2 class="stat-value mb-0" style="font-size: 2rem;">{{ $totalProduk }}</h2>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card-brand hover-lift border-left-gold h-100 p-4">
                <span class="stat-label">Total Item Tersedia (Stok)</span>
                <h2 class="stat-value mb-0" style="font-size: 2rem;">{{ $totalStok }}</h2>
            </div>
        </div>
        <div class="col-xl-4 col-md-12">
            <div class="card-brand hover-lift border-left-gold h-100 p-4">
                <span class="stat-label">Total Volume Pesanan</span>
                <h2 class="stat-value mb-0" style="font-size: 2rem;">{{ $totalPesanan }}</h2>
            </div>
        </div>
    </div>

    {{-- ==========================================================
         STATISTIK DETAIL
         ========================================================== --}}
    <div class="section-label animate-fade-in delay-2">
        <i class="bi bi-graph-up-arrow" style="color: var(--brand-primary);"></i> Statistik Detail
    </div>

    <div class="row g-3 mb-4 animate-fade-in delay-2">
        <div class="col-xl-3 col-md-6">
            <div class="card-brand hover-lift border-left-dark h-100 p-4">
                <span class="stat-label">Inbound Hari Ini</span>
                <h2 class="stat-value mb-0" style="font-size: 1.75rem;">{{ $totalMasukHariIni }}</h2>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card-brand hover-lift border-left-dark h-100 p-4">
                <span class="stat-label">Outbound Hari Ini</span>
                <h2 class="stat-value mb-0" style="font-size: 1.75rem;">{{ $totalKeluarHariIni }}</h2>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card-brand hover-lift border-left-primary h-100 p-4 bg-light">
                <span class="stat-label">Estimasi Nilai Aset</span>
                <h4 class="stat-value mb-0" style="color: var(--brand-primary);">
                    Rp{{ number_format($nilaiInventori, 0, ',', '.') }}
                </h4>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card-brand hover-lift border-left-primary h-100 p-4 bg-light">
                <span class="stat-label">Akumulasi Omzet</span>
                <h4 class="stat-value mb-0" style="color: var(--brand-primary);">
                    Rp{{ number_format($totalOmzet, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>

    {{-- ==========================================================
         PERINGATAN (WARNING CARDS)
         ========================================================== --}}
    <div class="section-label animate-fade-in delay-3">
        <i class="bi bi-exclamation-triangle-fill text-danger"></i> Perlu Perhatian Segera
    </div>

    <div class="row g-3 mb-4 animate-fade-in delay-3">
        <div class="col-xl-6 col-md-6">
            <div class="card-brand hover-lift border-left-danger h-100 p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="stat-label">SKU Habis Total</span>
                        <h2 class="stat-value mb-0 text-danger" style="font-size: 2rem;">{{ $stokHabis }}</h2>
                    </div>
                    <i class="bi bi-box-seam text-danger opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-6">
            <div class="card-brand hover-lift border-left-danger h-100 p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="stat-label">Pesanan Tertunda (Pending)</span>
                        <h2 class="stat-value mb-0 text-danger" style="font-size: 2rem;">{{ $pendingOrder }}</h2>
                    </div>
                    <i class="bi bi-clock-history text-danger opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ==========================================================
         PANEL DATA (SAMA TINGGI)
         ========================================================== --}}
    <div class="panel-row animate-fade-in delay-3 mb-5">
        
        {{-- PANEL 1: STOK MENIPIS (LIST LAYOUT) --}}
        <div class="panel-col">
            <div class="card-brand panel-card">
                <div class="panel-header">
                    <div class="panel-header-icon gold">
                        <i class="bi bi-exclamation-diamond-fill"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h4 class="panel-header-title">Alert: Stok Menipis</h4>
                        <p class="panel-header-subtitle mb-0">Prioritas Restock Item</p>
                    </div>
                    <span class="badge-brand badge-count text-muted">
                        {{ $stokMenipis }} SKU
                    </span>
                </div>
                <div class="panel-body custom-scrollbar">
                    @if($produkMenipis->count() > 0)
                        @foreach($produkMenipis as $varian)
                            <div class="list-item-brand">
                                <div class="item-icon {{ $varian->stok <= 2 ? 'danger' : 'warning' }}">
                                    <i class="bi {{ $varian->stok <= 2 ? 'bi-shield-exclamation' : 'bi-exclamation-circle' }}"></i>
                                </div>
                                <div class="item-info">
                                    <span class="item-title">{{ $varian->produk->nama_produk ?? 'Unidentified Item' }}</span>
                                    <div class="item-meta">
                                        <span class="fw-semibold text-dark">Size: {{ $varian->ukuran }}</span>
                                        <span class="dot"></span>
                                        <span>Color: {{ $varian->warna }}</span>
                                    </div>
                                </div>
                                <span class="badge-brand badge-count {{ $varian->stok <= 2 ? 'danger' : 'warning' }}">
                                    {{ $varian->stok }} Pcs
                                </span>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state-brand">
                            <i class="bi bi-check-circle empty-state-icon text-success opacity-50"></i>
                            <h5 class="empty-state-title">Inventori Optimal</h5>
                            <p class="empty-state-desc">Tidak ada produk yang mendekati batas minimum stok saat ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- PANEL 2: PESANAN TERBARU (TABLE LAYOUT) --}}
        <div class="panel-col">
            <div class="card-brand panel-card">
                <div class="panel-header">
                    <div class="panel-header-icon">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h4 class="panel-header-title">Live Orders</h4>
                        <p class="panel-header-subtitle mb-0">Transaksi Terbaru Pelanggan</p>
                    </div>
                </div>
                <div class="panel-body custom-scrollbar">
                    <table class="table-brand">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Order ID</th>
                                <th style="width: 30%;">Pelanggan</th>
                                <th style="width: 25%;">Nilai (IDR)</th>
                                <th class="text-end" style="width: 20%;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestOrders as $order)
                                <tr>
                                    <td data-label="Order ID">
                                        <span class="fw-bold" style="font-family: 'Montserrat', sans-serif;">
                                            #{{ $order->order_code }}
                                        </span>
                                    </td>
                                    <td data-label="Pelanggan">
                                        <span class="fw-semibold">{{ $order->nama_pembeli }}</span>
                                    </td>
                                    <td data-label="Nilai (IDR)">
                                        <span class="fw-bold text-dark">
                                            Rp{{ number_format($order->total, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td data-label="Status" class="text-md-end">
                                        @if($order->status == 'pending')
                                            <span class="badge-brand status-pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge-brand status-processing"><i class="bi bi-box-seam"></i> Proses</span>
                                        @elseif($order->status == 'shipped')
                                            <span class="badge-brand status-shipped"><i class="bi bi-truck"></i> Dikirim</span>
                                        @elseif($order->status == 'completed')
                                            <span class="badge-brand status-completed"><i class="bi bi-check2-all"></i> Selesai</span>
                                        @elseif($order->status == 'cancelled')
                                            <span class="badge-brand status-cancelled"><i class="bi bi-x-circle"></i> Batal</span>
                                        @else
                                            <span class="badge-brand status-pending">{{ $order->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state-brand">
                                            <i class="bi bi-inbox empty-state-icon"></i>
                                            <h5 class="empty-state-title">Belum Ada Transaksi</h5>
                                            <p class="empty-state-desc">Pesanan baru dari *storefront* akan masuk secara *real-time* di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection