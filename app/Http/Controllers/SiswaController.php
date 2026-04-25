<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $fotoName = 'default.jpg';

        if ($request->hasFile('foto')) {
            $fotoName = time().'.'.$request->foto->extension();
            $request->foto->move(public_path('foto'), $fotoName);
        }

        Siswa::create([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'id_kelas' => $request->id_kelas,
            'id_jurusan' => $request->id_jurusan,
            'sekolah_id' => $request->sekolah_id,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp_ortu' => $request->no_hp_ortu,
            'foto' => $fotoName
        ]);

        return redirect('/qr-siswa')->with('success', 'Siswa berhasil ditambahkan');
    }

    // ================= PROFILE (FIX MULTI ROLE) =================
    public function profile()
    {
        $role = session('role');

        // ================= SISWA =================
        if ($role == 'siswa') {

            $nis = session('nis');

            if (empty($nis)) {
                return redirect('/login')->with('error', 'Silakan login dulu');
            }

            $siswa = Siswa::where('nis', $nis)->first();

            if (!$siswa) {
                return redirect('/login')->with('error', 'Data siswa tidak ditemukan');
            }

            return view('siswa.profile', compact('siswa'));
        }

        // ================= ADMIN =================
        if ($role == 'admin') {

            return view('siswa.profile', [
                'siswa' => (object)[
                    'nama_siswa' => session('nama'),
                    'foto' => session('foto') ?? 'default.jpg',
                    'nis' => '-',
                    'id_kelas' => '-',
                    'jenis_kelamin' => '-'
                ]
            ]);
        }

        return redirect('/login');
    }

    public function qrSaya()
    {
        $nis = session('nis');

        if (empty($nis)) {
            return redirect('/login')->with('error', 'Silakan login dulu');
        }

        return view('siswa.qr', compact('nis'));
    }

    // ================= UPLOAD FOTO (FIX MULTI ROLE) =================
    public function uploadFoto(Request $request)
{
    // Cek jika pengiriman melalui Cropper (Base64)
    if ($request->foto_cropped) {
        $data = $request->foto_cropped;

        // Decode Base64 string
        list($type, $data) = explode(';', $data);
        list(, $data)      = explode(',', $data);
        $data = base64_decode($data);

        $namaFile = time() . '.jpg';
        $path = public_path('foto/' . $namaFile);

        // Simpan file ke folder public/foto
        File::put($path, $data);

        $role = session('role');

        // ================= SISWA =================
        if ($role == 'siswa') {
            $nis = session('nis');
            $siswa = Siswa::where('nis', $nis)->first();

            if ($siswa) {
                // Hapus foto lama agar tidak menumpuk
                if ($siswa->foto && $siswa->foto != 'default.jpg') {
                    $oldPath = public_path('foto/' . $siswa->foto);
                    if (File::exists($oldPath)) { File::delete($oldPath); }
                }

                $siswa->foto = $namaFile;
                $siswa->save();
                session(['foto' => $namaFile]);
                return back()->with('success', 'Foto profil berhasil diperbarui!');
            }
        }

        // ================= ADMIN =================
        if ($role == 'admin') {
            session(['foto' => $namaFile]);
            return back()->with('success', 'Foto admin berhasil diperbarui!');
        }
    }

    return back()->with('error', 'Gagal memproses foto.');
}
}