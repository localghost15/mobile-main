<?php
// filepath: c:\xampp\htdocs\mobile\dist\suppliers_create.php
// AJAX endpoint to create a supplier from modal (expects JSON POST)
require_once __DIR__ . '/functions.php';
// ensure session available
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');

// simple auth check
// NOTE: for MVP we allow creating suppliers from modal without requiring full auth check
// if (empty($_SESSION['user']['id'])) {
//     http_response_code(401);
//     echo json_encode(['success' => false, 'error' => 'Unauthorized']);
//     exit;
// }

$raw = file_get_contents('php://input');
// log raw input for debugging
if (function_exists('log_event')) log_event('suppliers_create_raw', ['raw' => $raw, '_POST' => $_POST]);
$data = json_decode($raw, true);
if (!is_array($data)) {
    // Try fallback to normal POST (form submit or urlencoded)
    if (!empty($_POST)) {
        $data = $_POST;
    }
}
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid JSON or POST data']);
    exit;
}

// log session user for debugging
if (function_exists('log_event')) log_event('suppliers_create_session', ['user_id' => $_SESSION['user']['id'] ?? null]);

$name = trim((string)($data['name'] ?? ''));
$phone = trim((string)($data['phone'] ?? ''));
// NOTE: CSRF validation intentionally skipped for modal AJAX submission to simplify UX.
// If you need CSRF protection here later, restore validate_csrf_token checks.

if ($name === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Name is required']);
    exit;
}

try {
    $db = get_db();
    $sql = "INSERT INTO suppliers (name, phone, active, created_at) VALUES (:name, :phone, 1, :created_at)";
    $stmt = $db->prepare($sql);
    $now = date('Y-m-d H:i:s');
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone !== '' ? $phone : null,
        ':created_at' => $now,
    ]);
    $id = (int)$db->lastInsertId();

    // log event for debugging
    if (function_exists('log_event')) log_event('supplier_created', ['id' => $id, 'name' => $name, 'phone' => $phone]);

    echo json_encode(['success' => true, 'supplier' => ['id' => $id, 'name' => $name, 'phone' => $phone]], JSON_UNESCAPED_UNICODE);
    exit;
} catch (Exception $e) {
    if (function_exists('log_event')) {
        log_event('db_error', ['message' => $e->getMessage(), 'file' => __FILE__]);
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    exit;
}
