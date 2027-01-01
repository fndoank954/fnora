<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_rounds', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')
                ->constrained('matches')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('round_number');

            $table->string('name', 100)->nullable();

            $table->string('status', 30)->default('pending');

            $table->timestamps();

            $table->unique(
                ['match_id', 'round_number'],
                'match_rounds_match_number_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_rounds');
    }
};
