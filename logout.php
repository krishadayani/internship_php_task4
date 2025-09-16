<?php
require_once __DIR__ . '/../app/bootstrap.php';
$auth = new Auth($pdo);
$auth->logout();
header('Location: /');
