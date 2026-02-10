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
        Schema::create('konten', function (Blueprint $table) {
    $table->id();
    $table->foreignId('desa_id')
      ->constrained('identitas_desa')
      ->cascadeOnDelete();
    $table->string('judul');
    $table->string('slug')->unique();
    $table->text('ringkasan')->nullable();
    $table->longText('isi_konten');
    $table->enum('jenis_konten', ['berita','pengumuman','layanan','regulasi','galeri']);
    $table->enum('status', ['draf','review','publish','arsip'])->default('draf');
    $table->timestamp('tanggal_publish')->nullable();
    $table->timestamp('tanggal_kadaluarsa')->nullable();
    $table->foreignId('penulis_id')->constrained('users');
    $table->foreignId('editor_id')->nullable()->constrained('users');
    $table->string('sumber')->nullable();
    $table->string('bahasa',10)->default('id');
    $table->bigInteger('jumlah_view')->default(0);
    $table->boolean('komentar_aktif')->default(true);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konten');
    }
};
