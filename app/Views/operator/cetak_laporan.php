<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi - Desa Air Asam</title>
    <style>
        body { font-family: 'Times New Roman', serif; color: #000; padding: 20px; }
        
        /* KOP SURAT */
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .kop-surat p { margin: 0; font-size: 14px; }

        /* TABEL */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; font-size: 12px; }
        th { background-color: #eee; }
        
        /* TANDA TANGAN */
        .ttd-area { margin-top: 50px; display: flex; justify-content: flex-end; }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-space { height: 80px; }

        /* TOMBOL NAVIGASI (Hanya di Layar) */
        .nav-buttons {
            text-align: center; margin-bottom: 30px; padding: 10px;
            background: #f0f0f0; border: 1px dashed #ccc;
        }
        
        .btn {
            padding: 10px 20px; margin: 0 5px; border-radius: 5px; 
            text-decoration: none; font-weight: bold; cursor: pointer; border: none;
        }
        
        .btn-print { background: #2A9D8F; color: white; } /* Tombol Cetak (Teal) */
        .btn-back { background: #555; color: white; }      /* Tombol Kembali (Abu) */

        /* HILANGKAN TOMBOL SAAT DIPRINT */
        @media print {
            .nav-buttons { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="nav-buttons">
        <a href="<?= base_url('operator/dashboard') ?>" class="btn btn-back">
            ← Kembali ke Dashboard
        </a>

        <button onclick="window.print()" class="btn btn-print">
            🖨️ Cetak / Simpan PDF
        </button>
    </div>

    <div class="kop-surat">
        <h2>PEMERINTAH DESA AIR ASAM</h2>
        <p>Kecamatan Lubai, Kabupaten Muara Enim, Sumatera Selatan</p>
        <p><i>Laporan Presensi Perangkat Desa</i></p>
    </div>

    <div style="text-align:center; font-weight:bold; margin-bottom:20px;">
        PERIODE: BULAN <?= $bulan ?> TAHUN <?= $tahun ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
                <th>Ket</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($laporan)): ?>
                <tr><td colspan="8">Tidak ada data presensi.</td></tr>
            <?php else: ?>
                <?php $no=1; foreach($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td style="text-align:left; padding-left:10px;"><?= esc($row['nama_lengkap']) ?></td>
                    <td><?= esc($row['jabatan']) ?></td>
                    <td><?= substr($row['waktu_masuk'], 0, 5) ?></td>
                    <td><?= ($row['waktu_keluar']) ? substr($row['waktu_keluar'], 0, 5) : '-' ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['tipe'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="ttd-area">
        <div class="ttd-box">
            <p>Air Asam, <?= date('d F Y') ?></p>
            <p>Kepala Desa,</p>
            <div class="ttd-space"></div>
            <p><strong>( ................................. )</strong></p>
        </div>
    </div>

</body>
</html>