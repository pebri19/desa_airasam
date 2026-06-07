<?= $this->extend('layout/operator_main') ?>

<?= $this->section('content') ?>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<style>
    .btn-back-dashboard { display: none !important; }

    .btn-kembali-khusus {
        display: inline-flex; align-items: center; gap: 8px; 
        text-decoration: none; color: #666; font-weight: 600; 
        font-size: 13px; margin-bottom: 20px; padding: 10px 20px; 
        background: white; border-radius: 50px; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: 0.3s;
    }
    .btn-kembali-khusus:hover { background: #2A9D8F; color: white; transform: translateX(-5px); }

    .scan-card {
        background: white; padding: 30px; border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;
        max-width: 500px; margin: 0 auto;
        border-top: 5px solid #2A9D8F;
    }
    
    .scan-title { color: #264653; font-size: 20px; font-weight: 700; margin-bottom: 20px; }

    /* KOTAK KAMERA */
    #reader { 
        width: 100%; border-radius: 12px; overflow: hidden; 
        background: #1e293b; min-height: 250px; position: relative;
        display: none; /* Dihilangkan !important agar mudah diatur JS */
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    #gps-lock-screen {
        padding: 30px 20px; border: 2px dashed #cbd5e1; border-radius: 12px;
        background: #f8fafc; display: block;
    }
    .icon-lock { font-size: 45px; color: #2A9D8F; margin-bottom: 15px; animation: pulse 1.5s infinite; }
    
    .status-box { margin-top: 20px; padding: 15px; border-radius: 8px; display: none; font-weight: bold; font-size: 14px; }
    .success { background: #d1fae5; color: #059669; border: 1px solid #a7f3d0; }
    .error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .loading { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }

    .debug-info { margin-top: 20px; font-size: 11px; color: #94a3b8; background: #f1f5f9; padding: 10px; border-radius: 6px; }

    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<a href="<?= base_url('operator/dashboard') ?>" class="btn-kembali-khusus">
    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
</a>

<div class="scan-card">
    <div class="scan-title">
        <i class="fas fa-qrcode" style="color: #2A9D8F; margin-right: 8px;"></i> Scan Absen Saya
    </div>
    
    <div id="gps-lock-screen">
        <div id="lock-icon-area">
            <i class="fas fa-satellite-dish icon-lock"></i>
        </div>
        <h4 id="lock-title" style="margin:0; color:#334155;">Menyiapkan Scanner...</h4>
        <p id="lock-desc" style="font-size:13px; color:#64748b; margin-top:8px;">
            Sistem sedang mengecek GPS dan Kamera Anda.
        </p>
        
        <div class="debug-info">
            <i class="fas fa-terminal"></i> Status: <span id="debug-status" style="font-weight:bold;">Memulai...</span><br>
            <span id="debug-coord">Menunggu koordinat lokasi...</span>
        </div>
    </div>
    
    <div id="reader"></div>
    <div id="status-msg" class="status-box"></div>
</div>

<script>
    let myLat = 0;
    let myLong = 0;
    const html5QrCode = new Html5Qrcode("reader");

    function updateDebug(status, lat = '-', long = '-') {
        document.getElementById('debug-status').innerHTML = status;
        document.getElementById('debug-coord').innerHTML = "Lat: " + lat + " | Long: " + long;
    }

    function checkGPS() {
        updateDebug("Mencari Sinyal GPS...", "-", "-");
        
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    myLat = position.coords.latitude;
                    myLong = position.coords.longitude;
                    
                    updateDebug("GPS DITEMUKAN ✅", myLat.toFixed(5), myLong.toFixed(5));
                    startCamera(); // Lanjut buka kamera
                }, 
                function(error) {
                    showCriticalError("Gagal mendapatkan GPS. Pastikan izin lokasi dihidupkan.", "GPS Gagal");
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        } else {
            showCriticalError("Browser tidak mendukung GPS.", "Error Browser");
        }
    }

    function startCamera() {
        // KUNCI PERBAIKAN: TAMPILKAN KOTAK DULU SEBELUM KAMERA NYALA!
        document.getElementById('gps-lock-screen').style.display = 'none';
        document.getElementById('reader').style.display = 'block';

        const config = { 
            fps: 10, 
            qrbox: { width: 250, height: 250 }
            // aspectRatio sengaja saya hapus agar menyesuaikan otomatis dengan layar laptop/HP
        };
        
        // Coba Kamera Belakang dulu (HP)
        html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
        .catch(err => {
            // Kalau gagal, berarti ini Laptop, langsung pakai Kamera Depan/Webcam
            html5QrCode.start({ facingMode: "user" }, config, qrCodeSuccessCallback)
            .catch(err2 => {
                document.getElementById('reader').style.display = 'none';
                showCriticalError("Kamera gagal diakses. Pastikan tidak ada aplikasi (Zoom/Meet) yang sedang memakai kamera.<br><small>Error: " + err2 + "</small>", "Kamera Sibuk");
            });
        });
    }

    const qrCodeSuccessCallback = (decodedText, decodedResult) => {
        html5QrCode.stop().then(() => {
            kirimDataPresensi(decodedText, myLat, myLong);
        });
    };

    function kirimDataPresensi(qrCode, lat, long) {
        tampilkanPesan('loading', '<i class="fas fa-spinner fa-spin"></i> Memproses Absensi...');

        fetch('<?= base_url('operator/process_scan_saya') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ qr_code: qrCode, lat: lat, long: long })
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                tampilkanPesan('success', '<i class="fas fa-check-circle"></i> ' + data.message);
                setTimeout(() => { window.location.href = '<?= base_url('operator/dashboard') ?>'; }, 2000);
            } else {
                tampilkanPesan('error', '<i class="fas fa-times-circle"></i> ' + data.message);
                setTimeout(() => { location.reload(); }, 3000);
            }
        })
        .catch(error => { 
            tampilkanPesan('error', '<i class="fas fa-wifi"></i> Koneksi terputus.'); 
            setTimeout(() => { location.reload(); }, 3000);
        });
    }

    function showCriticalError(msg, title) {
        document.getElementById('gps-lock-screen').style.display = 'block';
        document.getElementById('reader').style.display = 'none';
        document.getElementById('lock-icon-area').innerHTML = '<i class="fas fa-exclamation-triangle icon-lock" style="color:#e24a4a; animation:none;"></i>';
        document.getElementById('lock-title').innerHTML = '<span style="color:#e24a4a">' + title + '</span>';
        document.getElementById('lock-desc').innerHTML = msg + '<br><br><button onclick="location.reload()" style="padding:10px 25px; background:#2A9D8F; color:white; font-weight:bold; border:none; border-radius:8px; cursor:pointer;">Coba Ulangi</button>';
    }

    function tampilkanPesan(type, msg) {
        const box = document.getElementById('status-msg');
        box.style.display = 'block';
        box.className = 'status-box ' + type;
        box.innerHTML = msg;
        if(type === 'loading' || type === 'success') {
            document.getElementById('reader').style.display = 'none';
        }
    }

    window.onload = function() {
        checkGPS();
    };
</script>

<?= $this->endSection() ?>