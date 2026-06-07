<?= $this->extend('layout/operator_main') ?>

<?= $this->section('content') ?>

<style>
    /* 1. MENGHILANGKAN TOMBOL "<- DASHBOARD" BAWAAN LAYOUT */
    .btn-back-dashboard { 
        display: none !important; 
    }

    /* 2. TOMBOL "<- KEMBALI" CUSTOM KHUSUS HALAMAN INI */
    .btn-kembali-khusus {
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        text-decoration: none; 
        color: #666; 
        font-weight: 600; 
        font-size: 13px; 
        margin-bottom: 25px; 
        padding: 10px 20px; 
        background: white; 
        border-radius: 50px; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: 0.3s;
    }
    .btn-kembali-khusus:hover { 
        background: #2A9D8F; 
        color: white; 
        transform: translateX(-5px);
    }

    /* 3. DESAIN FORM ADMIN KEREN & MODERN */
    .card-form {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 40px;
        max-width: 650px;
        margin: 0 auto;
        border-top: 5px solid #E76F51; /* Warna Orange untuk Edit */
    }
    
    .form-title {
        color: #264653;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 30px;
        text-align: center;
        letter-spacing: -0.5px;
    }

    .form-group { margin-bottom: 22px; }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #4a5568;
        font-weight: 600;
        font-size: 14px;
    }
    
    .form-control { 
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e2e8f0; 
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8fafc; 
        color: #2d3748;
    }
    
    .form-control:focus {
        border-color: #E76F51;
        background: #ffffff;
        outline: none;
        box-shadow: 0 0 0 4px rgba(231, 111, 81, 0.15);
    }

    .form-control[readonly] {
        background-color: #edf2f7;
        cursor: not-allowed;
        color: #718096;
    }
    
    .btn-save { 
        background: linear-gradient(135deg, #E76F51 0%, #d5593c 100%);
        color: white;
        padding: 16px 20px;
        border: none; 
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s; 
        width: 100%;
        font-size: 16px;
        margin-top: 15px; 
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        letter-spacing: 0.5px;
    }
    
    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(231, 111, 81, 0.3);
    }
    
    #box-wilayah { 
        display: none;
        background: #fff5f2;
        padding: 25px;
        border: 2px dashed #f4a261; 
        border-radius: 12px;
        margin-bottom: 25px;
        animation: fadeIn 0.4s ease-in-out;
    }

    .text-muted { font-size: 12px; color: #a0aec0; margin-top: 6px; display: block; font-weight: 500;}

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 600px) {
        .card-form { padding: 25px; margin: 10px; }
        .form-title { font-size: 20px; }
    }
</style>

<a href="<?= base_url('operator/data_perangkat') ?>" class="btn-kembali-khusus">
    <i class="fas fa-arrow-left"></i> Kembali
</a>

