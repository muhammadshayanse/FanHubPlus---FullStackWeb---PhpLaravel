
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Prefer the shared-hosting layout, while retaining Laravel's normal public/
// layout for local development and other deployments.
$sharedHostingRoot = __DIR__.'/laravel';
$standardLaravelRoot = dirname(__DIR__);
$laravelRoot = is_file($sharedHostingRoot.'/vendor/autoload.php')
    && is_file($sharedHostingRoot.'/bootstrap/app.php')
        ? $sharedHostingRoot
        : $standardLaravelRoot;

if (file_exists($maintenance = $laravelRoot.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravelRoot.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $laravelRoot.'/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
