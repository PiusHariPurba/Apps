<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware: cek apakah user yang sudah login masih berstatus 'active'.
 *
 * Mengatasi celah: admin set status = 'suspended', tapi user masih punya
 * token Sanctum aktif. Middleware ini memastikan setiap request
 * authenticated dicek statusnya, dan token dihapus jika user di-ban.
 */
class CheckSuspended
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->status === 'suspended') {
            // Hapus token yang digunakan saat ini agar tidak bisa dipakai lagi
            $user->currentAccessToken()?->delete();

            return response()->json([
                'success' => false,
                'message' => 'Akun Anda telah dinonaktifkan oleh admin. Hubungi support untuk informasi lebih lanjut.',
                'code'    => 'ACCOUNT_SUSPENDED',
            ], 403);
        }

        return $next($request);
    }
}
