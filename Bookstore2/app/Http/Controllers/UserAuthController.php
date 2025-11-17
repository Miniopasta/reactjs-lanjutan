<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserAuthController extends Controller
{
    /**
     * 🧭 Menampilkan form login user.
     * Jika sudah login, diarahkan otomatis sesuai role.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.home');
        }

        return view('user.auth.login');
    }

    /**
     * 🔐 Proses login user.
     * Validasi kredensial dan autentikasi dengan opsi "Remember Me".
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 🚫 Cegah admin login lewat form user
            if ($user->role !== 'user') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akses ditolak. Hanya pengguna biasa yang dapat login di sini.',
                ])->onlyInput('email');
            }

            return redirect()->route('user.home')->with('success', 'Login berhasil 👋');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ])->onlyInput('email');
    }

    /**
     * 🧭 Menampilkan form register user.
     * Jika sudah login, arahkan ke home.
     */
    public function showRegisterForm()
    {
        if (Auth::check() && Auth::user()->role === 'user') {
            return redirect()->route('user.home');
        }

        return view('user.auth.register');
    }

    /**
     * 📝 Proses pendaftaran user baru.
     * Membuat akun dengan role 'user' dan login otomatis.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('user.home')
            ->with('success', 'Akun berhasil dibuat ✅');
    }

    /**
     * 🚪 Logout user.
     * Menghapus sesi dan token keamanan.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.login')
            ->with('success', 'Berhasil logout 👋');
    }
}
