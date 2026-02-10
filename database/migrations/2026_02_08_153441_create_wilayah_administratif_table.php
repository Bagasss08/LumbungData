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
        Schema::create('wilayah_administratif', function (Blueprint $table) {
    $table->id();

    $table->foreignId('desa_id')->constrained('desa')->cascadeOnDelete();

    $table->string('dusun')->nullable();
    $table->string('kode_provinsi');
    $table->string('kode_kabupaten');
    $table->string('kode_kecamatan');

    $table->string('nama_wilayah');

    $table->enum('tingkat_wilayah',['provinsi','kabupaten','kecamatan','desa']);

    $table->boolean('status_aktif')->default(true);
    $table->date('tanggal_berlaku')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayah_administratif');
    }
};
