<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLoginForm()
    {
        return view('login');
    }

    // 2. Proses Login
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Coba login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Ambil role user yang sedang login
            $role = Auth::user()->role;

            // LOGIKA REDIRECT BERDASARKAN ROLE
            if ($role == 'admin') {
                // Jika Admin, ke Dashboard Admin
                return redirect()->route('admin.dashboard');
            } elseif ($role == 'pegawai') {
                // Jika Pegawai, ke Dashboard Pegawai (BARU)
                return redirect()->route('pegawai.dashboard');
            } else {
                // Jika Masyarakat/Pengunjung, ke Dashboard Masyarakat
                return redirect()->route('dashboard.masyarakat');
            }
        }

        // Jika login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    // 3. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Redirect ke Dashboard Masyarakat setelah logout (Halaman Utama)
        return redirect()->route('dashboard.masyarakat');
    }
}