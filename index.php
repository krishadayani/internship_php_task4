<?php
require_once __DIR__ . '/../app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

switch ($path) {
    case '/':
        if (Auth::check()) { header('Location: /dashboard.php'); exit; }
        require __DIR__ . '/../views/login.php';
        break;
    case '/register.php':
        require __DIR__ . '/register.php';
        break;
    case '/login.php':
        require __DIR__ . '/login.php';
        break;
    case '/logout.php':
        require __DIR__ . '/logout.php';
        break;
    case '/dashboard.php':
        require __DIR__ . '/dashboard.php';
        break;
    default:
        http_response_code(404);
        echo 'Not Found';
}
