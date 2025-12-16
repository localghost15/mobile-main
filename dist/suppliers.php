<?php
// filepath: c:\xampp\htdocs\mobile\dist\suppliers.php
include_once __DIR__ . '/functions.php';
checkAuth();
include_once __DIR__ . '/partials/header.php';
include_once __DIR__ . '/partials/topbar.php';
include_once __DIR__ . '/partials/sidebar.php';

// fetch suppliers
$suppliers = [];
try {
    $db = get_db();
    $stmt = $db->query("SELECT id, name, phone, active, created_at FROM suppliers ORDER BY name");
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // keep empty list on error
}
?>

            <div class="content-page">
                <div class="content">

                    <div class="container-xxl">

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Yetkazib beruvchilar</h4>
                            </div>

                            <div class="text-end">
                                <ol class="breadcrumb m-0 py-0">
                                    <li class="breadcrumb-item"><a href="index.php">Bosh sahifa</a></li>
                                    <li class="breadcrumb-item active">Yetkazib beruvchilar</li>
                                </ol>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title mb-0">Ro'yxat</h5>
                                            <div>
                                                <a href="device_add.php" class="btn btn-sm btn-primary">Qurilma qo'shish</a>
                                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#supplierAddModal">Yangi yetkazib beruvchi</button>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover datatable" data-buttons="1" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Ism</th>
                                                        <th>Telefon</th>
                                                        <th>Faol</th>
                                                        <th>Yaratilgan</th>
                                                        <th>Amallar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($suppliers as $s): ?>
                                                        <tr>
                                                            <td><?php echo (int)$s['id']; ?></td>
                                                            <td><?php echo htmlspecialchars($s['name']); ?></td>
                                                            <td><?php echo htmlspecialchars($s['phone']); ?></td>
                                                            <td><?php echo $s['active'] ? 'Ha' : 'Yo‘q'; ?></td>
                                                            <td><?php echo htmlspecialchars($s['created_at']); ?></td>
                                                            <td>
                                                                <a href="suppliers_edit.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-sm btn-outline-secondary">Tahrirlash</a>
                                                                <a href="suppliers_delete.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm('O‘chirmoqchimisiz?');">O‘chirish</a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div> <!-- end card-body -->
                                </div> <!-- end card -->
                            </div> <!-- end col-12 -->
                        </div> <!-- end row -->

                        <!-- re-use supplier modal from device_add (simple form) -->
                        <div class="modal fade" id="supplierAddModal" tabindex="-1" aria-labelledby="supplierAddModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="supplierAddModalLabel">Yangi yetkazib beruvchi qo'shish</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form id="supplierAddForm">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="supplier_name" class="form-label">Ism (FIO)</label>
                                                <input type="text" id="supplier_name" name="name" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="supplier_phone" class="form-label">Telefon</label>
                                                <input type="text" id="supplier_phone" name="phone" class="form-control" placeholder="+998901234567">
                                            </div>
                                            <div class="alert alert-danger d-none" id="supplierAddError"></div>
                                            <!-- no CSRF for MVP modal -->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bekor qilish</button>
                                            <button type="submit" class="btn btn-primary">Qo'shish</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div> <!-- container-xxl -->
                </div> <!-- content -->

<?php include_once __DIR__ . '/partials/footer.php'; ?>
