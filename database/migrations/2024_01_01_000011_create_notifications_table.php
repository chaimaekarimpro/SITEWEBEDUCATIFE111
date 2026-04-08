<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Notifications système pour alerter les utilisateurs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type');     // ex: 'challenge_started', 'score_published'
            $table->string('title');
            $table->text('body')->nullable();
            $table->json('data')->nullable();  // données supplémentaires (ex: challenge_id)
            $table->timestamp('read_at')->nullable(); // NULL = non lu
            $table->timestamps();

            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
