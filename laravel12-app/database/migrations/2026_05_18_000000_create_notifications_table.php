<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Pemilik notifikasi
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Jenis notifikasi — enum‐like string
            // Nilai yang dipakai: new_message, offer_received, offer_accepted,
            //                     payment_verified, task_completed
            $table->string('type', 50);

            // Judul dan isi teks yang ditampilkan di UI
            $table->string('title', 255);
            $table->string('body', 500);

            // Data tambahan untuk navigasi deep‑link (JSON)
            // Contoh: {"chat_id":12}, {"task_id":5,"offer_id":3}
            $table->json('data')->nullable();

            // Null = belum dibaca; diisi = sudah dibaca
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // Index supaya query unread per‑user cepat
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
