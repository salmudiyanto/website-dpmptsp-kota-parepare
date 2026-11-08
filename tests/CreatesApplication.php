<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Pengaman: test menghapus seluruh tabel (RefreshDatabase), jangan pernah jalan di database utama.
        $database = $app['config']->get('database.connections.' . $app['config']->get('database.default') . '.database');
        if (substr((string) $database, -5) !== '_test') {
            throw new \RuntimeException('Test dihentikan: database "' . $database . '" bukan database test (harus berakhiran _test).');
        }

        return $app;
    }
}
