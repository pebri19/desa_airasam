<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Desa Air Asam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            background-color: #f0f4f8; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            padding: 20px;
        }

        /* --- WATERMARK BACKGROUND --- */
        .watermark-bg {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            max-width: 650px; 
            opacity: 0.35; 
            z-index: 1; 
            pointer-events: none; 
            animation: fadeIn 1.5s ease-out;
        }
        .watermark-bg img {
            width: 100%;
            height: auto;
            filter: grayscale(100%); 
        }

        /* --- LOGIN CARD --- */
        .login-card {
            background: rgba(255, 255, 255, 0.25); 
            padding: 45px 40px;
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            backdrop-filter: blur(18px); 
            -webkit-backdrop-filter: blur(18px); 
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            text-align: center;
            z-index: 10; 
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
        }

        .login-card h2 { color: #1f3640; margin-bottom: 8px; font-size: 30px; font-weight: 700; letter-spacing: -0.5px; }
        .login-card p { color: #4a6370; font-size: 15px; margin-bottom: 35px; line-height: 1.5; font-weight: 400; }

        .role-selector {
            display: flex; background: rgba(255, 255, 255, 0.4); padding: 6px;
            border-radius: 12px; margin-bottom: 30px;
        }
        
        .role-btn {
            flex: 1; padding: 12px; border: none; background: transparent;
            border-radius: 8px; cursor: pointer; font-weight: 600;
            color: #555; transition: 0.3s; font-size: 14px;
        }

        .role-btn.active {
            background: rgba(255, 255, 255, 0.9); color: #5D9CEC; box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; color: #333; font-size: 14px; font-weight: 600; }
        .form-group input {
            width: 100%; padding: 15px; border: 1.5px solid rgba(255, 255, 255, 0.6);
            border-radius: 10px; font-size: 14px; transition: 0.3s;
            background: rgba(255, 255, 255, 0.6);
            color: #333;
        }
        .form-group input:focus { border-color: #5D9CEC; background: rgba(255, 255, 255, 0.9); outline: none; box-shadow: 0 0 0 4px rgba(93, 156, 236, 0.15); }

        .btn-primary {
            width: 100%; padding: 15px; background-color: #5D9CEC; color: white;
            border: none; border-radius: 10px; font-size: 16px; cursor: pointer; 
            font-weight: 600; transition: background 0.3s, transform 0.2s; margin-top: 10px;
            box-shadow: 0 8px 20px rgba(93, 156, 236, 0.2);
        }
        .btn-primary:hover { background-color: #4A89DC; transform: translateY(-2px); }

        .links { margin-top: 25px; font-size: 14px; font-weight: 600;}
        .links a { color: #5D9CEC; text-decoration: none; transition: 0.3s;}
        .links a:hover { color: #4A89DC; text-decoration: underline; }

        /* Style khusus tombol kembali */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
            padding: 8px 15px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.3);
        }
        .btn-back:hover {
            color: #2A9D8F;
            background: rgba(255, 255, 255, 0.8);
            transform: translateX(-5px);
        }
        
        @keyframes fadeIn {
            0% { opacity: 0; transform: translate(-50%, -45%); }
            100% { opacity: 0.35; transform: translate(-50%, -50%); }
        }

        @media (max-width: 480px) {
            .login-card { padding: 35px 20px; margin: 10px; }
            .watermark-bg { width: 90%; opacity: 0.25; }
            @keyframes fadeIn { 100% { opacity: 0.25; } }
        }
    </style>
</head>
<body>

    <div class="watermark-bg">
        <img src="<?= base_url('assets/images/logo-desa.png') ?>" alt="Watermark Logo">
    </div>

    <div class="login-card">
        <h2>Desa Air Asam</h2>
        <p>Silakan pilih peran Anda untuk masuk ke sistem presensi</p>

        <?php if(session()->getFlashdata('msg')):?>
            <div style="color: #e74c3c; font-size: 13px; margin-bottom: 20px; background: rgba(250, 219, 216, 0.9); padding: 12px; border-radius: 8px; font-weight:600; border: 1px solid #f5b7b1;">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif;?>

        <form action="<?= base_url('auth/process') ?>" method="post">
            
            <input type="hidden" name="role" id="selected_role" value="operator">

            <div class="role-selector">
                <button type="button" class="role-btn active" onclick="pilihRole('operator', this)">Operator</button>
                <button type="button" class="role-btn" onclick="pilihRole('perangkat', this)">Perangkat Desa</button>
            </div>

            <div class="form-group">
                <label>Email / Username</label>
                <input type="email" name="email" placeholder="Masukkan email Anda..." required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password..." required>
            </div>

            <button type="submit" class="btn-primary">Login Masuk</button>
        </form>

        <div class="links">
            Belum punya akun? <a href="<?= base_url('register') ?>">Daftar disini</a>
        </div>

        <hr style="margin-top: 20px; border: 0; border-top: 1px solid rgba(255,255,255,0.3);">

        <a href="<?= base_url('/') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <script>
        function pilihRole(role, element) {
            document.getElementById('selected_role').value = role;
            document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
            element.classList.add('active');
        }
    </script>

</body>
</html>