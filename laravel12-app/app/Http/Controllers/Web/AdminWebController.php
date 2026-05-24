<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

/**
 * AdminWebController — menyajikan halaman admin (Blade views).
 *
 * Auth & admin check dilakukan di sisi client via JavaScript + API /api/user.
 * Tidak menggunakan middleware auth di web routes karena token disimpan
 * di localStorage (SPA-like pattern, sama seperti dashboard user).
 */
class AdminWebController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function jobs()
    {
        return view('admin.jobs');
    }

    public function projects()
    {
        return view('admin.projects');
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
