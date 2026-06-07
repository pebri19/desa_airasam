<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Desa Air Asam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- PALET WARNA "AIR ASAM" TETAP DIPERTAHANKAN --- */
        :root {
            --primary: #2A9D8F;   /* Teal Segar (Warna Air Sungai) */
            --dark: #264653;      /* Biru Gelap (Teks/Sidebar) */
            --accent: #E9C46A;    /* Kuning Soft (Unsur Asam) */
            --bg-soft: #F0F7F4;   /* Mint Cream (Background Adem) */
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            background-color: var(--bg-soft);
            color: var(--dark);
            overflow-x: hidden;
            background-image: radial-gradient(circle at 10% 20%, rgba(42, 157, 143, 0.05) 0%, transparent 20%), 
                              radial-gradient(circle at 90% 80%, rgba(233, 196, 106, 0.08) 0%, transparent 20%);
        }

        /* NAVBAR MODERN (Efek Kaca / Glassmorphism) */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%; 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px); /* Efek blur background */
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(42, 157, 143, 0.08); 
            position: fixed; width: 100%; top: 0; z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .logo {
            font-size: 24px; font-weight: 800; color: var(--primary);
            text-decoration: none; display: flex; align-items: center; gap: 10px;
            letter-spacing: -0.5px;
        }
        
        /* Ikon Daun dengan animasi goyang tipis */
        .logo i { color: var(--accent); font-size: 28px; transition: 0.3s; }
        .logo:hover i { transform: rotate(15deg) scale(1.1); }

        .nav-buttons { display: flex; gap: 15px; align-items: center; }

        /* TOMBOL UMUM */
        .btn {
            padding: 10px 25px; border-radius: 50px; text-decoration: none;
            font-size: 14px; font-weight: 600; transition: all 0.3s ease;
        }
        
        /* Tombol Login (Outline) */
        .btn-login {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }
        .btn-login:hover {
            background: var(--primary); color: var(--white);
            box-shadow: 0 5px 15px rgba(42, 157, 143, 0.3);
            transform: translateY(-2px);
        }

        /* Tombol Daftar (Solid) */
        .btn-daftar {
            background-color: var(--primary); color: var(--white);
            border: 2px solid var(--primary);
            box-shadow: 0 4px 15px rgba(42, 157, 143, 0.3);
        }
        .btn-daftar:hover {
            background-color: var(--dark); border-color: var(--dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(38, 70, 83, 0.4);
        }

        /* HERO SECTION (Tengah & Elegan) */
        .hero {
            min-height: 100vh; display: flex; flex-direction: column;
            justify-content: center; align-items: center; text-align: center;
            padding: 120px 20px 60px 20px; /* Padding atas untuk navbar */
            position: relative;
            z-index: 1;
        }

        .hero-content {
            animation: fadeUp 1s ease-out;
            max-width: 800px;
        }

        .hero h1 {
            font-size: 56px; font-weight: 800; color: var(--dark);
            margin-bottom: 20px; line-height: 1.15; letter-spacing: -1px;
        }
        
        /* Highlight Text Desa Air Asam */
        .hero h1 span {
            color: var(--primary); position: relative; display: inline-block;
        }
        
        /* Garis bawah lengkung modern */
        .hero h1 span::after {
            content: ''; display: block; width: 100%; height: 12px;
            background: var(--accent); opacity: 0.5;
            position: absolute; bottom: 8px; left: 0; z-index: -1;
            border-radius: 10px; transform: skewX(-15deg);
        }

        .hero p {
            font-size: 18px; color: #5a7380;
            margin-bottom: 50px; max-width: 600px; margin-inline: auto;
            line-height: 1.6;
        }

        /* --- KARTU AKSI INTERAKTIF (Ganti Tombol Biasa) --- */
        .action-cards {
            display: flex; gap: 30px; justify-content: center; flex-wrap: wrap;
        }

        .action-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 35px 30px; 
            border-radius: 24px; 
            text-decoration: none; color: var(--dark);
            box-shadow: 0 10px 40px rgba(42, 157, 143, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Efek membal */
            width: 280px; text-align: left;
            border: 1px solid rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 5px; height: 100%;
            transition: 0.3s;
        }
        .card-login::before { background: var(--primary); }
        .card-register::before { background: var(--accent); }

        .action-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(42, 157, 143, 0.15);
        }

        .icon-wrapper {
            width: 65px; height: 65px; border-radius: 18px; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 28px; margin-bottom: 25px; transition: 0.3s;
        }
        .card-login .icon-wrapper { background: #e0f2f1; color: var(--primary); }
        .card-register .icon-wrapper { background: #fef6e4; color: var(--accent); }

        .action-card:hover .icon-wrapper { transform: scale(1.1); }

        .action-card h3 { font-size: 22px; margin-bottom: 8px; font-weight: 700; }
        .action-card p { font-size: 14px; color: #7f97a3; margin: 0; line-height: 1.5; }

        /* Dekorasi "Blob" (Bercak air Animasi) */
        .blob {
            position: absolute; border-radius: 50%; z-index: 0; filter: blur(80px);
            animation: float 8s ease-in-out infinite;
        }
        .blob-1 { top: 10%; left: -5%; width: 400px; height: 400px; background: rgba(233, 196, 106, 0.15); }
        .blob-2 { bottom: -10%; right: -5%; width: 500px; height: 500px; background: rgba(42, 157, 143, 0.15); animation-delay: -4s; }

        /* KEYFRAMES ANIMASI */
        @keyframes float {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* --- RESPONSIVE DESIGN UNTUK HP & TABLET --- */
        @media (max-width: 992px) {
            .hero h1 { font-size: 46px; }
            .navbar { padding: 15px 5%; }
        }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 15px; padding: 20px; }
            .nav-buttons { width: 100%; justify-content: center; }
            .hero { padding-top: 140px; }
            .hero h1 { font-size: 36px; }
            .hero p { font-size: 15px; margin-bottom: 30px; }
            
            .action-cards { flex-direction: column; align-items: center; gap: 20px; }
            .action-card { width: 100%; max-width: 320px; text-align: center; padding: 30px 20px; }
            .action-card::before { width: 100%; height: 5px; top: 0; left: 0; } /* Garis pindah ke atas di HP */
            .icon-wrapper { margin: 0 auto 20px auto; }
        }
        
        @media (max-width: 480px) {
            .hero h1 { font-size: 32px; }
            .btn { padding: 10px 20px; font-size: 13px; }
        }
    </style>
</head>
<body>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <nav class="navbar">
        <a href="#" class="logo">
            <i class="fas fa-leaf"></i> Air Asam
        </a>
        <div class="nav-buttons">
            <a href="<?= base_url('login') ?>" class="btn btn-login">Login Masuk</a>
            <a href="<?= base_url('register') ?>" class="btn btn-daftar">Daftar Akun</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Sistem Presensi Digital<br><span>Desa Air Asam</span></h1>
            <p>Wujudkan pelayanan desa yang prima, disiplin, dan transparan melalui sistem pencatatan kehadiran terpadu nan modern.</p>
            
            <div class="action-cards">
                
                <a href="<?= base_url('login') ?>" class="action-card card-login">
                    <div class="icon-wrapper">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <h3>Login Presensi</h3>
                    <p>Masuk ke dashboard untuk melakukan absensi dan kelola data.</p>
                </a>

                <a href="<?= base_url('register') ?>" class="action-card card-register">
                    <div class="icon-wrapper">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Registrasi Akun</h3>
                    <p>Daftarkan diri Anda sebagai Perangkat Desa Air Asam baru.</p>
                </a>

            </div>
        </div>
    </section>

</body>
</html>