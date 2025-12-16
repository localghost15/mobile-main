<?php
// filepath: c:\xampp\htdocs\mobile\dist\partials\sidebar.php
?>
<!-- Left Sidebar Start -->
<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box">
                <a href="index.php" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-light.png" alt="" height="24">
                    </span>
                </a>
                <a href="index.php" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-dark.png" alt="" height="24">
                    </span>
                </a>
            </div>

            <ul id="side-menu">

                <li class="menu-title">Menu</li>

                <li>
                    <a href="index.php">
                        <i data-feather="home"></i>
                        <span class="badge bg-success rounded-pill float-end">9+</span>
                        <span> Bosh sahifa </span>
                    </a>
                </li>

                <li>
                    <a href="device_add.php">
                        <i data-feather="plus-square"></i>
                        <span> Qurilma qo`shish </span>
                    </a>
                </li>

                <li>
                    <a href="suppliers.php">
                        <i data-feather="plus-square"></i>
                        <span> Yetkazib beruvchilar </span>
                    </a>
                </li>

                <li>
                    <a href="warehouse.php">
                        <i data-feather="archive"></i>
                        <span> Ombor </span>
                    </a>
                </li>

                <li>
                    <a href="device_sell.php">
                        <i data-feather="shopping-cart"></i>
                        <span> Qurilma sotish </span>
                    </a>
                </li>

                <li>
                    <a href="widgets.html">
                        <i data-feather="aperture"></i>
                        <span> Widgets </span>
                    </a>
                </li>

                <li>
                    <a href="landing.html" target="_blank">
                        <i data-feather="globe"></i>
                        <span> Landing </span>
                    </a>
                </li>

                <li class="menu-title">Pages</li>

                <li>
                    <a href="#sidebarAuth" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Authentication </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAuth">
                        <ul class="nav-second-level">
                            <li>
                                <a href="auth-login.html">Log In</a>
                            </li>
                            <li>
                                <a href="auth-register.html">Register</a>
                            </li>
                            <li>
                                <a href="auth-recoverpw.html">Recover Password</a>
                            </li>
                            <li>
                                <a href="auth-lock-screen.html">Lock Screen</a>
                            </li>
                            <li>
                                <a href="auth-confirm-mail.html">Confirm Mail</a>
                            </li>
                            <li>
                                <a href="email-verification.html">Email Verification</a>
                            </li>
                            <li>
                                <a href="auth-logout.html">Logout</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- rest of menu... (kept as-is) -->

            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>
<!-- Left Sidebar End -->
