<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\FreelancerController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\ProgressController;

// ══════════════════════════════════════════════════════════════
//  PUBLIC ROUTES
// ══════════════════════════════════════════════════════════════

// Auth endpoints dilindungi rate limiting — cegah brute-force
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('throttle:3,1')->group(function () {
    Route::post('/forgot-password', [PasswordResetController::class, 'forgotPassword']);
    Route::post('/reset-password',  [PasswordResetController::class, 'resetPassword']);
});

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
});

Route::get('/freelancers',              [FreelancerController::class, 'index']);
Route::get('/freelancers/{id}',         [FreelancerController::class, 'show']);
Route::get('/freelancers/{id}/reviews', [ReviewController::class, 'index']);
Route::get('/tasks',                    [TaskController::class, 'index']);
Route::get('/tasks/{id}',               [TaskController::class, 'show']);

// ══════════════════════════════════════════════════════════════
//  PROTECTED ROUTES
// ══════════════════════════════════════════════════════════════

Route::middleware(['auth:sanctum', 'check_suspended'])->group(function () {

    // ── Auth & Profile ─────────────────────────────────────────
    Route::get('/user',          [AuthController::class, 'user']);
    Route::put('/user',          [AuthController::class, 'updateProfile']);
    Route::put('/user/password', [AuthController::class, 'updatePassword']);
    Route::post('/logout',       [AuthController::class, 'logout']);

    // ── Freelancer profile ─────────────────────────────────────
    Route::put('/freelancers/profile', [FreelancerController::class, 'updateProfile']);

    // ── Tasks ──────────────────────────────────────────────────
    Route::post('/tasks',        [TaskController::class, 'store']);
    Route::put('/tasks/{id}',    [TaskController::class, 'update']);
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

    // ── My Tasks (client: hanya task milik sendiri) ──────────────────────────
    Route::get('/my-tasks', [TaskController::class, 'mine']);

    // ── Offers ────────────────────────────────────────────────
    Route::get('/tasks/{id}/offers',                      [OfferController::class, 'index']);
    Route::post('/tasks/{id}/offers',                     [OfferController::class, 'store']);
    Route::put('/tasks/{taskId}/offers/{offerId}/accept', [OfferController::class, 'accept']);
    Route::put('/tasks/{taskId}/offers/{offerId}/reject', [OfferController::class, 'reject']);

    // ── Freelancer my-offers & progress (FIXED: routes yang hilang) ──
    Route::get('/freelancer/offers',          [OfferController::class, 'myOffers']);
    Route::get('/freelancer/progress',        [ProgressController::class, 'dashboard']);
    Route::put('/offers/{offerId}/progress',  [ProgressController::class, 'update']);

    // ── Reviews ───────────────────────────────────────────────
    Route::post('/offers/{offerId}/review', [ReviewController::class, 'store']);
    Route::get('/offers/{offerId}/reviews', [ReviewController::class, 'offerReviews']);
    Route::get('/clients/{id}/reviews',     [ReviewController::class, 'clientReviews']);

    // ── Payments ──────────────────────────────────────────────
    Route::get('/payments',                [PaymentController::class, 'myPayments']);
    Route::get('/tasks/{taskId}/payment',  [PaymentController::class, 'show']);
    Route::post('/tasks/{taskId}/payment', [PaymentController::class, 'store']);

    // ── Chat ──────────────────────────────────────────────────
    Route::get('/chats',                [ChatController::class, 'index']);
    Route::post('/chats',               [ChatController::class, 'findOrCreate']);
    Route::get('/chats/{id}/messages',  [ChatController::class, 'messages']);
    Route::post('/chats/{id}/messages', [ChatController::class, 'sendMessage']);

    // ── Upload ────────────────────────────────────────────────
    Route::post('/upload', [UploadController::class, 'upload']);

    // ── Notifications ─────────────────────────────────────────
    // PENTING: route /notifications/read-all dan /notifications/unread-count
    // harus didefinisikan SEBELUM Route::apiResource agar tidak bentrok
    // dengan {id} parameter.
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/read-all',    [NotificationController::class, 'readAll']);

    // index (GET /notifications) + update (PUT /notifications/{id}/read)
    Route::apiResource('notifications', NotificationController::class)
         ->only(['index', 'update']);

    // ── Admin ─────────────────────────────────────────────────
    Route::middleware('is_admin')->prefix('admin')->group(function () {
        Route::get('/stats',                [AdminController::class, 'stats']);

        Route::get('/users',                [AdminController::class, 'index']);
        Route::post('/users',               [AdminController::class, 'store']);
        Route::put('/users/{id}',           [AdminController::class, 'update']);
        Route::delete('/users/{id}',        [AdminController::class, 'destroy']);

        Route::get('/tasks',                [AdminController::class, 'tasks']);
        Route::put('/tasks/{id}',           [AdminController::class, 'updateTask']);
        Route::delete('/tasks/{id}',        [AdminController::class, 'destroyTask']);

        Route::get('/offers',               [AdminController::class, 'offers']);

        Route::get('/payments',             [AdminController::class, 'payments']);
        Route::put('/payments/{id}/verify', [AdminController::class, 'verifyPayment']);
    });
});
