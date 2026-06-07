<?= $this->extend('layout/operator_main') ?>

<?= $this->section('content') ?>

<style>
    /* --- STYLE UMUM --- */
    .welcome-card {
        background: linear-gradient(135deg, #2A9D8F 0%, #264653 100%);
        color: white; padding: 30px; border-radius: 15px; margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(42, 157, 143, 0.3);
        display: flex; justify-content: space-between; align-items: center;
    }
    .clock h2 { font-size: 32px; font-weight: 700; margin: 0; }
    .clock p { font-size: 13px; opacity: 0.9; margin: 0; text-align: right; }

    .stats-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
        gap: 20px; margin-bottom: 30px;
    }
    .stat-card {
        background: white; padding: 20px; border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03); border-left: 5px solid #2A9D8F;
    }
    .stat-card h3 { font-size: 28px; color: #333; margin-bottom: 5px; }
    .stat-card p { color: #777; font-size: 12px; margin: 0; }

    .history-section {
        background: white; padding: 20px; border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    .section-title { font-size: 16px; font-weight: bold; color: #444; margin-bottom: 15px; }

    /* TABLE LAPTOP */
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th { background: #f8f9fa; padding: 12px 15px; text-align: left; color: #666; font-size: 12px; text-transform: uppercase; }
    td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
    
    .col-center { text-align: center; }

    /* BADGE STATUS */
    .badge { padding: 4px 10px; border-radius: 50px; font-size: 10px; font-weight: bold; color: white; display: inline-block; min-width: 60px; text-align: center; }
    .bg-green { background-color: #48cfad; } 
    .bg-orange { background-color: #fd9644; }
    .bg-red { background-color: #ed5565; }
    .bg-yellow { background-color: #ffce54; color: #555; }
    
    /* BADGE BARU: SELESAI (BIRU) */
    .bg-blue { background-color: #4A89DC; box-shadow: 0 2px 5px rgba(74, 137, 220, 0.3); }

    .metode-icon { display: flex; align-items: center; gap: 5px; font-size: 12px; color: #555; }

    /* --- KHUSUS HP (CARD VIEW) --- */
    @media (max-width: 768px) {
        .welcome-card { flex-direction: column; text-align: center; }
        .clock { width: 100%; margin-top: 15px; text-align: center; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px; }
        .stats-grid { grid-template-columns: 1fr; }

        thead { display: none; }
        tr {
            display: block; margin-bottom: 15px; border: 1px solid #eee; border-radius: 12px; background: #fff; padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02); position: relative;
        }
        td {
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px dashed #f0f0f0; padding: 8px 0; text-align: right;
        }
        td:last-child { border-bottom: none; }
        td::before { content: attr(data-label); font-weight: bold; color: #999; font-size: 11px; text-transform: uppercase; text-align: left; margin-right: 15px; }
    }
</style>

<h2 class="header-title">Dashboard Overview</h2>

<div class="welcome-card">
    <div>
        <h2 style="margin:0; font-size: 22px;">Halo, Operator!</h2>
        <p style="margin-top:5px; font-size: 13px;">Selamat bertugas.</p>
    </div>
    <div class="clock"><h2 id="jam">00:00:00</h2><p id="tanggal">Memuat...</p></div>
</div>

<div class="stats-grid">
    <div class="stat-card"><h3><?= $total_pegawai ?></h3><p>Total Perangkat</p></div>
    <div class="stat-card" style="border-left-color: #48cfad;"><h3><?= $hadir_hari_ini ?></h3><p>Hadir Hari Ini</p></div>
    <div class="stat-card" style="border-left-color: #e74c3c;"><h3><?= $tidakHadir ?></h3><p>Tidak Hadir</p></div>
</div>

<div class="history-section">
    <div class="section-title"><i class="fas fa-history"></i> Riwayat Hari Ini</div>
    
    <table style="width:100%;">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th class="col-center">Status</th>
                
                <th class="col-center">Ket</th>
                
                <th>Metode</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($riwayat)): ?>
                <tr><td colspan="6" align="center" style="padding: 20px; color: #999;">Belum ada data presensi.</td></tr>
            <?php else: ?>
                <?php foreach($riwayat as $r): ?>
                <tr>
                    <td data-label="Waktu" style="font-weight: bold; color: #333;"><?= substr($r['waktu_masuk'], 0, 5) ?></td>
                    <td data-label="Nama"><?= esc($r['nama_lengkap']) ?></td>
                    <td data-label="Jabatan" style="color: #888; font-size: 11px;"><?= esc($r['jabatan']) ?></td>
                    
                    <td data-label="Status" class="col-center">
                        <?php 
                            $warna = 'bg-green';
                            if($r['status'] == 'Terlambat') $warna = 'bg-orange';
                            elseif($r['status'] == 'Izin' || $r['status'] == 'Sakit') $warna = 'bg-yellow';
                            elseif($r['status'] == 'Alpha') $warna = 'bg-red';
                        ?>
                        <span class="badge <?= $warna ?>"><?= $r['status'] ?></span>
                    </td>

                    <td data-label="Ket" class="col-center">
                        <?php if($r['waktu_keluar'] != null && $r['waktu_keluar'] != '00:00:00'): ?>
                            <span class="badge bg-blue">Selesai</span>
                        <?php else: ?>
                            <span style="color:#ccc; font-size:20px;">-</span>
                        <?php endif; ?>
                    </td>

                    <td data-label="Metode">
                        <div class="metode-icon">
                            <?php if($r['tipe'] == 'QR'): ?>
                                <i class="fas fa-qrcode" style="color:#2A9D8F;"></i> QR
                            <?php else: ?>
                                <i class="fas fa-edit" style="color:#888;"></i> Manual
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('jam').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        document.getElementById('tanggal').textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    }
    setInterval(updateClock, 1000); updateClock();
</script>

<?= $this->endSection() ?>