<div class="card-form">
    
    <div class="form-title">
        <i class="fas fa-user-edit" style="color: #E76F51; margin-right: 8px;"></i> Form Edit Pegawai
    </div>

    <?php if(session()->getFlashdata('error')):?>
        <div style="background: #fff5f5; color: #c53030; padding: 15px; border-radius: 10px; margin-bottom: 25px; font-size: 14px; font-weight:600; border-left: 5px solid #e53e3e;">
            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif;?>

    <form action="<?= base_url('operator/update/' . $user['id']) ?>" method="post">
        
        <div class="form-group">
            <label>Pilih Jabatan</label>
            <select name="jabatan" id="jabatan" class="form-control" required onchange="cekJabatan()">
                <option value="Administrator" <?= ($user['jabatan'] == 'Administrator') ? 'selected' : '' ?>>Operator / Admin</option>
                <option value="Kepala Desa" <?= ($user['jabatan'] == 'Kepala Desa') ? 'selected' : '' ?>>Kepala Desa</option>
                <option value="Sekretaris Desa" <?= ($user['jabatan'] == 'Sekretaris Desa') ? 'selected' : '' ?>>Sekretaris Desa</option>
                <option value="Kepala Dusun" <?= ($user['jabatan'] == 'Kepala Dusun') ? 'selected' : '' ?>>Kepala Dusun</option>
                <option value="RT" <?= ($user['jabatan'] == 'RT') ? 'selected' : '' ?>>Ketua RT</option>
                <option value="BPD" <?= ($user['jabatan'] == 'BPD') ? 'selected' : '' ?>>Anggota BPD</option>
                <option value="Kaur Umum" <?= ($user['jabatan'] == 'Kaur Umum') ? 'selected' : '' ?>>Kaur Umum</option>
                <option value="Staf" <?= ($user['jabatan'] == 'Staf') ? 'selected' : '' ?>>Staf / Anggota</option>
            </select>
        </div>

        <div id="box-wilayah">
            <div class="form-group" id="div-dusun">
                <label><i class="fas fa-map-marker-alt" style="color:#E76F51;"></i> Wilayah Dusun</label>
                <select name="dusun" class="form-control">
                    <option value="-" <?= (isset($user['dusun']) && $user['dusun'] == '-') ? 'selected' : '' ?>>-</option>
                    <option value="Dusun 1" <?= (isset($user['dusun']) && $user['dusun'] == 'Dusun 1') ? 'selected' : '' ?>>Dusun 1</option>
                    <option value="Dusun 2" <?= (isset($user['dusun']) && $user['dusun'] == 'Dusun 2') ? 'selected' : '' ?>>Dusun 2</option>
                    <option value="Dusun 3" <?= (isset($user['dusun']) && $user['dusun'] == 'Dusun 3') ? 'selected' : '' ?>>Dusun 3</option>
                </select>
            </div>
            <div class="form-group" id="div-rt" style="display:none;">
                <label><i class="fas fa-home" style="color:#E76F51;"></i> Nomor RT</label>
                <select name="rt" class="form-control">
                    <option value="-" <?= (isset($user['rt']) && $user['rt'] == '-') ? 'selected' : '' ?>>-</option>
                    <option value="01" <?= (isset($user['rt']) && $user['rt'] == '01') ? 'selected' : '' ?>>RT 01</option>
                    <option value="02" <?= (isset($user['rt']) && $user['rt'] == '02') ? 'selected' : '' ?>>RT 02</option>
                    <option value="03" <?= (isset($user['rt']) && $user['rt'] == '03') ? 'selected' : '' ?>>RT 03</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= esc($user['nama_lengkap']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>NIP <span style="font-weight:normal; color:#a0aec0; font-size:12px;">(Isi '-' jika tidak ada)</span></label>
            <input type="text" name="nip" class="form-control" value="<?= esc($user['nip']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Username / Email Login</label>
            <input type="text" name="email" class="form-control" value="<?= esc($user['email']) ?>" readonly title="Email/Username tidak dapat diubah setelah didaftarkan">
            <span class="text-muted"><i class="fas fa-lock" style="font-size:10px;"></i> Email/Username bersifat permanen dan tidak dapat diedit.</span>
        </div>
        
        <div class="form-group">
            <label>Password Baru (Opsional)</label>
            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
            <span class="text-muted"><i class="fas fa-info-circle" style="font-size:10px;"></i> Hanya isi jika pegawai lupa password dan ingin meresetnya.</span>
        </div>

        <button type="submit" class="btn-save">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>

    </form>

</div>

<script>
    function cekJabatan() {
        const val = document.getElementById('jabatan').value;
        const box = document.getElementById('box-wilayah');
        const rt = document.getElementById('div-rt');

        box.style.display = 'none';
        rt.style.display = 'none';

        if (val === 'Kepala Dusun') {
            box.style.display = 'block'; 
        } else if (val === 'RT') {
            box.style.display = 'block';
            rt.style.display = 'block'; 
        }
    }

    // Jalankan fungsi saat halaman pertama kali dibuka untuk menampilkan wilayah sesuai jabatan yang tersimpan
    window.onload = function() {
        cekJabatan();
    };
</script>

<?= $this->endSection() ?>