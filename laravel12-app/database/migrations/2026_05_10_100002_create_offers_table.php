<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->foreignId('freelancer_id')->constrained('users')->onDelete('cascade');
            $table->text('cover_letter');
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('duration_days');
            $table->enum('status', ['pending', 'accepted', 'rejected', 'withdrawn'])->default('pending');
            $table->string('work_result')->nullable();  // file hasil kerja
            $table->timestamps();

            $table->unique(['task_id', 'freelancer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
