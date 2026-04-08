<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des challenges créés par les enseignants.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('level_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('duration_minutes')->default(30); // durée totale du challenge
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->enum('status', ['draft', 'published', 'active', 'closed'])->default('draft');
            $table->unsignedInteger('max_attempts')->default(1);    // nombre de tentatives max
            $table->boolean('show_results_immediately')->default(true);
            $table->unsignedTinyInteger('bonus_percent')->default(20); // % du score max accordé comme bonus temps
            $table->timestamps();
            $table->softDeletes();

            // Index pour filtrer rapidement par enseignant / statut
            $table->index('teacher_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenges');
    }
};
