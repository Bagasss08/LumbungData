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
        Schema::create('wilayah', function (Blueprint $table) {
    $table->id();

    $table->foreignId('desa_id')->constrained('desa')->cascadeOnDelete();

    $table->string('dusun');
    $table->string('rw');
    $table->string('rt');

    $table->string('ketua_rt')->nullable();
    $table->string('ketua_rw')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayah');
    }
};
