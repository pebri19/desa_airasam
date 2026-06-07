<?= $this->extend('layout/perangkat_main') ?>

<?= $this->section('content') ?>

<style>
    .card-form { 
        background: white; padding: 25px; border-radius: 15px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 50px; 
    }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #555; }
    .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
    
    /* TOMBOL SIMPAN SERAGAM (TEAL) */
    .btn-save { 
        width: 100%; padding: 15px; 
        background: #2A9D8F; /* Teal Air Asam */
        color: white; border: none; border-radius: 10px; 
        font-weight: bold; font-size: 16px; cursor: pointer; margin-top: 10px; 
        transition: 0.3s;
    }
    .btn-save:hover { background: #264653; } /* Teal Gelap */

    .photo-preview { 
        width: 120px; height: 120px; border-radius: 50%; object-fit: cover; 
        border: 3px solid #eaf2fa; display: block; margin: 0 auto 15px; 
    }
    
    #box-wilayah { display: none; background: #f9fafc; padding: 15px; border-radius: 10px; border: 1px dashed #ddd; margin-bottom: 15px; }
</style>

<div class="header-title">Edit Data Diri</div>

<?php if(session()->getFlashdata('msg')):?>
    <div style="background: #dff0d8; color: #3c763d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('msg') ?>
    </div>
<?php endif;?>

<div class="card-form">
    <form action="<?= base_url('perangkat/simpan_profil') ?>" method="post" enctype="multipart/form-data">
        
        <div style="text-align:center; margin-bottom:20px;">
            <?php $foto = (!empty($user['foto_profil'])) ? $user['foto_profil'] : 'default.png'; ?>
            <img src="<?= base_url('uploads/' . $foto) ?>" class="photo-preview" id="imgPreview" onerror="this.src='https://via.placeholder.com/120'">
            <label for="foto" style="cursor:pointer; color:#2A9D8F; font-weight:bold;">
                <i class="fas fa-camera"></i> Ganti Foto
            </label>
            <input type="file" name="foto" id="foto" style="display:none;" accept="image/*" onchange="previewImage(this)">
            <input type="hidden" name="foto_lama" value="<?= $foto ?>">
        </div>

        <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?= esc($user['nama_lengkap']) ?>" required></div>
        <div class="form-group"><label>NIP</label><input type="text" name="nip" class="form-control" value="<?= esc($user['nip']) ?>" required></div>

        <div class="form-group">
            <label>Jabatan</label>
            <select name="jabatan" id="jabatan" class="form-control" onchange="cekWilayah()" required>
                <option value="<?= esc($user['jabatan']) ?>" selected><?= esc($user['jabatan']) ?></option>
                
                <option value="Kepala Desa">Kepala Desa</option>
                <option value="Sekretaris Desa">Sekretaris Desa</option>
                <option value="Kaur Umum & Perencanaan">Kaur Umum & Perencanaan</option>
                <option value="Kaur Keuangan">Kaur Keuangan</option>
                <option value="Kasi Pemerintahan">Kasi Pemerintahan</option>
                <option value="Kasi Kesejahteraan">Kasi Kesejahteraan</option>
                <option value="Kasi Pelayanan">Kasi Pelayanan</option>
                
                <option value="Kepala Dusun">Kepala Dusun</option>
                <option value="Ketua RT">Ketua RT</option>
                <option value="Ketua RW">Ketua RW</option>
                
                <option value="Ketua BPD">Ketua BPD</option>
                <option value="Wakil Ketua BPD">Wakil Ketua BPD</option>
                <option value="Sekretaris BPD">Sekretaris BPD</option>
                <option value="Bendahara BPD">Bendahara BPD</option>
                <option value="Anggota BPD">Anggota BPD</option>
                
                <option value="Staf / Anggota">Staf / Anggota</option>
            </select>
        </div>

        <div id="box-wilayah">
            <div class="form-group" id="input-dusun">
                <label>Wilayah Dusun</label>
                <select name="dusun" class="form-control">
                    <option value="-">- Tidak Ada -</option>
                    <option value="Dusun 1">Dusun 1</option>
                    <option value="Dusun 2">Dusun 2</option>
                    <option value="Dusun 3">Dusun 3</option>
                </select>
            </div>
            <div class="form-group" id="input-rt">
                <label>Nomor RT</label>
                <select name="rt" class="form-control">
                    <option value="-">- Tidak Ada -</option>
                    <option value="01">RT 01</option>
                    <option value="02">RT 02</option>
                    <option value="03">RT 03</option>
                </select>
            </div>
        </div>

        <div class="form-group"><label>Tanggal Lahir</label><input type="date" name="tgl_lahir" class="form-control" value="<?= esc($user['tgl_lahir']) ?>" required></div>
        <div class="form-group"><label>Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= esc($user['alamat']) ?></textarea></div>

        <button type="submit" class="btn-save">Simpan Perubahan</button>
    </form>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) { document.getElementById('imgPreview').src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function cekWilayah() {
        const jabatan = document.getElementById('jabatan').value;
        const box = document.getElementById('box-wilayah');
        const divDusun = document.getElementById('input-dusun');
        const divRT = document.getElementById('input-rt');

        box.style.display = 'none';
        divDusun.style.display = 'none';
        divRT.style.display = 'none';

        if (jabatan === 'Kepala Dusun') {
            box.style.display = 'block';
            divDusun.style.display = 'block';
        } else if (jabatan === 'Ketua RT') {
            box.style.display = 'block';
            divDusun.style.display = 'block';
            divRT.style.display = 'block';
        }
    }
    cekWilayah();
</script>
<?= $this->endSection() ?>