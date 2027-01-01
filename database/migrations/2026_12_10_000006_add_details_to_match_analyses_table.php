<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('match_analyses', function (Blueprint $table) {
            $table->string('title', 150)->nullable()->after('user_id');
            $table->foreignId('martial_art_id')->nullable()->after('title')->constrained('martial_arts')->nullOnDelete();
            $table->foreignId('weight_class_id')->nullable()->after('martial_art_id')->constrained('weight_classes')->nullOnDelete();
            $table->decimal('athlete_weight', 5, 2)->nullable()->after('weight_class_id');
            $table->decimal('opponent_weight', 5, 2)->nullable()->after('athlete_weight');
            $table->date('match_date')->nullable()->after('opponent_weight');
            $table->string('analysis_mode', 20)->default('1_orang')->after('skill_level');
            $table->json('round_markers')->nullable()->after('selected_video_ids');
            $table->json('result_data')->nullable()->after('status');
        });

        Schema::create('analysis_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_analysis_id')->constrained('match_analyses')->cascadeOnDelete();
            $table->foreignId('coach_id')->constrained('users')->cascadeOnDelete();
            $table->text('comment');
            $table->decimal('reference_seconds', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_comments');

        Schema::table('match_analyses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('martial_art_id');
            $table->dropConstrainedForeignId('weight_class_id');
            $table->dropColumn([
                'title',
                'athlete_weight',
                'opponent_weight',
                'match_date',
                'analysis_mode',
                'round_markers',
                'result_data',
            ]);
        });
    }
};
