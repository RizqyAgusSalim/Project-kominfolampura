<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('perangkat_daerah_id')
                ->nullable()
                ->after('id')
                ->constrained('perangkat_daerah')
                ->nullOnDelete();
            $table->string('username', 60)->unique()->after('name');
            $table->string('email')->nullable()->change();
            $table->string('role', 30)->default('operator')->after('password')->index();
            $table->boolean('is_active')->default(true)->after('role')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['perangkat_daerah_id']);
            $table->dropColumn(['perangkat_daerah_id', 'username', 'role', 'is_active']);
        });
    }
};
