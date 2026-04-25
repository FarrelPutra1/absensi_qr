@extends('dashboard')

@section('content')
<style>
    /* --- CSS QR SISWA MATCHING WITH DASHBOARD --- */
    .container { 
        padding: 40px; 
        max-width: 1200px;
        margin: 0 auto;
    }

    h2 { 
        font-size: 28px; 
        font-weight: 800; 
        letter-spacing: -1px; 
        margin-bottom: 30px;
        color: white;
        text-align: center;
    }

    /* WRAPPER GRID UNTUK KARTU QR */
    .wrapper {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        justify-items: center;
    }

    /* CARD STYLE DENGAN GLASSMORPHISM */
    .card {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 24px;
        padding: 25px;
        width: 100%;
        max-width: 320px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        text-align: center;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }

    .card:hover {
        transform: translateY(-10px);
        border-color: #6366f1; /* Warna Indigo */
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
    }

    .card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
        color: white;
    }

    .info {
        color: #94a3b8;
        font-size: 13px;
        margin-bottom: 5px;
        font-weight: 500;
    }

    /* KOTAK PUTIH QR */
    .qr-box {
        background: white;
        padding: 15px;
        border-radius: 16px;
        margin: 20px auto;
        display: inline-block;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* TOMBOL DOWNLOAD */
    .btn-download {
        display: block;
        width: 100%;
        padding: 12px;
        background: #6366f1;
        color: white;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-download:hover {
        background: #4f46e5;
        filter: brightness(1.1);
    }

    /* --- TOAST NOTIFICATION --- */
    .toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #10b981;
        color: white;
        padding: 15px 25px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        opacity: 0;
        transform: translateY(20px);
        transition: 0.5s ease-in-out;
        font-weight: 700;
        z-index: 9999;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div class="container">
    <h2>Daftar Kode QR Siswa</h2>

    @if(session('success'))
    <div class="toast" id="toast">
        ✅ {{ session('success') }}
    </div>
    @endif

    <div class="wrapper">
        @foreach($siswa as $s)
        @php
            // Membersihkan NIS dari karakter non-angka
            $nis = preg_replace('/[^0-9]/', '', $s->nis);
        @endphp

        <div class="card">
            <h3>{{ $s->nama_siswa }}</h3>
            <div class="info">NIS: {{ $nis }}</div>
            <div class="info">Jurusan: {{ $s->nama_jurusan ?? '-' }}</div>

            <div class="qr-box">
                {!! QrCode::size(160)->margin(1)->generate($nis) !!}
            </div>

            <a class="btn-download" href="/download-qr/{{ $nis }}">
                Download Kode QR
            </a>
        </div>
        @endforeach
    </div>
</div>

<script>
    window.onload = function () {
        let toast = document.getElementById("toast");
        if (toast) {
            toast.classList.add("show");
            setTimeout(() => {
                toast.classList.remove("show");
            }, 3500);
        }
    };
</script>
@endsection