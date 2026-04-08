<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$attempt = Illuminate\Support\Facades\Auth::attempt(['email' => 'admin@plateforme.fr', 'password' => 'Admin@12345']);
var_dump($attempt);

$user = App\Models\User::where('email', 'admin@plateforme.fr')->first();
var_dump($user ? $user->email : 'Not found');
var_dump($user ? Illuminate\Support\Facades\Hash::check('Admin@12345', $user->password) : null);
