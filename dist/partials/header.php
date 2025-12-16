<?php
// filepath: c:\xampp\htdocs\mobile\dist\partials\header.php
?>
<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8" />
        <title><?php echo showTitle() ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="<?php echo showTitle() ; ?>"/>
        <meta name="author" content=""/>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <?php
        // Базовый путь к корню приложения относительно документа
        $base = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($base === '\\' || $base === '.') {
            $base = '';
        }
        ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- DataTables CSS (core + responsive) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

        <!-- App favicon -->
        <link rel="shortcut icon" href="<?php echo $base; ?>/assets/images/favicon.ico">

        <!-- App css -->
        <link href="<?php echo $base; ?>/assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

        <!-- Icons -->
        <link href="<?php echo $base; ?>/assets/css/icons.min.css" rel="stylesheet" type="text/css" />

        <!-- Responsive sidebar small fixes -->
        <style>
        /* Mobile off-canvas sidebar */
        @media (max-width: 991.98px) {
            .app-sidebar-menu {
                position: fixed;
                top: 0;
                left: -280px;
                width: 280px;
                height: 100vh;
                background: #fff;
                z-index: 1045;
                overflow-y: auto;
                transition: left .25s ease-in-out, visibility .25s ease-in-out;
                box-shadow: 0 0 20px rgba(0,0,0,0.08);
                visibility: hidden;
            }

            body.sidebar-open .app-sidebar-menu {
                left: 0 !important;
                visibility: visible !important;
            }

            /* push content slightly when sidebar open (optional) */
            body.sidebar-open .content-page {
                transform: translateX(0);
            }

            /* overlay */
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                z-index: 1040;
                display: none;
            }
            body.sidebar-open .sidebar-overlay { display: block; }
        }
        </style>

        <!-- Select2 visual tweaks to match Bootstrap form-control height -->
        <style>
        /* Make Select2 single selects visually match Bootstrap form-control/form-select height */
        .select2-container--default .select2-selection--single {
            height: calc(1.5em + 0.75rem); /* align with typical input height */
            padding: .375rem .75rem;
            border: 1px solid #dfe3e8;
            border-radius: .375rem;
            background-color: #fff;
            box-sizing: border-box;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.2;
            padding: 0;
            margin: 0;
            color: inherit;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(1.5em + 0.75rem);
            top: 0;
            right: .5rem;
        }
        /* ensure the select2 container stretches to full width like form-control */
        .select2-container { width: 100% !important; }
        /* placeholder color tweak */
        .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #6c757d; }
        </style>

        <!-- Mobile usability tweaks -->
        <style>
        /* Improve tap targets and spacing on small screens */
        @media (max-width: 767.98px) {
            html, body { -webkit-text-size-adjust: 100%; }
            body { font-size: 15px; }

            /* Increase form control sizes for easier input */
            .form-control, .form-select, .select2-container--default .select2-selection--single {
                font-size: 1rem;
                padding: .6rem .75rem;
            }

            /* Bigger buttons */
            .btn { padding: .6rem .9rem; font-size: 1rem; }

            /* Sidebar items larger touch area */
            .app-sidebar-menu #sidebar-menu ul li a {
                padding: .9rem 1rem;
            }

            /* Card body spacing */
            .card-body { padding: 1rem; }

            /* Breadcrumb smaller wrap */
            .breadcrumb { font-size: .9rem; }

            /* Make header topbar height a bit larger for finger taps */
            .topbar-custom { padding: .5rem 1rem; }

            /* Prevent undesirable touch actions */
            a, button { touch-action: manipulation; }
        }
        </style>

    </head>

    <!-- body start -->
    <body data-menu-color="dark" data-sidebar="default">

        <!-- Begin page -->
        <div id="app-layout">
