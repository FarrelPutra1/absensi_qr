<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Presensi;

class ScanController extends Controller
{
    public function index()
    {
        return view('siswa.scan');
    }

    public function store(Request $request)
    {
        $nis = trim($request->nis);

        $siswa = Siswa::where('nis', $nis)->first();

        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan');
        }

        Presensi::create([
            'nis' => $nis,
            'tgl' => date('Y-m-d'),
            'jam_msk' => date('H:i:s'),
            'jam_klr' => null,
            'id_khd' => 1,
            'ket' => 'Hadir',
            'id_status' => 1
        ]);

        return redirect('/dashboard')->with('success', 'Absensi berhasil');
    }
}