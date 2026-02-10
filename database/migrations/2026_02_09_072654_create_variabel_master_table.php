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
        Schema::create('variabel_master', function (Blueprint $table) {
    $table->id();

    $table->string('nama_variabel');
    $table->string('tipe_data');

    $table->boolean('wajib_diisi')->default(false);

    $table->string('validasi')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variabel_master');
    }
};
