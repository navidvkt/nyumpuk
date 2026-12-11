<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureRole = "penjaga pintu" yang memastikan user sudah login,
 * akunnya aktif, dan perannya (role) diizinkan membuka halaman.
 *
 * Cara pakai di routes: ->middleware('role:dosen') atau 'role:admin,dosen'.
 * Middleware ini didaftarkan dengan alias "role" di bootstrap/app.php.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login -> arahkan ke halaman login.
        if ($user === null) {
            return redirect()->route('login');
        }

        // Akun dinonaktifkan admin -> paksa keluar.
        if (! $user->is_active) {
            auth()->logout();

            return redirect()->route('login')
                ->with('error', 'Akun kamu sedang dinonaktifkan. Hubungi administrator.');
        }

        // Peran tidak diizinkan -> tampilkan halaman 403.
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Kamu tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
