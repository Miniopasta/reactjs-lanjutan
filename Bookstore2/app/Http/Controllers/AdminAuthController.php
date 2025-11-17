<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    /**
     * 🧭 Tampilkan form login admin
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
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba autentikasi
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek apakah role-nya admin
            if ($user->role !== 'admin') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akses ditolak! Hanya admin yang dapat login di sini.',
                ])->onlyInput('email');
            }

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Selamat datang kembali, Admin 👋');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ])->onlyInput('email');
    }

    /**
     * 🧭 Tampilkan form register admin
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
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Buat akun admin baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
        ]);

        Auth::login($user);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Akun admin berhasil dibuat ✅');
    }

    /**
     * 🚪 Logout admin
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session dan regenerate token keamanan
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Anda telah logout 👋');
    }
}
    