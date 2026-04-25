@extends('dashboard')

@section('content')
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .container { 
        padding: 40px; 
        max-width: 1200px;
        margin: 0 auto;
    }

    h2 { font-size: 32px; font-weight: 850; letter-spacing: -1.5px; color: white; margin-bottom: 5px; }
    .subtitle { color: #94a3b8; margin-bottom: 35px; font-size: 15px; }

    /* BUTTON DOWNLOAD */
    .btn-download {
        display: inline-block;
        margin-bottom: 20px;
        padding: 10px 20px;
        background: #10b981;
        color: white;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-download:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    /* STATS CARD REFINED */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        padding: 25px;
        transition: 0.3s;
    }

    .stat-card:hover { transform: translateY(-5px); border-color: rgba(99, 102, 241, 0.4); }
    .stat-label { font-size: 11px; color: #94a3b8; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }
    .stat-value { font-size: 32px; font-weight: 800; margin-top: 8px; color: white; display: flex; align-items: center; justify-content: space-between; }
    .stat-icon { opacity: 0.2; }

    /* CHARTS LAYOUT */
    .chart-container {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .glass-card {
        background: rgba(30, 41, 59, 0.5);
        backdrop-filter: blur(15px);
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        padding: 30px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .glass-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 25px; color: #818cf8; display: flex; align-items: center; gap: 10px; }

    /* TABLE STYLING */
    .table-responsive { overflow-x: auto; }
    table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
    th { color: #64748b; font-size: 11px; text-transform: uppercase; padding: 10px 20px; text-align: left; font-weight: 800; }
    td { padding: 16px 20px; background: rgba(255, 255, 255, 0.02); font-size: 14px; color: #e2e8f0; border-top: 1px solid rgba(255,255,255,0.02); border-bottom: 1px solid rgba(255,255,255,0.02); }
    td:first-child { border-radius: 16px 0 0 16px; border-left: 1px solid rgba(255,255,255,0.02); }
    td:last-child { border-radius: 0 16px 16px 0; border-right: 1px solid rgba(255,255,255,0.02); }

    .badge { padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .badge-hadir { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .badge-izin { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .badge-sakit { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    @media (max-width: 992px) { .chart-container { grid-template-columns: 1fr; } }
</style>

<div class="container">
    <header>
        <h2>Analistik Presensi</h2>
        <p class="subtitle">Laporan aktivitas kehadiran siswa SMK 11 Malang secara real-time</p>
    </header>

    <!-- 🔥 TOMBOL DOWNLOAD -->
    <a href="/admin/laporan/export" class="btn-download">
        ⬇ Download Laporan
    </a>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Siswa Terdaftar</div>
            <div class="stat-value">{{ $totalSiswa }} <i data-lucide="users" class="stat-icon"></i></div>
        </div>
        <div class="stat-card" style="border-left: 4px solid #10b981;">
            <div class="stat-label">Hadir Hari Ini</div>
            <div class="stat-value" style="color: #10b981;">{{ $hadirHariIni }} <i data-lucide="user-check" class="stat-icon"></i></div>
        </div>
        <div class="stat-card" style="border-left: 4px solid #f59e0b;">
            <div class="stat-label">Izin/Sakit Hari Ini</div>
            <div class="stat-value" style="color: #f59e0b;">{{ $izinHariIni }} <i data-lucide="clock" class="stat-icon"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Rasio Kehadiran</div>
            <div class="stat-value">
                {{ $totalSiswa > 0 ? round(($hadirHariIni / $totalSiswa) * 100) : 0 }}%
                <i data-lucide="trending-up" class="stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <div class="glass-card">
            <h3><i data-lucide="bar-chart-3"></i> Perbandingan 7 Hari Terakhir</h3>
            <canvas id="lineChart" height="150"></canvas>
        </div>

        <div class="glass-card">
            <h3><i data-lucide="pie-chart"></i> Kehadiran Per Jurusan</h3>
            <canvas id="doughnutChart"></canvas>
        </div>
    </div>

    <div class="glass-card">
        <h3><i data-lucide="list"></i> Log Presensi Terbaru</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $r)
                    <tr>
                        <td style="font-weight: 700; color: white;">{{ $r->nama_siswa }}</td>
                        <td>{{ date('d M Y', strtotime($r->tgl)) }}</td>
                        <td>{{ $r->jam_msk ?? '--:--' }}</td>
                        <td>
                            @if($r->id_status == 1)
                                <span class="badge badge-hadir">Hadir</span>
                            @elseif($r->id_status == 2)
                                <span class="badge badge-izin">Izin</span>
                            @elseif($r->id_status == 3)
                                <span class="badge badge-sakit">Sakit</span>
                            @else
                                <span class="badge" style="background:rgba(255,255,255,0.05)">Lainnya</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    const ctxLine = document.getElementById('lineChart').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Hadir',
                    data: @json($dataHadir),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3
                },
                {
                    label: 'Izin/Sakit',
                    data: @json($dataIzin),
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.05)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    borderDash: [5, 5]
                }
            ]
        },
        options: {
            plugins: { 
                legend: { display: true, labels: { color: '#94a3b8', usePointStyle: true } } 
            },
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' }, beginAtZero: true },
                x: { grid: { display: false }, ticks: { color: '#64748b' } }
            }
        }
    });

    const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: @json($labelJurusan),
            datasets: [{
                data: @json($dataJurusan),
                backgroundColor: ['#6366f1', '#10b981', '#facc15', '#ec4899'],
                hoverOffset: 15,
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 20, font: { size: 11 } } }
            }
        }
    });
</script>
@endsection