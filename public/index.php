<?php

declare(strict_types=1);

// Standard PHP request entry point.
// In production, you'd use `php bin/aether serve` for resident memory.

require_once __DIR__ . '/../aether.php';

use Aether\Kernel\Application;
use Aether\Autoloader;

try {
    $autoloader = Autoloader::getInstance();
    $autoloader->addNamespace('App', __DIR__ . '/../app');

    $app = Application::create(AETHER_ROOT);
    $app->configure(AETHER_CONFIG . DIRECTORY_SEPARATOR . 'aether.php');
    $app->views(__DIR__ . '/../app/Views');
    
    // Register the ConnectionPool so it can be injected into controllers
    $app->persistent(\Aether\Database\ConnectionPool::class, function($container) use ($app) {
        return new \Aether\Database\ConnectionPool(
            $app->getScheduler(),
            $app->getConfig('database'),
            10 // Pool size
        );
    });

    $app->run();
} catch (\Throwable $e) {
    if (str_contains($e->getMessage(), 'aether_demo')) {
        echo "<h1>Database Error</h1>";
        echo "<p>Please ensure you have created the 'aether_demo' database and it is accessible.</p>";
        echo "<p>Run the SQL in <code>db_setup.sql</code> to initialize the database.</p>";
    }
    throw $e;
}
