<?php

session_start();
require_once 'includes/functions.php';

$pageTitle = "Home";

include 'includes/header.php';
include 'includes/navbar.php';
?>

    <!-- ============================ Hero Section ============================ -->
    <header class="hero d-flex align-items-center text-center text-white">
        <div class="container">
            <h1 class="display-4 font-weight-bold">Welcome to AbdStore</h1>
            <p class="lead mb-4">
                Discover amazing products at unbeatable prices.<br class="d-none d-md-block">
                Quality you can trust, style you will love.
            </p>
            <a href="products.php" class="btn btn-primary btn-lg rounded-pill px-4">
                <i class="fa-solid fa-bag-shopping mr-2"></i>Shop Now
            </a>
        </div>
    </header>

    <!-- ============================ Highlights Section ============================ -->
    <section class="py-5">
    <div class="container">
        <div class="row justify-content-center text-center">

            <div class="col-lg-4 col-md-6 mb-5">
                <i class="fa-solid fa-truck-fast fa-3x text-primary mb-4"></i>
                <h4 class="mb-3">Fast Delivery</h4>
                <p class="text-muted">
                    Get your orders delivered quickly and safely to your doorstep.
                </p>
            </div>

            <div class="col-lg-4 col-md-6 mb-5">
                <i class="fa-solid fa-shield-halved fa-3x text-primary mb-4"></i>
                <h4 class="mb-3">Secure Shopping</h4>
                <p class="text-muted">
                    Your data and payments are always protected with us.
                </p>
            </div>

            <div class="col-lg-4 col-md-6 mb-5">
                <i class="fa-solid fa-headset fa-3x text-primary mb-4"></i>
                <h4 class="mb-3">24/7 Support</h4>
                <p class="text-muted">
                    Our support team is always here to help you.
                </p>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
