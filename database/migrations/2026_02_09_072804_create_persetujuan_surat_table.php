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
        Schema::create('persetujuan_surat', function (Blueprint $table) {
    $table->id();

    $table->foreignId('surat_keluar_id')
          ->constrained('surat_keluar')
          ->cascadeOnDelete();

    $table->foreignId('approver_id')
          ->constrained('perangkat_desa');

    $table->string('jabatan')->nullable();

    $table->enum('hasil',['disetujui','ditolak','revisi']);

    $table->string('tanda_tangan_digital')->nullable();

    $table->timestamp('waktu_persetujuan')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persetujuan_surat');
    }
};
