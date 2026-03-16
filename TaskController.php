<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Task;
use App\Validators\TaskValidator;
use App\Response;

class TaskController
{
    private Task $model;

    public function __construct()
    {
        $this->model = new Task();
    }

    // ── GET /api/tasks ───────────────────────────────────────────────────────
    // Параметры: ?status=new&priority=high&sort=due_date

    public function index(): void
    {
        $filters = [];

        if (!empty($_GET['status'])) {
            $s = $_GET['status'];
            if (!in_array($s, TaskValidator::VALID_STATUSES, true)) {
                Response::json([
                    'error' => 'Недопустимое значение "status". Допустимые: '
                        . implode(', ', TaskValidator::VALID_STATUSES),
                ], 422);
            }
            $filters['status'] = $s;
        }

        if (!empty($_GET['priority'])) {
            $p = $_GET['priority'];
            if (!in_array($p, TaskValidator::VALID_PRIORITIES, true)) {
                Response::json([
                    'error' => 'Недопустимое значение "priority". Допустимые: '
                        . implode(', ', TaskValidator::VALID_PRIORITIES),
                ], 422);
            }
            $filters['priority'] = $p;
        }

        $sort = $_GET['sort'] ?? 'created_at';

        $tasks = $this->model->getAll($filters, $sort);

        Response::json([
            'data'  => $tasks,
            'count' => count($tasks),
        ]);
    }

    // ── POST /api/tasks ──────────────────────────────────────────────────────

    public function store(array $body): void
    {
        $errors = TaskValidator::validateCreate($body);
        if ($errors) {
            Response::json(['errors' => $errors], 422);
        }

        $task = $this->model->create($body);
        Response::json(['data' => $task], 201);
    }

    // ── GET /api/tasks/{id} ──────────────────────────────────────────────────

    public function show(int $id): void
    {
        $task = $this->model->findById($id);
        if (!$task) {
            Response::json(['error' => "Задача с id={$id} не найдена."], 404);
        }

        Response::json(['data' => $task]);
    }

    // ── PUT /api/tasks/{id} ──────────────────────────────────────────────────

    public function update(int $id, array $body): void
    {
        $errors = TaskValidator::validateUpdate($body);
        if ($errors) {
            Response::json(['errors' => $errors], 422);
        }

        $task = $this->model->update($id, $body);
        if (!$task) {
            Response::json(['error' => "Задача с id={$id} не найдена."], 404);
        }

        Response::json(['data' => $task]);
    }

    // ── PATCH /api/tasks/{id}/status ─────────────────────────────────────────

    public function updateStatus(int $id, array $body): void
    {
        $errors = TaskValidator::validateStatus($body);
        if ($errors) {
            Response::json(['errors' => $errors], 422);
        }

        $task = $this->model->updateStatus($id, $body['status']);
        if (!$task) {
            Response::json(['error' => "Задача с id={$id} не найдена."], 404);
        }

        Response::json(['data' => $task]);
    }

    // ── DELETE /api/tasks/{id} ───────────────────────────────────────────────

    public function destroy(int $id): void
    {
        $deleted = $this->model->delete($id);
        if (!$deleted) {
            Response::json(['error' => "Задача с id={$id} не найдена."], 404);
        }

        Response::json(['message' => "Задача с id={$id} удалена."], 200);
    }
}
