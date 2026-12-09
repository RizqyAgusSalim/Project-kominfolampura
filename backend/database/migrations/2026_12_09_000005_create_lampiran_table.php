<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_id')->constrained('permintaan')->restrictOnDelete();
            $table->foreignId('diunggah_oleh')->constrained('users')->restrictOnDelete();
            $table->string('nama_asli', 255);
            $table->string('path', 255);
            $table->string('mime', 100);
            $table->unsignedInteger('ukuran');
            $table->timestamps();

            $table->index('permintaan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran');
    }
};
