<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZulfiEka Collection | Premium Sportswear & Activewear</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ==========================================
           1. CSS VARIABLES & BASE SYSTEM
           ========================================== */
        :root {
            --green-deep:     #051c0e;
            --green-forest:   #0f6830;
            --green-mid:      #15803d;
            --green-light:    #22c55e;
            --green-glow:     rgba(21, 128, 61, 0.15);
            --gold:           #d4af37;
            --gold-light:     #f3da7b;
            --gold-dark:      #aa841c;
            --gold-glow:      rgba(212, 175, 55, 0.2);
            --white:          #ffffff;
            --off-white:      #fdfdfd;
            --gray-50:        #f8fafc;
            --gray-100:       #f1f5f9;
            --gray-200:       #e2e8f0;
            --gray-300:       #cbd5e1;
            --gray-400:       #94a3b8;
            --gray-600:       #475569;
            --gray-800:       #1e293b;
            --gray-900:       #0f172a;

            --font-display:   'Bebas Neue', sans-serif;
            --font-label:     'Barlow Condensed', sans-serif;
            --font-body:      'Inter', sans-serif;

            --ease-out:       cubic-bezier(0.16, 1, 0.3, 1);
            --ease-in-out:    cubic-bezier(0.4, 0, 0.2, 1);
            --ease-elastic:   cubic-bezier(0.34, 1.56, 0.64, 1);

            --shadow-premium: 0 10px 40px rgba(5, 28, 14, 0.04);
            --shadow-hover:   0 24px 48px rgba(5, 28, 14, 0.12);
            --shadow-glow:    0 8px 24px rgba(21, 128, 61, 0.2);
            --shadow-gold-lg: 0 12px 32px rgba(212, 175, 55, 0.25);
            
            --navbar-height:  90px; 
            --radius-sm:      6px;
            --radius-md:      12px;
            --radius-lg:      20px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { 
            scroll-behavior: smooth;
            text-size-adjust: 100%;
        }

        body {
            font-family: var(--font-body);
            background-color: #fafbfc;
            color: var(--gray-800);
            margin: 0; 
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        h1, h2, h3 {
            font-family: var(--font-display);
            font-weight: 400;
            color: var(--green-deep);
            letter-spacing: 1.5px;
            line-height: 1;
            text-transform: uppercase;
        }
        
        h4, h5, h6 {
            font-family: var(--font-label);
            font-weight: 700;
            color: var(--green-deep);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        ::selection { background: var(--gold); color: var(--green-deep); }

        /* Smooth scrollbar adjustments */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--gray-50); }
        ::-webkit-scrollbar-thumb { background: var(--gray-300); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gray-400); }

        /* ==========================================
           2. PREMIUM INTERACTIVE KEYFRAMES & ANIMATIONS
           ========================================== */
        @keyframes zFadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes zFadeInDown {
            from { opacity: 0; transform: translateY(-16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes zRippleEffect {
            to { transform: scale(4); opacity: 0; }
        }

        .animate-fade-up { animation: zFadeInUp 0.8s var(--ease-out) forwards; }
        .animate-fade-down { animation: zFadeInDown 0.6s var(--ease-out) forwards; }

        /* ==========================================
           3. REDESIGNED BUTTONS WITH GRADIENTS & RIPPLES
           ========================================== */
        .z-btn {
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            gap: 10px;
            font-family: var(--font-label); 
            font-weight: 700; 
            text-transform: uppercase;
            letter-spacing: 2px; 
            font-size: 0.85rem; 
            border: none; 
            cursor: pointer;
            padding: 14px 34px; 
            border-radius: var(--radius-sm);
            transition: all 0.4s var(--ease-out); 
            position: relative; 
            overflow: hidden;
            text-decoration: none;
            z-index: 1;
            user-select: none;
        }

        .z-btn-primary {
            background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-forest) 100%);
            color: var(--white);
            box-shadow: var(--shadow-premium);
        }

        .z-btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--gold-dark) 0%, var(--gold) 100%);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.4s var(--ease-out);
        }

        .z-btn-primary:hover {
            color: var(--green-deep);
            box-shadow: var(--shadow-gold-lg);
            transform: translateY(-3px);
        }

        .z-btn-primary:hover::before { opacity: 1; }

        .z-btn-gold {
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
            color: var(--green-deep);
            box-shadow: var(--shadow-premium);
        }

        .z-btn-gold::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--green-forest) 0%, var(--green-deep) 100%);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.4s var(--ease-out);
        }

        .z-btn-gold:hover {
            color: var(--white);
            box-shadow: var(--shadow-glow);
            transform: translateY(-3px);
        }

        .z-btn-gold:hover::before { opacity: 1; }

        .z-btn-outline {
            background: transparent;
            color: var(--green-deep);
            border: 2px solid var(--green-forest);
        }

        .z-btn-outline::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-forest) 100%);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s var(--ease-out);
        }

        .z-btn-outline:hover {
            color: var(--white);
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: var(--shadow-premium);
        }

        .z-btn-outline:hover::before { opacity: 1; }

        .z-ripple {
            position: absolute;
            background: rgba(255, 255, 255, 0.35);
            border-radius: 50%;
            transform: scale(0);
            animation: zRippleEffect 0.6s linear;
            pointer-events: none;
        }
        
        .z-btn-gold .z-ripple { background: rgba(5, 28, 14, 0.2); }

        /* ==========================================
           4. HIGH-END PRODUCT & INTERIOR CARDS
           ========================================== */
        .z-card {
            background: var(--white);
            border-radius: var(--radius-md);
            overflow: hidden;
            position: relative;
            border: 1px solid var(--gray-100);
            box-shadow: var(--shadow-premium);
            transition: all 0.5s var(--ease-out);
        }

        .z-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(212, 175, 55, 0.4);
        }

        .z-card-img-wrap {
            position: relative;
            overflow: hidden;
            aspect-ratio: 3/4;
            background-color: var(--gray-50);
        }

        .z-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s var(--ease-out);
        }

        .z-card:hover .z-card-img-wrap img { transform: scale(1.08); }

        .z-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(5, 28, 14, 0.75) 0%, rgba(5, 28, 14, 0.2) 60%, transparent 100%);
            opacity: 0;
            transition: opacity 0.4s var(--ease-out);
        }

        .z-card:hover .z-card-overlay { opacity: 1; }

        .z-card-actions {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 12px;
            transform: translateY(24px);
            opacity: 0;
            transition: all 0.45s var(--ease-out);
            z-index: 2;
        }

        .z-card:hover .z-card-actions { transform: translateY(0); opacity: 1; }

        .z-card-action-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green-deep);
            font-size: 1.1rem;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.3s var(--ease-elastic);
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .z-card-action-btn:hover {
            background: var(--gold);
            color: var(--green-deep);
            transform: scale(1.12);
            box-shadow: var(--shadow-gold-lg);
        }

        .z-card-body { padding: 22px 20px; position: relative; background: var(--white); }

        .z-card-category {
            font-family: var(--font-label);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--green-mid);
            margin-bottom: 6px;
        }

        .z-card-name {
            font-family: var(--font-label);
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--green-deep);
            margin-bottom: 12px;
            letter-spacing: 0.5px;
            line-height: 1.2;
            transition: color 0.3s;
        }
        
        .z-card:hover .z-card-name { color: var(--green-forest); }

        .z-card-price {
            font-family: var(--font-label);
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--green-deep);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .z-card-price-current { color: var(--green-forest); }
        .z-card-price-old { font-size: 0.9rem; color: var(--gray-400); text-decoration: line-through; font-weight: 500; }

        .z-badge {
            font-family: var(--font-label);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 3px;
            display: inline-block;
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .z-badge-new   { background: var(--green-forest); color: var(--white); }
        .z-badge-hot   { background: var(--gold); color: var(--green-deep); }
        .z-badge-sale  { background: #e11d48; color: var(--white); }

        .z-section-label {
            display: inline-flex; align-items: center; gap: 12px;
            font-family: var(--font-label); font-weight: 700; font-size: 0.75rem;
            letter-spacing: 4px; text-transform: uppercase; color: var(--green-mid);
            margin-bottom: 16px;
        }
        .z-section-label::before {
            content: ''; display: block; width: 32px; height: 2px; background: var(--gold);
        }

        /* ==========================================
           5. MODERN MINIMALIST INPUT FORMS
           ========================================== */
        .z-form-group { margin-bottom: 24px; position: relative; }

        .z-form-label {
            display: block; font-family: var(--font-label); font-size: 0.8rem;
            font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px;
            color: var(--green-deep); margin-bottom: 8px; transition: color 0.3s;
        }

        .z-input-container { position: relative; display: flex; align-items: center; }

        .z-input-icon {
            position: absolute; left: 16px; color: var(--gray-400); font-size: 1.1rem;
            transition: color 0.3s var(--ease-out); pointer-events: none;
            display: flex; align-items: center; justify-content: center;
        }

        .z-form-control {
            width: 100%; padding: 14px 16px; font-family: var(--font-body);
            font-size: 0.95rem; font-weight: 400; color: var(--gray-800);
            background-color: var(--off-white); border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm); transition: all 0.3s var(--ease-out); outline: none;
        }

        .z-input-has-icon .z-form-control { padding-left: 48px; }

        .z-form-control::placeholder { color: var(--gray-400); font-weight: 400; }

        .z-form-control:focus {
            background-color: var(--white); border-color: var(--green-forest);
            box-shadow: 0 0 0 4px var(--green-glow);
        }

        .z-form-control:focus + .z-input-icon { color: var(--green-forest); }
        .z-form-group:focus-within .z-form-label { color: var(--green-mid); }

        /* ==========================================
           6. AVATAR PROFILE PHOTO RIGID DESIGN
           ========================================== */
        .z-avatar-uploader-container { display: flex; flex-direction: column; align-items: center; gap: 16px; margin: 20px 0; }

        .z-avatar-wrapper {
            width: 140px; height: 140px; position: relative; border-radius: 50%;
            background-color: var(--gray-100); padding: 4px; border: 2px solid var(--gold);
            box-shadow: var(--shadow-premium); overflow: hidden; cursor: pointer;
        }

        .z-avatar-preview {
            width: 100%; height: 100%; object-fit: cover; border-radius: 50%;
            transition: transform 0.6s var(--ease-out);
        }

        .z-avatar-overlay {
            position: absolute; inset: 4px; border-radius: 50%;
            background: rgba(5, 28, 14, 0.7); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            opacity: 0; transition: opacity 0.35s var(--ease-out); color: var(--white); text-align: center; padding: 8px;
        }

        .z-avatar-wrapper:hover .z-avatar-preview { transform: scale(1.1); }
        .z-avatar-wrapper:hover .z-avatar-overlay { opacity: 1; }

        .z-avatar-overlay i { font-size: 1.4rem; color: var(--gold); margin-bottom: 4px; }
        .z-avatar-overlay span {
            font-family: var(--font-label); font-size: 0.7rem; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase;
        }
        .z-avatar-input-hidden { display: none !important; }

        /* ==========================================
           7. SIDEBAR DASHBOARD USER STYLING
           ========================================== */
        .z-sidebar {
            background: var(--white); border-radius: var(--radius-md);
            border: 1px solid var(--gray-100); box-shadow: var(--shadow-premium);
            overflow: hidden; padding: 0; margin-bottom: 30px;
        }

        .z-sidebar-header {
            background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-forest) 100%);
            padding: 32px 24px; text-align: center; position: relative; border-bottom: 3px solid var(--gold);
        }

        .z-sidebar-avatar {
            width: 80px; height: 80px; border-radius: 50%; object-fit: cover;
            border: 3px solid var(--white); box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            margin-bottom: 14px; transition: transform 0.4s var(--ease-out);
        }
        .z-sidebar-header:hover .z-sidebar-avatar { transform: scale(1.05) rotate(2deg); }

        .z-sidebar-name {
            font-family: var(--font-label); font-size: 1.2rem; font-weight: 700;
            color: var(--white); margin-bottom: 4px; letter-spacing: 0.5px; line-height: 1.2;
        }

        .z-badge-member {
            background: rgba(212, 175, 55, 0.15); color: var(--gold-light);
            border: 1px solid rgba(212, 175, 55, 0.4); font-family: var(--font-label);
            font-size: 0.65rem; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; padding: 4px 14px; border-radius: 20px; display: inline-block;
        }

        .z-sidebar-menu { list-style: none; padding: 16px 0; margin: 0; }
        .z-sidebar-item { margin: 4px 16px; }

        .z-sidebar-link {
            display: flex; align-items: center; gap: 14px; padding: 12px 18px;
            font-family: var(--font-label); font-size: 0.9rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1.5px; color: var(--gray-600);
            text-decoration: none; border-radius: var(--radius-sm); transition: all 0.3s var(--ease-out); position: relative;
        }

        .z-sidebar-link i { font-size: 1.15rem; transition: transform 0.3s var(--ease-elastic); color: var(--gray-400); }
        .z-sidebar-link:hover { color: var(--green-deep); background-color: var(--gray-50); }
        .z-sidebar-link:hover i { transform: translateX(2px) scale(1.1); color: var(--green-mid); }

        .z-sidebar-link.active {
            color: var(--white); background: linear-gradient(90deg, var(--green-deep) 0%, var(--green-forest) 100%);
            box-shadow: 0 4px 14px rgba(15, 104, 48, 0.2);
        }
        .z-sidebar-link.active i { color: var(--gold); }
        .z-sidebar-link.active::after {
            content: ''; position: absolute; right: 14px; width: 6px; height: 6px;
            background-color: var(--gold); border-radius: 50%;
        }

        /* ==========================================
           8. NAVBAR PREMIUM STRUCTURE
           ========================================== */
        .top-strip {
            height: 4px; width: 100%; position: fixed; top: 0; z-index: 1060;
            background: linear-gradient(90deg, var(--green-deep) 0%, var(--gold) 50%, var(--green-light) 100%);
        }

        .navbar-premium {
            background: rgba(5, 28, 14, 0.96); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.18); padding: 0; margin-top: 4px;
            transition: all 0.4s var(--ease-out); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.15);
        }

        .navbar-premium .container { padding-top: 20px; padding-bottom: 20px; transition: all 0.4s var(--ease-out); }

        .navbar-premium.scrolled {
            background: rgba(5, 28, 14, 0.98); border-bottom-color: rgba(212, 175, 55, 0.35); box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .navbar-premium.scrolled .container { padding-top: 12px; padding-bottom: 12px; }

        .navbar-brand { text-decoration: none; line-height: 1; display: flex; flex-direction: column; }
        .brand-name {
            font-family: var(--font-display); font-size: 2.1rem; color: var(--white);
            letter-spacing: 3px; line-height: 0.9; transition: transform 0.3s;
        }
        .brand-name span { color: var(--gold); }
        .brand-tag {
            font-family: var(--font-body); font-size: 0.55rem; letter-spacing: 7.5px;
            text-transform: uppercase; color: rgba(212, 175, 55, 0.8); margin-top: 4px; font-weight: 600;
        }
        .navbar-brand:hover .brand-name { transform: scale(1.02); }

        .nav-link-custom {
            font-family: var(--font-label); font-weight: 600; font-size: 0.85rem;
            letter-spacing: 2px; text-transform: uppercase; color: rgba(255, 255, 255, 0.8) !important;
            padding: 8px 0 !important; margin: 0 16px; text-decoration: none; position: relative; transition: color 0.3s var(--ease-out);
        }
        .nav-link-custom::after {
            content: ''; position: absolute; bottom: -2px; left: 50%; transform: translateX(-50%);
            width: 0; height: 2px; background: var(--gold); transition: width 0.4s var(--ease-out);
        }
        .nav-link-custom:hover { color: var(--gold-light) !important; }
        .nav-link-custom.active { color: var(--white) !important; font-weight: 700; }
        .nav-link-custom:hover::after, .nav-link-custom.active::after { width: 100%; }

        .nav-icon-btn {
            width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: rgba(255, 255, 255, 0.85); font-size: 1.25rem; text-decoration: none; transition: all 0.3s var(--ease-elastic);
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.08); position: relative;
        }
        .nav-icon-btn:hover {
            background: var(--gold); color: var(--green-deep); border-color: var(--gold);
            transform: scale(1.08); box-shadow: var(--shadow-gold-lg);
        }

        .cart-badge {
            position: absolute; top: -4px; right: -4px; background: var(--gold); color: var(--green-deep);
            font-family: var(--font-label); font-size: 0.65rem; font-weight: 800; width: 18px; height: 18px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid var(--green-deep); line-height: 1;
        }

        .nav-divider { width: 1px; height: 26px; background: rgba(255, 255, 255, 0.15); margin: 0 10px; }

        .nav-admin-btn {
            font-family: var(--font-label); font-size: 0.78rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--gold) !important; text-decoration: none; border: 1.5px solid rgba(212, 175, 55, 0.5); padding: 9px 22px;
            border-radius: 4px; transition: all 0.3s var(--ease-out); display: inline-flex; align-items: center; gap: 8px; background: transparent;
        }
        .nav-admin-btn:hover {
            background: var(--gold); color: var(--green-deep) !important; border-color: var(--gold);
            box-shadow: var(--shadow-gold-lg); transform: translateY(-1px);
        }

        /* Nav User Dropdown Trigger */
        .nav-user-trigger {
            background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(212, 175, 55, 0.25); border-radius: 30px;
            padding: 4px 16px 4px 4px; display: flex; align-items: center; gap: 10px; color: var(--white);
            cursor: pointer; transition: all 0.3s var(--ease-out); font-family: var(--font-label); font-size: 0.85rem;
            font-weight: 600; text-transform: uppercase; letter-spacing: 1px;
        }
        .nav-user-trigger:hover, .nav-user-trigger[aria-expanded="true"] {
            border-color: var(--gold); background: rgba(212, 175, 55, 0.08); box-shadow: 0 0 15px rgba(212, 175, 55, 0.1);
        }
        .nav-user-avatar {
            width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 1.5px solid var(--gold); transition: transform 0.3s var(--ease-out);
        }
        .nav-user-trigger:hover .nav-user-avatar { transform: scale(1.05); }

        /* ==========================================
           9. PREMIUM GLASSMORPHIC ACCOUNT DROPDOWN
           ========================================== */
        .navbar-premium .dropdown-menu {
            background: rgba(5, 28, 14, 0.95); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(212, 175, 55, 0.3); border-radius: var(--radius-md); box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            padding: 12px; min-width: 230px; margin-top: 12px !important; opacity: 0; display: block; visibility: hidden;
            transform: translateY(12px) scale(0.98); transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); transform-origin: top right;
        }

        .navbar-premium .dropdown-menu.show { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }

        .navbar-premium .dropdown-item {
            font-family: var(--font-label); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.85); padding: 10px 16px; border-radius: var(--radius-sm); display: flex; align-items: center;
            gap: 12px; transition: all 0.25s var(--ease-out); background: transparent;
        }
        .navbar-premium .dropdown-item i { font-size: 1.1rem; color: var(--gold-light); transition: transform 0.25s; }
        .navbar-premium .dropdown-item:hover { color: var(--white); background-color: var(--green-forest); padding-left: 20px; }
        .navbar-premium .dropdown-item:hover i { transform: scale(1.15) translateX(1px); color: var(--white); }
        .navbar-premium .dropdown-item.text-danger { color: #fb7185 !important; }
        .navbar-premium .dropdown-item.text-danger i { color: #fb7185; }
        .navbar-premium .dropdown-item.text-danger:hover { background-color: #9f1239; color: var(--white) !important; }
        .navbar-premium .dropdown-item.text-danger:hover i { color: var(--white); }
        .navbar-premium .dropdown-divider { border-color: rgba(212, 175, 55, 0.2); margin: 8px 4px; }

        .navbar-toggler { border: none; padding: 6px; background: transparent; }
        .navbar-toggler:focus { box-shadow: none; outline: none; }
        .navbar-toggler-icon-custom { font-size: 1.8rem; color: var(--white); display: block; transition: transform 0.3s; }
        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon-custom { transform: rotate(90deg); color: var(--gold); }

        @media (max-width: 991px) {
            .navbar-premium .container { padding-top: 14px; padding-bottom: 14px; }
            .navbar-collapse {
                background: rgba(5, 28, 14, 0.98); backdrop-filter: blur(20px); margin-top: 14px;
                border-radius: var(--radius-md); padding: 24px; border: 1px solid rgba(212, 175, 55, 0.25); box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            }
            .nav-link-custom { margin: 0; padding: 12px 4px !important; border-bottom: 1px solid rgba(255, 255, 255, 0.06); }
            .nav-link-custom:last-child { border-bottom: none; }
            .nav-divider { display: none; }
            .navbar-premium .dropdown-menu {
                background: rgba(255, 255, 255, 0.04); border-color: rgba(212, 175, 55, 0.15); transform: none !important;
                opacity: 1 !important; visibility: visible !important; display: none; box-shadow: none; margin-top: 6px !important;
            }
            .navbar-premium .dropdown-menu.show { display: block; }
            .nav-user-trigger { width: 100%; justify-content: space-between; }
        }

        /* ==========================================
           10. STRUCTURE CONTENT HUB
           ========================================== */
        .main-wrapper { flex: 1; padding-top: calc(var(--navbar-height) + 40px); padding-bottom: 100px; }

        /* ==========================================
           11. ACCENTUATED FOOTER LAYOUT 
           ========================================== */
        .site-footer {
            background: var(--green-deep); color: var(--gray-400); border-top: 1px solid rgba(212, 175, 55, 0.25);
            padding: 80px 0 0; position: relative; overflow: hidden;
        }

        .site-footer::before, .site-footer::after { content: ''; position: absolute; border-radius: 50%; pointer-events: none; }
        .site-footer::before {
            width: 450px; height: 450px; background: radial-gradient(circle, rgba(212, 175, 55, 0.08) 0%, transparent 70%); top: -120px; right: -60px;
        }
        .site-footer::after {
            width: 350px; height: 350px; background: radial-gradient(circle, rgba(34, 197, 94, 0.06) 0%, transparent 70%); bottom: 40px; left: -80px;
        }

        .footer-inner { position: relative; z-index: 2; }

        .footer-brand-name {
            font-family: var(--font-display); font-size: 2.6rem; color: var(--white);
            letter-spacing: 3px; line-height: 0.9; text-decoration: none; display: inline-block;
        }
        .footer-brand-name span { color: var(--gold); }
        .footer-brand-sub {
            font-family: var(--font-body); font-size: 0.55rem; letter-spacing: 9px;
            text-transform: uppercase; color: rgba(212, 175, 55, 0.65); display: block; margin-top: 5px; font-weight: 600;
        }
        .footer-tagline { font-size: 0.92rem; line-height: 1.9; font-weight: 300; color: #94a3b8; margin-top: 24px; max-width: 320px; }

        .footer-socials { display: flex; gap: 12px; margin-top: 32px; }
        .footer-social-btn {
            width: 42px; height: 42px; border-radius: 50%; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--gray-400); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; text-decoration: none; transition: all 0.3s var(--ease-elastic);
        }
        .footer-social-btn:hover {
            background: var(--gold); border-color: var(--gold); color: var(--green-deep);
            transform: translateY(-5px) scale(1.05); box-shadow: var(--shadow-gold-lg);
        }

        .footer-col-title {
            font-family: var(--font-label); font-size: 0.85rem; font-weight: 800; letter-spacing: 3px; text-transform: uppercase;
            color: var(--white); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 2px solid rgba(212, 175, 55, 0.25); position: relative;
        }
        .footer-col-title::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 35px; height: 2px; background-color: var(--gold); }

        .footer-link-list { list-style: none; padding: 0; margin: 0; }
        .footer-link-list li { margin-bottom: 14px; }
        .footer-link-list a {
            font-size: 0.9rem; color: #cbd5e1; text-decoration: none; font-weight: 400; display: inline-flex; align-items: center; gap: 8px; transition: all 0.25s var(--ease-out);
        }
        .footer-link-list a .arrow { font-size: 0.65rem; color: var(--gold); opacity: 0; transform: translateX(-6px); transition: all 0.25s var(--ease-out); }
        .footer-link-list a:hover { color: var(--gold-light); transform: translateX(6px); }
        .footer-link-list a:hover .arrow { opacity: 1; transform: translateX(0); }

        .footer-contact-row { display: flex; align-items: flex-start; gap: 16px; margin-bottom: 22px; font-size: 0.9rem; }
        .footer-contact-icon {
            width: 36px; height: 36px; border-radius: 50%; background: rgba(212, 175, 55, 0.12); display: flex; align-items: center;
            justify-content: center; color: var(--gold); font-size: 1rem; flex-shrink: 0; margin-top: 2px; border: 1px solid rgba(212, 175, 55, 0.2);
        }
        .footer-contact-label {
            font-family: var(--font-label); font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase;
            color: var(--gold-light); font-weight: 700; display: block; margin-bottom: 4px;
        }
        .footer-contact-val { color: #cbd5e1; font-weight: 300; line-height: 1.6; }

        /* Payment Icons Visual Section */
        .footer-payments-section { margin-top: 24px; }
        .footer-payments-title { font-family: var(--font-label); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.6); margin-bottom: 12px; }
        .footer-payments-grid { display: flex; flex-wrap: wrap; gap: 8px; }
        .footer-pay-card {
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 4px; padding: 6px 12px;
            font-family: var(--font-label); font-size: 0.65rem; font-weight: 800; color: rgba(255,255,255,0.7); letter-spacing: 1px;
            text-transform: uppercase; display: flex; align-items: center; justify-content: center; height: 28px; transition: all 0.3s;
        }
        .footer-pay-card i { font-size: 1.1rem; margin-right: 4px; }
        .footer-pay-card:hover { background: rgba(255,255,255,0.1); color: var(--white); border-color: rgba(212,175,55,0.3); }

        .footer-bottom { border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 28px 0; margin-top: 60px; font-size: 0.82rem; font-weight: 300; color: rgba(255, 255, 255, 0.4); }
        .footer-bottom a { color: rgba(255, 255, 255, 0.55); text-decoration: none; transition: color 0.2s; }
        .footer-bottom a:hover { color: var(--gold); }
        .footer-gold-line { width: 45px; height: 3px; background: var(--gold); margin-bottom: 24px; border-radius: 2px; }

        /* ==========================================
           12. RESPONSIVENESS (NO COLLISION)
           ========================================== */
        @media (max-width: 1199px) {
            :root { --navbar-height: 85px; }
            .brand-name { font-size: 1.9rem; }
        }
        @media (max-width: 991px) {
            .main-wrapper { padding-top: calc(var(--navbar-height) + 20px); padding-bottom: 70px; }
            .site-footer { padding-top: 60px; }
            .footer-bottom { margin-top: 40px; }
        }
        @media (max-width: 575px) {
            .brand-name { font-size: 1.65rem; }
            .brand-tag { letter-spacing: 5px; }
            .z-btn { padding: 12px 24px; width: 100%; }
            .footer-brand-name { font-size: 2.2rem; }
            .footer-payments-grid { gap: 6px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="top-strip"></div>

    <nav class="navbar navbar-expand-lg navbar-premium fixed-top" id="mainNavbar">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-name">ZULFI<span>EKA</span></span>
                <span class="brand-tag">Collection</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-grid-3x3-gap navbar-toggler-icon-custom"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->routeIs('produk.publik') ? 'active' : '' }}" href="{{ route('produk.publik') }}">Koleksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                    </li>
                </ul>

                <div class="d-flex align-items-lg-center gap-3 mt-4 mt-lg-0">
                    <a href="{{ route('cart.index') }}" class="nav-icon-btn" title="Keranjang Belanja">
                        <i class="bi bi-handbag"></i>
                        <span class="cart-badge">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </a>

                    <div class="nav-divider"></div>

                    @guest
                        <a href="{{ route('login') }}" class="nav-admin-btn">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="nav-admin-btn">
                            <i class="bi bi-person-plus"></i>
                            Register
                        </a>
                    @endguest

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('dashboard') }}" class="nav-admin-btn">
                                <i class="bi bi-speedometer2"></i>
                                Dashboard
                            </a>
                        @else
                            <div class="dropdown">
                                <div class="nav-user-trigger dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" id="userMenuButton">
                                    @if(auth()->user()->photo)
                                        <img src="{{ asset(auth()->user()->photo) }}" alt="Foto Profil {{ auth()->user()->name }}" class="nav-user-avatar">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0f6830&color=fff&size=128" alt="Avatar {{ auth()->user()->name }}" class="nav-user-avatar">
                                    @endif
                                    <span class="d-none d-xl-inline">{{ auth()->user()->name }}</span>
                                </div>

                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuButton">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('user.dashboard') }}">
                                            <i class="bi bi-columns-gap"></i>
                                            Dashboard Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('orders.index') }}">
                                            <i class="bi bi-box-seam"></i>
                                            Pesanan Saya
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                                            @csrf
                                            <button class="dropdown-item text-danger" type="submit">
                                                <i class="bi bi-box-arrow-left"></i>
                                                Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

        </div>
    </nav>

    <main class="main-wrapper container animate-fade-up">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="row g-5">

                <div class="col-lg-4 col-md-12">
                    <a href="{{ route('home') }}" class="footer-brand-name">ZULFI<span>EKA</span></a>
                    <span class="footer-brand-sub">Collection</span>
                    <p class="footer-tagline">
                        Revolusi pakaian aktif pria dan wanita. Memadukan keunggulan tekstil premium dengan desain yang menunjang mobilitas tinggi dan estetika gaya harian Anda.
                    </p>
                    <div class="footer-socials">
                        <a href="#" class="footer-social-btn" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="footer-social-btn" title="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="footer-social-btn" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="footer-social-btn" title="Youtube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-6">
                    <div class="footer-gold-line"></div>
                    <h6 class="footer-col-title">Kategori</h6>
                    <ul class="footer-link-list">
                        <li><a href="{{ route('produk.publik') }}"><i class="bi bi-chevron-right arrow"></i> Celana Sport</a></li>
                        <li><a href="{{ route('produk.publik') }}"><i class="bi bi-chevron-right arrow"></i> Celana Cargo</a></li>
                        <li><a href="{{ route('produk.publik') }}"><i class="bi bi-chevron-right arrow"></i> Jogger Pants</a></li>
                        <li><a href="{{ route('produk.publik') }}"><i class="bi bi-chevron-right arrow"></i> Casual Wear</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-4 col-6">
                    <div class="footer-gold-line"></div>
                    <h6 class="footer-col-title">Bantuan</h6>
                    <ul class="footer-link-list">
                        @auth
                            <li><a href="{{ route('cart.index') }}"><i class="bi bi-chevron-right arrow"></i> Keranjang</a></li>
                        @endauth
                        @guest
                            <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right arrow"></i> Keranjang</a></li>
                        @endguest
                        <li><a href="{{ route('kontak') }}"><i class="bi bi-chevron-right arrow"></i> Kontak Kami</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right arrow"></i> Panduan Ukuran</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-4 col-12">
                    <div class="footer-gold-line"></div>
                    <h6 class="footer-col-title">Layanan Pelanggan</h6>

                    <div class="footer-contact-row">
                        <div class="footer-contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <span class="footer-contact-label">Lokasi</span>
                            <span class="footer-contact-val">Dusun 1, Kec. Nalumsari<br>Kab. Jepara, Jawa Tengah</span>
                        </div>
                    </div>

                    <div class="footer-contact-row">
                        <div class="footer-contact-icon"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <span class="footer-contact-label">Telepon / WA</span>
                            <span class="footer-contact-val">+62 812-3456-7890</span>
                        </div>
                    </div>

                    <div class="footer-contact-row">
                        <div class="footer-contact-icon"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <span class="footer-contact-label">Email</span>
                            <span class="footer-contact-val">hello@zulfiekacollection.com</span>
                        </div>
                    </div>

                    <div class="footer-payments-section">
                        <div class="footer-payments-title">Metode Pembayaran Aman</div>
                        <div class="footer-payments-grid">
                            <div class="footer-pay-card"><i class="bi bi-credit-card-2-front"></i> Visa</div>
                            <div class="footer-pay-card"><i class="bi bi-credit-card"></i> Mastercard</div>
                            <div class="footer-pay-card"><i class="bi bi-bank"></i> Transfer Bank</div>
                            <div class="footer-pay-card"><i class="bi bi-wallet2"></i> E-Wallet</div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} ZulfiEka Collection. Hak Cipta Dilindungi.</span>
                <span>Engineered with <i class="bi bi-heart-fill" style="color: var(--gold); font-size: 0.7rem; vertical-align: middle;"></i> for active living.</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Premium Dynamic Navbar Scroll Animation
            const navbar = document.getElementById('mainNavbar');
            const handleScroll = () => {
                if (window.scrollY > 30) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            };
            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll();

            // 2. Hardware Accelerated Ripple Effect for Buttons (.z-btn)
            const buttons = document.querySelectorAll('.z-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const ripple = document.createElement('span');
                    ripple.className = 'z-ripple';
                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;
                    
                    const oldRipple = this.querySelector('.z-ripple');
                    if (oldRipple) oldRipple.remove();
                    
                    this.appendChild(ripple);
                });
            });

            // 3. Automated Profile Avatar File Input Previewer
            const bodyElement = document.body;
            bodyElement.addEventListener('change', function(e) {
                if (e.target && e.target.classList.contains('z-avatar-input')) {
                    const input = e.target;
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            let targetSelector = input.getAttribute('data-preview-target');
                            let previewImage = targetSelector ? document.querySelector(targetSelector) : null;
                            
                            if (!previewImage) {
                                const wrapper = input.closest('.z-avatar-uploader-container');
                                if (wrapper) {
                                    previewImage = wrapper.querySelector('.z-avatar-preview');
                                }
                            }
                            
                            if (previewImage) {
                                previewImage.src = event.target.result;
                                previewImage.style.transform = 'scale(1.05)';
                                setTimeout(() => {
                                    previewImage.style.transform = 'scale(1)';
                                }, 400);
                            }
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            });
            
            // Allow clicking the avatar wrapper to open file dialogue
            bodyElement.addEventListener('click', function(e) {
                const avatarWrapper = e.target.closest('.z-avatar-wrapper');
                if (avatarWrapper) {
                    const container = avatarWrapper.closest('.z-avatar-uploader-container');
                    if (container) {
                        const fileInput = container.querySelector('.z-avatar-input');
                        if (fileInput) {
                            fileInput.click();
                        }
                    }
                }
            });
        });
    </script>

    @stack('scripts')

</body>
</html>