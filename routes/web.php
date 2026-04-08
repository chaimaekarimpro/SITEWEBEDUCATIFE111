<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Teacher;
use App\Http\Controllers\Student;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'))->name('home');

// Authentification
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\Auth\RegisterController;
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

/*
|--------------------------------------------------------------------------
| Zone Admin  (rôle : admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Tableau de bord
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Gestion des utilisateurs
    Route::get('/users',               [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',        [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users',              [Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit',   [Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',        [Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',     [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/restore', [Admin\UserController::class, 'restore'])->name('users.restore');
});

/*
|--------------------------------------------------------------------------
| Zone Enseignant  (rôle : teacher | admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:teacher,admin'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

    // Tableau de bord
    Route::get('/dashboard', [Teacher\DashboardController::class, 'index'])->name('dashboard');

    // Gestion des challenges
    Route::get('/challenges',                        [Teacher\ChallengeController::class, 'index'])->name('challenges.index');
    Route::get('/challenges/create',                 [Teacher\ChallengeController::class, 'create'])->name('challenges.create');
    Route::post('/challenges',                       [Teacher\ChallengeController::class, 'store'])->name('challenges.store');
    Route::get('/challenges/{challenge}',            [Teacher\ChallengeController::class, 'show'])->name('challenges.show');
    Route::get('/challenges/{challenge}/edit',       [Teacher\ChallengeController::class, 'edit'])->name('challenges.edit');
    Route::put('/challenges/{challenge}',            [Teacher\ChallengeController::class, 'update'])->name('challenges.update');
    Route::delete('/challenges/{challenge}',         [Teacher\ChallengeController::class, 'destroy'])->name('challenges.destroy');
    Route::post('/challenges/{challenge}/duplicate', [Teacher\ChallengeController::class, 'duplicate'])->name('challenges.duplicate');
    Route::post('/challenges/{challenge}/publish',   [Teacher\ChallengeController::class, 'publish'])->name('challenges.publish');
    Route::get('/challenges/{challenge}/results',    [Teacher\ChallengeController::class, 'results'])->name('challenges.results');

    // Banque de questions
    Route::get('/questions',         [Teacher\QuestionController::class, 'index'])->name('questions.index');
    Route::get('/questions/create',  [Teacher\QuestionController::class, 'create'])->name('questions.create');
    Route::post('/questions',        [Teacher\QuestionController::class, 'store'])->name('questions.store');
    Route::delete('/questions/{question}', [Teacher\QuestionController::class, 'destroy'])->name('questions.destroy');
});

/*
|--------------------------------------------------------------------------
| Zone Élève  (rôle : student)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

    // Tableau de bord
    Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');

    // Challenges & tentatives
    Route::get('/challenges', [Student\DashboardController::class, 'challenges'])->name('challenges.index');
    Route::get('/challenge/{challenge}',      [Student\AttemptController::class, 'show'])->name('challenge.show');
    Route::post('/challenge/{challenge}/start', [Student\AttemptController::class, 'start'])->name('attempt.start');
    Route::get('/attempt/{attempt}/play',     [Student\AttemptController::class, 'play'])->name('attempt.play');
    Route::post('/attempt/{attempt}/submit',  [Student\AttemptController::class, 'submit'])->name('attempt.submit');
    Route::get('/attempt/{attempt}/result',   [Student\AttemptController::class, 'result'])->name('attempt.result');

    // Classement
    Route::get('/ranking/{challenge}', [Student\RankingController::class, 'show'])->name('ranking.show');
    Route::get('/rankings/global', [Student\RankingController::class, 'global'])->name('rankings.global');
    Route::get('/rankings/school', [Student\RankingController::class, 'school'])->name('rankings.school');

    // Profil & Progression
    Route::get('/profile', [Student\ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [Student\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/progression', [Student\ProgressionController::class, 'index'])->name('progression');
});
