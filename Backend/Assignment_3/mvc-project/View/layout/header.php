<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataVault | MySQL Reporting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php?Home/index">
        <span class="brand-dot"></span> DataVault
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link" href="index.php?Home/index">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Reports
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow">
            <li><a class="dropdown-item" href="index.php?Report/richCustomers">1. Customers over 20,000</a></li>
            <li><a class="dropdown-item" href="index.php?Report/customerById">2. Find customer by ID</a></li>
            <li><a class="dropdown-item" href="index.php?Report/ordersPerCustomer">3. Orders per customer</a></li>
            <li><a class="dropdown-item" href="index.php?Report/topProducts">4. Top selling products</a></li>
            <li><a class="dropdown-item" href="index.php?Report/employeesManagers">5. Employees &amp; managers</a></li>
            <li><a class="dropdown-item" href="index.php?Report/customerByName">6. Search customer by name</a></li>
            <li><a class="dropdown-item" href="index.php?Report/customersByCity">7. Customers by city</a></li>
            <li><a class="dropdown-item" href="index.php?Report/productsBySum">8. Products by quantity sold</a></li>
            <li><a class="dropdown-item" href="index.php?Report/richestInCity">9. Richest 2 in a city</a></li>
            <li><a class="dropdown-item" href="index.php?Report/productHistory">10. Product sales history</a></li>
          </ul>
        </li>
        <?php if (!empty($_SESSION['customer_id'])): ?>
        <li class="nav-item">
          <span class="nav-link text-white-50">
            Hi, <?= htmlspecialchars($_SESSION['customer_name'] ?? 'User') ?>
          </span>
        </li>
        <li class="nav-item">
          <a class="btn btn-outline-light btn-sm ms-lg-2" href="index.php?Auth/logout">Logout</a>
        </li>
        <?php else: ?>
        <li class="nav-item">
          <a class="btn btn-light btn-sm ms-lg-2" href="index.php?Auth/login">Login</a>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
