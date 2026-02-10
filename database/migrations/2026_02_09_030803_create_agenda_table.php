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
        Schema::create('agenda', function (Blueprint $table) {
    $table->id();
    $table->foreignId('desa_id')
      ->constrained('identitas_desa')
      ->cascadeOnDelete();
    $table->foreignId('agenda_confid_id')->nullable()->constrained('agenda_config')->nullOnDelete();
    $table->date('tgl_agenda');
    $table->string('koordinator_kegiatan');
    $table->string('lokasi_kegiatan');
    $table->text('keterangan')->nullable();
    $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agenda');
    }
};
