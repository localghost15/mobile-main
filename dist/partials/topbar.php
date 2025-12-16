<?php
// filepath: c:\xampp\htdocs\mobile\dist\partials\topbar.php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$user = $_SESSION['user'] ?? ['full_name' => 'Foydalanuvchi', 'role' => 'guest'];
?>
<!-- Topbar Start -->
<div class="topbar-custom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between">
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                <li>
                    <button id="sidebarToggle" class="button-toggle-menu nav-link">
                        <i data-feather="menu" class="noti-icon"></i>
                    </button>
                </li>
                <li class="d-none d-lg-block">
                    <div class="position-relative topbar-search">
                        <input type="text" class="form-control bg-light bg-opacity-75 border-light ps-4" placeholder="Qidirish...">
                        <i class="mdi mdi-magnify fs-16 position-absolute text-muted top-50 translate-middle-y ms-2"></i>
                    </div>
                </li>
            </ul>

            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">

                <li class="dropdown notification-list topbar-dropdown">
                    <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="assets/images/users/user-11.jpg" alt="user-image" class="rounded-circle">
                        <span class="pro-user-name ms-1">
                            <?php echo htmlspecialchars($user['full_name'] ?? 'Foydalanuvchi', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> <i class="mdi mdi-chevron-down"></i>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                        <!-- item-->
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Xush kelibsiz!</h6>
                        </div>

                        <!-- item: full name -->
                        <a href="#" class="dropdown-item notify-item">
                            <i class="mdi mdi-account-circle-outline fs-16 align-middle"></i>
                            <span><?php echo htmlspecialchars($user['full_name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                        </a>

                        <!-- item: role -->
                        <a href="#" class="dropdown-item notify-item">
                            <i class="mdi mdi-shield-account fs-16 align-middle"></i>
                            <span><?php echo htmlspecialchars($user['role'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <!-- logout -->
                        <a href="logout.php" class="dropdown-item notify-item">
                            <i class="mdi mdi-location-exit fs-16 align-middle"></i>
                            <span>Chiqish</span>
                        </a>

                    </div>
                </li>

            </ul>
        </div>

    </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay" style="display:none"></div>
<!-- end Topbar -->

<script>
// Small script to toggle sidebar on mobile with debounce to prevent flicker
(function(){
    function ready(fn){
        if (document.readyState!='loading') fn(); else document.addEventListener('DOMContentLoaded', fn);
    }

    ready(function(){
        var btn = document.getElementById('sidebarToggle');
        var overlay = document.getElementById('sidebarOverlay');
        var lock = false;
        var lockTimeout = 300; // ms

        function setOpen(open){
            if(open) document.body.classList.add('sidebar-open');
            else document.body.classList.remove('sidebar-open');
        }

        btn && btn.addEventListener('click', function(e){
            if(lock) return;
            lock = true;
            var willOpen = !document.body.classList.contains('sidebar-open');
            setOpen(willOpen);
            setTimeout(function(){ lock = false; }, lockTimeout);
        });

        overlay && overlay.addEventListener('click', function(){
            setOpen(false);
        });
    });
})();
</script>





















































































