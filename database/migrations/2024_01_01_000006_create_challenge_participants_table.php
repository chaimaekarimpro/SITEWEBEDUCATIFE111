<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des participants inscrits à un challenge.
 * Relation Many-to-Many entre challenges et students (users).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenge_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('invited_at')->nullable();
            $table->timestamps();

            // Un élève ne peut être inscrit qu'une seule fois par challenge
            $table->unique(['challenge_id', 'student_id']);
            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenge_participants');
    }
};
