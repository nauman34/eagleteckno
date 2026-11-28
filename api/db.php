<?php
declare(strict_types=1);
function etts_db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $local = __DIR__ . '/config.local.php';
    $config = require is_file($local) ? $local : __DIR__ . '/config.php';
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $config['host'], $config['name'], $config['charset']);
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
