<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
| Akses tanpa /public (lihat .htaccess di root proyek): URL tidak memuat folder public,
| sehingga SCRIPT_NAME disamakan dengan URL agar Laravel menghitung alamat dasar dengan benar.
| Di production (document root = public) bagian ini tidak berpengaruh.
*/
if (isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI'])) {
    $scriptDir = rtrim(str_replace(chr(92), '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $requestPath = '/'.ltrim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

    if ($scriptDir !== '' && $requestPath !== $scriptDir && strpos($requestPath, $scriptDir.'/') !== 0) {
        $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = rtrim(dirname($scriptDir), '/').'/index.php';
    }
}

/*
|--------------------------------------------------------------------------
| Check If Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is maintenance / demo mode via the "down" command we
| will require this file so that any prerendered template can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists(__DIR__.'/../storage/framework/maintenance.php')) {
    require __DIR__.'/../storage/framework/maintenance.php';
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = tap($kernel->handle(
    $request = Request::capture()
))->send();

$kernel->terminate($request, $response);
