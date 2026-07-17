<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | ZulfiEka Collection</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-deep:     #061f10;
            --green-forest:   #15803d;
            --green-mid:      #1a9e4e;
            --green-light:    #22c55e;
            --green-pale:     #f0fdf4;
            --gold:           #d4af37;
            --gold-light:     #e8cc6a;
            --gold-dark:      #a8891f;
            --white:          #ffffff;
            --off-white:      #f8fafc;
            --gray-100:       #f1f5f9;
            --gray-400:       #94a3b8;
            --gray-600:       #475569;
            --dark:           #061f10;
            --font-display:   'Bebas Neue', sans-serif;
            --font-label:     'Barlow Condensed', sans-serif;
            --font-body:      'Inter', sans-serif;
            --ease-out:       cubic-bezier(0.16, 1, 0.3, 1);
            --shadow-sm:      0 2px 8px rgba(0,0,0,0.06);
            --shadow-md:      0 8px 28px rgba(21,128,61,0.12);
            --shadow-gold:    0 6px 20px rgba(212,175,55,0.3);
            --shadow-card:    0 20px 50px rgba(6,31,16,0.08);
        }

        *, *::before, *::after { 
            box-sizing: border-box; 
        }

        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
        }

        body {
            font-family: var(--font-body) !important;
            background-color: #f0f7f2 !important;
            background-image: radial-gradient(circle, rgba(21, 128, 61, 0.08) 1px, transparent 1px) !important;
            background-size: 20px 20px !important;
            color: var(--gray-600) !important;
        }

        .register-container-wrapper {
            width: 100%;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* PENGUNCIAN LAYOUT DESKTOP FIT TO SCREEN */
        @media (min-width: 992px) {
            html, body {
                overflow: hidden !important;
            }
            .register-container-wrapper {
                height: 100vh;
                padding: 0;
            }
        }

        /* RESPONSIVITAS UNTUK LAYAR MONITOR VERTIDAL PENDEK */
        @media (min-width: 992px) and (max-height: 680px) {
            .login-wrapper {
                transform: scale(0.92);
                transform-origin: center center;
            }
        }

        @media (max-width: 991px) {
            html, body {
                overflow: auto !important;
            }
            .register-container-wrapper {
                height: auto;
                min-height: 100vh;
                padding: 20px 0;
            }
        }

        .top-strip {
            height: 4px;
            width: 100%;
            background: linear-gradient(90deg, var(--green-deep) 0%, var(--gold) 50%, var(--green-forest) 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1035;
        }

        .login-wrapper {
            width: 100%;
            max-width: 640px; /* Diperkecil proporsional dari 720px (~11% reduction) agar tidak mendominasi layar */
            padding: 0 15px;
        }

        .login-card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid rgba(21, 128, 61, 0.1);
            box-shadow: 0 20px 50px rgba(6, 31, 16, 0.1);
            overflow: hidden;
            position: relative;
            width: 100%;
            transition: all 0.4s ease;
        }

        .login-card:hover {
            box-shadow: 0 25px 60px rgba(6, 31, 16, 0.15);
        }

        .login-header {
            background: linear-gradient(135deg, var(--green-deep) 0%, #0a2a1a 50%, #061f10 100%);
            color: var(--white);
            padding: 13px 24px; /* Padding header diperkecil agar lebih compact */
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -15%;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            pointer-events: none;
        }

        .login-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 120px;
            height: 120px;
            background: rgba(212, 175, 55, 0.05);
            border-radius: 50%;
            pointer-events: none;
        }

        .login-logo {
            font-family: var(--font-display);
            font-size: 2.1rem; /* Ukuran teks logo diperkecil dari 2.4rem */
            letter-spacing: 3px;
            line-height: 1;
            position: relative;
            z-index: 1;
            margin-bottom: 3px;
        }

        .login-logo span {
            color: var(--gold);
        }

        .login-badge {
            font-family: var(--font-label);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--gold);
            font-size: 0.65rem; /* Diperkecil dari 0.7rem */
            letter-spacing: 2.5px;
            text-transform: uppercase;
            font-weight: 700;
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.1);
            padding: 3px 12px; /* Padding badge disesuaikan */
            border-radius: 20px;
        }

        .login-card .card-body {
            padding: 16px 26px; /* Padding area body dikurangi agar compact */
        }

        .form-label {
            font-family: var(--font-label);
            font-size: 0.68rem; /* Ukuran label diperkecil dari 0.75rem */
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--green-deep);
            margin-bottom: 4px; /* Jarak label ke input lebih rapat */
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-label i {
            color: var(--gold);
            font-size: 0.85rem; /* Ikon label disesuaikan */
        }

        .form-control {
            font-family: var(--font-body);
            border-radius: 10px;
            border: 2px solid rgba(21, 128, 61, 0.15);
            padding: 9px 14px; /* Tinggi dan padding input diperkecil */
            background: #f9fbf9;
            font-size: 0.85rem; /* Ukuran teks input disesuaikan dari 0.93rem */
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--green-forest);
            box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
            background: var(--white);
            outline: none;
        }

        .form-control::placeholder {
            color: #9ca3af;
            font-size: 0.78rem; /* Placeholder disesuaikan dari 0.85rem */
        }

        .btn-login-custom {
            font-family: var(--font-label);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.75rem; /* Teks tombol diperkecil dari 0.82rem */
            background: linear-gradient(135deg, var(--green-forest) 0%, #059669 100%);
            color: var(--white);
            border: none;
            padding: 10px 24px; /* Tinggi tombol dibuat lebih ramping */
            border-radius: 10px;
            transition: all 0.3s var(--ease-out);
            position: relative;
            overflow: hidden;
            margin-top: 2px;
            width: 100%;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(21, 128, 61, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-login-custom::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-login-custom:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-login-custom:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(21, 128, 61, 0.35);
        }

        .btn-login-custom i,
        .btn-login-custom span {
            position: relative;
            z-index: 1;
        }

        .btn-login-custom i {
            font-size: 1rem;
            transition: transform 0.3s ease;
        }

        .btn-login-custom:hover i {
            transform: translateX(4px);
        }

        .btn-back-custom {
            font-family: var(--font-label);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.72rem; /* Diperkecil dari 0.78rem */
            background: transparent;
            color: var(--green-deep);
            border: 2px solid var(--green-forest);
            padding: 9px 24px; /* Tinggi tombol outline disesuaikan */
            border-radius: 10px;
            transition: all 0.3s var(--ease-out);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 5px;
            width: 100%;
        }

        .btn-back-custom:hover {
            background: var(--green-forest);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(21, 128, 61, 0.2);
        }

        .btn-back-custom i {
            font-size: 0.95rem;
            transition: transform 0.3s ease;
        }

        .btn-back-custom:hover i {
            transform: translateX(-4px);
        }

        .alert-custom {
            border-radius: 10px;
            padding: 8px 14px; /* Padding alert diperkecil agar lebih ringkas */
            font-weight: 500;
            font-size: 0.78rem; /* Teks alert diperkecil dari 0.85rem */
            margin-bottom: 10px; /* Jarak alert dikurangi */
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger-custom {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-danger-custom i {
            color: #ef4444;
            font-size: 0.9rem;
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 8px 0; /* Jarak divider dikompres dari 10px */
        }

        .login-divider::before,
        .login-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(21, 128, 61, 0.2), transparent);
        }

        .login-divider span {
            font-family: var(--font-label);
            font-size: 0.62rem; /* Ukuran teks divider diperkecil */
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #9ca3af;
            font-weight: 600;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeUp 0.8s var(--ease-out) forwards; }

        @media (max-width: 576px) {
            .login-wrapper {
                max-width: 100%;
            }

            .login-card .card-body {
                padding: 16px 16px;
            }

            .login-header {
                padding: 12px 16px;
            }

            .login-logo {
                font-size: 1.9rem;
            }

            .btn-login-custom,
            .btn-back-custom {
                padding: 10px 16px;
                font-size: 0.74rem;
            }
        }
    </style>
</head>
<body>

    <div class="top-strip"></div>

    <div class="register-container-wrapper">
        <div class="login-wrapper animate-fade-up">
            <div class="card login-card">
                
                <div class="login-header">
                    <div class="login-logo">
                        ZULFIEKA <span>COLLECTION</span>
                    </div>
                    <div class="login-badge">
                        <i class="bi bi-person-plus-fill"></i> REGISTER ACCOUNT
                    </div>
                </div>

                <div class="card-body">
                    
                    <div class="alert-custom alert-danger-custom">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-triangle-fill mt-0.5"></i>
                            <div>
                                <span class="fw-bold d-block mb-0.5">Pendaftaran Gagal:</span>
                                <ul class="mb-0 ps-3" style="list-style-type: disc;">
                                    <li>Email sudah digunakan.</li>
                                    <li>Konfirmasi password tidak cocok.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-person-fill"></i> Nama Lengkap
                                </label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    class="form-control" 
                                    placeholder="Masukkan nama lengkap Anda" 
                                    required
                                    value="">
                        </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-envelope-fill"></i> Email Address
                                </label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    class="form-control" 
                                    placeholder="nama@zulfieka.com" 
                                    required
                                    value="">
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-lock-fill"></i> Password
                                </label>
                                <input 
                                    type="password" 
                                    name="password" 
                                    class="form-control" 
                                    placeholder="Masukkan password Anda" 
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-shield-lock-fill"></i> Konfirmasi Password
                                </label>
                                <input 
                                    type="password" 
                                    name="password_confirmation" 
                                    class="form-control" 
                                    placeholder="Ulangi password Anda" 
                                    required>
                            </div>
                        </div>

                        <button type="submit" class="btn-login-custom">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>Daftar Sekarang</span>
                        </button>
                    </form>

                    <div class="text-center mt-2" style="font-size: 0.80rem;">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" style="color: var(--green-forest); font-weight: 600; text-decoration: none;">
                            Login di sini
                        </a>
                    </div>

                    <div class="login-divider">
                        <span>atau</span>
                    </div>

                    <a href="{{ route('login') }}" class="btn-back-custom">
                        <i class="bi bi-arrow-left"></i> Kembali ke Login
                    </a>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>