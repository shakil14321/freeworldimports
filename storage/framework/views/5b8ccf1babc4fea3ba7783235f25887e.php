<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="author" content="">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Freeworld Imports - Auction Marketplace</title>
    <link rel="shortcut icon" href="<?php echo e(asset('admin/assets/images/icon.png')); ?>">

    <link href="<?php echo e(asset('admin/assets/plugins/switchery/switchery.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/plugins/apexcharts/apexcharts.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/plugins/jvectormap/jquery-jvectormap-2.0.2.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/plugins/slick/slick.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/plugins/slick/slick-theme.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo e(asset('admin/assets/css/icons.css')); ?>" rel="stylesheet" type="text/css">
    
    <link rel="stylesheet" href="<?php echo e(asset('admin/assets/plugins/dropify/dist/css/dropify.min.css')); ?>">
    <link href="<?php echo e(asset('admin/assets/css/datatables.min.css')); ?>" rel="stylesheet" type="text/css">
    
    <?php echo $__env->yieldContent('stylesheet'); ?>
    <link href="<?php echo e(asset('admin/assets/css/orbiter.css')); ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo e(asset('admin/assets/css/style.css')); ?>" rel="stylesheet" type="text/css">
    <script src="<?php echo e(asset('admin/assets/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin/assets/js/sweetalert.min.js')); ?>"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body class="vertical-layout">


    <!-- End Infobar Setting Sidebar -->
    <!-- Start Containerbar -->
    <div class="infobar-settings-sidebar-overlay"></div>
    <div id="containerbar">
        <!-- Start Leftbar -->
        
        <?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="rightbar">
            <div class="topbar-mobile">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="mobile-logobar">
                            <a href="index.html" class="mobile-logo"><img
                                    src="<?php echo e(asset('admin/assets/images/logo.png')); ?>" class="img-fluid"
                                    alt="logo"></a>
                        </div>
                        <div class="mobile-togglebar">
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item">
                                    <div class="topbar-toggle-icon">
                                        <a class="topbar-toggle-hamburger" href="javascript:void(0)">
                                            <img src="<?php echo e(asset('admin/assets/images/svg-icon/horizontal.svg')); ?>"
                                                class="img-fluid menu-hamburger-horizontal" alt="horizontal">
                                            <img src="<?php echo e(asset('admin/assets/images/svg-icon/verticle.svg')); ?>"
                                                class="img-fluid menu-hamburger-vertical" alt="verticle">
                                        </a>
                                    </div>
                                </li>
                                <li class="list-inline-item">
                                    <div class="menubar">
                                        <a class="menu-hamburger" href="javascript:void(0)">
                                            <img src="<?php echo e(asset('admin/assets/images/svg-icon/collapse.svg')); ?>"
                                                class="img-fluid menu-hamburger-collapse" alt="collapse">
                                            <img src="<?php echo e(asset('admin/assets/images/svg-icon/close.svg')); ?>"
                                                class="img-fluid menu-hamburger-close" alt="close">
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Start Topbar -->
            <div class="topbar">
                <div class="row align-items-center">
                    <div class="col-md-12 align-self-center">
                        <div class="togglebar">
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item">
                                    <div class="menubar">
                                        <a class="menu-hamburger" href="javascript:void();">
                                            <img src="<?php echo e(asset('admin/assets/images/svg-icon/collapse.svg')); ?>"
                                                class="img-fluid menu-hamburger-collapse" alt="collapse">
                                            <img src="<?php echo e(asset('admin/assets/images/svg-icon/close.svg')); ?>"
                                                class="img-fluid menu-hamburger-close" alt="close">
                                        </a>
                                    </div>
                                </li>
                                <li class="list-inline-item">
                                    <div class="searchbar">
                                        <form>
                                            <div class="input-group">
                                                <input type="search" class="form-control" placeholder="Search"
                                                    aria-label="Search" aria-describedby="button-addon2">
                                                <div class="input-group-append">
                                                    <button class="btn" type="submit" id="button-addon2"><img
                                                            src="<?php echo e(asset('admin/assets/images/svg-icon/search.svg')); ?>"
                                                            class="img-fluid" alt="search"></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="infobar">
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item">
                                    <div class="notifybar">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle infobar-icon" href="/"
                                                title="Visit Site"><img
                                                    src="<?php echo e(asset('admin/assets/images/svg-icon/widgets.svg')); ?>"
                                                    class="img-fluid" alt="notifications"></a>

                                        </div>
                                    </div>
                                </li>
                                <li class="list-inline-item">
                                    <div class="profilebar">
                                        <div class="dropdown">
                                            <?php if(Auth::user()->supplier_logo): ?>
                                                <a class="dropdown-toggle" href="#" role="button"
                                                    id="profilelink" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false"><img
                                                        src="<?php echo e(asset('/images/supplier/' . Auth::user()->supplier_logo)); ?>"
                                                        class="img-fluid" alt="profile" style="height: 30px;"><span
                                                        class="feather icon-chevron-down live-icon"></span></a>
                                            <?php else: ?>
                                                <a class="dropdown-toggle" href="#" role="button"
                                                    id="profilelink" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                    <img src="<?php echo e(asset('admin/assets/images/users/images.png')); ?>"
                                                        class="img-fluid" alt="profile" style="height: 30px;">
                                                    <span class="feather icon-chevron-down live-icon"></span>
                                                </a>
                                            <?php endif; ?>


                                            <div class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="profilelink">
                                                <div class="dropdown-item">
                                                    <div class="profilename">
                                                        <h5><?php echo e(Auth::user()->first_name); ?>

                                                            <?php echo e(Auth::user()->last_name); ?>

                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="userbox">
                                                    <ul class="list-unstyled mb-0">
                                                        <?php
                                                            $user_id = Auth::user()->id;
                                                        ?>
                                                        <li class="media dropdown-item">
                                                            <a href="<?php echo e(url('edit-supplier/' . $user_id)); ?>"
                                                                class="profile-icon">Profile</a>
                                                        </li>
                                                        <li class="media dropdown-item">
                                                            <a href="<?php echo e(route('logout')); ?>"
                                                                onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                                                                class="profile-icon"><img
                                                                    src="<?php echo e(asset('admin/assets/images/svg-icon/logout.svg')); ?>"
                                                                    class="img-fluid" alt="logout">Logout</a>
                                                        </li>
                                                        <form id="logout-form" action="<?php echo e(route('logout')); ?>"
                                                            method="POST" style="display: none;">
                                                            <?php echo csrf_field(); ?>
                                                        </form>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <?php $__env->startComponent('admin.layouts.breadcrumb'); ?>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">CRM</li>
            <?php echo $__env->renderComponent(); ?>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/layouts/header.blade.php ENDPATH**/ ?>