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
        Schema::create('klasifikasi_arsip', function (Blueprint $table) {
    $table->id();

    $table->string('kode_arsip');
    $table->string('nama_klasifikasi');

    $table->integer('masa_simpan')->nullable();

    $table->enum('status_arsip',['musnah','permanen']);

    $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klasifikasi_arsip');
    }
};
