<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des questions.
 * Une question peut appartenir à la banque globale (challenge_id NULL)
 * ou être directement rattachée à un challenge.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('content');                                    // Énoncé de la question
            $table->enum('type', ['mcq', 'true_false', 'short'])->default('mcq'); // type de question
            $table->unsignedInteger('points')->default(1);             // Points accordés si correcte
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('level_id')->nullable()->constrained()->nullOnDelete();
            // Challenge_id nullable → banque de questions commune
            $table->foreignId('challenge_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('order')->default(0);              // Ordre dans le challenge
            $table->timestamps();
            $table->softDeletes();

            $table->index('challenge_id');
            $table->index('subject_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
