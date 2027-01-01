<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_participants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            // Bisa dikaitkan ke akun FNARO jika tersedia
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // red atau blue
            $table->string('corner', 10);

            // Nama atlet yang tampil dalam pertandingan
            $table->string('name', 100);

            // Menandai atlet pemilik akun yang mengunggah video
            $table->boolean('is_owner')->default(false);

            $table->timestamps();

            $table->unique(['match_id', 'corner']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_participants');
    }
};
