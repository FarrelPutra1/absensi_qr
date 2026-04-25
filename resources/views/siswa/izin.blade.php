@extends('dashboard')

@section('content')
<style>
    /* --- CSS FORM IZIN MATCHING WITH DASHBOARD --- */
    .container { 
        padding: 40px; 
        max-width: 800px;
        margin: 0 auto;
    }

    h2 { 
        font-size: 28px; 
        font-weight: 800; 
        letter-spacing: -1px; 
        margin-bottom: 10px;
        color: white;
    }

    .subtitle {
        color: #94a3b8;
        margin-bottom: 30px;
        font-size: 15px;
    }

    /* GLASS CARD STYLE */
    .form-card { 
        background: rgba(30, 41, 59, 0.7); 
        backdrop-filter: blur(15px); 
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1); 
        border-radius: 24px; 
        padding: 40px; 
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    /* FORM STYLING */
    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    label {
        display: block;
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    input[type="text"],
    select,
    textarea {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-size: 15px;
        outline: none;
        transition: 0.3s;
        box-sizing: border-box; /* Pastikan padding tidak menambah lebar */
    }

    input:focus, select:focus, textarea:focus {
        border-color: #6366f1;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    textarea {
        height: 120px;
        resize: none;
    }

    /* SUBMIT BUTTON */
    .btn-submit {
        width: 100%;
        padding: 16px;
        background: #6366f1;
        border: none;
        color: white;
        font-weight: 700;
        font-size: 16px;
        border-radius: 12px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
    }

    /* ALERT STYLING */
    .alert {
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-weight: 600;
        font-size: 14px;
    }
    .alert-success { background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981; }
    .alert-error { background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }

    /* CUSTOM SELECT ARROW */
    select option {
        background: #1e293b;
        color: white;
    }

    /* =========================================
       RESPONSIVE MOBILE STYLES (Di Bawah 768px)
       ========================================= */
    @media (max-width: 768px) {
        .container { 
            padding: 20px; /* Kurangi jarak luar */
        }

        h2 { 
            font-size: 24px; /* Perkecil judul sedikit */
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-card { 
            padding: 25px; /* Kurangi jarak di dalam kartu form */
            border-radius: 20px;
        }

        input[type="text"],
        select,
        textarea {
            padding: 12px 15px; /* Kolom input dibuat sedikit lebih ramping */
            font-size: 14px;
        }

        .btn-submit {
            padding: 14px; /* Tombol submit disesuaikan ketebalannya */
            font-size: 15px;
        }
    }
</style>

<div class="container">
    <header>
        <h2>Pengajuan Izin Siswa</h2>
        <p class="subtitle">Silakan isi formulir di bawah jika Anda berhalangan hadir</p>
    </header>

    <div class="form-card">
        @if(session('success'))
            <div class="alert alert-success"> Berhasil! {{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error"> Terjadi Kesalahan: {{ session('error') }}</div>
        @endif

        <form action="/siswa/izin" method="POST">
            @csrf

            <div class="form-group">
                <label>Nomor Induk Siswa (NIS)</label>
                <input type="text" name="nis" placeholder="Masukkan NIS Anda" required>
            </div>

            <div class="form-group">
                <label>Status Kehadiran</label>
                <select name="status" required>
                    <option value="" disabled selected>Pilih Alasan</option>
                    <option value="2">Izin</option>
                    <option value="3">Sakit</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan / Alasan</label>
                <textarea name="ket" placeholder="Tuliskan detail alasan atau nomor surat dokter jika ada..." required></textarea>
            </div>

            <button type="submit" class="btn-submit">Kirim Laporan</button>
        </form>
    </div>

    <p style="text-align: center; color: #94a3b8; font-size: 13px; margin-top: 30px;">
        Laporan yang dikirim akan diverifikasi oleh Admin Kesiswaan SMK 11 Malang.
    </p>
</div>
@endsection