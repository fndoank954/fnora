<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coaching_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('athlete_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('coach_id')->constrained('users')->cascadeOnDelete();
            $table->string('initiated_by', 20); // atlet | pelatih
            $table->string('status', 20)->default('pending'); // pending | approved | rejected
            $table->timestamps();

            $table->unique(['athlete_id', 'coach_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coaching_relations');
    }
};
