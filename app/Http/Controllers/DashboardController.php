<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Presensi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil session
        $nis = session('nis');
        $role = session('role');

        // Ambil data siswa login
        $siswa = Siswa::where('nis', $nis)->first();

        // 🔥 TAMBAHAN PENTING: set session profile
        if ($siswa) {
            session([
                'nama' => $siswa->nama_siswa,
                'foto' => $siswa->foto,
            ]);
        }

        // Ambil absensi
        $absensi = [];

        if ($nis) {
            $absensi = Presensi::where('nis', $nis)
                ->orderBy('id_absen', 'desc')
                ->get();
        }

        // Statistik
        $total_siswa = Siswa::count();
        $absensi_hari_ini = Presensi::whereDate('tgl', date('Y-m-d'))->count();
        $total_hadir = Presensi::count();

        $total_jurusan = DB::table('jurusan')->exists()
            ? DB::table('jurusan')->count()
            : 0;

        $total_izin = Presensi::where('id_status', 2)->count();
        $total_sakit = Presensi::where('id_status', 3)->count();

        // ADMIN
        if ($role == 'admin') {
            return view('admin.dashboard', compact(
                'siswa',
                'absensi',
                'total_siswa',
                'absensi_hari_ini',
                'total_hadir',
                'total_jurusan',
                'total_izin',
                'total_sakit'
            ));
        }

        // SISWA
        return view('siswa.dashboard', compact(
            'siswa',
            'absensi',
            'total_siswa',
            'absensi_hari_ini',
            'total_hadir',
            'total_jurusan'
        ));
    }
}