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
        Schema::create('perangkat_desa', function (Blueprint $table) {
    $table->id();

    $table->string('nama');

    $table->foreignId('penduduk_id')->nullable()->constrained('penduduk')->nullOnDelete();

    $table->string('jabatan');
    $table->string('no_sk')->nullable();
    $table->date('tanggal_sk')->nullable();

    $table->date('periode_mulai')->nullable();
    $table->date('periode_selesai')->nullable();

    $table->enum('status',['aktif','nonaktif'])->default('aktif');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perangkat_desa');
    }
};
