<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Classement calculé par challenge.
 * Recalculé à chaque soumission via RankingService.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('score_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('rank')->default(0);   // position dans le classement
            $table->timestamps();

            $table->unique(['challenge_id', 'student_id']);
            $table->index(['challenge_id', 'rank']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rankings');
    }
};
