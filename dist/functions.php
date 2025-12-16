<?php
// filepath: c:\xampp\htdocs\mobile\dist\functions.php

/**
 * Возвращает заголовок приложения.
 * Если передан параметр — возвращает его, иначе возвращает значение по умолчанию.
 *
 * @param string|null $title
 * @return string
 */
function showTitle(?string $title = null): string
{
    return $title ?? 'SaleAndBuy - Tizimi';
}

require_once __DIR__ . '/db.php';

/**
 * Попытаться залогинить пользователя.
 * При успешной аутентификации устанавливает данные в сесии и возвращает true.
 * При неуспехе — возвращает false (не делает перенаправления).
 *
 * @param string $username
 * @param string $password
 * @return bool
 */
function login_user(string $username, string $password): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    try {
        $pdo = get_db();
        $stmt = $pdo->prepare('SELECT id, password_hash, role, shop_id, full_name FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Успешно: сохраняем минимальные данные в сессии
            // защититься от session fixation
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => (int)$user['id'],
                'username' => $username,
                'role' => $user['role'] ?? 'staff',
                'shop_id' => isset($user['shop_id']) ? (int)$user['shop_id'] : null,
                'full_name' => $user['full_name'] ?? null,
            ];

            // Логируем успешный вход
            log_event('login_success', ['username' => $username, 'ip' => $_SERVER['REMOTE_ADDR'] ?? null]);

            return true;
        }

        // Логируем неуспешную попытку
        log_event('login_failed', ['username' => $username, 'ip' => $_SERVER['REMOTE_ADDR'] ?? null]);

        return false;
    } catch (Exception $e) {
        // Логируем исключение, не показываем пользователю детали
        log_event('login_error', ['username' => $username, 'error' => $e->getMessage()]);
        return false;
    }
}

/**
 * Проверяет, залогинен ли пользователь. Если нет — перенаправляет на login.php.
 *
 * @return void
 */
function checkAuth(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['user']) || empty($_SESSION['user']['id'])) {
        // Можно добавить текущий URL в GET-параметр для редиректа после логина
        $current = $_SERVER['REQUEST_URI'] ?? '/';
        header('Location: login.php');
        exit;
    }
}

/**
 * Выполняет выход пользователя: уничтожает сессию и перенаправляет на страницу входа.
 *
 * @return void
 */
function logout(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Очистка данных сессии
    $_SESSION = [];

    // Удаление cookie сессии
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']
        );
    }

    // Уничтожение сессии
    session_destroy();

    // Редирект на страницу входа
    header('Location: login.php');
    exit;
}

/**
 * Записывает событие в лог (в формате JSON) в папку dist/logs.
 *
 * @param string $event
 * @param array $data
 * @return void
 */
function log_event(string $event, array $data = []): void
{
    $dir = __DIR__ . '/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    $file = $dir . '/auth.log';
    $entry = [
        'time' => date('Y-m-d H:i:s'),
        'event' => $event,
        'data' => $data,
    ];

    @file_put_contents($file, json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
}

/**
 * Генерирует CSRF токен и сохраняет в сессии. Возвращает токен.
 *
 * @return string
 */
function generate_csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Валидирует переданный CSRF токен.
 *
 * @param string|null $token
 * @return bool
 */
function validate_csrf_token(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }

    $valid = hash_equals($_SESSION['csrf_token'], $token);

    // Однократное использование токена - удаляем
    if ($valid) {
        unset($_SESSION['csrf_token']);
    }

    return $valid;
}

/**
 * Записывает неудачную попытку входа в сессию.
 *
 * @return void
 */
function record_login_failure(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $now = time();
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
    $_SESSION['login_last_attempt'] = $now;
}

/**
 * Сбрасывает счётчик попыток входа в сессии.
 *
 * @return void
 */
function reset_login_attempts(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    unset($_SESSION['login_attempts'], $_SESSION['login_last_attempt']);
}

/**
 * Возвращает информацию о блокировке входа: locked(bool), remaining(int seconds), attempts(int)
 *
 * @return array
 */
function is_login_locked(): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $maxAttempts = 5;
    $lockWindow = 300; // seconds (5 minutes)

    $attempts = (int)($_SESSION['login_attempts'] ?? 0);
    $last = (int)($_SESSION['login_last_attempt'] ?? 0);

    if ($attempts >= $maxAttempts) {
        $diff = time() - $last;
        if ($diff < $lockWindow) {
            return ['locked' => true, 'remaining' => $lockWindow - $diff, 'attempts' => $attempts];
        }
        // время блокировки прошло — сбросим
        reset_login_attempts();
        return ['locked' => false, 'remaining' => 0, 'attempts' => 0];
    }

    return ['locked' => false, 'remaining' => 0, 'attempts' => $attempts];
}
