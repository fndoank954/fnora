<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 20)->default('coach'); // coach | mandiri
            $table->string('title', 150);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('training_program_athletes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_program_id')->constrained('training_programs')->cascadeOnDelete();
            $table->foreignId('athlete_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['training_program_id', 'athlete_id'], 'program_athlete_unique');
        });

        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_program_id')->constrained('training_programs')->cascadeOnDelete();
            $table->string('day_name', 20); // Senin, Selasa, ...
            $table->string('time_slot', 20); // Pagi, Siang, Sore, Malam
            $table->string('exercise_name', 150);
            $table->text('instructions')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('training_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_session_id')->constrained('training_sessions')->cascadeOnDelete();
            $table->foreignId('athlete_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['training_session_id', 'athlete_id'], 'session_athlete_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_completions');
        Schema::dropIfExists('training_sessions');
        Schema::dropIfExists('training_program_athletes');
        Schema::dropIfExists('training_programs');
    }
};
