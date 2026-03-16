# Task Management REST API (PHP + SQLite)

## Требования

- PHP 8.1+ с расширениями: `pdo`, `pdo_sqlite`, `mbstring`
- Apache с `mod_rewrite` **или** встроенный PHP-сервер

## Запуск

### Вариант 1 — встроенный PHP-сервер (для разработки)

```bash
# Создать папку для БД
mkdir -p database

# Запустить из корня проекта
php -S localhost:8000 -t public
```

API будет доступен по адресу `http://localhost:8000/api/tasks`

### Вариант 2 — Apache / Nginx

Укажите `DocumentRoot` на папку `public/`.  
Убедитесь, что `mod_rewrite` включён и `AllowOverride All` установлен.

