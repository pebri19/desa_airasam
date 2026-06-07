<?= $this->extend('layout/perangkat_main') ?>
<?= $this->section('content') ?>

<style>
    /* BANNER ATAS */
    .welcome-card {
        background: linear-gradient(135deg, #2A9D8F 0%, #264653 100%);
        color: white; padding: 25px; border-radius: 15px; margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(42, 157, 143, 0.3); position: relative; overflow: hidden;
    }
    .user-name { font-size: 22px; font-weight: 700; margin-bottom: 5px; }
    .user-role { font-size: 14px; opacity: 0.9; background: rgba(255,255,255,0.2); padding: 2px 10px; border-radius: 20px; }
    .avatar-floating { width: 60px; height: 60px; border-radius: 50%; border: 3px solid rgba(255,255,255,0.5); object-fit: cover; position: absolute; right: 20px; top: 20px; background: #fff; display: flex; align-items: center; justify-content: center; color: #2A9D8F; font-size: 24px; }
    
    /* KARTU STATUS */
    .status-card { background: white; padding: 20px; border-radius: 15px; border-left: 5px solid #ddd; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-bottom: 30px; }
    .hadir { border-color: #2A9D8F; } .hadir .status-value { color: #2A9D8F; }
    .belum { border-color: #E76F51; } .belum .status-value { color: #E76F51; }
    .status-value { font-size: 20px; font-weight: bold; margin: 5px 0; }
    
    /* TOMBOL SCAN SERAGAM TEAL */
    .btn-scan-now { 
        display: inline-block; background: #2A9D8F; color: white; text-decoration: none; 
        padding: 12px; border-radius: 10px; font-weight: 700; margin-top: 15px; 
        font-size: 14px; width: 100%; text-align: center; transition: 0.2s;
        box-shadow: 0 4px 10px rgba(42, 157, 143, 0.2);
    }
    .btn-scan-now:hover { background: #264653; }

    /* --- AREA RIWAYAT (DIBUNGKUS CARD) --- */
    .history-card {
        background: white; padding: 25px; border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }
    .history-title { font-size: 16px; font-weight: bold; color: #264653; margin-bottom: 15px; display: block; }

    /* TABEL LAPTOP */
    .desktop-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .desktop-table th { background: #f8f9fa; padding: 12px 15px; text-align: left; color: #264653; font-weight: 600; border-bottom: 2px solid #eee; font-size: 12px; text-transform: uppercase; }
    .desktop-table td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; color: #444; vertical-align: middle; }
    
    .badge { padding: 4px 10px; border-radius: 50px; font-size: 10px; font-weight: bold; color: white; }
    .bg-green { background: #2A9D8F; } 
    .bg-orange { background: #F4A261; }
    .bg-red { background: #E76F51; }
    .bg-yellow { background: #E9C46A; color: #fff; }

    /* LIST HP */
    .mobile-list { display: none; }
    .mobile-item {
        background: white; padding: 15px; border-radius: 12px;
        margin-bottom: 10px; border: 1px solid #eee;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        display: flex; justify-content: space-between; align-items: center;
    }
    .m-left { display: flex; flex-direction: column; gap: 3px; }
    .m-date { font-weight: bold; font-size: 14px; color: #333; }
    .m-time { font-size: 12px; color: #888; }
    .m-time span { color: #2A9D8F; font-weight: bold; }
    .m-right { text-align: right; }
    .m-status { font-size: 11px; font-weight: bold; padding: 4px 10px; border-radius: 5px; color: white; }
    .m-method { font-size: 10px; color: #aaa; margin-top: 5px; display: block; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .history-card { padding: 0; background: transparent; box-shadow: none; } /* Di HP card hilang biar menyatu */
        .desktop-table { display: none; }
        .mobile-list { display: block; }
    }
</style>

<div class="header-title">Dashboard Saya</div>

<div class="welcome-card">
    <div>
        <div class="user-name">Halo, <?= esc($user['nama_lengkap']) ?>!</div>
        <div class="user-role"><?= esc($user['jabatan']) ?></div>
        <div style="font-size:12px; margin-top:15px; opacity:0.8;"><i class="far fa-calendar-alt"></i> <?= date('d F Y') ?></div>
    </div>
    <?php $foto = (!empty($user['foto_profil'])) ? $user['foto_profil'] : 'default.png'; ?>
    <img src="<?= base_url('uploads/' . $foto) ?>" class="avatar-floating" onerror="this.src='https://via.placeholder.com/60'">
</div>

<div class="status-card <?= $sudah_absen ? 'hadir' : 'belum' ?>">
    <div style="font-size: 12px; color: #888; font-weight:600; text-transform:uppercase;">Status Hari Ini</div>
    
    <?php if($sudah_absen): ?>
        <?php if($sudah_absen['waktu_keluar'] == null): ?>
            <div class="status-value">SUDAH MASUK</div>
            <div style="font-size: 13px; color: #666;">Masuk: <?= substr($sudah_absen['waktu_masuk'], 0, 5) ?> WIB</div>
            <a href="<?= base_url('perangkat/scan') ?>" class="btn-scan-now"><i class="fas fa-sign-out-alt"></i> SCAN PULANG</a>
        <?php else: ?>
            <div class="status-value" style="color:#666;">SELESAI BEKERJA</div>
            <div style="font-size: 13px; color: #666;">
                Masuk: <?= substr($sudah_absen['waktu_masuk'], 0, 5) ?> | Pulang: <?= substr($sudah_absen['waktu_keluar'], 0, 5) ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="status-value"><i class="fas fa-times-circle"></i> BELUM ABSEN</div>
        <a href="<?= base_url('perangkat/scan') ?>" class="btn-scan-now"><i class="fas fa-qrcode"></i> SCAN MASUK</a>
    <?php endif; ?>
</div>

<div class="history-card">
    <div class="history-title"><i class="fas fa-history"></i> Riwayat Terakhir</div>

    <?php if(empty($riwayat)): ?>
        <div style="text-align:center; padding:30px; color:#999; font-size:13px;">Belum ada riwayat.</div>
    <?php else: ?>
        
        <table class="desktop-table">
            <thead><tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Metode</th></tr></thead>
            <tbody>
                <?php foreach($riwayat as $r): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                    <td style="font-weight:bold; color:#2A9D8F;"><?= substr($r['waktu_masuk'], 0, 5) ?></td>
                    <td style="font-weight:bold; color:#F4A261;"><?= ($r['waktu_keluar']) ? substr($r['waktu_keluar'], 0, 5) : '-' ?></td>
                    <td>
                        <?php $bg='bg-green'; if($r['status']=='Terlambat')$bg='bg-orange'; if($r['status']=='Alpha')$bg='bg-red'; ?>
                        <span class="badge <?= $bg ?>"><?= $r['status'] ?></span>
                    </td>
                    <td><?= $r['tipe'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mobile-list">
            <?php foreach($riwayat as $r): ?>
            <div class="mobile-item">
                <div class="m-left">
                    <div class="m-date"><?= date('d M Y', strtotime($r['tanggal'])) ?></div>
                    <div class="m-time">
                        Masuk: <span><?= substr($r['waktu_masuk'], 0, 5) ?></span>
                        <?php if($r['waktu_keluar']): ?> | Pulang: <span style="color:#F4A261;"><?= substr($r['waktu_keluar'], 0, 5) ?></span><?php endif; ?>
                    </div>
                </div>
                <div class="m-right">
                    <?php $bg='badge-green'; if($r['status']=='Terlambat')$bg='badge-orange'; if($r['status']=='Alpha')$bg='badge-red'; ?>
                    <span class="m-status <?= $bg ?>"><?= $r['status'] ?></span>
                    <span class="m-method"><i class="fas fa-qrcode"></i> <?= $r['tipe'] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

<?= $this->endSection() ?>