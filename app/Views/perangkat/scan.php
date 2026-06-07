<?= $this->extend('layout/perangkat_main') ?>

<?= $this->section('content') ?>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<style>
    .scan-area { 
        text-align: center; 
        margin-top: 10px; 
        position: relative; 
        width: 100%;
        max-width: 480px; /* Batas maksimal agar tidak terlalu lebar di desktop */
        margin-left: auto;
        margin-right: auto;
    }
    
    /* WADAH KAMERA - DIBUAT FLEKSIBEL */
    #reader { 
        width: 100% !important; 
        border-radius: 20px; 
        overflow: hidden; 
        background: #000; 
        position: relative;
        display: none !important; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        border: 4px solid white;
        /* min-height dihapus agar tidak narik/zoom */
    }
    
    /* Perbaikan Video agar tidak Zoom berlebihan */
    #reader video { 
        object-fit: contain !important; /* Supaya seluruh area kamera terlihat */
        width: 100% !important;
        height: auto !important;
    }

    #reader__scan_region { display: none !important; }

    /* --- ANIMASI SCANNER --- */
    .scanner-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 10;
        pointer-events: none;
        display: none;
    }
    .scanner-line {
        position: absolute;
        width: 100%;
        height: 3px;
        background: linear-gradient(to right, transparent, #2A9D8F, transparent);
        box-shadow: 0 0 15px 3px rgba(42, 157, 143, 0.8);
        top: 20%;
        animation: scanAnim 2s infinite ease-in-out;
    }
    @keyframes scanAnim {
        0% { top: 20%; }
        50% { top: 80%; }
        100% { top: 20%; }
    }

    /* PESAN STATUS */
    .status-msg { 
        margin-top: 20px; 
        padding: 15px; 
        border-radius: 12px; 
        font-weight: 700; 
        font-size: 14px; 
        display: none; 
        animation: fadeInUp 0.5s;
    }
    .success { background: #dff0d8; color: #3c763d; border: 1px solid #d6e9c6; }
    .error { background: #f2dede; color: #a94442; border: 1px solid #ebccd1; }
    .loading { background: #eaf2fa; color: #5D9CEC; border: 1px solid #5D9CEC; }

    /* LAYAR LOKASI (GPS LOCK) */
    #gps-lock-screen {
        padding: 40px 20px; 
        background: white; 
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        text-align: center;
        display: block;
        border: 1px solid #eee;
    }
    .icon-lock { font-size: 50px; margin-bottom: 20px; animation: pulse 2s infinite; }
    
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }

    .debug-info { 
        margin-top: 20px; 
        font-size: 11px; 
        color: #999; 
        background: #fcfcfc; 
        padding: 10px; 
        border-radius: 10px; 
        border: 1px dashed #ddd; 
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="header-title" style="text-align: center; font-weight: 700; color: #264653; margin-top: 10px;">Scan QR Presensi</div>

<div class="scan-area">
    
    <div id="gps-lock-screen">
        <div id="lock-icon-area">
            <i class="fas fa-map-marker-alt icon-lock" style="color: #2A9D8F;"></i>
        </div>
        <h3 id="lock-title" style="color: #264653; font-size: 18px;">Memvalidasi Lokasi...</h3>
        <p id="lock-desc" style="color:#777; font-size:13px; margin-top: 5px;">Mohon tunggu sebentar.</p>
        
        <div class="debug-info">
            <i class="fas fa-satellite-dish"></i> GPS: <span id="debug-status" style="font-weight: bold;">Mencari Sinyal...</span><br>
            <span id="debug-coord" style="font-family: monospace;"></span>
        </div>
    </div>

    <div style="position: relative; width: 100%;">
        <div id="reader"></div>
        <div class="scanner-overlay" id="scanner-visual">
            <div class="scanner-line"></div>
        </div>
    </div>

    <div id="message" class="status-msg"></div>

    <a href="<?= base_url('perangkat/dashboard') ?>" style="display:inline-block; margin-top:20px; color:#aaa; text-decoration:none; font-weight:600; font-size: 13px; transition: 0.3s;">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<script>
    let myLat = 0;
    let myLong = 0;
    const html5QrCode = new Html5Qrcode("reader");

    function updateDebug(status, lat = '-', long = '-') {
        document.getElementById('debug-status').innerHTML = status;
        document.getElementById('debug-coord').innerHTML = "Lat: " + lat + " | Lon: " + long;
    }

    function checkGPS() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    myLat = position.coords.latitude;
                    myLong = position.coords.longitude;
                    updateDebug("TERKUNCI ✅", myLat.toFixed(6), myLong.toFixed(6));

                    document.getElementById('gps-lock-screen').style.display = 'none';
                    const reader = document.getElementById('reader');
                    reader.style.setProperty('display', 'block', 'important');
                    document.getElementById('scanner-visual').style.display = 'block';
                    
                    startCamera();
                }, 
                function(error) {
                    showGpsError(getErrorMsg(error));
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        } else {
            showGpsError("GPS tidak didukung perangkat ini.");
        }
    }

    function getErrorMsg(error) {
        switch(error.code) {
            case error.PERMISSION_DENIED: return "Izin GPS ditolak.";
            case error.POSITION_UNAVAILABLE: return "Sinyal GPS lemah.";
            case error.TIMEOUT: return "Waktu GPS habis.";
            default: return "Gangguan GPS.";
        }
    }

    function showGpsError(msg) {
        updateDebug("<span style='color:red'>GAGAL ❌</span>");
        document.getElementById('lock-icon-area').innerHTML = '<i class="fas fa-exclamation-triangle icon-lock" style="color:#e74c3c"></i>';
        document.getElementById('lock-title').innerHTML = '<span style="color:#e74c3c">Akses Ditolak</span>';
        document.getElementById('lock-desc').innerHTML = msg + '<br><br><button onclick="location.reload()" style="padding:10px 20px; background:#2A9D8F; color:white; border:none; border-radius:50px; font-weight:600;">Coba Lagi</button>';
    }

    function startCamera() {
        // PERBAIKAN: Hitung ukuran kotak scan secara dinamis berdasarkan lebar layar HP
        const width = document.querySelector('.scan-area').clientWidth;
        const qrSize = Math.floor(width * 0.65); // Kotak bidik 65% dari lebar layar

        const config = { 
            fps: 20, 
            qrbox: { width: qrSize, height: qrSize },
            aspectRatio: 1.0 
        };
        
        html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
        .catch(err => {
            showMessage('error', 'Kamera Error. Pastikan menggunakan HTTPS.');
        });
    }

    const qrCodeSuccessCallback = (decodedText, decodedResult) => {
        if (navigator.vibrate) navigator.vibrate(100);
        html5QrCode.stop().then(() => {
            document.getElementById('scanner-visual').style.display = 'none';
            kirimData(decodedText, myLat, myLong);
        });
    };

    function kirimData(qrCode, lat, long) {
        showMessage('loading', '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...');

        fetch('<?= base_url('perangkat/process_scan') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ qr_code: qrCode, lat: lat, long: long })
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                showMessage('success', '<i class="fas fa-check-circle"></i> ' + data.message);
                setTimeout(() => { window.location.href = '<?= base_url('perangkat/dashboard') ?>'; }, 2000);
            } else {
                showMessage('error', '<i class="fas fa-times-circle"></i> ' + data.message);
                setTimeout(() => { location.reload(); }, 3500);
            }
        })
        .catch(error => { 
            showMessage('error', 'Gagal terhubung ke server.'); 
        });
    }

    function showMessage(type, text) {
        const msgDiv = document.getElementById('message');
        msgDiv.style.display = 'block';
        msgDiv.className = 'status-msg ' + type;
        msgDiv.innerHTML = text;
        if(type === 'loading' || type === 'success') {
            document.getElementById('reader').style.display = 'none';
        }
    }

    checkGPS();
</script>

<?= $this->endSection() ?>