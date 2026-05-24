<?php

use App\Http\Controllers\Api\AdminApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin API Routes
|--------------------------------------------------------------------------
|
| Semua route dilindungi auth:sanctum (Sanctum token) + is_admin middleware.
| Gunakan token dari endpoint POST /api/auth/login di laravel12-app,
| atau buat token manual via php artisan tinker.
|
| Base URL: http://localhost:8001/api/admin
|
*/

// ─── Health Check ─────────────────────────────────────────────────────────────
Route::get('/health', fn () => response()->json([
    'status'  => 'ok',
    'service' => 'SkillBantuin Admin API',
    'version' => '2.0.0',
    'time'    => now()->toIso8601String(),
]));

// ─── Protected Admin Routes ───────────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'is_admin'])->prefix('admin')->group(function () {

    // ── Dashboard ──────────────────────────────────────────────────────────
    Route::get('/stats', [AdminApiController::class, 'stats']);

    // ── Users ──────────────────────────────────────────────────────────────
    Route::prefix('users')->group(function () {
        Route::get('/',                          [AdminApiController::class, 'indexUsers']);
        Route::post('/',                         [AdminApiController::class, 'storeUser']);
        Route::get('/{id}',                      [AdminApiController::class, 'showUser']);
        Route::put('/{id}',                      [AdminApiController::class, 'updateUser']);
        Route::delete('/{id}',                   [AdminApiController::class, 'destroyUser']);
        Route::put('/{id}/toggle-status',        [AdminApiController::class, 'toggleUserStatus']);
        Route::put('/{id}/toggle-admin',         [AdminApiController::class, 'toggleAdmin']);
    });

    // ── Tasks ──────────────────────────────────────────────────────────────
    Route::prefix('tasks')->group(function () {
        Route::get('/',         [AdminApiController::class, 'indexTasks']);
        Route::post('/',        [AdminApiController::class, 'storeTask']);
        Route::get('/{id}',     [AdminApiController::class, 'showTask']);
        Route::put('/{id}',     [AdminApiController::class, 'updateTask']);
        Route::delete('/{id}',  [AdminApiController::class, 'destroyTask']);
    });

    // ── Offers (read-only CRUD from admin; mutations via laravel12-app) ────
    Route::prefix('offers')->group(function () {
        Route::get('/',     [AdminApiController::class, 'indexOffers']);
        Route::get('/{id}', [AdminApiController::class, 'showOffer']);
    });

    // ── Payments ───────────────────────────────────────────────────────────
    Route::prefix('payments')->group(function () {
        Route::get('/',              [AdminApiController::class, 'indexPayments']);
        Route::put('/{id}/verify',   [AdminApiController::class, 'verifyPayment']);
        Route::put('/{id}/refund',   [AdminApiController::class, 'refundPayment']);
    });

    // ── Reviews ────────────────────────────────────────────────────────────
    Route::prefix('reviews')->group(function () {
        Route::get('/',         [AdminApiController::class, 'indexReviews']);
        Route::delete('/{id}',  [AdminApiController::class, 'destroyReview']);
    });

    // ── Notifications ──────────────────────────────────────────────────────
    Route::post('/notifications/broadcast', [AdminApiController::class, 'broadcastNotification']);

    // ── Authenticated Admin Info ───────────────────────────────────────────
    Route::get('/me', fn (Request $request) => response()->json([
        'success' => true,
        'data'    => $request->user()->toApiResponse(),
    ]));
});
