<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Middleware multi-role: role:admin,user
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        // 🚫 Belum login
        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()
                ->route('user.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // 🚫 Role tidak sesuai
        if (!in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Access denied. Unauthorized role.'], 403);
            }

            return $user->role === 'admin'
                ? redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.')
                : redirect()->route('user.home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // ✅ Role cocok, lanjut
        return $next($request);
    }
}
    