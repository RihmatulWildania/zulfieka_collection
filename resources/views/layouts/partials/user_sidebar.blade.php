<style>
    :root {
        --green-deep:     #051c0e;
        --green-forest:   #0f6830;
        --green-mid:      #15803d;
        --green-glow:     rgba(21, 128, 61, 0.2);
        --gold:           #d4af37;
        --gold-bright:    #f3da7b;
        --gold-glow:      rgba(212, 175, 55, 0.25);
        --white:          #ffffff;
        --font-label:     'Barlow Condensed', sans-serif;
        --font-body:      'Inter', sans-serif;
        --ease-premium:   cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Wrapper khusus untuk menu user agar menyerupai sidebar admin premium */
    .user-sidebar-menu {
        background: linear-gradient(180deg, var(--green-deep) 0%, #082413 100%);
        border-radius: 14px;
        border: 1px solid rgba(212, 175, 55, 0.2);
        box-shadow: 0 15px 35px rgba(5, 28, 14, 0.18);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: transform 0.4s var(--ease-premium), box-shadow 0.4s ease;
    }
    
    .user-sidebar-menu:hover {
        box-shadow: 0 20px 45px rgba(5, 28, 14, 0.25);
    }

    /* Premium Profile Header Section */
    .user-sidebar-menu .sidebar-profile-header {
        padding: 28px 22px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .user-sidebar-menu .profile-avatar-wrap {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        padding: 2px;
        border: 1.5px solid var(--gold);
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        flex-shrink: 0;
        overflow: hidden;
    }

    .user-sidebar-menu .profile-avatar-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        transition: transform 0.4s ease;
    }
    
    .user-sidebar-menu .sidebar-profile-header:hover .profile-avatar-wrap img {
        transform: scale(1.08);
    }

    .user-sidebar-menu .profile-meta {
        display: flex;
        flex-direction: column;
        gap: 3px;
        overflow: hidden;
    }

    .user-sidebar-menu .profile-user-name {
        font-family: var(--font-body);
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--white);
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
        letter-spacing: 0.2px;
    }

    .user-sidebar-menu .profile-user-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-family: var(--font-label);
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--gold-bright);
        background: rgba(212, 175, 55, 0.12);
        padding: 3px 10px;
        border-radius: 20px;
        border: 0.5px solid rgba(212, 175, 55, 0.3);
        width: fit-content;
    }

    /* Premium Linear Glowing Divider */
    .user-sidebar-menu .premium-nav-divider {
        height: 1px;
        margin: 0 22px;
        background: linear-gradient(90deg, rgba(212, 175, 55, 0.4) 0%, rgba(212, 175, 55, 0.05) 100%);
    }

    /* Modifikasi Navigasi */
    .user-sidebar-menu .sidebar-nav {
        padding: 20px 0;
    }

    .user-sidebar-menu .nav-label {
        font-family: var(--font-label);
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: rgba(255, 255, 255, 0.35);
        padding: 0 24px 12px;
        font-weight: 700;
    }

    .user-sidebar-menu .nav-link {
        font-family: var(--font-body);
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 20px;
        margin: 4px 14px;
        color: rgba(255, 255, 255, 0.65);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.88rem;
        transition: all 0.35s var(--ease-premium);
        border-left: 3px solid transparent;
        border-radius: 0 8px 8px 0;
        letter-spacing: 0.3px;
        position: relative;
    }

    .user-sidebar-menu .nav-link i {
        font-size: 1.25rem;
        width: 24px;
        text-align: center;
        color: var(--gold);
        flex-shrink: 0;
        transition: transform 0.3s var(--ease-premium), color 0.3s;
    }

    .user-sidebar-menu .nav-link:hover {
        background: rgba(255, 255, 255, 0.04);
        color: var(--white);
        border-left-color: rgba(212, 175, 55, 0.45);
        transform: translateX(6px);
    }
    
    .user-sidebar-menu .nav-link:hover i {
        color: var(--gold-bright);
        transform: scale(1.1);
    }

    .user-sidebar-menu .nav-link.active {
        background: linear-gradient(90deg, rgba(21, 128, 61, 0.25) 0%, rgba(21, 128, 61, 0.02) 100%);
        color: var(--white);
        border-left-color: var(--gold);
        font-weight: 600;
        box-shadow: inset 4px 0 15px rgba(21, 128, 61, 0.15);
        text-shadow: 0 0 12px rgba(255, 255, 255, 0.15);
    }
    
    .user-sidebar-menu .nav-link.active i {
        color: var(--gold-bright);
        text-shadow: 0 0 8px var(--gold-glow);
    }

    /* Modifikasi Footer & Tombol Logout */
    .user-sidebar-menu .sidebar-footer {
        padding: 18px 20px;
        border-top: 1px solid rgba(212, 175, 55, 0.15);
        background: rgba(0, 0, 0, 0.25);
    }

    .user-sidebar-menu .btn-logout {
        font-family: var(--font-label);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 12px;
        background: rgba(239, 68, 68, 0.05);
        color: #f87171;
        border: 1.5px solid rgba(239, 68, 68, 0.2);
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s var(--ease-premium);
        text-decoration: none;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .user-sidebar-menu .btn-logout i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .user-sidebar-menu .btn-logout:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: var(--white);
        box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3);
        transform: translateY(-2px);
    }
    
    .user-sidebar-menu .btn-logout:hover i {
        transform: translateX(3px);
    }
    
    .user-sidebar-menu .btn-logout:active {
        transform: translateY(0);
    }
</style>

<div class="user-sidebar-menu">
    @auth
        <div class="sidebar-profile-header">
            <div class="profile-avatar-wrap">
                @if(auth()->user()->photo)
                    <img src="{{ asset(auth()->user()->photo) }}" alt="Foto {{ auth()->user()->name }}">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0f6830&color=fff&size=128" alt="Avatar {{ auth()->user()->name }}">
                @endif
            </div>
            <div class="profile-meta">
                <span class="profile-user-name">{{ auth()->user()->name }}</span>
                <span class="profile-user-badge">
                    <i class="bi bi-patch-check-fill"></i> Member
                </span>
            </div>
        </div>
        <div class="premium-nav-divider"></div>
    @endauth

    <nav class="sidebar-nav">
        <div class="nav-label">Menu Pengguna</div>

        <a href="{{ route('user.dashboard') }}"
            class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <a href="{{ route('orders.index') }}"
            class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Pesanan Saya
        </a>

        <a href="{{ route('profile') }}"
            class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="bi bi-person"></i> Profil Saya
        </a>

        <a href="{{ route('alamat') }}"
            class="nav-link {{ request()->routeIs('alamat') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Alamat Saya
        </a>
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>