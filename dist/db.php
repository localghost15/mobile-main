<?php
// filepath: c:\xampp\htdocs\mobile\dist\db.php

require_once __DIR__ . '/config.php';

/**
 * Возвращает PDO подключение (singleton).
 * Используйте get_db() во всех скриптах для работы с БД.
 *
 * @return PDO
 */
function get_db()
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // Для разработки показываем ошибку; в проде логировать и показывать общую ошибку
        http_response_code(500);
        exit('Ошибка подключения к базе данных: ' . $e->getMessage());
    }
}
