<?php
// Copy this file to config.local.php and add your hosting database credentials.
// Never commit production passwords to a public GitHub repository.
return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'name' => getenv('DB_NAME') ?: 'etts_fleet',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
    'charset' => 'utf8mb4',
];
