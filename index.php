<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/src/bootstrap.php';

// ── Разбор маршрута ──────────────────────────────────────────────────────────
$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/');

// Нормализация: убираем базовый префикс, если запущено в подпапке
$uri = preg_replace('#^/index\.php#', '', $uri);

// Читаем тело запроса один раз
$rawBody = file_get_contents('php://input');
$body    = [];
if (!empty($rawBody)) {
    $body = json_decode($rawBody, true) ?? [];
}

$router = new \App\Router();
$router->dispatch($method, $uri, $body);
