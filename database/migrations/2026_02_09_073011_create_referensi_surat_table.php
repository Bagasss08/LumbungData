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
        Schema::create('referensi_surat', function (Blueprint $table) {
    $table->id();

    $table->foreignId('surat_asal')
          ->constrained('surat_keluar');

    $table->foreignId('surat_rujukan')
          ->constrained('surat_keluar');

    $table->string('hubungan')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referensi_surat');
    }
};
