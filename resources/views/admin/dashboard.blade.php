@extends('dashboard')

@section('content')
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    /* --- DASHBOARD OPTIMIZATION & DESIGN --- */
    .container { 
        padding: 40px; 
        max-width: 1200px;
        margin: 0 auto;
        /* Memastikan konten utama tidak lag saat animasi sidebar */
        will-change: transform, opacity;
    }

    /* HEADER SECTION */
    header {
        margin-bottom: 40px;
        animation: fadeIn 0.8s ease-out;
    }

    h2 { 
        font-size: 32px; 
        font-weight: 850; 
        letter-spacing: -1.5px; 
        margin: 0;
        color: white;
    }

    .welcome { 
        color: #94a3b8; 
        margin-top: 8px;
        font-size: 15px;
    }

    /* STATS GRID */
    .stats-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
        gap: 20px; 
        margin-bottom: 30px; 
    }

    .stat-card { 
        background: rgba(255, 255, 255, 0.03); 
        backdrop-filter: blur(12px); 
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08); 
        border-radius: 24px; 
        padding: 25px; 
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), 
                    background 0.3s ease, 
                    border-color 0.3s ease; 
    }

    .stat-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.07);
        border-color: var(--primary);
    }

    .stat-title { 
        font-size: 11px; 
        color: #94a3b8; 
        text-transform: uppercase; 
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .stat-value { 
        font-size: 36px; 
        font-weight: 800; 
        margin-top: 10px; 
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* QUICK ACTIONS (GRID REFINED FOR 3 ITEMS) */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 40px;
    }

    .btn-action {
        background: rgba(99, 102, 241, 0.08);
        border: 1px solid rgba(99, 102, 241, 0.15);
        border-radius: 22px;
        padding: 20px;
        color: white;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-action:hover {
        background: var(--primary);
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(99, 102, 241, 0.3);
        border-color: rgba(255,255,255,0.2);
    }

    .btn-action i {
        background: rgba(255,255,255,0.1);
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        transition: 0.3s;
    }

    .btn-action:hover i {
        background: rgba(255,255,255,0.2);
        transform: scale(1.1);
    }

    .btn-label { font-weight: 700; font-size: 13px; }

    /* GLASS CARD MAIN */
    .glass-card { 
        background: rgba(30, 41, 59, 0.5); 
        backdrop-filter: blur(15px); 
        border: 1px solid rgba(255, 255, 255, 0.08); 
        border-radius: 28px; 
        padding: 35px; 
        margin-bottom: 25px; 
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    }

    .glass-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #818cf8;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* GUIDE SECTION */
    .guide-item {
        border-left: 3px solid var(--primary);
        padding-left: 20px;
        margin-bottom: 25px;
        transition: 0.3s;
    }
    
    .guide-item:hover {
        border-left-width: 6px;
        background: rgba(255,255,255,0.02);
    }

    .guide-item h4 { color: white; font-size: 16px; margin-bottom: 5px; }
    .guide-item p { color: #94a3b8; font-size: 14px; line-height: 1.6; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .container { padding: 20px; }
        h2 { font-size: 26px; }
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="container">
    <header>
        <h2>Panel Kontrol Utama</h2>
        <p class="welcome">Selamat bekerja, <strong>{{ session('nama') }}</strong>. Pantau integritas data SMK 11 Malang.</p>
    </header>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Database Siswa</div>
            <div class="stat-value">
                {{ $total_siswa ?? 0 }}
                <i data-lucide="users" style="opacity: 0.2;"></i>
            </div>
        </div>
        <div class="stat-card" style="border-bottom: 3px solid #10b981;">
            <div class="stat-title">Kehadiran Hari Ini</div>
            <div class="stat-value" style="color: #10b981;">
                {{ $absensi_hari_ini ?? 0 }}
                <i data-lucide="user-check" style="opacity: 0.3;"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Total Jurusan</div>
            <div class="stat-value">
                {{ $total_jurusan ?? 0 }}
                <i data-lucide="layers" style="opacity: 0.2;"></i>
            </div>
        </div>
    </div>

    <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 15px; margin-left: 10px;">
        Aksi Cepat Administrator
    </div>
    <div class="quick-actions">
        <a href="/tambah-siswa" class="btn-action">
            <i data-lucide="user-plus"></i>
            <span class="btn-label">Siswa Baru</span>
        </a>
        <a href="/admin/izin" class="btn-action" style="border-color: rgba(245, 158, 11, 0.3); background: rgba(245, 158, 11, 0.05);">
            <i data-lucide="clipboard-check" style="color: #f59e0b;"></i>
            <span class="btn-label">Validasi Izin</span>
        </a>
        <a href="/admin/laporan" class="btn-action" style="border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.05);">
            <i data-lucide="file-text" style="color: #10b981;"></i>
            <span class="btn-label">Rekap Laporan</span>
        </a>
    </div>

    <div class="glass-card">
        <h3><i data-lucide="shield-check"></i> Integritas Sistem</h3>
        <p style="color: #cbd5e1; line-height: 1.8; font-size: 15px;">
            Sebagai Administrator, Anda memegang otoritas penuh. Gunakan menu <strong>Validasi Izin</strong> di Sidebar untuk memverifikasi absensi siswa yang berhalangan agar riwayat kehadiran mereka tetap sinkron. Sistem akan merekam setiap perubahan data sebagai bagian dari audit keamanan digital sekolah.
        </p>
    </div>

    <div class="glass-card">
        <h3><i data-lucide="book-open"></i> Protokol Operasional</h3>
        <div class="guide-section">
            <div class="guide-item">
                <h4>Pemeliharaan Identitas</h4>
                <p>Akses menu <strong>Master QR</strong> di Sidebar untuk generate ulang kode hanya jika siswa melapor kehilangan akses. Satu NIS hanya boleh memiliki satu kode aktif dalam satu waktu.</p>
            </div>
            <div class="guide-item">
                <h4>Audit Kehadiran</h4>
                <p>Data masuk secara real-time. Jika terjadi anomali pada mesin scanner lobi, lakukan pengecekan log melalui menu rekap laporan.</p>
            </div>
            <div class="guide-item" style="margin-bottom: 0;">
                <h4>Keamanan Sesi</h4>
                <p>Sesi admin akan kadaluarsa secara otomatis. Selalu gunakan tombol <strong>Keluar</strong> jika Anda mengakses panel ini dari perangkat publik.</p>
            </div>
        </div>
    </div>
</div>

<script>
    // Memastikan Ikon Lucide Dimuat
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection