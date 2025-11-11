<?php
session_start();
require_once('../constant.php');
if(!isset($_SESSION['user'])){
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Please login to access admin panel'];
    header('Location: '.BASE_URL.'login.php');
    exit();
}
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
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="../assets/css/fontawesome.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="assets/custom.css">
    <link rel="stylesheet" href="../assets/css/owl.css">
    <link rel="stylesheet" href="../assets/css/animate.css">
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
                            <li class="scroll-to-section"><a href="<?= BASE_URL ?>" class="active">Home</a></li>
                            <li><a href="post-list.php">Job Post List </a></li>
                            <?php if($_SESSION['user']['role']=='hr'): ?>
                            <li class="has-sub">
                                <a href="javascript:void(0)">Post Job</a>
                                <ul class="sub-menu">
                                    <li><a href="external-job.php">External Job</a></li>
                                    <li><a href="internal-job.php">Internal Job</a></li>
                                    <li><a href="common-job.php">Common Job</a></li>
                                </ul>
                            </li>
                            <li class="scroll-to-section"><a href="applicants-list.php">View Applicants</a></li>
                            <?php elseif($_SESSION['user']['role']=='internal'): ?>
                            <li><a href="internal-job.php">Post Internal Job</a></li>
                            <?php elseif($_SESSION['user']['role']=='external'): ?>
                            <li><a href="external-job.php">Post External Job</a></li>
                            <?php endif; ?>
                            <!-- <li class="scroll-to-section"><a href="#testimonials">Testimonials</a></li> -->
                            <li><a href="javascript:void(0);" class="logout">Logout (<?= htmlspecialchars($_SESSION['user']['firstname']) ?>)</a></li>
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