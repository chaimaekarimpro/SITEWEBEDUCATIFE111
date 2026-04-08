<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Level, Subject};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Niveaux scolaires ──────────────────────────
        $levels = [
            ['name' => '6ème',      'code' => '6EME',  'order' => 1],
            ['name' => '5ème',      'code' => '5EME',  'order' => 2],
            ['name' => '4ème',      'code' => '4EME',  'order' => 3],
            ['name' => '3ème',      'code' => '3EME',  'order' => 4],
            ['name' => '2nde',      'code' => '2NDE',  'order' => 5],
            ['name' => '1ère',      'code' => '1ERE',  'order' => 6],
            ['name' => 'Terminale', 'code' => 'TERM',  'order' => 7],
        ];
        foreach ($levels as $level) {
            Level::firstOrCreate(['code' => $level['code']], $level);
        }

        // ── Matières ──────────────────────────────────
        $subjects = [
            ['name' => 'Mathématiques',     'icon' => '📐', 'color' => '#4f46e5'],
            ['name' => 'Français',          'icon' => '📖', 'color' => '#0891b2'],
            ['name' => 'Histoire-Géo',      'icon' => '🌍', 'color' => '#16a34a'],
            ['name' => 'Sciences',          'icon' => '🔬', 'color' => '#dc2626'],
            ['name' => 'Anglais',           'icon' => '🇬🇧', 'color' => '#d97706'],
            ['name' => 'Physique-Chimie',   'icon' => '⚗️', 'color' => '#7c3aed'],
            ['name' => 'Informatique',      'icon' => '💻', 'color' => '#0f766e'],
        ];
        foreach ($subjects as $subject) {
            Subject::firstOrCreate(['name' => $subject['name']], $subject);
        }

        // ── Compte Admin ──────────────────────────────
        User::firstOrCreate(['email' => 'admin@plateforme.fr'], [
            'name'       => 'Administrateur',
            'first_name' => 'Super',
            'password'   => Hash::make('Admin@12345'),
            'role'       => 'admin',
            'status'     => 'active',
        ]);

        // ── Compte Enseignant démo ────────────────────
        User::firstOrCreate(['email' => 'teacher@plateforme.fr'], [
            'name'       => 'Martin',
            'first_name' => 'Jean',
            'password'   => Hash::make('Teacher@12345'),
            'role'       => 'teacher',
            'status'     => 'active',
            'school'     => 'Lycée Demo',
        ]);

        // ── Compte Élève démo ─────────────────────────
        User::firstOrCreate(['email' => 'eleve@plateforme.fr'], [
            'name'       => 'Dupont',
            'first_name' => 'Alice',
            'password'   => Hash::make('Eleve@12345'),
            'role'       => 'student',
            'status'     => 'active',
            'level_id'   => Level::where('code', '6EME')->value('id'),
            'school'     => 'Collège Demo',
        ]);
    }
}
