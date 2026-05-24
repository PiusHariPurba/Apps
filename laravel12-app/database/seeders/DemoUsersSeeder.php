<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * DemoUsersSeeder — Membuat 2 akun demo untuk testing chat.
 *
 * Kredensial akun demo:
 *  Client   : email=client@demo.com   / password=demo12345
 *  Freelancer: email=freelancer@demo.com / password=demo12345
 *
 * Jalankan: php artisan db:seed --class=DemoUsersSeeder
 */
class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Demo Client
        User::updateOrCreate(
            ['email' => 'client@demo.com'],
            [
                'name'         => 'Demo Client',
                'username'     => 'demo_client',
                'phone_number' => '081234567890',
                'email'        => 'client@demo.com',
                'password'     => Hash::make('demo12345'),
                'role'         => 'client',
                'provider'     => 'email',
                'status'       => 'active',
            ]
        );

        // Demo Freelancer
        User::updateOrCreate(
            ['email' => 'freelancer@demo.com'],
            [
                'name'         => 'Demo Freelancer',
                'username'     => 'demo_freelancer',
                'phone_number' => '089876543210',
                'email'        => 'freelancer@demo.com',
                'password'     => Hash::make('demo12345'),
                'role'         => 'freelancer',
                'provider'     => 'email',
                'status'       => 'active',
            ]
        );

        $this->command->info('✅ Demo accounts created:');
        $this->command->info('   Client    : client@demo.com     / demo12345');
        $this->command->info('   Freelancer: freelancer@demo.com / demo12345');
    }
}
