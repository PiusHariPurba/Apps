<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('provider')->default('email')->after('email');
            $table->string('status')->default('active')->after('provider');
            $table->boolean('is_admin')->default(false)->after('status');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['provider', 'status', 'is_admin']);
        });
    }
};
