<?php

declare(strict_types=1);

namespace App;

class Router
{
    /**
     * Маршруты:
     *   GET    /api/tasks
     *   POST   /api/tasks
     *   GET    /api/tasks/{id}
     *   PUT    /api/tasks/{id}
     *   PATCH  /api/tasks/{id}/status
     *   DELETE /api/tasks/{id}
     */
    public function dispatch(string $method, string $uri, array $body): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $controller = new \App\Controllers\TaskController();

        // GET /api/tasks
        if ($method === 'GET' && $uri === '/api/tasks') {
            $controller->index();
            return;
        }

        // POST /api/tasks
        if ($method === 'POST' && $uri === '/api/tasks') {
            $controller->store($body);
            return;
        }

        // PATCH /api/tasks/{id}/status
        if ($method === 'PATCH' && preg_match('#^/api/tasks/(\d+)/status$#', $uri, $m)) {
            $controller->updateStatus((int)$m[1], $body);
            return;
        }

        // GET /api/tasks/{id}
        if ($method === 'GET' && preg_match('#^/api/tasks/(\d+)$#', $uri, $m)) {
            $controller->show((int)$m[1]);
            return;
        }

        // PUT /api/tasks/{id}
        if ($method === 'PUT' && preg_match('#^/api/tasks/(\d+)$#', $uri, $m)) {
            $controller->update((int)$m[1], $body);
            return;
        }

        // DELETE /api/tasks/{id}
        if ($method === 'DELETE' && preg_match('#^/api/tasks/(\d+)$#', $uri, $m)) {
            $controller->destroy((int)$m[1]);
            return;
        }

        Response::json(['error' => 'Not Found'], 404);
    }
}
