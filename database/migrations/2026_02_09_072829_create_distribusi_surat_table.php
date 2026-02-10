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
        Schema::create('distribusi_surat', function (Blueprint $table) {
    $table->id();

    $table->foreignId('surat_keluar_id')
          ->constrained('surat_keluar')
          ->cascadeOnDelete();

    $table->string('tujuan');

    $table->string('metode_kirim')->nullable();

    $table->string('status_kirim')->nullable();

    $table->string('bukti_kirim')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribusi_surat');
    }
};
