<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

// Test 1: Login POST
$response = (new Request)->create('/login', 'POST', [
    'email' => 'admin@siakad.sch.id',
    'password' => 'password',
    '_token' => csrf_token(),
]);

$response = $app->handle($response);

echo '=== LOGIN ==='.PHP_EOL;
echo 'Status: '.$response->getStatusCode().PHP_EOL;
echo 'Redirect: '.($response->headers->get('Location') ?? 'none').PHP_EOL;

if ($response->isRedirection()) {
    $redirectUrl = $response->headers->get('Location');
    echo "Login berhasil, redirect ke: $redirectUrl".PHP_EOL;
}
echo PHP_EOL;
