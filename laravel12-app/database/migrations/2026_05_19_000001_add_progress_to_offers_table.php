<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            // Persentase progres pengerjaan (0–100)
            $table->unsignedTinyInteger('progress_percent')->default(0)->after('work_result');

            // Status kerja yang dipilih freelancer di Edit Task screen
            $table->enum('work_status', ['on_track', 'in_progress', 'revision', 'completed'])
                  ->default('on_track')
                  ->after('progress_percent');

            // Catatan update (visible to client)
            $table->text('progress_notes')->nullable()->after('work_status');

            // Waktu terakhir freelancer update progres
            $table->timestamp('progress_updated_at')->nullable()->after('progress_notes');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn([
                'progress_percent',
                'work_status',
                'progress_notes',
                'progress_updated_at',
            ]);
        });
    }
};