<?php
// filepath: c:\xampp\htdocs\mobile\dist\index.php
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

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Boshqaruv paneli</h4>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-8">
                                                <p class="text-muted mb-3 fw-semibold">Umumiy rasmlar</p>
                                                <h4 class="m-0 mb-3 fs-18">45 GB Saqlash</h4>
                                                <p class="mb-0 text-muted">
                                                    <span class="text-success me-2"><i class="mdi mdi-arrow-top-right text-success"></i>+ 12%</span>O'tgan oy
                                                </p>
                                            </div>

                                            <div class="col-4">
                                                <div class="d-flex justify-content-center">
                                                    <div id="total_space" class="me-2"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-8">
                                                <p class="text-muted mb-3 fw-semibold">Videolar ko'rilishi</p>
                                                <h4 class="m-0 mb-3 fs-18">159 GB Saqlash</h4>
                                                <p class="mb-0 text-muted">
                                                    <span class="text-danger me-2"><i class="mdi mdi-arrow-bottom-left text-danger"></i>- 25%</span>O'tgan oy
                                                </p>
                                            </div>

                                            <div class="col-4">
                                                <div class="d-flex justify-content-center">
                                                    <div id="video_space" class="me-2"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-8">
                                                <p class="text-muted mb-3 fw-semibold">Musiqa tinglash</p>
                                                <h4 class="m-0 mb-3 fs-18">258 GB Saqlash</h4>
                                                <p class="mb-0 text-muted">
                                                    <span class="text-success me-2"><i class="mdi mdi-arrow-top-right text-success"></i> + 45%</span>o'tgan oy
                                                </p>
                                            </div>

                                            <div class="col-4">
                                                <div class="d-flex justify-content-center">
                                                    <div id="music_space" class="me-2"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-8">
                                                <p class="text-muted mb-3 fw-semibold">Hujjat fayllari</p>
                                                <h4 class="m-0 mb-3 fs-18">58 GB Saqlash</h4>
                                                <p class="mb-0 text-muted">
                                                    <span class="text-success me-2"><i class="mdi mdi-arrow-top-right text-success"></i> + 25%</span>o'tgan oy
                                                </p>
                                            </div>

                                            <div class="col-4">
                                                <div class="d-flex justify-content-center">
                                                    <div id="document_space" class="me-2"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-xl-8">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5 class="card-title mb-0">Qayta sotib olgan mijozlar foizi</h5>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <div class="justify-content-center">
                                            <div id="customer_rate" class="apex-charts"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 col-xl-4">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5 class="card-title mb-0">Eng yaxshi mijozlar</h5>
                                            <div class="dropdown mx-0">
                                                <a href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="mdi mdi-dots-horizontal text-muted fs-20"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item" href="#">Oxirgi 28 kun</a>
                                                    <a class="dropdown-item" href="#">O'tgan oy</a>
                                                    <a class="dropdown-item" href="#">O'tgan yil</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body pt-0">
                                        <div class="justify-content-center">
                                            <div class="table-responsive card-table">
                                                <table class="table align-middle table-nowrap mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center my-1">
                                                                    <div class="avatar-sm rounded me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/users/user-11.jpg" class="img-fluid rounded-circle" alt="">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 mb-1">Noam Henson</h5>
                                                                        <span class="text-muted">14 Tasdiqlangan xaridlar</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fw-normal my-1">$88K</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center my-1">
                                                                    <div class="avatar-sm rounded me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/users/user-12.jpg" class="img-fluid rounded-circle" alt="">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 mb-1">Israel Faizul</h5>
                                                                        <span class="text-muted">23 Tasdiqlangan xaridlar</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fw-normal my-1">$104K</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center my-1">
                                                                    <div class="avatar-sm rounded me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/users/user-13.jpg" class="img-fluid rounded-circle" alt="">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 mb-1">Pascal Kremp</h5>
                                                                        <span class="text-muted">13 Tasdiqlangan xaridlar</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fw-normal my-1">$67K</p>
                                                            </td>
                                                            
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center my-1">
                                                                    <div class="avatar-sm rounded me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/users/user-14.jpg" class="img-fluid rounded-circle" alt="">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 mb-1">Jenny Dubois</h5>
                                                                        <span class="text-muted">08 Tasdiqlangan xaridlar</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fw-normal my-1">$48K</p>
                                                            </td>
                                                            
                                                        </tr>
                                                        <tr>
                                                            <td class="border-0">
                                                                <div class="d-flex align-items-center my-1">
                                                                    <div class="avatar-sm rounded me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/users/user-15.jpg" class="img-fluid rounded-circle" alt="">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 mb-1">Felipa Silva</h5>
                                                                        <span class="text-muted">08 Tasdiqlangan xaridlar</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="border-0">
                                                                <p class="fw-normal my-1">$95K</p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-xl-6">
                                <div class="card overflow-hidden">
                                    <div class="card-header border-0">
                                        <div class="d-flex align-items-center">
                                            <h5 class="card-title mb-0">Eng ko'p sotilgan mahsulotlar</h5>
                                        </div>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="justify-content-center">
                                            <div class="table-responsive card-table">
                                                <table class="table align-middle table-nowrap mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="py-2 border-0">Mahsulot</th>
                                                            <th class="py-2 border-0">Jarayon</th>
                                                            <th class="py-2 border-0">Holat</th>
                                                            <th class="py-2 border-0">Sotuvlar</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="p-1 me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/products/dresses.jpg" class="img-fluid rounded" alt="product image" width="40px">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 my-1">Kiyimlar</h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">68.8%</p>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-success-subtle fs-13 px-2 rounded-5 text-success fw-medium">O'rta</span>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">$5,451</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="p-1 me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/products/bags.jpg" class="img-fluid rounded" alt="product image" width="40px">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 my-1">Charm sumkalar</h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">52.7%</p>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-warning-subtle fs-13 px-2 rounded-5 text-warning fw-medium">Past</span>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">$7,451</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="p-1 me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/products/shoes.jpg" class="img-fluid rounded" alt="product image" width="40px">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 my-1">Poyabzallar</h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">90.5%</p>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-secondary-subtle fs-13 px-2 rounded-5 text-secondary fw-medium">Yuqori</span>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">$1,245</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="p-1 me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/products/headphone.jpg" class="img-fluid rounded" alt="product image" width="40px">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 my-1">Naushnik</h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">72.2%</p>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-warning-subtle fs-13 px-2 rounded-5 text-warning fw-medium">Past</span>
                                                            </td>
                                                            <td>
                                                                <p class="fs-14 my-1 fw-normal">$4,580</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="border-0">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="p-1 me-3 align-items-center justify-content-center d-flex">
                                                                        <img src="assets/images/products/camera.jpg" class="img-fluid rounded" alt="product image" width="40px">
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="fs-14 my-1">Kamera</h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="border-0">
                                                                <p class="fs-14 my-1 fw-normal">68.7%</p>
                                                            </td>
                                                            <td class="border-0">
                                                                <span class="badge bg-success-subtle fs-13 px-2 rounded-5 text-success fw-medium">O'rta</span>
                                                            </td>
                                                            <td class="border-0">
                                                                <p class="fs-14 my-1 fw-normal">$9,812</p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 col-xl-6">
                                <div class="card">

                                    <div class="card-header">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5 class="card-title mb-0">Muallif savdosi</h5>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <div class="justify-content-center">
                                            <div id="author_chart" class="apex-charts"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div> <!-- container-fluid -->
                </div> <!-- content -->

<?php include_once __DIR__ . '/partials/footer.php'; ?>