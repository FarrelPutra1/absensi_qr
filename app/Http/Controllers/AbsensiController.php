<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\Siswa;

class AbsensiController extends Controller
{
    // ================= SCAN PAGE =================
    public function index()
    {
        $data = Presensi::join('siswa', 'presensi.nis', '=', 'siswa.nis')
            ->select('presensi.*', 'siswa.nama_siswa')
            ->orderBy('presensi.id_absen', 'desc')
            ->limit(10)
            ->get();

        return view('siswa.scan', compact('data'));
    }

    // ================= SCAN HADIR =================
    public function scan(Request $request)
    {
        $nis = $request->nis;

        // VALIDASI SISWA
        $siswa = Siswa::where('nis', $nis)->first();

        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan');
        }

        $today = date('Y-m-d');

        // CEK SUDAH ABSEN
        $cek = Presensi::where('nis', $nis)
            ->where('tgl', $today)
            ->first();

        if ($cek) {
            return back()->with('error', 'Sudah absen hari ini');
        }

        // SIMPAN ABSENSI
        Presensi::create([
            'nis' => $nis,
            'tgl' => $today,
            'jam_msk' => date('H:i:s'),
            'id_status' => 1,
            'ket' => ''
        ]);

        return back()->with('success', 'Absensi berhasil: ' . $siswa->nama_siswa);
    }

    // ================= IZIN =================
    public function izin(Request $request)
    {
        $nis = $request->nis;
        $status = $request->status;
        $ket = $request->ket;

        $siswa = Siswa::where('nis', $nis)->first();

        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan');
        }

        $today = date('Y-m-d');

        $cek = Presensi::where('nis', $nis)
            ->where('tgl', $today)
            ->first();

        if ($cek) {
            return back()->with('error', 'Sudah mengisi absensi hari ini');
        }

        Presensi::create([
            'nis' => $nis,
            'tgl' => $today,
            'jam_msk' => date('H:i:s'),
            'id_status' => $status,
            'ket' => $ket
        ]);

        return back()->with('success', 'Izin berhasil dikirim');
    }

    // ================= FILTER =================
    public function filter(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');

        $data = Presensi::join('siswa', 'presensi.nis', '=', 'siswa.nis')
            ->select('presensi.*', 'siswa.nama_siswa')
            ->where('presensi.tgl', $tanggal)
            ->get();

        return view('absensi.filter', compact('data', 'tanggal'));
    }

    // ================= REKAP =================
    public function rekap()
    {
        $hadir = Presensi::where('id_status', 1)->count();
        $izin  = Presensi::where('id_status', 2)->count();
        $sakit = Presensi::where('id_status', 3)->count();

        return view('absensi.rekap', compact('hadir', 'izin', 'sakit'));
    }

    // ================= LIST IZIN =================
    public function listIzin()
    {
        $data = Presensi::join('siswa', 'presensi.nis', '=', 'siswa.nis')
            ->select('presensi.*', 'siswa.nama_siswa')
            ->whereIn('presensi.id_status', [2, 3])
            ->orderBy('presensi.id_absen', 'desc')
            ->get();

        return view('admin.izin', compact('data'));
    }
}