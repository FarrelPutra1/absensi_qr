<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    // ================= LIST QR SISWA =================
    public function index()
    {
        $siswa = DB::table('siswa')
            ->leftJoin('jurusan', 'siswa.id_jurusan', '=', 'jurusan.id_jurusan')
            ->select(
                'siswa.*',
                'jurusan.nama_jurusan'
            )
            ->get();

        return view('admin.qr', compact('siswa'));
    }

    // ================= DOWNLOAD QR (FIX TANPA IMAGICK) =================
    public function download($nis)
    {
        // bersihkan NIS
        $nis = preg_replace('/[^0-9]/', '', $nis);

        // 🔥 PAKAI SVG (AMAN, TANPA EXTENSION)
        $qr = QrCode::format('svg')
            ->size(400)
            ->margin(2)
            ->generate($nis);

        return response($qr)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="qr-'.$nis.'.svg"');
    }

    // ================= FORM TAMBAH SISWA =================
    public function create()
    {
        $jurusan = DB::table('jurusan')->get();
        return view('admin.tambah_siswa', compact('jurusan'));
    }

    // ================= STORE SISWA =================
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama_siswa' => 'required',
            'id_jurusan' => 'required'
        ]);

        $nis = preg_replace('/[^0-9]/', '', $request->nis);

        Siswa::create([
            'nis' => $nis,
            'nama_siswa' => $request->nama_siswa,
            'id_jurusan' => $request->id_jurusan,
            'id_kelas' => 1,
            'sekolah_id' => 1
        ]);

        return redirect('/qr-siswa')->with('success', 'Siswa berhasil ditambahkan');
    }
}