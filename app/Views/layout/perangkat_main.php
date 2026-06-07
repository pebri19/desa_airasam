<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Area Perangkat Desa - Air Asam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root { --primary: #2A9D8F; --dark: #264653; --bg: #F0F7F4; --white: #ffffff; }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body { display: flex; background-color: var(--bg); min-height: 100vh; overflow-x: hidden; }

        /* SIDEBAR UNTUK USER */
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
            font-size: 20px; 
            font-weight: 700; 
            color: var(--primary); 
            margin-bottom: 30px; 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
        }

        .menu-list { display: flex; flex-direction: column; flex-grow: 1; }

        .menu-item { 
            text-decoration: none; 
            color: #555; 
            padding: 14px 18px; 
            margin-bottom: 8px; 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            font-size: 15px; 
            transition: 0.3s; 
            font-weight: 500; 
        }
        
        .menu-item i { width: 22px; text-align: center; font-size: 18px; }
        .menu-item:hover { background-color: #eaf6f5; color: var(--primary); }
        
        .menu-item.active { 
            background-color: var(--primary); 
            color: var(--white); 
            box-shadow: 0 4px 12px rgba(42, 157, 143, 0.3); 
        }

        .logout-btn { 
            margin-top: auto; 
            background-color: #ffeaea; 
            color: #e74c3c; 
            border: 1px solid #ffccc7;
        }
        
        /* CONTENT AREA USER */
        .content { 
            flex: 1; 
            margin-left: 260px; 
            padding: 30px; 
            width: 100%; 
            transition: 0.4s ease; 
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
            color: #888; 
            font-weight: 600; 
            font-size: 14px; 
            margin-bottom: 20px; 
            padding: 8px 15px; 
            background: white; 
            border-radius: 50px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        }

        @media (max-width: 768px) {
            .sidebar { left: -280px; width: 280px; }
            .sidebar.open { left: 0; }
            .overlay.open { display: block; }
            .content { margin-left: 0; padding: 20px; }
            .mobile-header { display: flex; }
            #close-btn { display: block !important; }
        }
    </style>
</head>
<body>
    <div class="overlay" onclick="toggleMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <div class="brand">
            <span><i class="fas fa-leaf"></i> Air Asam</span> 
            <i class="fas fa-times" onclick="toggleMenu()" style="cursor: pointer; display: none;" id="close-btn"></i>
        </div>
        
        <div class="menu-list">
            <?php $uri = service('uri'); ?>
            <a href="<?= base_url('perangkat/dashboard') ?>" class="menu-item <?= ($uri->getSegment(2) == 'dashboard') ? 'active' : '' ?>"><i class="fas fa-home"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('perangkat/scan') ?>" class="menu-item <?= ($uri->getSegment(2) == 'scan') ? 'active' : '' ?>"><i class="fas fa-qrcode"></i> <span>Scan Presensi</span></a>
            <a href="<?= base_url('perangkat/profil') ?>" class="menu-item <?= ($uri->getSegment(2) == 'profil') ? 'active' : '' ?>"><i class="fas fa-user-edit"></i> <span>Data Diri</span></a>
        </div>

        <a href="<?= base_url('logout') ?>" class="menu-item logout-btn"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <div class="content">
        <div class="mobile-header">
            <i class="fas fa-bars btn-toggle-menu" onclick="toggleMenu()"></i>
            <span style="font-weight: 700; font-size: 18px; color: #2A9D8F;">Air Asam</span>
            <div style="width: 22px;"></div> </div>

        <?php if($uri->getSegment(2) != 'dashboard') : ?>
            <a href="<?= base_url('perangkat/dashboard') ?>" class="btn-back-dashboard"><i class="fas fa-arrow-left"></i> Dashboard</a>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <script>
        function toggleMenu() {
            document.getElementById('sidebar').classList.toggle('open');
            document.querySelector('.overlay').classList.toggle('open');
            const closeBtn = document.getElementById('close-btn');
            if (window.innerWidth <= 768) {
                closeBtn.style.display = document.getElementById('sidebar').classList.contains('open') ? 'block' : 'none';
            }
        }
    </script>
</body>
</html>