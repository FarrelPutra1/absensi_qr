@extends('dashboard')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    :root {
        --primary: #6366f1;
        --glass-bg: rgba(30, 41, 59, 0.6);
        --glass-border: rgba(255, 255, 255, 0.1);
        --text-muted: #94a3b8;
        --transition-fluid: all 0.5s cubic-bezier(0.65, 0, 0.35, 1);
    }

    .container { padding: 40px; max-width: 1100px; margin: 0 auto; }

    /* GRID LAYOUT UTAMA */
    .profile-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 30px;
        align-items: start;
    }

    /* CARD STYLE */
    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    /* LEFT SECTION: AVATAR */
    .left-section { text-align: center; position: sticky; top: 100px; }

    .avatar-container {
        position: relative;
        width: 180px;
        height: 180px;
        margin: 0 auto 25px;
        cursor: pointer;
    }

    .avatar-container img {
        width: 100%;
        height: 100%;
        border-radius: 32px;
        object-fit: cover;
        border: 4px solid var(--primary);
        padding: 5px;
        background: rgba(255,255,255,0.05);
        transition: var(--transition-fluid);
    }

    .avatar-container:hover img { transform: scale(1.05) rotate(2deg); }

    .edit-badge {
        position: absolute; bottom: -5px; right: -5px;
        background: var(--primary); width: 42px; height: 42px;
        border-radius: 14px; display: flex; align-items: center;
        justify-content: center; color: white; border: 4px solid #0f172a;
    }

    /* RIGHT SECTION: INFO */
    .info-list {
        background: rgba(255,255,255,0.03);
        border-radius: 24px;
        padding: 10px 25px;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .info-item {
        display: flex; justify-content: space-between;
        align-items: center; padding: 18px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .info-item:last-child { border-bottom: none; }
    .label { color: var(--text-muted); font-size: 14px; }
    .value { color: white; font-weight: 700; font-size: 15px; }

    /* LAYOUT QR & BUTTONS */
    .qr-box {
        display: flex; 
        align-items: center; 
        gap: 20px; 
        background: rgba(255,255,255,0.03); 
        padding: 20px; 
        border-radius: 20px;
    }

    .action-buttons {
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 15px; 
        margin-top: 25px;
    }

    /* ACTION BUTTONS */
    .btn-custom {
        padding: 16px; border-radius: 18px; font-weight: 700;
        font-size: 14px; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        gap: 10px; transition: 0.3s; text-decoration: none; width: 100%;
    }
    .btn-save { background: #10b981; color: white; }
    .btn-back { background: rgba(255,255,255,0.05); color: white; border: 1px solid rgba(255,255,255,0.1); }

    /* MODAL CROPPER */
    #cropperModal {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.85); z-index: 2000;
        align-items: center; justify-content: center; padding: 20px;
    }
    .modal-content {
        background: #1e293b; padding: 25px; border-radius: 28px;
        max-width: 500px; width: 100%; text-align: center;
    }
    .img-container { max-height: 400px; margin-bottom: 20px; overflow: hidden; border-radius: 15px; }
    #imageToCrop { max-width: 100%; display: block; }

    /* =========================================
       RESPONSIVE MOBILE STYLES (Di Bawah 768px)
       ========================================= */
    @media (max-width: 768px) {
        .container { 
            padding: 20px; /* Kurangi padding utama */
        }
        
        .profile-grid { 
            grid-template-columns: 1fr; /* Susun atas-bawah */
            gap: 20px;
        } 
        
        .left-section { 
            position: relative; 
            top: 0; 
        } 
        
        .glass-card { 
            padding: 25px; /* Kurangi padding kartu */
            border-radius: 20px;
        }

        .avatar-container {
            width: 140px; /* Perkecil foto sedikit agar proporsional di HP */
            height: 140px;
        }

        .qr-box {
            flex-direction: column; /* Tumpuk QR dan teks atas-bawah */
            text-align: center;
            padding: 15px;
        }

        .action-buttons {
            grid-template-columns: 1fr; /* Tumpuk tombol atas-bawah */
            gap: 12px;
        }
        
        .info-list {
            padding: 10px 15px; /* Kurangi padding list info */
        }
    }
</style>

<div class="container">
    @if(session('success')) <div style="background:rgba(16,185,129,0.1); color:#10b981; padding:15px; border-radius:15px; margin-bottom:20px; border:1px solid #10b981;">{{ session('success') }}</div> @endif

    <div class="profile-grid">
        <div class="glass-card left-section">
            <div class="avatar-container" onclick="document.getElementById('fotoInput').click()">
                <img id="preview" src="{{ $siswa->foto ? asset('foto/' . $siswa->foto) . '?' . time() : asset('foto/default.jpg') }}">
                <div class="edit-badge"><i data-lucide="camera" size="20"></i></div>
            </div>
            <h2 style="color: white; font-size: 24px;">{{ $siswa->nama_siswa }}</h2>
            <p style="color: var(--text-muted); margin-bottom: 30px;">{{ session('email') }}</p>

            <input type="file" id="fotoInput" hidden accept="image/*">
            <form action="{{ route('profile.upload') }}" method="POST" id="uploadForm">
                @csrf
                <input type="hidden" name="foto_cropped" id="foto_cropped">
            </form>

            <div style="background: rgba(99, 102, 241, 0.1); padding: 15px; border-radius: 15px; border: 1px dashed rgba(99, 102, 241, 0.3); text-align: left;">
                <span style="color: #818cf8; font-size: 11px; font-weight: 800; text-transform: uppercase;">Status Akun</span>
                <p style="color: white; font-weight: 700; margin-top: 5px;">Siswa Terverifikasi</p>
            </div>
        </div>

        <div class="right-section" style="display: flex; flex-direction: column; gap: 25px;">
            
            <div class="glass-card">
                <div style="font-size: 14px; color: var(--primary); font-weight: 800; margin-bottom: 20px;"><i data-lucide="database"></i> DATA AKADEMIK</div>
                <div class="info-list">
                    <div class="info-item"><span class="label">NIS</span><span class="value">{{ $siswa->nis }}</span></div>
                    <div class="info-item"><span class="label">Kelas</span><span class="value">{{ $siswa->id_kelas }}</span></div>
                    <div class="info-item"><span class="label">Gender</span><span class="value">{{ $siswa->jenis_kelamin }}</span></div>
                </div>
            </div>

            <div class="glass-card">
                <div style="font-size: 14px; color: var(--primary); font-weight: 800; margin-bottom: 20px;"><i data-lucide="qr-code"></i> IDENTITAS DIGITAL</div>
                
                <div class="qr-box">
                    <div id="qrArea" style="background: white; padding: 10px; border-radius: 12px; display: inline-block;">
                        {!! QrCode::size(100)->margin(0)->generate($siswa->nis) !!}
                    </div>
                    <p style="color: var(--text-muted); font-size: 13px; margin: 0;">Gunakan kode QR ini untuk proses presensi harian di sekolah.</p>
                </div>
                
                <div class="action-buttons">
                    <button class="btn-custom btn-save" onclick="downloadQR()"><i data-lucide="download" size="18"></i> Simpan QR</button>
                    <a href="/dashboard" class="btn-custom btn-back"><i data-lucide="home" size="18"></i> Dashboard</a>
                </div>
            </div>

        </div>
    </div>
</div>

<div id="cropperModal">
    <div class="modal-content">
        <h3 style="color: white; margin-bottom: 15px;">Sesuaikan Foto</h3>
        <div class="img-container"><img id="imageToCrop"></div>
        <button class="btn-custom btn-save" id="cropButton">Potong & Simpan</button>
        <button class="btn-custom btn-back" onclick="closeModal()" style="margin-top:10px; border:none;">Batal</button>
    </div>
</div>

<script>
    lucide.createIcons();
    let cropper;
    const fotoInput = document.getElementById('fotoInput');
    const cropperModal = document.getElementById('cropperModal');
    const imageToCrop = document.getElementById('imageToCrop');

    fotoInput.addEventListener('change', function (e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function (event) {
                imageToCrop.src = event.target.result;
                cropperModal.style.display = 'flex';
                if (cropper) cropper.destroy();
                cropper = new Cropper(imageToCrop, { aspectRatio: 1, viewMode: 2 });
            };
            reader.readAsDataURL(files[0]);
        }
    });

    document.getElementById('cropButton').addEventListener('click', function () {
        const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
        document.getElementById('foto_cropped').value = canvas.toDataURL('image/jpeg', 0.9);
        document.getElementById('uploadForm').submit();
    });

    function closeModal() { cropperModal.style.display = 'none'; fotoInput.value = ''; }

    function downloadQR() {
        const svg = document.querySelector('#qrArea svg');
        const serializer = new XMLSerializer();
        const source = serializer.serializeToString(svg);
        const blob = new Blob([source], {type: "image/svg+xml;charset=utf-8"});
        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.download = "QR_Siswa_{{ $siswa->nis }}.svg";
        link.click();
    }
</script>
@endsection