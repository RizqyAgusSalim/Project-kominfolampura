<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 30)->unique();
            $table->foreignId('pemohon_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('perangkat_daerah_id')->constrained('perangkat_daerah')->restrictOnDelete();
            $table->foreignId('developer_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('judul', 150)->index();
            $table->string('jenis', 40);
            $table->text('deskripsi');
            $table->date('target_selesai')->index();
            $table->string('prioritas', 20)->nullable();
            $table->string('status', 30)->index();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['perangkat_daerah_id', 'status']);
            $table->index(['developer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan');
    }
};
