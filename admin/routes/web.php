<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SkillBantuin Admin Panel
|--------------------------------------------------------------------------
|
| Root redirect ke /admin (Filament panel).
| Filament menangani semua /admin/* routes via AdminPanelProvider.
|
*/

Route::get('/', fn () => redirect('/admin'));

Route::get('/health', fn () => response()->json([
    'status'   => 'ok',
    'service'  => 'SkillBantuin Admin Panel',
    'version'  => '2.0.0',
]));
