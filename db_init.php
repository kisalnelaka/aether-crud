<?php

declare(strict_types=1);

/**
 * Database Initializer for AETHER Demo
 * Runs when the MySQL CLI is not available in the system PATH.
 */

require_once __DIR__ . '/aether.php';

$config = require __DIR__ . '/config/aether.php';
$dbConfig = $config['database'];

echo "[AETHER] Initializing Database...\n";

// Connect without database first to create it
$conn = @new mysqli($dbConfig['host'], $dbConfig['username'], $dbConfig['password'], '', $dbConfig['port']);

if ($conn->connect_error) {
    die("[ERROR] Connection failed: " . $conn->connect_error . "\n");
}

$sql = file_get_contents(__DIR__ . '/db_setup.sql');
if ($sql === false) {
    die("[ERROR] Could not read db_setup.sql\n");
}

// Split into individual queries (basic split by semicolon)
$queries = explode(';', $sql);

foreach ($queries as $query) {
    $query = trim($query);
    if ($query === '') continue;

    if ($conn->query($query) === true) {
        // success
    } else {
        echo "[WARNING] Query failed: " . $conn->error . "\n";
    }
}

echo "[OK] Database initialized successfully.\n";
$conn->close();
