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
        Schema::create('variabel_nilai', function (Blueprint $table) {
    $table->id();

    $table->foreignId('surat_keluar_id')
          ->constrained('surat_keluar')
          ->cascadeOnDelete();

    $table->foreignId('variabel_id')
          ->constrained('variabel_master');

    $table->text('nilai')->nullable();

    $table->string('sumber_data')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variabel_nilai');
    }
};
