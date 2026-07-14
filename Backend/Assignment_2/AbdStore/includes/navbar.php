<?php

$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar sticky-top">
    <div class="container">
        <!-- Left side: Brand name -->
        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-store mr-2"></i>AbdStore
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Right side: Navigation links -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="fa-solid fa-house mr-1"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'products.php' ? 'active' : '' ?>" href="products.php">
                        <i class="fa-solid fa-bag-shopping mr-1"></i> All Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'account.php' ? 'active' : '' ?>" href="account.php">
                        <i class="fa-solid fa-user mr-1"></i> Account
                    </a>
                </li>

                <?php if ($isLoggedIn): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'logout.php' ? 'active' : '' ?>" href="logout.php">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Logout
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
