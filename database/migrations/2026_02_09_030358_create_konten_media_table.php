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
        Schema::create('konten_media', function (Blueprint $table) {
    $table->engine = 'InnoDB';

    $table->id();

    $table->foreignId('konten_id')
          ->constrained('konten')
          ->cascadeOnDelete();

    $table->foreignId('media_id')
          ->constrained('media')
          ->cascadeOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void    
    {
        Schema::dropIfExists('konten_media');
    }
};
