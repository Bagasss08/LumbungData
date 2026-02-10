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
        Schema::create('rumah_tangga_penduduk', function (Blueprint $table) {
    $table->id();

    $table->foreignId('penduduk_id')->constrained('penduduk')->cascadeOnDelete();
    $table->foreignId('rumah_tangga_id')->constrained('rumah_tangga')->cascadeOnDelete();

    $table->string('hubungan_rumah_tangga')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rumah_tangga_penduduk');
    }
};
