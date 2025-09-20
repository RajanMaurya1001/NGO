<!DOCTYPE html>
<html lang="en">
<?php
ob_start();
session_start();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/slick-theme.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/management.css">
    <link rel="stylesheet" href="css/about.css">


</head>

<body>
    <header>
        <div class="container-fluid ">
            <div class="row primary-color">
                <div class="col-lg-1 "></div>
                <div class="col-lg-5  col-sm-6  col-md-12  pt-3 header-responsive">
                    <a href="#" class="text-decoration-none text-color fs-6 fw-normal ps-0 ms-0 ">
                        <i class="fa-solid fa-envelope"></i> cherity@gmail.com
                    </a>
                    <a href="#" class="text-decoration-none text-color fs-6 px-3 fw-normal ">
                        <i class="fa-solid fa-phone"></i> +91 2938045671
                    </a>
                </div>

                <div class="col-lg-5 col-sm-6 col-md-6 py-1 ">
                    <!-- <marquee behavior="" direction="left">Join Our Cherity Community</marquee> -->
                    <ul class="navbar-nav mb-2 mb-lg-0  fs-6 fw-medium py-2 text-light">
                        <li class="nav-item dropdown px-2 d-flex justify-content-end">
                            <a class="nav-link dropdown-toggle fs-6 text-light" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                SIGNUP
                            </a>
                            <ul class="dropdown-menu mt-3 ">
                                <?= !isset($_SESSION['login']) ? '<li><a class="dropdown-item" href="login.php">LOGIN</a></li>' : '<li><a class="dropdown-item" href="admin/logout.php">LOGOUT</a></li>' ?>
                                <li><a class="dropdown-item" href="signup.php">REGISTRATION</a></li>
                            </ul>
                        </li>
                    </ul>

                </div>
                <div class="col-lg-1"></div>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg secondry-color">
            <div class="container">
                <a class="navbar-brand ps-2 fw-bolder fs-3 subtext-color" href="#">NGO</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                    <ul class="navbar-nav mb-2 mb-lg-0 text-center fs-6 fw-medium py-2">
                        <li class="nav-item">
                            <a class="nav-link active fs-6 subtext-color" aria-current="page" href="index.php">HOME</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-6 subtext-color" aria-current="page" href="donate.php">DONATE</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-6 subtext-color" aria-current="page" href="memberApply.php">MAMBER
                                APPLY</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-6 subtext-color" aria-current="page" href="causes.php">CAUSES</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-6 subtext-color" aria-current="page" href="donateList.php">DONATE
                                LIST</a>
                        </li>
                        <li class="nav-item dropdown px-2">
                            <a class="nav-link dropdown-toggle fs-6 subtext-color" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                ABOUT US
                            </a>
                            <ul class="dropdown-menu mt-3">
                                <li><a class="dropdown-item " href="about.php">About Us</a></li>
                                <li><a class="dropdown-item " href="management.php">Management Team</a></li>
                                <li><a class="dropdown-item " href="team.php">Our Team</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown px-2">
                            <a class="nav-link dropdown-toggle fs-6 subtext-color" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                MEMBERS CARD
                            </a>
                            <ul class="dropdown-menu mt-3">
                                <li><a class="dropdown-item" href="idCard.php">ID CARD</a></li>
                                <li><a class="dropdown-item" href="#">CERTIFICATE</a></li>
                                <li><a class="dropdown-item" href="#">MEMBERSHIP LETTER</a></li>
                            </ul>
                        </li>
                        <li class="nav-item px-2">
                            <a class="nav-link fs-6 subtext-color" href="contact.php">GALLERY</a>
                        </li>

                        <li class="nav-item px-2">
                            <a class="nav-link fs-6 subtext-color" href="contact.php">CONTACT US</a>
                        </li>
                    </ul>

                </div>
            </div>
        </nav>
    </header>