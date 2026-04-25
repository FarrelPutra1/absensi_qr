@extends('dashboard')

@section('content')
<style>
    .container { 
        padding: 40px; 
        max-width: 1200px;
        margin: 0 auto;
    }

    /* HEADER & PROFILE SECTION */
    header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 35px;
    }

    h2 { 
        font-size: 32px; 
        font-weight: 800; 
        letter-spacing: -1px;
        color: white;
        margin: 0;
    }

    .user-tag {
        background: rgba(99, 102, 241, 0.2);
        color: #818cf8;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid rgba(99, 102, 241, 0.3);
        display: inline-block;
        margin-bottom: 8px;
    }

    /* STATS SUMMARY */
    .stats-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin-bottom: 35px;
    }

    .mini-stat {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 20px;
        border-radius: 20px;
        text-align: center;
    }

    .mini-stat label {
        display: block;
        font-size: 12px;
        color: #94a3b8;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .mini-stat span {
        font-size: 24px;
        font-weight: 800;
        color: white;
    }

    /* ACTION BUTTONS */
    .btn-group-top { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
        gap: 20px; 
        margin-bottom: 35px; 
    }

    .btn-main { 
        padding: 30px 20px; 
        border-radius: 24px; 
        text-decoration: none; 
        font-weight: 700; 
        font-size: 16px;
        text-align: center; 
        color: white; 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        background: rgba(255, 255, 255, 0.05); 
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .btn-main:hover { 
        transform: translateY(-8px); 
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.3);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    /* GLASS CARD SECTION */
    .glass-card { 
        background: rgba(30, 41, 59, 0.7); 
        backdrop-filter: blur(15px); 
        border: 1px solid rgba(255, 255, 255, 0.1); 
        border-radius: 28px; 
        padding: 35px; 
        margin-bottom: 30px; 
    }

    .glass-card h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #6366f1;
    }

    .about-app {
        line-height: 1.8;
        color: #f1f5f9;
        font-size: 15px;
    }

    .about-app strong {
        color: #818cf8;
    }

    .guide-content { color: #cbd5e1; font-size: 15px; line-height: 1.8; }
    .guide-content h4 { 
        color: white; 
        margin: 25px 0 10px 0; 
        font-size: 17px;
        border-left: 4px solid #6366f1;
        padding-left: 12px;
    }

    /* =========================================
       RESPONSIVE MOBILE STYLES (Di Bawah 768px)
       ========================================= */
    @media (max-width: 768px) {
        .container { 
            padding: 20px; /* Kurangi padding utama agar luas di HP */
        }
        
        header { 
            flex-direction: column; 
            align-items: flex-start; 
            gap: 12px; 
            margin-bottom: 25px;
        }

        h2 { 
            font-size: 24px; /* Perkecil font nama */
        }

        .stats-summary {
            grid-template-columns: repeat(2, 1fr); /* Bagi 2 kolom di HP */
            gap: 15px;
            margin-bottom: 25px;
        }

        /* Buat kotak Poin Kedisiplinan mengambil lebar penuh di bawahnya */
        .mini-stat:nth-child(3) {
            grid-column: span 2;
        }

        .btn-group-top {
            grid-template-columns: 1fr; /* Tombol menu tumpuk atas-bawah */
            gap: 15px;
        }

        .btn-main {
            padding: 20px 15px; /* Tombol dibuat sedikit lebih ramping */
            flex-direction: row; /* Ikon dan teks sejajar menyamping */
            justify-content: center;
        }

        .glass-card { 
            padding: 20px; /* Kurangi padding dalam kartu */
            border-radius: 20px;
        }

        .glass-card h3 {
            font-size: 18px;
        }

        .about-app, .guide-content {
            font-size: 14px; /* Teks paragraf sedikit dikecilkan */
        }
    }
</style>

<div class="container">
    <header>
        <div>
            <span class="user-tag">Pelajar Aktif</span>
            <h2>Halo, {{ session('nama_siswa') ?? 'User' }}</h2>
        </div>
        <p style="margin: 0; color: #94a3b8; font-size: 14px;">{{ session('email') }}</p>
    </header>

    <div class="stats-summary">
        <div class="mini-stat">
            <label>Kehadiran</label>
            <span>{{ $total_hadir ?? 0 }} Hari</span>
        </div>
        <div class="mini-stat">
            <label>Izin/Sakit</label>
            <span>{{ $total_izin ?? 0 }} Kali</span>
        </div>
        <div class="mini-stat">
            <label>Poin Kedisiplinan</label>
            <span style="color: #6366f1;">{{ $poin_siswa ?? 100 }}</span>
        </div>
    </div>

    <div class="btn-group-top">
        <a href="/scan" class="btn-main" style="border-bottom: 4px solid #10b981;">
            <span style="font-size: 24px;">📷</span>
            Scan Absensi
        </a>
        <a href="/siswa/izin" class="btn-main" style="border-bottom: 4px solid #facc15;">
            <span style="font-size: 24px;">📝</span>
            Izin / Sakit
        </a>
    </div>

    <div class="glass-card">
        <h3>Tentang Sistem Presensi Digital</h3>
        <div class="about-app">
            Platform ini merupakan sistem <strong>Smart Presence</strong> yang dirancang untuk mempermudah pencatatan kehadiran secara real-time. Dengan menggunakan teknologi QR Code, data kehadiran Anda terintegrasi langsung dengan database kesiswaan, memberikan transparansi data bagi sekolah dan wali murid. Pastikan Anda melakukan absensi tepat waktu untuk menjaga poin kedisiplinan tetap maksimal.
        </div>
    </div>

    <div class="glass-card">
        <h3>Pusat Bantuan & Panduan</h3>
        <div class="guide-content">
            <p>Ikuti prosedur penggunaan fitur aplikasi untuk memastikan data Anda tercatat dengan benar:</p>
            
            <h4>1. Tata Cara Scan Absensi</h4>
            <p>Arahkan kamera perangkat ke QR Code yang disediakan oleh guru mata pelajaran, atau gunakan menu "Tampilkan QR" jika Anda melakukan absensi pada terminal scanner sekolah.</p>
            
            <h4>2. Validasi Izin & Sakit</h4>
            <p>Menu ini digunakan jika Anda berhalangan hadir. Setiap laporan akan diverifikasi secara manual oleh Admin Kesiswaan sebelum status absensi harian Anda diperbarui.</p>
            
            <h4>3. Integritas Data</h4>
            <p>Dilarang keras membagikan screenshot Kode QR pribadi atau melakukan kecurangan presensi. Sistem mencatat perangkat yang digunakan saat melakukan pemindaian.</p>
        </div>
    </div>
</div>
@endsection