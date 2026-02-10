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
        Schema::create('surat_internal', function (Blueprint $table) {
    $table->id();

    $table->foreignId('surat_keluar_id')
          ->constrained('surat_keluar')
          ->cascadeOnDelete();

    $table->string('tujuan_lembaga');

    $table->string('tingkat_kerahasiaan')->nullable();

    $table->date('batas_waktu_respon')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_internal');
    }
};
