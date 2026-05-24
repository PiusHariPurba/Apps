<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\TaskWebController;
use App\Http\Controllers\Web\FreelancerWebController;
use App\Http\Controllers\Web\ChatWebController;
use App\Http\Controllers\Web\ProfileWebController;
use App\Http\Controllers\Web\PasswordWebController;

// ── Landing & Auth ────────────────────────────────────────────────────────────
Route::view('/',          'welcome');
Route::view('/login',     'autenti.login')->name('login');
Route::view('/register',  'autenti.register')->name('register');

// ── Password Reset ────────────────────────────────────────────────────────────
Route::get('/forgot-password', [PasswordWebController::class, 'forgot'])->name('password.request');
Route::get('/reset-password',  [PasswordWebController::class, 'reset'])->name('password.reset');

// ── Authenticated Pages ───────────────────────────────────────────────────────
// (Auth check dilakukan di JS — redirect ke /login jika token tidak ada)
Route::get('/dashboard',              [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('tasks')->name('tasks.')->group(function () {
    Route::get('/',        [TaskWebController::class, 'index'])->name('index');
    Route::get('/baru',    [TaskWebController::class, 'create'])->name('create');
    Route::get('/{id}',    [TaskWebController::class, 'show'])->name('show');
});

Route::prefix('freelancers')->name('freelancers.')->group(function () {
    Route::get('/',        [FreelancerWebController::class, 'index'])->name('index');
    Route::get('/{id}',    [FreelancerWebController::class, 'show'])->name('show');
});

Route::prefix('chat')->name('chat.')->group(function () {
    Route::get('/',        [ChatWebController::class, 'index'])->name('index');
    Route::get('/{id}',    [ChatWebController::class, 'show'])->name('show');
});

Route::get('/profil',     [ProfileWebController::class, 'index'])->name('profile');

// ── Admin Console ─────────────────────────────────────────────────────────
// Auth + is_admin check dilakukan di sisi client via JS (pattern sama dgn dashboard)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/',         [App\Http\Controllers\Web\AdminWebController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',    [App\Http\Controllers\Web\AdminWebController::class, 'users'])->name('users');
    Route::get('/jobs',     [App\Http\Controllers\Web\AdminWebController::class, 'jobs'])->name('jobs');
    Route::get('/projects', [App\Http\Controllers\Web\AdminWebController::class, 'projects'])->name('projects');
    Route::get('/settings', [App\Http\Controllers\Web\AdminWebController::class, 'settings'])->name('settings');
});
