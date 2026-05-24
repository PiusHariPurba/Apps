<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    /**
     * POST /api/forgot-password
     * Kirim link reset password ke email user.
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => true,
                'message' => 'Link reset password sudah dikirim ke email Anda. Cek inbox (atau folder spam).',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengirim email. Coba beberapa saat lagi.',
        ], 429);
    }

    /**
     * POST /api/reset-password
     * Reset password menggunakan token dari email.
     *
     * Body: { email, token, password, password_confirmation }
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email|exists:users,email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->mixedCase()->numbers()],
        ], [
            'password.min'        => 'Password minimal 8 karakter.',
            'password.mixed_case' => 'Password harus mengandung huruf besar dan kecil.',
            'password.numbers'    => 'Password harus mengandung minimal satu angka.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Cabut semua token Sanctum lama → paksa login ulang
                $user->tokens()->delete();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'success' => true,
                'message' => 'Password berhasil direset. Silakan login dengan password baru.',
            ]);
        }

        $errorMessages = [
            Password::INVALID_TOKEN => 'Token tidak valid atau sudah kadaluarsa.',
            Password::INVALID_USER  => 'Email tidak ditemukan.',
            Password::RESET_THROTTLED => 'Terlalu banyak percobaan, coba lagi nanti.',
        ];

        return response()->json([
            'success' => false,
            'message' => $errorMessages[$status] ?? 'Reset password gagal.',
        ], 422);
    }
}
