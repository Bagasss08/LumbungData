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
        Schema::create('penduduk', function (Blueprint $table) {
    $table->id();

    $table->string('nik')->unique();
    $table->string('nama');

    $table->enum('jenis_kelamin',['L','P']);

    $table->string('tempat_lahir')->nullable();
    $table->date('tanggal_lahir')->nullable();

    $table->string('golongan_darah')->nullable();
    $table->string('agama')->nullable();
    $table->string('pendidikan')->nullable();
    $table->string('pekerjaan')->nullable();

    $table->string('status_kawin')->nullable();

    $table->enum('status_hidup',['hidup','meninggal'])->default('hidup');

    $table->string('kewarganegaraan')->nullable();
    $table->string('no_telp')->nullable();
    $table->string('email')->nullable();
    $table->text('alamat')->nullable();

    $table->foreignId('wilayah_id')->nullable()->constrained('wilayah')->nullOnDelete();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penduduk');
    }
};
