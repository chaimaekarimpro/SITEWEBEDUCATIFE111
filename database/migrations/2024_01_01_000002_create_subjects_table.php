<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des matières scolaires (ex: Mathématiques, Histoire…)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();       // ex: "Mathématiques"
            $table->string('icon')->nullable();     // emoji ou classe icône
            $table->string('color')->nullable();    // couleur hex pour l'UI
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
