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
        Schema::create('template_surat', function (Blueprint $table) {
    $table->id();

    $table->foreignId('jenis_surat_id')
          ->constrained('jenis_surat')
          ->cascadeOnDelete();

    $table->string('versi_template');
    $table->string('bahasa')->default('id');

    $table->longText('isi_template');

    $table->boolean('status_berlaku')->default(true);

    $table->date('tanggal_penetapan')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_surat');
    }
};
