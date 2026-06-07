<?= $this->extend('layout/operator_main') ?>
<?= $this->section('content') ?>

<style>
    .card-setting { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 600px; margin-top: 20px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #264653; }
    .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; }
    
    .btn-geo { background-color: #2A9D8F; color: white; border: none; width: 100%; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 20px; }
    .btn-save { background-color: #264653; color: white; border: none; width: 100%; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; }
</style>

<div class="header-title">Setting Lokasi & Waktu</div>

<?php if(session()->getFlashdata('msg')):?> <div style="background:#dff0d8;color:#3c763d;padding:15px;border-radius:8px;margin-bottom:20px;"><?= session()->getFlashdata('msg') ?></div> <?php endif;?>

<div class="card-setting">
    <button type="button" class="btn-geo" onclick="getLocation()"><i class="fas fa-map-marker-alt"></i> AMBIL TITIK LOKASI SAYA</button>

    <form action="<?= base_url('operator/simpan_lokasi') ?>" method="post">
        
        <div style="display:flex; gap:15px;">
            <div class="form-group" style="flex:1;">
                <label>Batas Jam Masuk (Terlambat)</label>
                <input type="time" name="jam_masuk" class="form-control" value="<?= $setting['jam_masuk'] ?>" required>
            </div>
            <div class="form-group" style="flex:1;">
                <label>Jam Pulang (Boleh Keluar)</label>
                <input type="time" name="jam_pulang" class="form-control" value="<?= $setting['jam_pulang'] ?>" required>
            </div>
        </div>
        <small style="color:#888; display:block; margin-bottom:20px; font-style:italic;">* Pegawai tidak bisa absen pulang sebelum jam pulang tercapai.</small>

        <hr style="border:0; border-top:1px dashed #ddd; margin: 20px 0;">

        <div class="form-group"><label>Latitude</label><input type="text" name="lat" id="lat" class="form-control" value="<?= $setting['kantor_lat'] ?>" required readonly></div>
        <div class="form-group"><label>Longitude</label><input type="text" name="long" id="long" class="form-control" value="<?= $setting['kantor_long'] ?>" required readonly></div>
        <div class="form-group"><label>Radius Toleransi (Meter)</label><input type="number" name="radius" class="form-control" value="<?= $setting['radius_meter'] ?>" required></div>

        <button type="submit" class="btn-save">Simpan Pengaturan</button>
    </form>
</div>

<script>
    function getLocation() {
        if (navigator.geolocation) {
            document.querySelector('.btn-geo').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengambil...';
            navigator.geolocation.getCurrentPosition(function(p){
                document.getElementById("lat").value = p.coords.latitude;
                document.getElementById("long").value = p.coords.longitude;
                document.querySelector('.btn-geo').innerHTML = '<i class="fas fa-check"></i> Lokasi Terkunci!';
            }, function(e){ alert("Gagal ambil lokasi."); });
        } else { alert("Browser tidak support GPS."); }
    }
</script>
<?= $this->endSection() ?>