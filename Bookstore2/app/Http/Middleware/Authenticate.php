<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * 🚀 Redirect pengguna yang belum login ke halaman login yang sesuai.
     */
    protected function redirectTo($request): ?string
    {
        // Kalau request API (expects JSON), jangan redirect
        if ($request->expectsJson()) {
            return null;
        }

        $path = trim($request->path(), '/');

        // Jika akses URL admin, arahkan ke admin.login
        if (preg_match('/^admin(\/.*)?$/', $path)) {
            return route('admin.login');
        }

        // Selain itu, arahkan ke user.login
        return route('user.login');
    }
}
