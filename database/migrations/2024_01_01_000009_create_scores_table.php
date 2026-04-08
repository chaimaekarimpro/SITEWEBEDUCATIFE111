<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Score calculé automatiquement après soumission d'une tentative.
 * base_score = points des bonnes réponses
 * time_bonus  = bonus selon le temps restant
 * total_score = base_score + time_bonus
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->unique()->constrained('challenge_attempts')->cascadeOnDelete();
            $table->unsignedInteger('base_score')->default(0);
            $table->unsignedInteger('time_bonus')->default(0);
            $table->unsignedInteger('total_score')->default(0);
            $table->unsignedInteger('max_possible_score')->default(0); // pour calculer le %
            $table->unsignedInteger('correct_answers')->default(0);
            $table->unsignedInteger('total_questions')->default(0);
            $table->timestamps();

            $table->index('total_score'); // pour ORDER BY rapide
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
