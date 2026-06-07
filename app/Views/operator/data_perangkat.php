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

    /* CSS CARD & LAYOUT MODERN */
    .card {
        background: white; 
        border-radius: 15px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        padding: 25px; 
        margin-bottom: 30px;
    }
    
    .header-tools { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 15px; 
        gap: 10px;
    }
    
    .header-tools h3 {
        margin: 0;
        color: #264653;
        font-size: 20px;
        font-weight: 700;
    }

    /* TOMBOL WARNA TEAL */
    .btn-add {
        background-color: #2A9D8F; 
        color: white; 
        padding: 10px 18px;
        border-radius: 8px; 
        text-decoration: none; 
        font-size: 14px; 
        font-weight: 600;
        display: inline-flex; 
        align-items: center;
        gap: 8px;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(42, 157, 143, 0.2);
        white-space: nowrap; /* Mencegah teks tombol turun ke bawah */
    }
    .btn-add:hover { 
        background-color: #21867a; 
        transform: translateY(-2px); 
        box-shadow: 0 6px 15px rgba(42, 157, 143, 0.3);
    }

    /* TOMBOL AKSI KECIL */
    .btn-action { 
        padding: 8px 12px; 
        border-radius: 6px; 
        color: white; 
        text-decoration: none; 
        font-size: 12px; 
        margin-right: 5px; 
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none; 
        cursor: pointer; 
        transition: 0.2s;
    }
    .btn-edit { background-color: #2A9D8F; } 
    .btn-edit:hover { background-color: #21867a; }
    .btn-delete { background-color: #E76F51; } 
    .btn-delete:hover { background-color: #c95c43; }
    .btn-disabled { background-color: #cbd5e1; color: #718096; cursor: not-allowed; }

    /* TABEL DEFAULT & SCROLL HINT */
    .scroll-hint {
        display: none; /* Sembunyikan di Laptop */
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto; 
        -webkit-overflow-scrolling: touch; /* Biar scroll di iPhone/Android mulus banget */
        border-radius: 8px;
    }
    
    table { 
        width: 100%; 
        border-collapse: collapse; 
        font-size: 13px; 
        min-width: 800px; /* Paksa tabel lebar agar tidak berantakan */
    }
    th { 
        background-color: #f8fafc; 
        color: #264653; 
        font-weight: 600; 
        text-align: left; 
        padding: 15px 12px; 
        border-bottom: 2px solid #e2e8f0; 
        white-space: nowrap; 
    }
    td { 
        padding: 15px 12px; 
        border-bottom: 1px solid #f1f5f9; 
        vertical-align: middle; 
        color: #4a5568; 
    }
    
    .badge-jabatan { 
        background-color: #f0fdfa; 
        color: #0f766e; 
        padding: 4px 10px; 
        border-radius: 50px; 
        font-size: 11px; 
        font-weight: 600; 
        border: 1px solid #ccfbf1; 
        display: inline-block;
        margin-top: 4px;
    }
    .text-alamat { 
        font-size: 12px; 
        color: #718096; 
        max-width: 250px; 
        line-height: 1.4;
    }

    /* =========================================
       KHUSUS TAMPILAN HP (RESPONSIF TINGKAT DEWA) 
       ========================================= */
    @media (max-width: 768px) {
        .card {
            padding: 15px 12px; /* Ruang dalam card diperkecil biar lega */
        }

        .header-tools {
            flex-direction: row; /* Paksa judul dan tombol tetap SEJAJAR di 1 baris */
            margin-bottom: 10px;
        }

        .header-tools h3 {
            font-size: 16px; /* Font judul dikecilin dikit */
        }

        .btn-add {
            padding: 8px 12px;
            font-size: 12px; /* Tombol dibuat lebih mungil tapi tetap elegan */
        }

        /* MUNCULKAN TEKS PETUNJUK GESER TABEL DENGAN ANIMASI */
        .scroll-hint {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            font-size: 11px;
            color: #E76F51;
            margin-bottom: 8px;
            font-weight: 600;
            animation: swipeAnim 1.5s infinite;
        }

        @keyframes swipeAnim {
            0% { transform: translateX(0); opacity: 0.5; }
            50% { transform: translateX(-5px); opacity: 1; }
            100% { transform: translateX(0); opacity: 0.5; }
        }

        th, td {
            padding: 12px 8px; /* Padding sel tabel dikurangi biar data lebih padat */
            font-size: 12px;
        }

        .table-responsive::-webkit-scrollbar { height: 6px; }
        .table-responsive::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .table-responsive::-webkit-scrollbar-track { background-color: #f8fafc; }
    }
</style>

<a href="<?= base_url('operator/dashboard') ?>" class="btn-kembali-khusus">
    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
</a>

<div class="header-title" style="margin-bottom: 20px;">Data Perangkat & Operator</div>

<?php if(session()->getFlashdata('msg')):?>
    <div style="background: #ecfdf5; color: #0f766e; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; border: 1px solid #a7f3d0; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-check-circle" style="font-size: 18px;"></i> <?= session()->getFlashdata('msg') ?>
    </div>
<?php endif;?>
<?php if(session()->getFlashdata('error')):?>
    <div style="background: #fef2f2; color: #b91c1c; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; border: 1px solid #fecaca; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-triangle" style="font-size: 18px;"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif;?>

<div class="card">
    <div class="header-tools">
        <h3>Daftar Pegawai</h3>
        <a href="<?= base_url('operator/tambah_perangkat') ?>" class="btn-add">
            <i class="fas fa-plus"></i> Tambah Data
        </a>
    </div>

    <div class="scroll-hint">
        <i class="fas fa-hand-point-left" style="margin-right: 5px;"></i> Geser tabel ke kanan
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 8%;">Foto</th>
                    <th style="width: 20%;">Nama & Jabatan</th>
                    <th style="width: 15%;">Wilayah</th>
                    <th style="width: 15%;">NIP</th>
                    <th style="width: 10%;">Usia</th>
                    <th style="width: 20%;">Alamat</th>
                    <th style="width: 12%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($perangkat)): ?>
                    <tr><td colspan="8" align="center" style="padding: 30px; color: #94a3b8;">Belum ada data pegawai.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach($perangkat as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php $foto = (!empty($p['foto_profil'])) ? $p['foto_profil'] : 'default.png'; ?>
                            <img src="<?= base_url('uploads/' . $foto) ?>" onerror="this.src='https://via.placeholder.com/40'" style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:2px solid #e2e8f0; padding: 2px;">
                        </td>
                        <td>
                            <strong style="color: #1e293b; font-size: 14px;"><?= esc($p['nama_lengkap']) ?></strong><br>
                            <span class="badge-jabatan"><?= esc($p['jabatan']) ?></span>
                        </td>
                        <td>
                            <?php if($p['jabatan'] == 'Kepala Dusun' || $p['jabatan'] == 'Ketua RT' || $p['jabatan'] == 'Kepala Desa'): ?>
                                <span style="font-size:12px; color:#64748b; font-weight: 500;">
                                    <?= ($p['dusun'] != '-') ? '<i class="fas fa-map-marker-alt" style="color:#2A9D8F; margin-right:4px;"></i>'.$p['dusun'] : '' ?> 
                                    <?= ($p['rt'] != '-') ? '<br><i class="fas fa-home" style="color:#2A9D8F; margin-right:4px; margin-top:5px;"></i>RT '.$p['rt'] : '' ?>
                                </span>
                            <?php else: ?>
                                <span style="color:#cbd5e1;">-</span>
                            <?php endif; ?>
                        </td>
                        <td><span style="font-family: monospace; font-weight: 600; color: #475569; background: #f1f5f9; padding: 4px 8px; border-radius: 4px;"><?= esc($p['nip']) ?></span></td>
                        <td>
                            <?php 
                                if($p['tgl_lahir'] && $p['tgl_lahir'] != '0000-00-00') {
                                    $l = new DateTime($p['tgl_lahir']); $h = new DateTime();
                                    echo "<strong style='color:#334155;'>".$h->diff($l)->y . "</strong> Thn";
                                } else { echo "<span style='color:#cbd5e1;'>-</span>"; }
                            ?>
                        </td>
                        <td><div class="text-alamat"><?= esc($p['alamat']) ?></div></td>
                        <td>
                            <a href="<?= base_url('operator/edit/' . $p['id']) ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i> Edit</a>
                            <a href="<?= base_url('operator/hapus/' . $p['id']) ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus data pegawai ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="border-top: 4px solid #2A9D8F;">
    <div class="header-tools">
        <h3 style="color: #264653;"><i class="fas fa-user-shield" style="color: #2A9D8F; margin-right: 8px;"></i> Manajemen Operator (Max 3)</h3>
    </div>
    
    <div class="scroll-hint">
        <i class="fas fa-hand-point-left" style="margin-right: 5px;"></i> Geser tabel ke kanan
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">No</th>
                    <th style="width: 30%;">Nama Operator</th>
                    <th style="width: 30%;">Email Login</th>
                    <th style="width: 15%;">Status</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($list_operator)): ?>
                    <tr><td colspan="5" align="center" style="color: #94a3b8;">Data tidak ditemukan.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach($list_operator as $op): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong style="color: #1e293b; font-size: 14px;"><?= esc($op['nama_lengkap']) ?></strong></td>
                        <td><span style="font-family: monospace; color: #475569; background: #f1f5f9; padding: 4px 8px; border-radius: 4px;"><?= esc($op['email']) ?></span></td>
                        <td>
                            <?php if($op['id'] == $id_saya): ?>
                                <span style="color:#059669; font-weight:bold; background:#d1fae5; padding:4px 10px; border-radius:50px; font-size: 11px;"><i class="fas fa-circle" style="font-size:8px; margin-right: 4px;"></i> Online</span>
                            <?php else: ?>
                                <span style="color:#94a3b8; font-size: 12px; font-weight: 500;">Akun Lain</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($op['id'] == $id_saya): ?>
                                <button class="btn-action btn-disabled" disabled><i class="fas fa-ban"></i> Hapus</button>
                            <?php else: ?>
                                <a href="<?= base_url('operator/hapus_operator/' . $op['id']) ?>" 
                                   class="btn-action btn-delete" 
                                   onclick="return confirm('PERINGATAN: Anda yakin ingin menghapus Operator ini?')">
                                   <i class="fas fa-trash"></i> Hapus
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>