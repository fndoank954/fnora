<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();

            // Atlet yang mengunggah pertandingan
            $table->foreignId('owner_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title', 150);
            $table->string('discipline', 50)->default('pencak_silat');

            $table->date('match_date')->nullable();
            $table->string('venue')->nullable();

            // Informasi file video
            $table->string('video_path');
            $table->string('original_filename');
            $table->string('video_mime', 100)->nullable();
            $table->unsignedBigInteger('video_size')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();

            // Status pemrosesan
            $table->string('status', 30)->default('uploaded');

            // Sudut yang sedang dipilih untuk laporan detail
            $table->string('selected_corner', 10)->nullable();

            $table->timestamps();

            $table->index(['owner_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
