@extends('dashboard')

@section('content')
<style>
.container { 
    padding: 40px; 
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

h2 { 
    font-size: 28px; 
    font-weight: 800; 
    margin-bottom: 10px;
    color: white;
}

.subtitle {
    color: #94a3b8;
    margin-bottom: 30px;
    font-size: 15px;
}

.scanner-card { 
    background: rgba(30, 41, 59, 0.7); 
    backdrop-filter: blur(15px); 
    border-radius: 24px; 
    padding: 40px; 
}

#reader {
    width: 100%;
    max-width: 350px;
    margin: auto;
    border: 4px solid #6366f1;
    border-radius: 20px;
    background: black;
}

.btn-scan-start {
    margin-top: 25px;
    padding: 15px 35px;
    background: #6366f1;
    color: white;
    font-weight: 700;
    border-radius: 12px;
    cursor: pointer;
}

.alert {
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: 600;
}

.alert-success { background: rgba(16,185,129,0.2); color:#10b981; }
.alert-error { background: rgba(239,68,68,0.2); color:#ef4444; }

.info-footer {
    margin-top: 30px;
    color: #94a3b8;
    font-size: 13px;
}
</style>

<script src="https://unpkg.com/html5-qrcode"></script>

<div class="container">
    <h2>Pemindai Kode QR</h2>
    <p class="subtitle">Scan QR siswa untuk absensi</p>

    <div class="scanner-card">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div id="reader"></div>

        <button type="button" class="btn-scan-start" onclick="startScanner()">
            Aktifkan Kamera
        </button>

        <form method="POST" action="/scan" id="formScan">
            @csrf
            <input type="hidden" name="nis" id="nis">
        </form>
    </div>

    <div class="info-footer">
        Pastikan kamera diizinkan
    </div>
</div>

<script>
let html5QrCode;
let sudahScan = false;

function startScanner() {

    html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 15,
            qrbox: { width: 250, height: 250 }
        },
        (decodedText) => {

            if (sudahScan) return;
            sudahScan = true;

            let beep = new Audio("https://www.soundjay.com/button/sounds/beep-07.mp3");
            beep.play();

            document.getElementById('nis').value = decodedText;
            document.getElementById('reader').style.borderColor = "#10b981";

            html5QrCode.stop();

            setTimeout(() => {
                document.getElementById('formScan').submit();
            }, 500);
        }
    ).catch(err => {
        alert("❌ Kamera tidak bisa diakses!");
        console.log(err);
    });
}
</script>
@endsection