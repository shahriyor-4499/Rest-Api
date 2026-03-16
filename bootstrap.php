<?php

declare(strict_types=1);

// Простой автолоадер (без Composer)
spl_autoload_register(function (string $class): void {
    // App\Controllers\TaskController → src/Controllers/TaskController.php
    if (strpos($class, 'App\\') === 0) {
        $relative = str_replace(['App\\', '\\'], ['', '/'], $class);
        $file = BASE_PATH . '/src/' . $relative . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

require_once BASE_PATH . '/src/Router.php';
require_once BASE_PATH . '/src/Response.php';

// Инициализация БД
$db = \App\Database::getInstance();
$db->initSchema();
