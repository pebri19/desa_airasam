<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Data Perangkat Desa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f0f4f8; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; position: relative; overflow-x: hidden; }
        .watermark-bg { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80%; max-width: 650px; opacity: 0.35; z-index: 1; pointer-events: none; animation: fadeIn 1.5s ease-out; }
        .watermark-bg img { width: 100%; height: auto; filter: grayscale(100%); }
        .login-card { background: rgba(255, 255, 255, 0.25); padding: 40px; width: 100%; max-width: 500px; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); z-index: 10; border: 1px solid rgba(255, 255, 255, 0.5); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #333; }
        .form-control { width: 100%; padding: 12px; border: 1.5px solid rgba(255, 255, 255, 0.6); border-radius: 10px; background: rgba(255, 255, 255, 0.6); transition: 0.3s; font-size: 14px; color: #333; }
        .form-control:focus { border-color: #5D9CEC; background: rgba(255, 255, 255, 0.9); outline: none; box-shadow: 0 0 0 4px rgba(93, 156, 236, 0.15); }
        .btn-primary { width: 100%; padding: 15px; background-color: #5D9CEC; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; margin-top: 15px; transition: 0.3s; font-size: 16px; box-shadow: 0 8px 20px rgba(93, 156, 236, 0.2); }
        .btn-primary:hover { background-color: #4A89DC; transform: translateY(-2px); }
        #box-wilayah { display: none; background: rgba(255, 255, 255, 0.4); padding: 15px; border: 1.5px dashed #5D9CEC; border-radius: 10px; margin-bottom: 15px; }
        @keyframes fadeIn { 0% { opacity: 0; transform: translate(-50%, -45%); } 100% { opacity: 0.35; transform: translate(-50%, -50%); } }
        @media (max-width: 480px) { .login-card { padding: 30px 20px; } .watermark-bg { width: 90%; opacity: 0.25; } }
    </style>
</head>
<body>
    <div class="watermark-bg">
        <img src="<?= base_url('assets/images/logo-desa.png') ?>" alt="Watermark Logo Desa">
    </div>

    <div class="login-card">
        <h2 style="text-align:center; color:#1f3640; margin-bottom: 25px; font-weight: 700;">Isi Data Perangkat</h2>
        
        <?php if(session()->getFlashdata('msg')):?>
            <div style="background: rgba(250, 219, 216, 0.9); color: #a94442; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; text-align: center; font-weight:600; border: 1px solid #f5b7b1;">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif;?>

        <form action="<?= base_url('auth/store') ?>" method="post">
            <div class="form-group">
                <label>Jabatan</label>
                <select name="jabatan" id="jabatan" class="form-control" required onchange="cekJabatan()">
                    <option value="">-- Pilih Jabatan --</option>
                    <option value="Administrator">Administrator (Utama)</option>
                    <option value="Operator">Operator (Staff Admin)</option>
                    <option value="Kepala Desa">Kepala Desa</option>
                    <option value="Sekretaris Desa">Sekretaris Desa</option>
                    <option value="Kepala Dusun">Kepala Dusun</option>
                    <option value="RT">Ketua RT</option>
                    <option value="BPD">Anggota BPD</option>
                    <option value="Kaur Umum">Kaur Umum</option>
                    <option value="Staf">Staf / Anggota</option>
                </select>
            </div>

            <div id="box-wilayah">
                <div class="form-group" id="div-dusun">
                    <label>Wilayah Dusun</label>
                    <select name="dusun" class="form-control">
                        <option value="-">-</option>
                        <option value="Dusun 1">Dusun 1</option>
                        <option value="Dusun 2">Dusun 2</option>
                        <option value="Dusun 3">Dusun 3</option>
                    </select>
                </div>
                <div class="form-group" id="div-rt" style="display:none;">
                    <label>Nomor RT</label>
                    <select name="rt" class="form-control">
                        <option value="-">-</option>
                        <option value="01">RT 01</option>
                        <option value="02">RT 02</option>
                        <option value="03">RT 03</option>
                    </select>
                </div>
            </div>

            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
            <div class="form-group"><label>NIP</label><input type="text" name="nip" class="form-control" required></div>
            <div class="form-group"><label>Username / Email</label><input type="text" name="email" class="form-control" placeholder="Contoh: admin_airasam" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>

            <button type="submit" class="btn-primary">Simpan Data</button>
        </form>
        
        <div style="text-align:center; margin-top:20px;">
            <a href="<?= base_url('login') ?>" style="color:#5D9CEC; text-decoration:none; font-weight: 600; transition:0.3s;">← Kembali</a>
        </div>
    </div>

    <script>
        function cekJabatan() {
            const val = document.getElementById('jabatan').value;
            const box = document.getElementById('box-wilayah');
            const rt = document.getElementById('div-rt');
            box.style.display = 'none';
            rt.style.display = 'none';
            if (val === 'Kepala Dusun') { box.style.display = 'block'; } 
            else if (val === 'RT') { box.style.display = 'block'; rt.style.display = 'block'; }
        }
    </script>
</body>
</html>