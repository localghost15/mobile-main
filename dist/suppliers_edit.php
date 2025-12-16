<?php
// filepath: c:\xampp\htdocs\mobile\dist\suppliers_edit.php
require_once __DIR__ . '/functions.php';
checkAuth();

// Retrieve id early so we can process POST and redirect before any output
$id = $_GET['id'] ?? null;
if ($id === null || !ctype_digit((string)$id)) {
    header('Location: suppliers.php');
    exit;
}
$id = (int)$id;

$db = get_db();
$errors = [];

// Handle POST before including any output (so header redirect works)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $active = isset($_POST['active']) ? 1 : 0;

    if ($name === '') $errors[] = 'Ism majburiy.';

    if (empty($errors)) {
        try {
            $stmt = $db->prepare('UPDATE suppliers SET name = :name, phone = :phone, active = :active WHERE id = :id');
            $stmt->execute([':name' => $name, ':phone' => $phone !== '' ? $phone : null, ':active' => $active, ':id' => $id]);
            header('Location: suppliers.php');
            exit;
        } catch (Exception $e) {
            if (function_exists('log_event')) log_event('db_error', ['message' => $e->getMessage()]);
            $errors[] = 'DB xatolik.';
        }
    }
}

// Now include layout and fetch current supplier for rendering
include_once __DIR__ . '/partials/header.php';
include_once __DIR__ . '/partials/topbar.php';
include_once __DIR__ . '/partials/sidebar.php';

try {
    $stmt = $db->prepare('SELECT id, name, phone, active FROM suppliers WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $supplier = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$supplier) {
        header('Location: suppliers.php'); exit;
    }
} catch (Exception $e) {
    $supplier = null;
}

?>

<div class="content-page">
    <div class="content">
        <div class="container-xxl">
            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">Tahrirlash</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger"><ul><?php foreach ($errors as $err) echo '<li>'.htmlspecialchars($err).'</li>'; ?></ul></div>
                            <?php endif; ?>

                            <form method="post" action="">
                                <div class="mb-3">
                                    <label class="form-label">Ism</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($supplier['name'] ?? ''); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Telefon</label>
                                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($supplier['phone'] ?? ''); ?>">
                                </div>
                                <div class="form-check mb-3">
                                    <input type="checkbox" name="active" id="active" class="form-check-input" <?php echo (!empty($supplier['active']) ? 'checked' : ''); ?>>
                                    <label for="active" class="form-check-label">Faol</label>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <a href="suppliers.php" class="btn btn-secondary me-2">Bekor</a>
                                    <button class="btn btn-primary" type="submit">Saqlash</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
