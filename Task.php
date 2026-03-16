<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;
use PDO;

class Task
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getPdo();
    }

    // ── Список задач с фильтрацией и сортировкой ────────────────────────────

    public function getAll(array $filters = [], string $sort = 'created_at'): array
    {
        $allowed_sort = ['created_at', 'due_date'];
        if (!in_array($sort, $allowed_sort, true)) {
            $sort = 'created_at';
        }

        $where  = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]           = 'status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $where[]             = 'priority = :priority';
            $params[':priority'] = $filters['priority'];
        }

        $sql = 'SELECT * FROM tasks';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        // NULL значения (due_date может быть NULL) уходят в конец
        $sql .= " ORDER BY CASE WHEN {$sort} IS NULL THEN 1 ELSE 0 END, {$sort} ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // ── Получить одну задачу ─────────────────────────────────────────────────

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ── Создать задачу ───────────────────────────────────────────────────────

    public function create(array $data): array
    {
        $now = $this->now();

        $stmt = $this->db->prepare("
            INSERT INTO tasks (title, description, status, priority, due_date, created_at, updated_at)
            VALUES (:title, :description, :status, :priority, :due_date, :created_at, :updated_at)
        ");

        $stmt->execute([
            ':title'       => $data['title'],
            ':description' => $data['description'] ?? null,
            ':status'      => $data['status']      ?? 'new',
            ':priority'    => $data['priority']    ?? 'medium',
            ':due_date'    => $data['due_date']    ?? null,
            ':created_at'  => $now,
            ':updated_at'  => $now,
        ]);

        $id = (int)$this->db->lastInsertId();
        return $this->findById($id);
    }

    // ── Полное обновление задачи ─────────────────────────────────────────────

    public function update(int $id, array $data): array|false
    {
        $task = $this->findById($id);
        if (!$task) {
            return false;
        }

        // Merge: если поле не передано — оставляем старое значение
        $merged = [
            'title'       => $data['title']       ?? $task['title'],
            'description' => array_key_exists('description', $data) ? $data['description'] : $task['description'],
            'status'      => $data['status']       ?? $task['status'],
            'priority'    => $data['priority']     ?? $task['priority'],
            'due_date'    => array_key_exists('due_date', $data) ? $data['due_date'] : $task['due_date'],
        ];

        $stmt = $this->db->prepare("
            UPDATE tasks
            SET title       = :title,
                description = :description,
                status      = :status,
                priority    = :priority,
                due_date    = :due_date,
                updated_at  = :updated_at
            WHERE id = :id
        ");

        $stmt->execute([
            ':title'       => $merged['title'],
            ':description' => $merged['description'],
            ':status'      => $merged['status'],
            ':priority'    => $merged['priority'],
            ':due_date'    => $merged['due_date'],
            ':updated_at'  => $this->now(),
            ':id'          => $id,
        ]);

        return $this->findById($id);
    }

    // ── Смена статуса ────────────────────────────────────────────────────────

    public function updateStatus(int $id, string $status): array|false
    {
        if (!$this->findById($id)) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE tasks SET status = :status, updated_at = :updated_at WHERE id = :id
        ");
        $stmt->execute([
            ':status'     => $status,
            ':updated_at' => $this->now(),
            ':id'         => $id,
        ]);

        return $this->findById($id);
    }

    // ── Удаление задачи ──────────────────────────────────────────────────────

    public function delete(int $id): bool
    {
        if (!$this->findById($id)) {
            return false;
        }

        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return true;
    }

    // ────────────────────────────────────────────────────────────────────────

    private function now(): string
    {
        return (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z');
    }
}
