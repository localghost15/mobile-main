<?php 
include_once __DIR__ . '/functions.php';
include_once __DIR__ . '/db.php';
$alert = '';
$old_username = '';

// Сгенерировать/получить CSRF токен для формы
$csrf_token = generate_csrf_token();

// Проверка блокировки
$lockInfo = is_login_locked();
if ($lockInfo['locked']) {
    $alert = 'Kirish urinishlari cheklangan. Iltimos keyinroq urinib ko\'ring.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$lockInfo['locked']) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $posted_csrf = $_POST['csrf'] ?? null;
    $old_username = htmlspecialchars($username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    if ($username === '' || $password === '') {
        $alert = 'Barcha maydonlarni tuldiring';
    } elseif (!validate_csrf_token($posted_csrf)) {
        $alert = "Noto'g'ri so'rov. Sahifani yangilang va qayta urinib ko'ring.";
    } else {
        if (login_user($username, $password)) {
            // успешный логин — сбросим счётчик попыток
            reset_login_attempts();
            header('Location: index.php');
            exit;
        } else {
            // регистрация неудачной попытки в сессии
            record_login_failure();
            $alert = 'Login yoki parol notugri';
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8" />
        <title><?php echo showTitle() ; ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="<?php echo showTitle() ; ?>"/>
        <meta name="author" content=""/>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- App css -->
        <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

        <!-- Icons -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    </head>

    <body class="bg-color">

        <!-- Begin page -->
        <div class="container-fluid">
            <div class="row vh-100">
                <div class="col-12">
                    <div class="p-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-6 col-xl-6 col-lg-6">
                                <div class="row">
                                    <div class="col-md-6 mx-auto">
                                        <div class="mb-0 border-0">
                                            <div class="p-0">
                                                <div class="text-center">
                                                    <div class="mb-4">
                                                        
                                                    </div>
                            
                                                    <div class="auth-title-section mb-3"> 
                                                        <h3 class="text-dark fs-20 fw-medium mb-2"><?php echo showTitle() ?></h3>
                                                        <p class="text-dark text-capitalize fs-14 mb-0">Iltimos tizimga kiring.</p>
                                                    </div>
                                                </div>
                                            </div>
            
                                            <div class="pt-0">
                                                <?php if ($alert): ?>
                                                    <div class="alert alert-danger">
                                                        <?php echo $alert; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <form action="#" method="post" class="my-4">
                                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                                                    <div class="form-group mb-3">
                                                        <label for="login" class="form-label">Login</label>
                                                        <input class="form-control" name="username" type="text" id="login" value="<?php echo $old_username; ?>" required="" placeholder="Loginingizni kiriting">
                                                    </div>
                        
                                                    <div class="form-group mb-3">
                                                        <label for="password" class="form-label">Parol</label>
                                                        <input class="form-control" name="password" type="password" required="" id="password" placeholder="Parolingizni kiriting">
                                                    </div>
                        
                                                   
                                                    <div class="form-group mb-0 row">
                                                        <div class="col-12">
                                                            <div class="d-grid">
                                                                <button class="btn btn-primary" type="submit"> Kirish </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <!-- <div class="text-center text-muted">
                                                    <p class="mb-0">Don't have an account ?<a class='text-primary ms-2 fw-medium' href='auth-register.html'>Sign Up</a></p>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-xl-6 col-lg-6 p-0 vh-100 d-flex justify-content-center account-page-bg">
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <!-- END wrapper -->

        <!-- Vendor -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>
        <script src="assets/libs/waypoints/lib/jquery.waypoints.min.js"></script>
        <script src="assets/libs/jquery.counterup/jquery.counterup.min.js"></script>
        <script src="assets/libs/feather-icons/feather.min.js"></script>

        <!-- App js-->
        <script src="assets/js/app.js"></script>
        
    </body>
</html>