<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ─── Register ─────────────────────────────────────────────────────────────
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'username'              => 'nullable|string|max:50|unique:users,username|regex:/^[a-zA-Z0-9_]+$/',
            'phone_number'          => 'nullable|string|max:20',
            'password'              => 'required|string|min:8|confirmed',
            'role'                  => 'nullable|in:client,freelancer',
            'terms'                 => 'accepted',
        ], [
            'terms.accepted'        => 'Anda harus menyetujui syarat & ketentuan.',
            'username.regex'        => 'Username hanya boleh huruf, angka, dan underscore.',
            'username.unique'       => 'Username sudah dipakai, coba yang lain.',
        ]);

        $user = User::create([
            'name'         => $validated['name'],
            'username'     => $validated['username'] ?? null,
            'phone_number' => $validated['phone_number'] ?? null,
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'role'         => $validated['role'] ?? 'client',
            'provider'     => 'email',
            'status'       => 'active',
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success'    => true,
            'message'    => 'Registrasi berhasil. Selamat datang di SkillBantuin!',
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => $user->toApiResponse(),
            'redirect'   => '/',
        ], 201);
    }

    // ─── Login ────────────────────────────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required',
            'role'     => 'nullable|in:client,freelancer',
        ]);

        $identity = trim($request->input('identity'));
        $password = $request->input('password');

        $user = User::where('email', $identity)
                    ->orWhere('username', $identity)
                    ->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'identity' => ['Username/email atau password salah.'],
            ]);
        }

        // ── Cek apakah user di-suspend oleh admin ────────────────────
        if ($user->status === 'suspended') {
            throw ValidationException::withMessages([
                'identity' => ['Akun Anda telah dinonaktifkan oleh admin. Hubungi support untuk informasi lebih lanjut.'],
            ]);
        }

        if ($request->filled('role') && $user->role !== $request->input('role')) {
            throw ValidationException::withMessages([
                'identity' => ['Akun ini tidak terdaftar sebagai ' . $request->input('role') . '.'],
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success'    => true,
            'message'    => 'Login berhasil.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => $user->toApiResponse(),
            'redirect'   => '/',
        ]);
    }

    // ─── Get Authenticated User ───────────────────────────────────────────────
    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user()->toApiResponse(),
        ]);
    }

    // ─── Update Profile ───────────────────────────────────────────────────────
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'         => 'sometimes|string|max:255',
            'username'     => 'sometimes|nullable|string|max:50|unique:users,username,' . $user->id . '|regex:/^[a-zA-Z0-9_]+$/',
            'phone_number' => 'sometimes|nullable|string|max:20',
        ], [
            'username.regex'  => 'Username hanya boleh huruf, angka, dan underscore.',
            'username.unique' => 'Username sudah dipakai, coba yang lain.',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'user'    => $user->fresh()->toApiResponse(),
        ]);
    }

    // ─── Update Password ──────────────────────────────────────────────────────
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        $user->update(['password' => Hash::make($request->password)]);

        $user->tokens()->where('id', '!=', $request->user()->currentAccessToken()->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui.',
        ]);
    }

    // ─── Logout ───────────────────────────────────────────────────────────────
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil. Sampai jumpa!',
        ]);
    }
}