<?= $this->extend('layout/operator_main') ?>

<?= $this->section('content') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<style>
    /* --- TAMPILAN NORMAL (LAPTOP & HP) --- */
    .card-qr {
        background: white; 
        padding: 40px 20px; 
        text-align: center;
        width: 100%;
        max-width: 500px; 
        margin: 20px auto;
        border-radius: 20px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 2px solid #f0f4f8;
    }

    .card-qr h1 { color: #264653; font-size: 26px; font-weight: 800; margin-bottom: 15px; letter-spacing: 1px; }
    
    .badge-date { 
        background-color: #eaf2fa; color: #5D9CEC; padding: 8px 20px; 
        border-radius: 50px; font-size: 16px; font-weight: 600; 
        display: inline-block; margin-bottom: 30px; border: 1px solid #cce0f5;
    }

    #qrcode-container { 
        display: flex; justify-content: center; align-items: center;
        margin: 0 auto 30px auto; padding: 15px; background: white;
        border-radius: 15px; border: 2px dashed #ddd; width: fit-content;
    }

    /* Pastikan gambar responsif mengecil di HP */
    #qrcode-container img, #qrcode-container canvas {
        max-width: 100% !important;
        height: auto !important;
        display: block;
    }

    .btn-print { 
        background-color: #5D9CEC; color: white; border: none; padding: 12px 30px; 
        border-radius: 50px; cursor: pointer; font-weight: 600; font-size: 15px; 
        transition: 0.3s; box-shadow: 0 5px 15px rgba(93, 156, 236, 0.4); 
        width: 100%; max-width: 250px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-print:hover { background-color: #4A89DC; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(93, 156, 236, 0.5); }

    /* --- MODE CETAK (PRINT) --- */
    @media print {
        @page { 
            size: A4 portrait; 
            margin: 1cm; /* Kasih margin sedikit agar printer tidak bingung */
        }

        body, html {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
            height: auto !important;
        }

        /* Sembunyikan semua elemen layout yang tidak perlu */
        .sidebar, .mobile-header, .btn-print, .btn-back-dashboard, .overlay { 
            display: none !important; 
        }

        /* Reset area konten agar full layar kertas */
        .content {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        /* Bikin card-qr tampil normal aja di tengah, JANGAN pakai absolute position */
        .card-qr {
            margin: 0 auto !important;
            padding: 20px !important;
            width: 100% !important;
            max-width: none !important;
            border: none !important;
            box-shadow: none !important;
            position: relative !important;
            transform: none !important;
            left: auto !important;
            top: auto !important;
            page-break-inside: avoid;
        }

        .card-qr h1 { font-size: 36px !important; color: black !important; margin-top: 0 !important; }
        .badge-date { font-size: 20px !important; color: black !important; border: 1px solid black !important; background: transparent !important; }
        
        #qrcode-container { border: none !important; padding: 0 !important; }
        
        #qrcode-container img, #qrcode-container canvas { 
            width: 400px !important; /* Ukuran pas untuk A4 */
            height: 400px !important;
        }
    }

    /* --- KHUSUS HP (LAYAR KECIL) --- */
    @media (max-width: 500px) {
        .card-qr { padding: 30px 15px; margin: 10px auto; width: calc(100% - 20px); }
        .card-qr h1 { font-size: 22px; }
        .badge-date { font-size: 14px; margin-bottom: 20px;}
        #qrcode-container { padding: 10px; border-width: 1px;}
    }
</style>

<div class="card-qr">
    <h1>QR CODE PRESENSI</h1>
    
    <div class="badge-date">
        <i class="far fa-calendar-check"></i> <?= $tanggal ?>
    </div>

    <div id="qrcode-container"></div>

    <button onclick="window.print()" class="btn-print">
        <i class="fas fa-print"></i> Cetak Kertas A4
    </button>
</div>

<script>
    var textQR = "presensi_<?= date('Y-m-d') ?>";
    var container = document.getElementById("qrcode-container");
    
    // KUNCI: Render QR dengan ukuran FIX besar (400px) untuk cetak yang tajam.
    // Nanti di layar HP akan otomatis mengecil karena ada CSS max-width: 100%.
    container.innerHTML = "";
    new QRCode(container, {
        text: textQR,
        width: 400,
        height: 400,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
</script>

<?= $this->endSection() ?>