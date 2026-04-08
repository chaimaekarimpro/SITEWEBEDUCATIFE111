<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    echo "Success!\n";
} catch (\Throwable $e) {
    if ($e instanceof \Illuminate\Database\QueryException) {
        file_put_contents('sql_error.txt', $e->getSql());
    }
}
