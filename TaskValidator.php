<?php

declare(strict_types=1);

namespace App\Validators;

class TaskValidator
{
    public const VALID_STATUSES   = ['new', 'in_progress', 'done'];
    public const VALID_PRIORITIES = ['low', 'medium', 'high'];

    // ── Валидация при создании ───────────────────────────────────────────────

    public static function validateCreate(array $data): array
    {
        $errors = [];

        // title — обязательное, макс. 255 символов
        if (empty($data['title'])) {
            $errors[] = 'Поле "title" обязательно.';
        } elseif (mb_strlen($data['title']) > 255) {
            $errors[] = 'Поле "title" не может быть длиннее 255 символов.';
        }

        // status
        if (isset($data['status']) && !in_array($data['status'], self::VALID_STATUSES, true)) {
            $errors[] = 'Поле "status" должно быть одним из: ' . implode(', ', self::VALID_STATUSES) . '.';
        }

        // priority
        if (isset($data['priority']) && !in_array($data['priority'], self::VALID_PRIORITIES, true)) {
            $errors[] = 'Поле "priority" должно быть одним из: ' . implode(', ', self::VALID_PRIORITIES) . '.';
        }

        // due_date
        if (isset($data['due_date']) && $data['due_date'] !== null) {
            if (!self::isValidDate($data['due_date'])) {
                $errors[] = 'Поле "due_date" должно быть датой в формате YYYY-MM-DD.';
            }
        }

        return $errors;
    }

    // ── Валидация при обновлении (те же правила, title необязательное) ───────

    public static function validateUpdate(array $data): array
    {
        $errors = [];

        if (isset($data['title'])) {
            if (mb_strlen($data['title']) === 0) {
                $errors[] = 'Поле "title" не может быть пустым.';
            } elseif (mb_strlen($data['title']) > 255) {
                $errors[] = 'Поле "title" не может быть длиннее 255 символов.';
            }
        }

        if (isset($data['status']) && !in_array($data['status'], self::VALID_STATUSES, true)) {
            $errors[] = 'Поле "status" должно быть одним из: ' . implode(', ', self::VALID_STATUSES) . '.';
        }

        if (isset($data['priority']) && !in_array($data['priority'], self::VALID_PRIORITIES, true)) {
            $errors[] = 'Поле "priority" должно быть одним из: ' . implode(', ', self::VALID_PRIORITIES) . '.';
        }

        if (isset($data['due_date']) && $data['due_date'] !== null) {
            if (!self::isValidDate($data['due_date'])) {
                $errors[] = 'Поле "due_date" должно быть датой в формате YYYY-MM-DD.';
            }
        }

        return $errors;
    }

    // ── Валидация статуса (PATCH) ────────────────────────────────────────────

    public static function validateStatus(array $data): array
    {
        $errors = [];

        if (empty($data['status'])) {
            $errors[] = 'Поле "status" обязательно.';
        } elseif (!in_array($data['status'], self::VALID_STATUSES, true)) {
            $errors[] = 'Поле "status" должно быть одним из: ' . implode(', ', self::VALID_STATUSES) . '.';
        }

        return $errors;
    }

    // ── Вспомогательные ─────────────────────────────────────────────────────

    private static function isValidDate(string $value): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $value);
        return $d && $d->format('Y-m-d') === $value;
    }
}
