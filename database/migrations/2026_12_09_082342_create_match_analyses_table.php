
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->json('selected_participant_ids');
            $table->json('selected_video_ids');

            $table->string('skill_level', 30);
            $table->string('status', 50)->default('menunggu_mesin_ai');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_analyses');
    }
};
