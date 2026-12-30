<?php
define('DB_HOST', getenv('SWAD_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('SWAD_DB_NAME') ?: 'SWAD-NEPAL Original');
define('DB_USER', getenv('SWAD_DB_USER') ?: 'root');
define('DB_PASS', getenv('SWAD_DB_PASS') ?: '');

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
