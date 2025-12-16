<?php
// filepath: c:\xampp\htdocs\mobile\dist\suppliers_list_ajax.php
// Server-side processing endpoint for DataTables (suppliers)
require_once __DIR__ . '/functions.php';
// ensure session
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
// require auth
if (empty($_SESSION['user']['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = get_db();
// DataTables server-side params
$draw = isset($_GET['draw']) ? (int)$_GET['draw'] : 0;
$start = isset($_GET['start']) ? (int)$_GET['start'] : 0;
$length = isset($_GET['length']) ? (int)$_GET['length'] : 10;
$searchValue = $_GET['search']['value'] ?? '';
$orderColIdx = $_GET['order'][0]['column'] ?? null;
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

$columns = ['id','name','phone','active','created_at'];
$orderBy = 'name';
if (is_numeric($orderColIdx) && isset($columns[(int)$orderColIdx])) {
    $orderBy = $columns[(int)$orderColIdx];
}
$orderDir = $orderDir === 'desc' ? 'DESC' : 'ASC';

// base query
$where = '1=1';
$params = [];
if ($searchValue !== '') {
    $where = '(name LIKE :s OR phone LIKE :s)';
    $params[':s'] = "%{$searchValue}%";
}

// total records
$totalStmt = $db->query("SELECT COUNT(*) FROM suppliers");
$totalRecords = (int)$totalStmt->fetchColumn();

// filtered records
$filteredSql = "SELECT COUNT(*) FROM suppliers WHERE {$where}";
$filteredStmt = $db->prepare($filteredSql);
$filteredStmt->execute($params);
$filteredRecords = (int)$filteredStmt->fetchColumn();

// data
$dataSql = "SELECT id, name, phone, active, created_at FROM suppliers WHERE {$where} ORDER BY {$orderBy} {$orderDir} LIMIT :start, :length";
$stmt = $db->prepare($dataSql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// format for DataTables
$data = [];
foreach ($rows as $r) {
    $actions = '<a href="suppliers_edit.php?id='.(int)$r['id'].'" class="btn btn-sm btn-outline-secondary">Tahrirlash</a>';
    $actions .= ' <a href="suppliers_delete.php?id='.(int)$r['id'].'" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm(\'O‘chirmoqchimisiz?\');">O‘chirish</a>';
    $data[] = [
        (int)$r['id'],
        htmlspecialchars($r['name']),
        htmlspecialchars($r['phone']),
        $r['active'] ? 'Ha' : 'Yo‘q',
        htmlspecialchars($r['created_at']),
        $actions
    ];
}

echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $totalRecords,
    'recordsFiltered' => $filteredRecords,
    'data' => $data
], JSON_UNESCAPED_UNICODE);
