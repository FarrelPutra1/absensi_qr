<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');

        // ================= BASIC STATS =================
        $totalSiswa = DB::table('siswa')->count();

        // Menggunakan 'id_status' sesuai struktur tabel kamu
        // Asumsi: 1 adalah ID untuk 'Hadir'
        $hadirHariIni = DB::table('presensi')
            ->whereDate('tgl', $today)
            ->where('id_status', 1) 
            ->count();

        // Asumsi: 2 adalah Izin, 3 adalah Sakit
        $izinHariIni = DB::table('presensi')
            ->whereDate('tgl', $today)
            ->whereIn('id_status', [2, 3]) 
            ->count();

        $riwayat = DB::table('presensi')
            ->join('siswa', 'presensi.nis', '=', 'siswa.nis')
            ->select('presensi.*', 'siswa.nama_siswa')
            ->orderBy('tgl', 'desc')
            ->limit(10)
            ->get();

        // ================= GRAFIK 7 HARI =================
        $labels = [];
        $dataHadir = [];
        $dataIzin = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));

            $countHadir = DB::table('presensi')
                ->whereDate('tgl', $tanggal)
                ->where('id_status', 1)
                ->count();

            $countIzin = DB::table('presensi')
                ->whereDate('tgl', $tanggal)
                ->whereIn('id_status', [2, 3])
                ->count();

            $labels[] = date('D', strtotime($tanggal));
            $dataHadir[] = $countHadir;
            $dataIzin[] = $countIzin;
        }

        // ================= GRAFIK JURUSAN =================
        $jurusan = DB::table('siswa')
            ->join('presensi', 'siswa.nis', '=', 'presensi.nis')
            ->where('presensi.id_status', 1)
            ->select('siswa.id_jurusan', DB::raw('count(*) as total'))
            ->groupBy('siswa.id_jurusan')
            ->get();

        $labelJurusan = [];
        $dataJurusan = [];

        foreach ($jurusan as $j) {
            if ($j->id_jurusan == 1) $labelJurusan[] = 'RPL';
            elseif ($j->id_jurusan == 2) $labelJurusan[] = 'TKJ';
            else $labelJurusan[] = 'Multimedia';

            $dataJurusan[] = $j->total;
        }

        return view('admin.laporan.laporan', compact(
            'totalSiswa',
            'hadirHariIni',
            'izinHariIni',
            'riwayat',
            'labels',
            'dataHadir',
            'dataIzin',
            'labelJurusan',
            'dataJurusan'
        ));
    }
    public function export()
{
    $data = DB::table('presensi')
        ->join('siswa', 'presensi.nis', '=', 'siswa.nis')
        ->select('siswa.nama_siswa', 'presensi.tgl', 'presensi.jam_msk', 'presensi.id_status')
        ->orderBy('presensi.tgl', 'desc')
        ->get();

    $filename = "laporan_absensi.csv";
    $handle = fopen($filename, 'w+');

    // Header CSV
    fputcsv($handle, ['Nama Siswa', 'Tanggal', 'Jam Masuk', 'Status']);

    foreach ($data as $row) {

        // Konversi status
        if ($row->id_status == 1) $status = 'Hadir';
        elseif ($row->id_status == 2) $status = 'Izin';
        elseif ($row->id_status == 3) $status = 'Sakit';
        else $status = 'Lainnya';

        fputcsv($handle, [
            $row->nama_siswa,
            $row->tgl,
            $row->jam_msk ?? '--:--',
            $status
        ]);
    }

    fclose($handle);

    return response()->download($filename)->deleteFileAfterSend(true);
}

}