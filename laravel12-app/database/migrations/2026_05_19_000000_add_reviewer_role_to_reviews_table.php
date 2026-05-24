<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->enum('reviewer_role', ['client', 'freelancer'])
                  ->default('client')
                  ->after('freelancer_id')
                  ->comment('Peran pemberi review: client atau freelancer');

            // Drop foreign keys dulu sebelum bisa drop unique index
            $table->dropForeign(['offer_id']);
            $table->dropForeign(['client_id']);

            // Baru bisa drop unique index
            $table->dropUnique(['offer_id', 'client_id']);

            // Unique constraint baru: 1 review per role per offer
            $table->unique(['offer_id', 'reviewer_role'], 'reviews_offer_reviewer_unique');

            // Re-add foreign keys
            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['offer_id']);
            $table->dropForeign(['client_id']);
            $table->dropUnique('reviews_offer_reviewer_unique');
            $table->dropColumn('reviewer_role');
            $table->unique(['offer_id', 'client_id']);
            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};