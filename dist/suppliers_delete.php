<?php
// filepath: c:\xampp\htdocs\mobile\dist\suppliers_delete.php
require_once __DIR__ . '/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
checkAuth();

$id = $_GET['id'] ?? null;
if ($id === null || !ctype_digit((string)$id)) {
    header('Location: suppliers.php');
    exit;
}
$id = (int)$id;

try {
    $db = get_db();
    $stmt = $db->prepare('DELETE FROM suppliers WHERE id = :id');
    $stmt->execute([':id' => $id]);
} catch (Exception $e) {
    if (function_exists('log_event')) log_event('db_error', ['message' => $e->getMessage(), 'file' => __FILE__]);
}

header('Location: suppliers.php');
exit;
