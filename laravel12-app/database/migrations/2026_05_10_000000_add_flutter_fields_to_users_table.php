<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tambah kolom yang dibutuhkan Flutter Mobile App
 * - username    : handle unik (opsional, bisa null jika daftar lewat Web Company)
 * - phone_number: nomor HP (opsional)
 * - role        : peran user di aplikasi mobile (client | freelancer)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // username unik (nullable untuk user yg daftar lewat Web Company)
            $table->string('username')->nullable()->unique()->after('name');

            // nomor HP (nullable)
            $table->string('phone_number', 20)->nullable()->after('username');

            // role mobile: client atau freelancer (default client)
            $table->enum('role', ['client', 'freelancer'])->default('client')->after('phone_number');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'phone_number', 'role']);
        });
    }
};
