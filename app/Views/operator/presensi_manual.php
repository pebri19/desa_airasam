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
        margin-bottom: 20px; 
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

    /* CSS UTAMA HALAMAN */
    .card-table { 
        background: white; 
        padding: 30px; 
        border-radius: 16px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        margin-top: 10px; 
    }
    
    .info-time { 
        background: #f0fdfa; 
        color: #0f766e; 
        padding: 20px; 
        border-radius: 12px; 
        margin-bottom: 25px; 
        font-weight: bold; 
        border: 2px dashed #99f6e4; 
    }
    
    .aturan-text { 
        font-size: 13px; 
        color: #e24a4a; 
        margin-top: 12px; 
        font-weight: 500; 
        line-height: 1.5; 
        background: #fff5f5; 
        padding: 10px; 
        border-radius: 8px;
    }
    
    /* TABEL RESPONSIVE */
    .table-wrapper {
        width: 100%;
        overflow-x: auto; 
        -webkit-overflow-scrolling: touch;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    
    table { 
        width: 100%; 
        border-collapse: collapse; 
        font-size: 13px; 
        min-width: 750px; /* Paksa lebar agar radio button tidak bertumpuk */
    }
    th { 
        background: #f8fafc; 
        padding: 15px; 
        text-align: left; 
        color: #264653; 
        border-bottom: 2px solid #e2e8f0; 
        white-space: nowrap;
    }
    td { 
        padding: 15px; 
        border-bottom: 1px solid #f1f5f9; 
        vertical-align: middle;
    }
    
    /* TOMBOL SIMPAN */
    .btn-submit { 
        margin-top: 15px; 
        width: 100%; 
        padding: 16px; 
        background: linear-gradient(135deg, #2A9D8F 0%, #21867a 100%); 
        color: white; 
        border: none; 
        border-radius: 12px; 
        font-weight: 700; 
        font-size: 15px;
        cursor: pointer; 
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(42, 157, 143, 0.3);
    }
    .btn-submit:hover { 
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(42, 157, 143, 0.4);
    }

    /* RADIO BUTTON KEREN */
    .radio-group {
        display: flex; 
        gap: 8px;
        flex-wrap: nowrap; /* Jangan ditumpuk ke bawah */
    }
    .radio-group label { 
        padding: 8px 16px; 
        border-radius: 50px; 
        cursor: pointer; 
        border: 1px solid #cbd5e1; 
        background: white; 
        color: #64748b; 
        font-size: 12px; 
        font-weight: 600; 
        transition: 0.2s;
        white-space: nowrap;
    }
    .radio-group input[type="radio"] { display: none; }
    
    .radio-group input[value="Hadir"]:checked + label { background-color: #10b981; color: white; border-color: #10b981; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3); } 
    .radio-group input[value="Izin"]:checked + label { background-color: #f59e0b; color: white; border-color: #f59e0b; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3); } 
    .radio-group input[value="Alpha"]:checked + label { background-color: #ef4444; color: white; border-color: #ef4444; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3); } 
    .radio-group input[value="Terlambat"]:checked + label { background-color: #f97316; color: white; border-color: #f97316; box-shadow: 0 2px 8px rgba(249, 115, 22, 0.3); }
    .radio-group input[value="Pulang"]:checked + label { background-color: #6366f1; color: white; border-color: #6366f1; box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3); } 
    
    /* ANIMASI SCROLL HINT KHUSUS HP */
    .scroll-hint { display: none; }

    @media (max-width: 768px) { 
        .card-table { padding: 20px 15px; }
        
        .scroll-hint {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            font-size: 11px;
            color: #E76F51;
            margin-bottom: 10px;
            font-weight: 600;
            animation: swipeAnim 1.5s infinite;
        }

        @keyframes swipeAnim {
            0% { transform: translateX(0); opacity: 0.5; }
            50% { transform: translateX(-5px); opacity: 1; }
            100% { transform: translateX(0); opacity: 0.5; }
        }

        .table-wrapper::-webkit-scrollbar { height: 6px; }
        .table-wrapper::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .table-wrapper::-webkit-scrollbar-track { background-color: #f8fafc; }
    }
</style>

<a href="<?= base_url('operator/dashboard') ?>" class="btn-kembali-khusus">
    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
</a>

<div class="header-title" style="margin-bottom: 20px;">Presensi Manual (Realtime)</div>

<?php if(session()->getFlashdata('msg')):?> 
    <div style="background:#ecfdf5; color:#0f766e; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600; border:1px solid #a7f3d0;">
        <i class="fas fa-check-circle" style="margin-right:8px; font-size:16px;"></i> <?= session()->getFlashdata('msg') ?>
    </div> 
<?php endif;?>
<?php if(session()->getFlashdata('error')):?> 
    <div style="background:#fef2f2; color:#b91c1c; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600; border:1px solid #fecaca;">
        <i class="fas fa-exclamation-triangle" style="margin-right:8px; font-size:16px;"></i> <?= session()->getFlashdata('error') ?>
    </div> 
<?php endif;?>

<div class="card-table">
    <form action="<?= base_url('operator/simpan_manual') ?>" method="post">
        
        <div class="info-time">
            <div style="font-size: 15px;"><i class="far fa-calendar-alt"></i> Tanggal: <?= date('d M Y') ?> &nbsp;|&nbsp; <i class="far fa-clock"></i> <span id="live-clock">Loading...</span></div>
            <div class="aturan-text">
                <i class="fas fa-info-circle"></i> <strong>Aturan Saat Ini (Berdasarkan Setting):</strong><br>
                - Jika absen Hadir di atas jam <strong><?= $jam_masuk ?></strong>, status otomatis menjadi "Terlambat".<br>
                - Tombol Pulang tidak dapat digunakan sebelum jam <strong><?= $jam_pulang ?></strong>.
            </div>
        </div>

        <div class="scroll-hint">
            <i class="fas fa-hand-point-left" style="margin-right: 5px;"></i> Geser tabel ke kiri untuk isi presensi
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 25%;">Nama Lengkap</th>
                        <th style="width: 20%;">Jabatan & NIP</th>
                        <th style="width: 50%;">Pilih Status Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($pegawai as $p): ?>
                    <tr>
                        <td align="center" style="font-weight: bold; color: #64748b;"><?= $no++ ?></td>
                        <td><strong style="color: #1e293b; font-size: 14px;"><?= esc($p['nama_lengkap']) ?></strong></td>
                        <td>
                            <span style="background:#f0fdfa; color:#0f766e; padding:4px 10px; border-radius:50px; font-size:11px; font-weight:600; border: 1px solid #ccfbf1; display:inline-block; margin-bottom:5px;"><?= esc($p['jabatan']) ?></span><br>
                            <span style="font-family: monospace; font-weight: 600; color: #475569; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 11px;"><?= esc($p['nip']) ?></span>
                        </td>
                        <td>
                            <div class="radio-group">
                                <div><input type="radio" name="presensi[<?= $p['id'] ?>]" id="h_<?= $p['id'] ?>" value="Hadir"><label for="h_<?= $p['id'] ?>">Hadir</label></div>
                                <div><input type="radio" name="presensi[<?= $p['id'] ?>]" id="i_<?= $p['id'] ?>" value="Izin"><label for="i_<?= $p['id'] ?>">Izin</label></div>
                                <div><input type="radio" name="presensi[<?= $p['id'] ?>]" id="t_<?= $p['id'] ?>" value="Terlambat"><label for="t_<?= $p['id'] ?>">Telat</label></div>
                                <div><input type="radio" name="presensi[<?= $p['id'] ?>]" id="a_<?= $p['id'] ?>" value="Alpha"><label for="a_<?= $p['id'] ?>">Alpha</label></div>
                                <div><input type="radio" name="presensi[<?= $p['id'] ?>]" id="p_<?= $p['id'] ?>" value="Pulang" onclick="cekJamPulang(this)"><label for="p_<?= $p['id'] ?>">Pulang</label></div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <button type="submit" class="btn-submit">
            <i class="fas fa-paper-plane" style="margin-right: 8px;"></i> SIMPAN DATA PRESENSI
        </button>
    </form>
</div>

<script>
    // Tarik data jam dari database ke Javascript
    const jamPulangAturan = "<?= $jam_pulang ?>";

    function updateClock() { 
        const now = new Date(); 
        document.getElementById('live-clock').innerText = now.toLocaleTimeString('id-ID'); 
    }
    
    function cekJamPulang(el) {
        const now = new Date();
        const jamSekarang = now.getHours().toString().padStart(2, '0') + ":" + 
                            now.getMinutes().toString().padStart(2, '0') + ":" + 
                            now.getSeconds().toString().padStart(2, '0');
        
        // Proteksi di sisi Browser
        if (jamSekarang < jamPulangAturan) {
            alert("❌ DITOLAK!\nBelum waktunya absen PULANG.\n\nAturan Jam Pulang: " + jamPulangAturan + "\nJam Sekarang: " + jamSekarang);
            el.checked = false; // Batalkan centang radio button
        }
    }

    setInterval(updateClock, 1000); 
    updateClock();
</script>
<?= $this->endSection() ?>