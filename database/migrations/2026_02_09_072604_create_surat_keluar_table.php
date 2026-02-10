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
        Schema::create('surat_keluar', function (Blueprint $table) {
    $table->id();

    $table->foreignId('permohonan_id')
          ->constrained('permohonan_surat')
          ->cascadeOnDelete();

    $table->foreignId('template_id')
          ->constrained('template_surat');

    $table->string('nomor_surat')->unique();

    $table->string('hash_dokumen')->nullable();

    $table->timestamp('waktu_penerbitan')->nullable();

    $table->enum('media_cetak',['kertas','elektronik'])->default('elektronik');

    $table->date('tanggal_surat');

    $table->foreignId('penandatangan_id')
          ->nullable()
          ->constrained('perangkat_desa')
          ->nullOnDelete();

    $table->string('file_keluar')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
    }
};
