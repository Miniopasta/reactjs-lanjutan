<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * 🧭 Menampilkan form login admin
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * 🔐 Proses login admin
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Proses autentikasi
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cek role user
            $user = Auth::user();
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => 'Akses ditolak! Hanya admin yang dapat login di sini.']);
            }

            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali 👋');
        }

        // Jika gagal login
        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ])->onlyInput('email');
    }

    /**
     * 🧭 Menampilkan form register admin
     */
    public function showRegisterForm()
    {
        return view('admin.auth.register');
    }

    /**
     * 📝 Proses register admin baru
     */
    public function register(Request $request)
    {
        // Validasi data
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Simpan akun baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
        ]);

        // Login otomatis setelah register
        Auth::login($user);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Akun admin berhasil dibuat dan login otomatis ✅');
    }

    /**
     * 🚪 Logout admin
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Anda telah logout 👋');
    }
}
