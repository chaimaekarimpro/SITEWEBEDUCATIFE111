<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modifie la table users pour y ajouter les champs nécessaires
 * à la plateforme éducative (rôle, niveau, statut, avatar, prénom).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Prénom séparé
            $table->string('first_name')->nullable()->after('name');
            // Rôle : admin | teacher | student
            $table->enum('role', ['admin', 'teacher', 'student'])->default('student')->after('first_name');
            // Statut du compte
            $table->enum('status', ['active', 'suspended', 'pending'])->default('active')->after('role');
            // Niveau scolaire (pour élèves)
            $table->foreignId('level_id')->nullable()->after('status')->constrained()->nullOnDelete();
            // École / établissement (nullable)
            $table->string('school')->nullable()->after('level_id');
            // Avatar
            $table->string('avatar')->nullable()->after('school');
            // Suppression logique
            $table->softDeletes();
            // Index sur le rôle pour filtrage rapide
            $table->index('role');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'role', 'status', 'school', 'avatar']);
            $table->dropSoftDeletes();
            $table->dropForeignId('level_id');
        });
    }
};
