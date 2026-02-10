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
        Schema::create('delegasi_wewenang', function (Blueprint $table) {
    $table->id();

    $table->foreignId('pejabat_asal')
          ->constrained('perangkat_desa');

    $table->foreignId('pejabat_pengganti')
          ->constrained('perangkat_desa');

    $table->date('masa_berlaku');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delegasi_wewenang');
    }
};
