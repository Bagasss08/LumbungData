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
        Schema::create('media', function (Blueprint $table) {
    $table->engine = 'InnoDB';

    $table->id();

    $table->foreignId('desa_id')
          ->constrained('desa') // ⬅️ GANTI SESUAI NAMA TABEL DESA KAMU
          ->cascadeOnDelete();

    $table->enum('jenis_media', ['gambar','video','dokumen']);
    $table->string('judul');
    $table->text('deskripsi')->nullable();
    $table->string('alt_text')->nullable();
    $table->string('caption')->nullable();
    $table->string('file_path');
    $table->bigInteger('ukuran_file');
    $table->string('tipe_file');
    $table->boolean('is_public')->default(true);

    $table->foreignId('uploaded_by')
          ->constrained('users')
          ->restrictOnDelete();

    $table->timestamp('tanggal_upload');
    $table->timestamps();
});



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
