<?php
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        $v = trim($v, "\"' ");
        $_ENV[$k] = $v;
    }
} else {
    $example = __DIR__ . '/.env.example';
    if (file_exists($example)) {
        foreach (file($example, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#')) continue;
            [$k, $v] = array_map('trim', explode('=', $line, 2));
            $v = trim($v, "\"' ");
            $_ENV[$k] = $v;
        }
    }
}

$dsn = $_ENV['DB_DSN'] ?? 'mysql:host=localhost;dbname=myapp;charset=utf8mb4';
$dbUser = $_ENV['DB_USER'] ?? 'root';
$dbPass = $_ENV['DB_PASS'] ?? '';

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    $env = $_ENV['APP_ENV'] ?? 'prod';
    if ($env === 'dev') {
        die('Database connection error: ' . $e->getMessage());
    }
    die('Database connection error.');
}
