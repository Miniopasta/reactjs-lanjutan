<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminLoginController extends Controller
{
    /**
     * 🧭 Tampilkan form login admin
     */
    public function showLoginForm()
    {
        // Kalau sudah login sebagai admin, langsung ke dashboard
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * 🔐 Proses login admin
     */
    public function login(Request $request)
    {
        // Validasi input login
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba login
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Pastikan hanya admin yang boleh login di sini
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->with('error', 'Akses ditolak! Hanya admin yang bisa login di sini.');
            }

            // Regenerasi session agar aman
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! Selamat datang kembali, Admin.');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    /**
     * 🚪 Logout admin
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil logout.');
    }

    /**
     * 🏠 Dashboard admin
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * 🧾 Tampilkan form register admin
     */
    public function showRegisterForm()
    {
        // 🚫 Kalau sudah ada admin, arahkan ke login
        if (User::where('role', 'admin')->exists()) {
            return redirect()->route('admin.login')
                ->with('warning', 'Admin sudah terdaftar. Silakan login menggunakan akun tersebut.');
        }

        // ✅ Jika belum ada admin, tampilkan halaman register
        return view('admin.auth.register');
    }

    /**
     * 🧩 Proses register admin (hanya boleh sekali)
     */
    public function register(Request $request)
    {
        // 🚫 Cegah pendaftaran ulang kalau admin sudah ada
        if (User::where('role', 'admin')->exists()) {
            return redirect()->route('admin.login')->with('error', 'Admin sudah ada, silakan login.');
        }

        // ✅ Validasi input form register
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // ✅ Simpan admin baru
        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        // 🔐 Login otomatis setelah register
        Auth::login($admin);

        // ✅ Redirect ke dashboard
        return redirect()->route('admin.dashboard')
            ->with('success', 'Akun admin berhasil dibuat dan login otomatis!');
    }
}
