<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_videos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_round_id')
                ->constrained('match_rounds')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('video_order');

            $table->string('original_filename');

            $table->string('file_path');

            $table->string('disk')->default('local');

            $table->string('video_mime', 100)->nullable();

            $table->unsignedBigInteger('video_size')->nullable();

            $table->unsignedInteger('duration_seconds')->nullable();

            $table->string('status', 30)->default('uploaded');

            $table->timestamps();

            $table->unique(
                ['match_round_id', 'video_order'],
                'match_videos_round_order_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_videos');
    }
};
