<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des tentatives de challenge par un élève.
 * Le timer est validé côté backend (start_time / end_time).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenge_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('challenge_participants')->cascadeOnDelete();
            $table->timestamp('start_time')->useCurrent();
            $table->timestamp('end_time')->nullable();   // NULL = tentative en cours
            $table->enum('status', ['in_progress', 'submitted', 'expired'])->default('in_progress');
            $table->timestamps();

            $table->index('participant_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenge_attempts');
    }
};
