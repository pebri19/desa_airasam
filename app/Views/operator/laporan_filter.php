<?= $this->extend('layout/operator_main') ?>

<?= $this->section('content') ?>

<style>
    .card-filter {
        background: white; padding: 30px; border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 500px; margin-top: 20px;
    }
    .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #264653; }
    .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; }
    
    /* TOMBOL CETAK (TEAL) */
    .btn-print {
        background-color: #2A9D8F; color: white; border: none; width: 100%;
        padding: 15px; border-radius: 8px; font-weight: bold; 
        cursor: pointer; margin-top: 20px;
        display: flex; align-items: center; justify-content: center; gap: 10px;
        transition: 0.3s;
    }
    .btn-print:hover { background-color: #264653; }
</style>

<div class="header-title">Laporan Presensi Bulanan</div>

<div class="card-filter">
    <form action="<?= base_url('operator/cetak') ?>" method="post">
        
        <div class="form-group">
            <label>Pilih Bulan</label>
            <select name="bulan" class="form-control" required>
                <option value="01">Januari</option>
                <option value="02">Februari</option>
                <option value="03">Maret</option>
                <option value="04">April</option>
                <option value="05">Mei</option>
                <option value="06">Juni</option>
                <option value="07">Juli</option>
                <option value="08">Agustus</option>
                <option value="09">September</option>
                <option value="10">Oktober</option>
                <option value="11" selected>November</option>
                <option value="12">Desember</option>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Tahun</label>
            <select name="tahun" class="form-control" required>
                <?php $year = date('Y'); ?>
                <option value="<?= $year ?>"><?= $year ?></option>
                <option value="<?= $year-1 ?>"><?= $year-1 ?></option>
            </select>
        </div>

        <button type="submit" class="btn-print">
            <i class="fas fa-file-pdf"></i> LIHAT LAPORAN
        </button>
    </form>
</div>

<?= $this->endSection() ?>