@extends('layouts.admin')

@section('content')

{{-- Import Google Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* ==========================================================
       MASTER DESIGN SYSTEM - CSS VARIABLES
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
    .brand-breadcrumb a { color: var(--text-muted); text-decoration: none; }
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
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }
    .btn-brand-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(21, 128, 61, 0.3);
        color: white;
    }

    .btn-brand-secondary {
        background: var(--bg-card);
        color: var(--text-dark);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition-smooth);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
    }
    .btn-brand-secondary:hover {
        background: #f8fafc;
        border-color: var(--brand-primary);
        color: var(--brand-primary);
        transform: translateY(-2px);
    }

    /* ==========================================================
       COMPONENTS: CARDS (Statistik)
       ========================================================== */
    .card-brand {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-soft);
        transition: var(--transition-smooth);
        overflow: hidden;
        text-decoration: none;
        display: block;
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
    .border-left-warning { border-left: 4px solid #f59e0b; }
    .border-left-info { border-left: 4px solid #3b82f6; }
    .border-left-purple { border-left: 4px solid #8b5cf6; }

    .stat-card-active {
        border: 2px solid var(--brand-primary) !important;
        background: rgba(21, 128, 61, 0.03) !important;
    }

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
    
    .stat-icon-bg {
        position: absolute;
        right: -10px;
        bottom: -15px;
        font-size: 5rem;
        opacity: 0.05;
        color: var(--text-dark);
        transition: var(--transition-smooth);
    }
    .card-brand:hover .stat-icon-bg {
        transform: scale(1.1) rotate(-10deg);
        opacity: 0.1;
        color: var(--brand-primary);
    }

    /* ==========================================================
       COMPONENTS: FILTER AREA
       ========================================================== */
    .filter-header {
        background: #fafafa;
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
    }
    .filter-header-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-dark);
        margin: 0;
    }
    
    .form-control-custom {
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-color);
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        transition: var(--transition-smooth);
        background-color: var(--bg-main);
    }
    .form-control-custom:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
        outline: none;
        background-color: var(--bg-card);
    }
    
    .input-label {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        display: block;
    }

    .search-wrapper { position: relative; }
    .search-wrapper i.bi-search { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
    .search-wrapper .form-control-custom { padding-left: 2.5rem; width: 100%; }
    .search-wrapper .btn-clear { position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); border: none; background: none; color: var(--text-muted); }

    /* ==========================================================
       COMPONENTS: TABLE
       ========================================================== */
    .table-brand {
        width: 100%;
        min-width: 800px;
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
       COMPONENTS: BADGES & BUTTON ACTIONS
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
    
    .status-pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .status-processing { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
    .status-shipped { background: #faf5ff; color: #9333ea; border: 1px solid #e9d5ff; }
    .status-completed { background: #f0fdf4; color: var(--brand-primary); border: 1px solid #bbf7d0; }
    .status-cancelled { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    
    .status-paid { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .status-unpaid { background: #fef2f2; color: #ef4444; border: 1px solid #fecaca; }

    .btn-detail {
        width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        background: var(--bg-card);
        transition: var(--transition-smooth);
    }
    .btn-detail:hover {
        border-color: var(--brand-primary);
        color: var(--brand-primary);
        background: rgba(21, 128, 61, 0.05);
    }

    /* ==========================================================
       EMPTY STATE
       ========================================================== */
    .empty-state-brand {
        text-align: center;
        padding: 64px 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .empty-state-icon {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 16px;
    }
    .empty-state-title { font-family: 'Montserrat', sans-serif; font-weight: 700; color: var(--text-dark); font-size: 1.25rem; }
    .empty-state-desc { color: var(--text-muted); font-size: 0.9rem; margin-top: 8px; }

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

    @media (max-width: 992px) {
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
            text-align: right;
        }
        .table-brand tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            text-align: left;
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
                <a href="#">Admin</a> <i class="bi bi-chevron-right mx-1" style="font-size:0.6rem;"></i> <span>Pesanan</span>
            </div>
            <h3 class="page-title mb-1">
                Daftar Pesanan
            </h3>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Monitor dan kelola transaksi pelanggan secara real-time.
            </p>
        </div>
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <button onclick="window.location.reload()" class="btn-brand-secondary">
                <i class="bi bi-arrow-clockwise me-2"></i> Refresh
            </button>
            <a href="{{ route('admin.orders.export', request()->query()) }}" class="btn-brand-primary">
                <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
            </a>
        </div>
    </div>

    {{-- ==========================================================
         STATISTIK PESANAN (Filter Cepat)
         ========================================================== --}}
    @php
        $currentStatus = request('status');
    @endphp
    
    <div class="row g-3 mb-4 animate-fade-in delay-1">
        <div class="col-xl col-md-4 col-6">
            <a href="{{ route('admin.orders', array_merge(request()->query(), ['status' => ''])) }}" 
               class="card-brand hover-lift border-left-dark h-100 p-3 {{ $currentStatus == '' ? 'stat-card-active' : '' }} position-relative">
                <span class="stat-label">Total Pesanan</span>
                <h2 class="stat-value mb-0 fs-3">{{ $orders->total() }}</h2>
                <i class="bi bi-grid-fill stat-icon-bg"></i>
            </a>
        </div>
        <div class="col-xl col-md-4 col-6">
            <a href="{{ route('admin.orders', array_merge(request()->query(), ['status' => 'pending'])) }}" 
               class="card-brand hover-lift border-left-warning h-100 p-3 {{ $currentStatus == 'pending' ? 'stat-card-active' : '' }} position-relative">
                <span class="stat-label">Pending</span>
                <h2 class="stat-value mb-0 fs-3">{{ $total_pending ?? 0 }}</h2>
                <i class="bi bi-clock-history stat-icon-bg"></i>
            </a>
        </div>
        <div class="col-xl col-md-4 col-6">
            <a href="{{ route('admin.orders', array_merge(request()->query(), ['status' => 'processing'])) }}" 
               class="card-brand hover-lift border-left-info h-100 p-3 {{ $currentStatus == 'processing' ? 'stat-card-active' : '' }} position-relative">
                <span class="stat-label">Diproses</span>
                <h2 class="stat-value mb-0 fs-3">{{ $total_processing ?? 0 }}</h2>
                <i class="bi bi-box-seam stat-icon-bg"></i>
            </a>
        </div>
        <div class="col-xl col-md-6 col-6">
            <a href="{{ route('admin.orders', array_merge(request()->query(), ['status' => 'shipped'])) }}" 
               class="card-brand hover-lift border-left-purple h-100 p-3 {{ $currentStatus == 'shipped' ? 'stat-card-active' : '' }} position-relative">
                <span class="stat-label">Dikirim</span>
                <h2 class="stat-value mb-0 fs-3">{{ $total_shipped ?? 0 }}</h2>
                <i class="bi bi-truck stat-icon-bg"></i>
            </a>
        </div>
        <div class="col-xl col-md-6 col-12">
            <a href="{{ route('admin.orders', array_merge(request()->query(), ['status' => 'completed'])) }}" 
               class="card-brand hover-lift border-left-primary h-100 p-3 {{ $currentStatus == 'completed' ? 'stat-card-active' : '' }} position-relative">
                <span class="stat-label">Selesai</span>
                <h2 class="stat-value mb-0 fs-3">{{ $total_completed ?? 0 }}</h2>
                <i class="bi bi-check2-all stat-icon-bg"></i>
            </a>
        </div>
    </div>

    {{-- ==========================================================
         FILTER PENCARIAN
         ========================================================== --}}
    <div class="card-brand mb-4 animate-fade-in delay-2">
        <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#filterBody">
            <div class="d-flex align-items-center gap-3">
                <div class="panel-header-icon" style="width:32px; height:32px; background:rgba(21,128,61,0.1); color:var(--brand-primary); border-radius:8px; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-funnel-fill"></i>
                </div>
                <h4 class="filter-header-title">Filter Data</h4>
            </div>
            <i class="bi bi-chevron-down text-muted"></i>
        </div>
        
        <div class="collapse show" id="filterBody">
            <div class="p-4">
                <form method="GET" action="{{ route('admin.orders') }}" id="filterForm">
                    <div class="row g-3">
                        {{-- Pencarian --}}
                        <div class="col-lg-12">
                            <label class="input-label">Cari Pesanan</label>
                            <div class="search-wrapper">
                                <i class="bi bi-search"></i>
                                <input type="text" name="search" class="form-control-custom w-100" placeholder="Ketik Order ID, Nama Pembeli, atau No. Telepon..." value="{{ request('search') }}">
                                @if(request('search'))
                                    <button type="button" class="btn-clear" onclick="window.location.href='{{ route('admin.orders', request()->except('search')) }}'">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Dropdown Filters --}}
                        <div class="col-md-4">
                            <label class="input-label">Status Pesanan</label>
                            <select name="status" class="form-control-custom w-100">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="input-label">Pembayaran</label>
                            <select name="payment" class="form-control-custom w-100">
                                <option value="">Semua Status Bayar</option>
                                <option value="paid" {{ request('payment') == 'paid' ? 'selected' : '' }}>Sudah Bayar (Paid)</option>
                                <option value="unpaid" {{ request('payment') == 'unpaid' ? 'selected' : '' }}>Belum Bayar (Unpaid)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="input-label">Periode</label>
                            <select name="periode" id="periodeSelect" class="form-control-custom w-100">
                                <option value="">Pilih Periode</option>
                                <option value="today" {{ request('periode') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                                <option value="7days" {{ request('periode') == '7days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                <option value="30days" {{ request('periode') == '30days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                                <option value="month" {{ request('periode') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                                <option value="year" {{ request('periode') == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                                <option value="custom" {{ request('periode') == 'custom' || request('start_date') ? 'selected' : '' }}>Custom Tanggal</option>
                            </select>
                        </div>

                        {{-- Custom Date (Hidden by Default) --}}
                        <div class="col-12 mt-2" id="customDateRow" style="display: {{ request('periode') == 'custom' || request('start_date') ? 'flex' : 'none' }}; gap: 1rem;">
                            <div class="flex-grow-1">
                                <label class="input-label">Tanggal Awal</label>
                                <input type="date" name="start_date" class="form-control-custom w-100" value="{{ request('start_date') }}">
                            </div>
                            <div class="flex-grow-1">
                                <label class="input-label">Tanggal Akhir</label>
                                <input type="date" name="end_date" class="form-control-custom w-100" value="{{ request('end_date') }}">
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                            <button type="button" class="btn-brand-secondary" onclick="window.location.href='{{ route('admin.orders') }}'">
                                Reset
                            </button>
                            <button type="submit" class="btn-brand-primary">
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Indikator Filter Aktif --}}
    @if(request()->anyFilled(['search', 'status', 'payment', 'periode', 'start_date']))
        <div class="d-flex flex-wrap gap-2 mb-4 animate-fade-in delay-2">
            <span class="text-muted" style="font-size:0.8rem; font-weight:700; align-self:center; letter-spacing:0.5px; text-transform:uppercase;">
                Filter Aktif:
            </span>
            
            @if(request('search')) 
                <span class="badge-brand" style="background:var(--bg-card); border:1px solid var(--brand-primary); color:var(--brand-primary);">
                    Cari: "{{ request('search') }}" 
                    <a href="{{ route('admin.orders', request()->except('search')) }}" class="text-decoration-none ms-1" style="color:var(--brand-primary);"><i class="bi bi-x-circle-fill"></i></a>
                </span> 
            @endif
            @if(request('status')) 
                <span class="badge-brand" style="background:var(--bg-card); border:1px solid var(--brand-primary); color:var(--brand-primary);">
                    Status: {{ ucfirst(request('status')) }} 
                    <a href="{{ route('admin.orders', request()->except('status')) }}" class="text-decoration-none ms-1" style="color:var(--brand-primary);"><i class="bi bi-x-circle-fill"></i></a>
                </span> 
            @endif
            @if(request('payment')) 
                <span class="badge-brand" style="background:var(--bg-card); border:1px solid var(--brand-primary); color:var(--brand-primary);">
                    Bayar: {{ ucfirst(request('payment')) }} 
                    <a href="{{ route('admin.orders', request()->except('payment')) }}" class="text-decoration-none ms-1" style="color:var(--brand-primary);"><i class="bi bi-x-circle-fill"></i></a>
                </span> 
            @endif
            @if(request('periode')) 
                <span class="badge-brand" style="background:var(--bg-card); border:1px solid var(--brand-primary); color:var(--brand-primary);">
                    Periode: {{ request('periode') }} 
                    <a href="{{ route('admin.orders', request()->except(['periode', 'start_date', 'end_date'])) }}" class="text-decoration-none ms-1" style="color:var(--brand-primary);"><i class="bi bi-x-circle-fill"></i></a>
                </span> 
            @endif
        </div>
    @endif

    {{-- ==========================================================
         TABEL DATA
         ========================================================== --}}
    <div class="d-flex justify-content-between align-items-center mb-2 px-1 animate-fade-in delay-3">
        <span class="stat-label mb-0" style="color:var(--text-dark);">
            Menampilkan <span class="text-success">{{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }}</span> dari <span class="text-success">{{ $orders->total() }}</span> pesanan
        </span>
    </div>

    <div class="card-brand animate-fade-in delay-3 mb-4">
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table-brand">
                <thead>
                    <tr>
                        <th style="width: 15%;">Tanggal Order</th>
                        <th style="width: 15%;">Order ID</th>
                        <th style="width: 20%;">Pelanggan</th>
                        <th class="text-end" style="width: 15%;">Total Nilai</th>
                        <th class="text-center" style="width: 12%;">Pembayaran</th>
                        <th class="text-center" style="width: 13%;">Status</th>
                        <th class="text-end" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td data-label="Tanggal Order">
                                <span class="fw-bold d-block text-dark">{{ $order->created_at->format('d M Y') }}</span>
                                <span class="text-muted" style="font-size:0.75rem;">{{ $order->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td data-label="Order ID">
                                <span class="fw-bold" style="font-family: 'Montserrat', sans-serif;">
                                    #{{ $order->order_code }}
                                </span>
                            </td>
                            <td data-label="Pelanggan">
                                <span class="fw-bold d-block text-dark">{{ $order->nama_pembeli }}</span>
                                <span class="text-muted" style="font-size:0.75rem;"><i class="bi bi-telephone me-1"></i> {{ $order->phone }}</span>
                            </td>
                            <td data-label="Total Nilai" class="text-md-end">
                                <span class="fw-bold text-dark" style="font-family: 'Montserrat', sans-serif;">
                                    Rp{{ number_format($order->total, 0, ',', '.') }}
                                </span>
                            </td>
                            <td data-label="Pembayaran" class="text-md-center">
                                @if($order->payment_status == 'paid')
                                    <span class="badge-brand status-paid">
                                        <i class="bi bi-check-circle-fill"></i> Paid
                                    </span>
                                @else
                                    <span class="badge-brand status-unpaid">
                                        <i class="bi bi-exclamation-circle-fill"></i> Unpaid
                                    </span>
                                @endif
                            </td>
                            <td data-label="Status" class="text-md-center">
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
                            <td data-label="Aksi" class="text-md-end">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-detail ms-auto" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state-brand py-5">
                                    <i class="bi bi-inbox empty-state-icon"></i>
                                    <h5 class="empty-state-title">Belum ada pesanan ditemukan.</h5>
                                    <p class="empty-state-desc">Coba bersihkan filter pencarian Anda atau periksa kembali nanti.</p>
                                    <a href="{{ route('admin.orders') }}" class="btn-brand-secondary mt-3 text-decoration-none">Reset Semua Filter</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ==========================================================
         PAGINATION
         ========================================================== --}}
    <div class="mt-4 d-flex justify-content-center animate-fade-in delay-3">
        {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- SCRIPTS --}}
<script>
    // Logic Field Custom Date
    document.getElementById('periodeSelect').addEventListener('change', function() {
        const customDateRow = document.getElementById('customDateRow');
        customDateRow.style.display = this.value === 'custom' ? 'flex' : 'none';
    });
</script>

@endsection