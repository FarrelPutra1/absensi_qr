<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= LOGIN FORM =================
    public function loginForm()
    {
        return view('login');
    }

    // ================= PROSES LOGIN =================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        // ✅ SESSION
        session([
            'nama'  => $user->name ?? 'Admin',
            'email' => $user->email,
            'nis'   => $user->nis ?? null,
            'role'  => $user->role,
            'foto'  => $user->foto ?? 'default.jpg' // 🔥 TAMBAHAN PENTING
        ]);

        $request->session()->regenerate();

        if ($user->role == 'admin') {
            return redirect('/admin/dashboard')->with('success', 'Login berhasil');
        } else {
            return redirect('/siswa/dashboard')->with('success', 'Login berhasil');
        }
    }

    // ================= REGISTER FORM =================
    public function registerForm()
    {
        return view('register');
    }

    // ================= PROSES REGISTER =================
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nis' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        // 🔥 1. CEK NIS ADA DI TABEL SISWA
        $siswa = DB::table('siswa')->where('nis', $request->nis)->first();

        if (!$siswa) {
            return back()->withErrors(['NIS tidak terdaftar! Hubungi admin']);
        }

        // 🔥 2. CEK NIS SUDAH DIGUNAKAN ATAU BELUM
        $cekUser = DB::table('users')->where('nis', $request->nis)->first();

        if ($cekUser) {
            return back()->withErrors(['NIS sudah digunakan untuk akun lain']);
        }

        // 🔥 3. SIMPAN USER
        DB::table('users')->insert([
            'name' => $request->name,
            'nis' => $request->nis,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'ip_address' => $request->ip(),
            'created_on' => time()
        ]);

        return redirect('/login')->with('success', 'Register berhasil, silakan login');
    }

    // ================= LOGOUT =================
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}