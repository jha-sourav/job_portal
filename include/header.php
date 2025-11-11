<?php
session_start();
require_once('constant.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Code Crew</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css">
    <script>
        const BASE_URL = '<?= BASE_URL ?>';
    </script>
</head>

<body>


    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="<?= BASE_URL ?>" class="logo">
                            <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a href="<?= BASE_URL ?>" class="active">Home</a></li>
                            <li><a href="jobs.php">Jobs</a></li>
                            <?php if(isset($_SESSION['user'])): ?>
                            <li><a href="admin/">Dashboard</a></li>
                            <?php endif; if(!isset($_SESSION['user'])): ?>
                            <li class="has-sub">
                                <a href="javascript:void(0)">Login as</a>
                                <ul class="sub-menu">
                                    <li><a href="login-internal.php">Internal</a></li>
                                    <li><a href="login-external.php">External</a></li>
                                </ul>
                            </li>
                            <?php endif; ?>
                            <!-- <li class="scroll-to-section"><a href="#testimonials">Testimonials</a></li> -->
                            <?php if(isset($_SESSION['user'])): ?>
                            <li><a href="javascript:void(0);" class="logout">Logout (<?= htmlspecialchars($_SESSION['user']['firstname']) ?>)</a></li>
                            <?php else: ?>
                            <li><a href="login.php">Login as HR</a></li>
                            <?php endif; ?>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- ***** Header Area End ***** -->
    
    <div id="messageBox" class="d-none" role="alert" aria-live="polite" aria-atomic="true"></div>