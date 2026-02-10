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
        Schema::create('identitas_desa', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

    $table->foreignId('desa_id')->constrained('desa')->cascadeOnDelete();

    $table->string('kode_bps_desa')->nullable();

    $table->string('kode_kecamatan')->nullable();
    $table->string('nama_camat')->nullable();
    $table->string('nip_camat')->nullable();

    $table->string('kode_kabupaten')->nullable();
    $table->string('kode_provinsi')->nullable();

    $table->string('kantor_desa')->nullable();
    $table->string('email_desa')->nullable();
    $table->string('telepon_desa')->nullable();
    $table->string('ponsel_desa')->nullable();
    $table->string('website_desa')->nullable();

    $table->string('kepala_desa')->nullable();
    $table->string('nip_kepala_desa')->nullable();

    $table->string('nama_penanggungjawab_desa')->nullable();
    $table->string('no_ppwa')->nullable();

    $table->string('latitude')->nullable();
    $table->string('longitude')->nullable();
    $table->string('link_peta')->nullable();

    $table->string('logo_desa')->nullable();
    $table->string('gambar_kantor')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identitas_desa');
    }
};
