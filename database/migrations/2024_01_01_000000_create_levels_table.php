<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des niveaux scolaires (ex: 6ème, 5ème, Terminale…)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();           // ex: "6ème", "Terminale"
            $table->string('code')->unique()->nullable();// ex: "6EME", "TERM"
            $table->unsignedTinyInteger('order')->default(0); // tri d'affichage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};
