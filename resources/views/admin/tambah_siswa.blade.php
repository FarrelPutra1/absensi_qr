@extends('dashboard')

@section('content')
<style>
    /* --- CSS TAMBAH SISWA MATCHING WITH DASHBOARD --- */
    .container { 
        padding: 40px; 
        max-width: 600px; /* Ukuran form dibuat lebih ramping agar fokus */
        margin: 0 auto;
    }

    h2 { 
        font-size: 28px; 
        font-weight: 800; 
        letter-spacing: -1px; 
        margin-bottom: 5px;
        color: white;
        text-align: center;
    }

    .subtitle {
        text-align: center;
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 30px;
    }

    /* CARD FORM DENGAN GLASSMORPHISM */
    .form-card { 
        background: rgba(30, 41, 59, 0.7); 
        backdrop-filter: blur(15px); 
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1); 
        border-radius: 24px; 
        padding: 40px; 
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* INPUT STYLING */
    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    input[type="text"], select {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-size: 15px;
        outline: none;
        transition: 0.3s;
    }

    input:focus, select:focus {
        border-color: #6366f1;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    select option {
        background: #1e293b;
        color: white;
    }

    /* BUTTONS */
    .btn-save {
        width: 100%;
        padding: 16px;
        background: #10b981; /* Warna hijau sukses */
        border: none;
        color: #064e3b;
        font-weight: 800;
        font-size: 16px;
        border-radius: 12px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    .btn-save:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
        color: white;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .back-link:hover {
        color: #6366f1;
    }

    /* ERROR HANDLING */
    .alert-error {
        background: rgba(239, 68, 68, 0.2);
        color: #f87171;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #ef4444;
        margin-bottom: 20px;
        font-size: 13px;
        text-align: center;
    }
</style>

<div class="container">
    <header>
        <h2>Tambah Data Siswa</h2>
        <div class="subtitle">Daftarkan siswa baru ke dalam sistem presensi</div>
    </header>

    <div class="form-card">
        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/tambah-siswa">
            @csrf

            <div class="form-group">
                <label>Nomor Induk Siswa (NIS)</label>
                <input type="text" name="nis" placeholder="Contoh: 12345" required autofocus>
            </div>

            <div class="form-group">
                <label>Nama Lengkap Siswa</label>
                <input type="text" name="nama_siswa" placeholder="Masukkan nama sesuai raport" required>
            </div>

            <div class="form-group">
                <label>Program Keahlian / Jurusan</label>
                <select name="id_jurusan" required>
                    <option value="" disabled selected>Pilih Jurusan</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id_jurusan }}">
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-save">Simpan Data Siswa</button>
        </form>

        <a href="/dashboard" class="back-link"> Kembali ke Dashboard</a>
    </div>
</div>
@endsection