<?php

// Front controller para InfinityFree: el código de Laravel vive en ./laravel,
// fuera del alcance web gracias a laravel/.htaccess.

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists(__DIR__.'/laravel/storage/framework/maintenance.php')) {
    require __DIR__.'/laravel/storage/framework/maintenance.php';
}

require __DIR__.'/laravel/vendor/autoload.php';

$app = require_once __DIR__.'/laravel/bootstrap/app.php';
$app->instance('path.public', __DIR__);

$kernel = $app->make(Kernel::class);

$response = tap($kernel->handle(
    $request = Request::capture()
))->send();

$kernel->terminate($request, $response);
