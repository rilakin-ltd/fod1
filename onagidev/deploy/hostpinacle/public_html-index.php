<?php

declare(strict_types=1);

/**
 * Copy to ~/public_html/index.php when document root is locked to public_html.
 * Replace __LARAVEL_ROOT__ with: /home6/onagidev/repositories/fod1/onagidev
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$laravelRoot = '__LARAVEL_ROOT__';

if (file_exists($maintenance = $laravelRoot.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravelRoot.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $laravelRoot.'/bootstrap/app.php';

$app->handleRequest(Request::capture());