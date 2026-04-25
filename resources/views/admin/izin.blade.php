@extends('dashboard')

@section('content')
<style>
    /* --- CSS DATA IZIN MATCHING WITH DASHBOARD --- */
    .container { 
        padding: 40px; 
        max-width: 1200px;
        margin: 0 auto;
    }

    h2 { 
        font-size: 28px; 
        font-weight: 800; 
        letter-spacing: -1px; 
        margin-bottom: 5px;
        color: white;
    }

    .subtitle {
        color: #94a3b8;
        margin-bottom: 35px;
        font-size: 15px;
    }

    /* GLASS CARD STYLE */
    .glass-card { 
        background: rgba(30, 41, 59, 0.7); 
        backdrop-filter: blur(15px); 
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1); 
        border-radius: 24px; 
        padding: 35px; 
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .glass-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 25px;
        color: #6366f1; /* Indigo */
    }

    /* TABLE STYLING */
    .table-responsive {
        overflow-x: auto;
    }

    table { 
        width: 100%; 
        border-collapse: separate; 
        border-spacing: 0 10px; 
    }

    th { 
        color: #94a3b8; 
        font-weight: 500; 
        font-size: 13px; 
        text-transform: uppercase; 
        padding: 15px 20px; 
        text-align: left; 
    }

    td { 
        padding: 18px 20px; 
        background: rgba(255, 255, 255, 0.03); 
        font-size: 14px; 
        color: #f1f5f9;
        vertical-align: middle;
    }

    td:first-child { border-radius: 15px 0 0 15px; }
    td:last-child { border-radius: 0 15px 15px 0; }

    tr:hover td {
        background: rgba(255, 255, 255, 0.08);
    }

    /* STATUS BADGE */
    .badge {
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
    }
    .badge-izin { background: rgba(99, 102, 241, 0.2); color: #818cf8; border: 1px solid #818cf8; }
    .badge-sakit { background: rgba(245, 158, 11, 0.2); color: #fbbf24; border: 1px solid #fbbf24; }

    .text-nis { font-family: monospace; color: #6366f1; font-weight: bold; }
    .text-ket { color: #cbd5e1; font-style: italic; font-size: 13px; }
</style>

<div class="container">
    <header>
        <h2>Data Laporan Izin Siswa</h2>
        <p class="subtitle">Rekapitulasi permohonan izin dan sakit SMK 11 Malang</p>
    </header>

    <div class="glass-card">
        <h3>Log Keterangan Kehadiran</h3>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td class="text-nis">{{ $d->nis }}</td>
                        <td style="font-weight: 600;">{{ $d->nama_siswa }}</td>
                        <td>{{ $d->tgl }}</td>
                        <td>
                            @if($d->id_status == 2)
                                <span class="badge badge-izin">Izin</span>
                            @else
                                <span class="badge badge-sakit">Sakit</span>
                            @endif
                        </td>
                        <td class="text-ket">{{ $d->ket }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 40px; color: #94a3b8;">
                            Tidak ada data laporan izin hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p style="text-align: center; color: #94a3b8; font-size: 13px; margin-top: 30px;">
        Data ini diperbarui secara otomatis berdasarkan input form izin siswa.
    </p>
</div>
@endsection