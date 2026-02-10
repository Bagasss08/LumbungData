<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permohonan_surat', function (Blueprint $table) {
    $table->id();

    $table->string('nomor_permohonan')->unique();

    $table->foreignId('jenis_surat_id')
          ->constrained('jenis_surat');

    $table->foreignId('pemohon_id')
          ->constrained('penduduk');

    $table->timestamp('waktu_pengajuan');

    $table->string('lokasi_pengajuan')->nullable();

    $table->text('keperluan')->nullable();

    $table->string('file_permohonan')->nullable();

    $table->enum('status',['diajukan','diproses','ditolak','selesai'])
          ->default('diajukan');

    $table->text('catatan_petugas')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_surat');
    }
};
