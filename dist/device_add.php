<?php
// filepath: c:\xampp\htdocs\mobile\dist\device_add.php
include_once __DIR__ . '/functions.php';
checkAuth();
include_once __DIR__ . '/partials/header.php';
include_once __DIR__ . '/partials/topbar.php';
include_once __DIR__ . '/partials/sidebar.php';
?>

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-xxl">

<?php
// Server-side handling (basic validation + CSRF) - currently only validates and shows messages; DB insertion can be added later.
$errors = [];
$old = [
    'turkum' => '',
    'brend' => '',
    'model' => '',
    'imei1' => '',
    'imei2' => '',
    'holati' => '',
    'izohlar' => '',
    // default created_at to current server datetime for the hidden input
    'created_at' => date('Y-m-d H:i:s'),
    // supplier id selected (Yetkazib beruvchi)
    'supplier_id' => '',
    // new fields
    'received_date' => '', // Qabul qilingan sana (YYYY-MM-DD)
    'price' => '', // Sotib olingan narx
];
// Fetch suppliers from DB to populate the select
$suppliers = [];
try {
    $db = get_db();
    $stmt = $db->query("SELECT id, name FROM suppliers ORDER BY name");
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // If table doesn't exist or query fails, keep suppliers empty (form will show only default option)
}
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF
    $csrf = $_POST['csrf_token'] ?? '';
    if (!validate_csrf_token($csrf)) {
        $errors[] = 'CSRF token not valid.';
    }

    // Collect and trim
    $old['turkum'] = trim($_POST['turkum'] ?? '');
    $old['brend'] = trim($_POST['brend'] ?? '');
    $old['model'] = trim($_POST['model'] ?? '');
    $old['imei1'] = trim($_POST['imei1'] ?? '');
    $old['imei2'] = trim($_POST['imei2'] ?? '');
    $old['holati'] = trim($_POST['holati'] ?? '');
    $old['izohlar'] = trim($_POST['izohlar'] ?? '');
    // collect created_at from the hidden input (fallback to server datetime)
    $old['created_at'] = trim($_POST['created_at'] ?? date('Y-m-d H:i:s'));
    // collect supplier_id
    $old['supplier_id'] = trim($_POST['supplier_id'] ?? '');
    // collect new fields
    $old['received_date'] = trim($_POST['received_date'] ?? '');
    $old['price'] = trim($_POST['price'] ?? '');

    // Required checks
    if ($old['turkum'] === '') $errors[] = 'Turkum majburiy.';
    if ($old['brend'] === '') $errors[] = 'Brend majburiy.';
    if ($old['model'] === '') $errors[] = 'Model majburiy.';
    if ($old['imei1'] === '') $errors[] = 'IMEI 1 majburiy.';
    if ($old['holati'] === '') $errors[] = 'Holati majburiy.';

    // Simple IMEI format check (digits 14-16)
    if ($old['imei1'] !== '' && !preg_match('/^\d{6,16}$/', $old['imei1'])) {
        $errors[] = 'IMEI 1 noto‘g‘ri formatda (faqat raqamlar).';
    }
    if ($old['imei2'] !== '' && $old['imei2'] !== '-' && !preg_match('/^\d{6,16}$/', $old['imei2'])) {
        $errors[] = 'IMEI 2 noto‘g‘ri formatda (faqat raqamlar).';
    }

    // Validate created_at format (YYYY-MM-DD HH:MM:SS)
    if ($old['created_at'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $old['created_at'])) {
        $errors[] = 'Sana vaqti noto‘g‘ri formatda.';
    }

    // Validate received_date if provided (YYYY-MM-DD)
    if ($old['received_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $old['received_date'])) {
        $errors[] = 'Qabul qilingan sana noto‘g‘ri formatda (YYYY-MM-DD).';
    }

    // Validate price if provided: normalize comma to dot and check numeric
    if ($old['price'] !== '') {
        $priceNorm = str_replace([',', ' '], ['.', ''], $old['price']);
        if (!is_numeric($priceNorm)) {
            $errors[] = 'Sotib olingan narx noto‘g‘ri formatda.';
        } else {
            // store normalized form (dot decimal) back to old
            $old['price'] = $priceNorm;
        }
    }

    // Validate supplier_id if provided
    if ($old['supplier_id'] !== '') {
        if (!ctype_digit($old['supplier_id'])) {
            $errors[] = 'Yetkazib beruvchi noto‘g‘ri tanlangan.';
        } else {
            $found = false;
            foreach ($suppliers as $s) {
                if ((string)$s['id'] === (string)$old['supplier_id']) { $found = true; break; }
            }
            if (!$found) {
                $errors[] = 'Yetkazib beruvchi topilmadi.';
            }
        }
    }

    if (empty($errors)) {
        // Insert into DB: devices and added_devices transactionally
        try {
            $db = get_db();
            $db->beginTransaction();

            $deviceSql = "INSERT INTO devices (turkum, brend, model, imei1, imei2, holati, izohlar, supplier_id, received_date, price, created_at) VALUES (:turkum, :brend, :model, :imei1, :imei2, :holati, :izohlar, :supplier_id, :received_date, :price, :created_at)";
            $stmt = $db->prepare($deviceSql);

            $supplierId = $old['supplier_id'] !== '' ? (int)$old['supplier_id'] : null;
            $receivedDate = $old['received_date'] !== '' ? $old['received_date'] : null;
            $priceVal = $old['price'] !== '' ? (float)$old['price'] : null;

            $stmt->execute([
                ':turkum' => $old['turkum'],
                ':brend' => $old['brend'],
                ':model' => $old['model'],
                ':imei1' => $old['imei1'],
                ':imei2' => $old['imei2'] !== '' ? $old['imei2'] : null,
                ':holati' => $old['holati'],
                ':izohlar' => $old['izohlar'] !== '' ? $old['izohlar'] : null,
                ':supplier_id' => $supplierId,
                ':received_date' => $receivedDate,
                ':price' => $priceVal,
                ':created_at' => $old['created_at'],
            ]);

            $deviceId = (int)$db->lastInsertId();

            $addSql = "INSERT INTO added_devices (device_id, supplier_id, action, received_date, price, note, recorded_by) VALUES (:device_id, :supplier_id, :action, :received_date, :price, :note, :recorded_by)";
            $stmt2 = $db->prepare($addSql);
            $recordedBy = $_SESSION['user']['id'] ?? null;
            $stmt2->execute([
                ':device_id' => $deviceId,
                ':supplier_id' => $supplierId,
                ':action' => 'received',
                ':received_date' => $receivedDate,
                ':price' => $priceVal,
                ':note' => $old['izohlar'] !== '' ? $old['izohlar'] : null,
                ':recorded_by' => $recordedBy,
            ]);

            $db->commit();

            $success = 'Qurilma muvaffaqiyatli saqlandi.';
            // Reset old values to clear the form but keep created_at as fresh server datetime
            $old = array_map(fn($v) => '', $old);
            $old['created_at'] = date('Y-m-d H:i:s');

        } catch (Exception $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            // Log error and show generic message
            if (function_exists('log_event')) {
                log_event('db_error', ['message' => $e->getMessage()]);
            }
            $errors[] = 'Maʼlumotlar bazasiga yozishda xatolik yuz berdi.';
        }
    }
}
?>

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Qurilma qo'shish</h4>
                            </div>

                            <div class="text-end">
                                <ol class="breadcrumb m-0 py-0">
                                    <li class="breadcrumb-item"><a href="index.php">Bosh sahifa</a></li>
                                    <li class="breadcrumb-item active">Qurilma qo'shish</li>
                                </ol>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <?php if (!empty($errors)): ?>
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    <?php foreach ($errors as $err): ?>
                                                        <li><?php echo htmlspecialchars($err); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($success): ?>
                                            <div class="alert alert-success">
                                                <?php echo htmlspecialchars($success); ?>
                                            </div>
                                        <?php endif; ?>

                                        <form method="post" action="" class="row g-3">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
                                            <!-- hidden created_at timestamp -->
                                            <input type="hidden" name="created_at" value="<?php echo htmlspecialchars($old['created_at']); ?>">

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="turkum" class="form-label">Turkum</label>
                                                    <select id="turkum" name="turkum" class="form-select select2" data-placeholder="— Tanlang —">
                                                        <option value="">— Tanlang —</option>
                                                        <option value="Telefon" <?php echo $old['turkum']==='Telefon' ? 'selected' : ''; ?>>Telefon</option>
                                                        <option value="planshet" <?php echo $old['turkum']==='planshet' ? 'selected' : ''; ?>>planshet</option>
                                                        <option value="noutbuk" <?php echo $old['turkum']==='noutbuk' ? 'selected' : ''; ?>>noutbuk</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="brend" class="form-label">Brend</label>
                                                    <input type="text" id="brend" name="brend" class="form-control" placeholder="Apple, Samsung, Dell..." value="<?php echo htmlspecialchars($old['brend']); ?>">
                                                </div>

                                                <div class="mb-3">
                                                    <label for="model" class="form-label">Model</label>
                                                    <input type="text" id="model" name="model" class="form-control" placeholder="Iphone 14 pro, Macbook Air ..." value="<?php echo htmlspecialchars($old['model']); ?>">
                                                </div>

                                                <!-- Yetkazib beruvchi select populated from suppliers table -->
                                                <div class="mb-3">
                                                    <label for="supplier_id" class="form-label">Yetkazib beruvchi</label>
                                                    <select id="supplier_id" name="supplier_id" class="form-select select2" data-placeholder="— Tanlang —">
                                                        <option value="">— Tanlang —</option>
                                                        <option value="new">— Yangi kiritish... —</option>

                                                        <?php foreach ($suppliers as $s): ?>
                                                            <option value="<?php echo htmlspecialchars($s['id']); ?>" <?php echo $old['supplier_id'] == (string)$s['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($s['name']); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <!-- Sotib olingan narx -->
                                                <div class="mb-3">
                                                    <label for="price" class="form-label">Sotib olingan narx</label>
                                                    <input type="text" id="price" name="price" class="form-control" placeholder="so`m yoki dollarda" value="<?php echo htmlspecialchars($old['price']); ?>">
                                                </div>

                                            </div> <!-- /.col-lg-6 -->

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="imei1" class="form-label">IMEI 1</label>
                                                    <input type="text" id="imei1" name="imei1" class="form-control" value="<?php echo htmlspecialchars($old['imei1']); ?>">
                                                </div>

                                                <div class="mb-3">
                                                    <label for="imei2" class="form-label">IMEI 2</label>
                                                    <input type="text" id="imei2" name="imei2" class="form-control" value="<?php echo htmlspecialchars($old['imei2']); ?>">
                                                </div>

                                                <div class="mb-3">
                                                    <label for="holati" class="form-label">Holati</label>
                                                    <select id="holati" name="holati" class="form-select select2" data-placeholder="— Tanlang —">
                                                        <option value="">— Tanlang —</option>
                                                        <option value="Yaxshi" <?php echo $old['holati']==='Yaxshi' ? 'selected' : ''; ?>>Yaxshi</option>
                                                        <option value="A`lo" <?php echo $old['holati']==='A`lo' ? 'selected' : ''; ?>>A`lo</option>
                                                        <option value="O`rtacha" <?php echo $old['holati']==='O`rtacha' ? 'selected' : ''; ?>>O`rtacha</option>
                                                    </select>
                                                </div>

                                                <!-- Qabul qilingan sana -->
                                                <div class="mb-3">
                                                    <label for="received_date" class="form-label">Qabul qilingan sana</label>
                                                    <input type="date" id="received_date" name="received_date" class="form-control" value="<?php echo htmlspecialchars($old['received_date']); ?>">
                                                </div>

                                            </div> <!-- /.col-lg-6 -->

                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="izohlar" class="form-label">Izohlar</label>
                                                    <textarea id="izohlar" name="izohlar" class="form-control" rows="4"><?php echo htmlspecialchars($old['izohlar']); ?></textarea>
                                                </div>

                                                <div class="d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary">Saqlash</button>
                                                </div>
                                            </div>

                                        </form>

                                    </div> <!-- end card-body -->
                                </div> <!-- end card -->
                            </div> <!-- end col-12 -->
                        </div> <!-- end row -->

                        <!-- Modal: Add Supplier -->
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
