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
        Schema::create('jenis_surat', function (Blueprint $table) {
    $table->id();

    $table->string('kode_surat')->unique();
    $table->string('nama_resmi_surat');

    $table->string('kategori_urusan')->nullable();
    $table->string('dasar_hukum')->nullable();

    $table->string('tingkat_kepentingan')->nullable();

    $table->integer('retensi_arsip')->nullable();

    $table->boolean('akses_publik')->default(true);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};
