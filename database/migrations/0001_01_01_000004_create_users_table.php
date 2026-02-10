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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Data User
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');

            // Role User (Relasi ke tabel roles)
            $table->foreignId('role_id')
                  ->constrained('roles')
                  ->cascadeOnDelete();

            // Status User
            $table->boolean('status')->default(true);

            // Last Login Tracking
            $table->timestamp('last_login')->nullable();

            // Laravel Auth Token
            $table->rememberToken();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
