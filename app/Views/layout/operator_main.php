<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Operator - Air Asam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* TEMA TEAL MODERN */
        :root { --primary: #2A9D8F; --dark: #264653; --bg: #F0F7F4; --white: #ffffff; }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body { display: flex; background-color: var(--bg); min-height: 100vh; overflow-x: hidden; }

        /* SIDEBAR RESPONSIVE */
        .sidebar { 
            width: 260px; 
            background-color: var(--white); 
            box-shadow: 4px 0 15px rgba(0,0,0,0.05); 
            padding: 20px; 
            display: flex; 
            flex-direction: column; 
            position: fixed; 
            height: 100vh; 
            z-index: 1100; 
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            border-right: 1px solid #e0e0e0; 
        }
        
        .brand { 
            font-size: 22px; 
            font-weight: 700; 
            color: var(--primary); 
            margin-bottom: 30px; 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
        }

        .menu-list { display: flex; flex-direction: column; flex-grow: 1; overflow-y: auto; }

        .menu-item { 
            text-decoration: none; 
            color: #555; 
            padding: 14px 18px; 
            margin-bottom: 5px; 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            font-size: 14px; 
            transition: 0.3s; 
            font-weight: 500; 
        }
        
        .menu-item i { width: 20px; text-align: center; font-size: 18px; }
        .menu-item:hover { background-color: #eaf6f5; color: var(--primary); transform: translateX(5px); }
        
        .menu-item.active { 
            background-color: var(--primary); 
            color: var(--white); 
            box-shadow: 0 4px 12px rgba(42, 157, 143, 0.3); 
        }

        .logout-btn { 
            margin-top: 20px; 
            background-color: #fff1f0; 
            color: #e74c3c; 
            border: 1px solid #ffccc7;
        }
        .logout-btn:hover { background-color: #ffccc7; color: #cf1322; }
        
        /* CONTENT AREA */
        .content { 
            flex: 1; 
            margin-left: 260px; 
            padding: 30px; 
            width: 100%; 
            transition: 0.4s ease; 
            min-height: 100vh;
        }

        /* HEADER MOBILE */
        .mobile-header { 
            display: none; 
            background: var(--white);
            padding: 15px 20px;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin: -30px -30px 20px -30px;
        }

        .btn-toggle-menu { font-size: 22px; color: var(--dark); cursor: pointer; }

        .overlay { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.4); 
            backdrop-filter: blur(3px);
            z-index: 1050; 
        }

        .btn-back-dashboard { 
            display: inline-flex; 
            align-items: center; 
            gap: 8px; 
            text-decoration: none; 
            color: #666; 
            font-weight: 600; 
            font-size: 13px; 
            margin-bottom: 20px; 
            padding: 10px 20px; 
            background: white; 
            border-radius: 50px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .btn-back-dashboard:hover { background: var(--primary); color: white; }

        /* RESPONSIVE BREAKPOINTS */
        @media (max-width: 992px) {
            .sidebar { width: 240px; }
            .content { margin-left: 240px; }
        }

        @media (max-width: 768px) {
            .sidebar { left: -280px; width: 280px; }
            .sidebar.open { left: 0; }
            .overlay.open { display: block; }
            .content { margin-left: 0; padding: 20px; }
            .mobile-header { display: flex; }
            #close-btn { display: block !important; }
        }

        /* Perbaikan Tabel agar bisa scroll di HP */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            background: white;
            border-radius: 15px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="overlay" onclick="toggleMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <div class="brand">
            <span><i class="fas fa-leaf"></i> Air Asam</span> 
            <i class="fas fa-times" onclick="toggleMenu()" style="cursor: pointer; display: none; color: #888;" id="close-btn"></i>
        </div>
        
        <div class="menu-list">
            <?php $uri = service('uri'); ?>
            <a href="<?= base_url('operator/dashboard') ?>" class="menu-item <?= ($uri->getSegment(2) == 'dashboard') ? 'active' : '' ?>"><i class="fas fa-home"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('operator/presensi_manual') ?>" class="menu-item <?= ($uri->getSegment(2) == 'presensi_manual') ? 'active' : '' ?>"><i class="fas fa-edit"></i> <span>Presensi Manual</span></a>
            <a href="<?= base_url('operator/data_perangkat') ?>" class="menu-item <?= ($uri->getSegment(2) == 'data_perangkat') ? 'active' : '' ?>"><i class="fas fa-users"></i> <span>Data Perangkat</span></a>
            <a href="<?= base_url('operator/qrcode') ?>" class="menu-item <?= ($uri->getSegment(2) == 'qrcode') ? 'active' : '' ?>"><i class="fas fa-qrcode"></i> <span>Kode QR</span></a>
            <a href="<?= base_url('operator/scan_saya') ?>" class="menu-item <?= ($uri->getSegment(2) == 'scan_saya') ? 'active' : '' ?>"><i class="fas fa-camera"></i> <span>Scan Absen Saya</span></a>
            <a href="<?= base_url('operator/setting_lokasi') ?>" class="menu-item <?= ($uri->getSegment(2) == 'setting_lokasi') ? 'active' : '' ?>"><i class="fas fa-map-marked-alt"></i> <span>Setting Lokasi</span></a>
            <a href="<?= base_url('operator/laporan') ?>" class="menu-item <?= ($uri->getSegment(2) == 'laporan') ? 'active' : '' ?>"><i class="fas fa-file-pdf"></i> <span>Laporan Presensi</span></a>
        </div>

        <a href="<?= base_url('logout') ?>" class="menu-item logout-btn"><i class="fas fa-sign-out-alt"></i> <span>Keluar Sistem</span></a>
    </div>

    <div class="content">
        <div class="mobile-header">
            <i class="fas fa-bars btn-toggle-menu" onclick="toggleMenu()"></i>
            <span style="font-weight: 700; font-size: 18px; color: #2A9D8F;">Desa Air Asam</span>
            <i class="fas fa-user-circle" style="font-size: 24px; color: #ccc;"></i>
        </div>

        <?php if($uri->getSegment(2) != 'dashboard') : ?>
            <a href="<?= base_url('operator/dashboard') ?>" class="btn-back-dashboard"><i class="fas fa-arrow-left"></i> Dashboard</a>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <script>
        function toggleMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.overlay');
            const closeBtn = document.getElementById('close-btn');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
            
            if (window.innerWidth <= 768) {
                closeBtn.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
            }
        }
    </script>
</body>
</html>