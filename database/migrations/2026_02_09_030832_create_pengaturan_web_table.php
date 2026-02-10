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
        Schema::create('pengaturan_web', function (Blueprint $table) {
    $table->id();
    $table->foreignId('desa_id')
      ->constrained('identitas_desa')
      ->cascadeOnDelete();
    $table->string('group_pengaturan');
    $table->string('nama_pengaturan');
    $table->text('nilai_pengaturan')->nullable();
    $table->string('tipe_data');
    $table->boolean('autoload')->default(true);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_web');
    }
};
