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
        Schema::create('rumah_tangga', function (Blueprint $table) {
    $table->id();

    $table->string('no_rumah_tangga')->unique();

    $table->text('alamat');

    $table->foreignId('wilayah_id')->constrained('wilayah')->cascadeOnDelete();

    $table->integer('jumlah_anggota')->default(0);

    $table->string('klasifikasi_ekonomi')->nullable();

    $table->date('tgl_terdaftar')->nullable();
    $table->string('jenis_bantuan_aktif')->nullable();

    $table->timestamps();
    $table->softDeletes();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rumah_tangga');
    }
};
