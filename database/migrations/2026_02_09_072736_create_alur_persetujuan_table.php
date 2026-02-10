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
        Schema::create('alur_persetujuan', function (Blueprint $table) {
    $table->id();

    $table->foreignId('jenis_surat_id')
          ->constrained('jenis_surat');

    $table->integer('level_persetujuan');

    $table->boolean('wajib')->default(true);

    $table->integer('batas_waktu')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alur_persetujuan');
    }
};
