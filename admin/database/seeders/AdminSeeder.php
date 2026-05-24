<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin awal untuk login ke panel Filament.
     *
     * Jalankan: php artisan db:seed --class=AdminSeeder
     *
     * PENTING: Ubah password setelah login pertama kali!
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@skillbantuin.com'],
            [
                'name'              => 'Super Admin',
                'username'          => 'superadmin',
                'password'          => Hash::make('Admin@123456'),
                'role'              => 'client',        // role untuk kompatibilitas laravel12-app
                'status'            => 'active',
                'is_admin'          => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin berhasil dibuat:');
        $this->command->table(
            ['Field', 'Value'],
            [
                ['Email',    $admin->email],
                ['Password', 'Admin@123456  ⚠️  Ganti segera!'],
                ['URL',      config('app.url').'/admin'],
            ]
        );
    }
}
