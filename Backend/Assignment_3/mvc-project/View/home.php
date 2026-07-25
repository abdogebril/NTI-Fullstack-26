<?php include __DIR__ . '/layout/header.php'; ?>

<section class="hero">
  <div class="container">
    <div class="mb-3">
      <span class="badge-pill">MySQL</span>
      <span class="badge-pill">PHP MVC</span>
      <span class="badge-pill">CRUD System</span>
    </div>
    <h1>Welcome to DataVault</h1>
    <p class="lead">A clean PHP MVC + PDO reporting dashboard built on top of MySQL</p>
    <a href="index.php?Report/richCustomers" class="btn btn-brand btn-lg mt-3 px-4">Explore Reports</a>
  </div>
</section>

<main class="container my-5">
  <h2 class="section-title">Hello, <?= htmlspecialchars($customerName ?? 'Guest') ?> 👋</h2>
  <p class="text-muted mb-4">Pick a report below to query the database.</p>

  <div class="row g-4">

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">1</div>
          <h5 class="card-title">Customers over 20,000</h5>
          <p class="card-text text-muted">List every customer whose balance exceeds 20,000.</p>
          <a href="index.php?Report/richCustomers" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">2</div>
          <h5 class="card-title">Find customer by ID</h5>
          <p class="card-text text-muted">Look up a single customer's full record.</p>
          <a href="index.php?Report/customerById" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">3</div>
          <h5 class="card-title">Orders per customer</h5>
          <p class="card-text text-muted">See how many orders each customer placed.</p>
          <a href="index.php?Report/ordersPerCustomer" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">4</div>
          <h5 class="card-title">Top selling products</h5>
          <p class="card-text text-muted">Quantity sold and revenue earned per product.</p>
          <a href="index.php?Report/topProducts" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">5</div>
          <h5 class="card-title">Employees &amp; managers</h5>
          <p class="card-text text-muted">Each employee next to their manager's name.</p>
          <a href="index.php?Report/employeesManagers" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">6</div>
          <h5 class="card-title">Search customer by name</h5>
          <p class="card-text text-muted">Find all customers matching a given name.</p>
          <a href="index.php?Report/customerByName" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">7</div>
          <h5 class="card-title">Customers by city</h5>
          <p class="card-text text-muted">Pick a city, see its customers by name.</p>
          <a href="index.php?Report/customersByCity" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">8</div>
          <h5 class="card-title">Products by quantity sold</h5>
          <p class="card-text text-muted">Products whose total units sold exceed a number.</p>
          <a href="index.php?Report/productsBySum" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">9</div>
          <h5 class="card-title">Richest 2 in a city</h5>
          <p class="card-text text-muted">The two wealthiest customers in a chosen city.</p>
          <a href="index.php?Report/richestInCity" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card app-card h-100 p-3">
        <div class="card-body">
          <div class="card-icon mb-3">10</div>
          <h5 class="card-title">Product sales history</h5>
          <p class="card-text text-muted">Times sold, order IDs, and buyers ranked by wealth.</p>
          <a href="index.php?Report/productHistory" class="btn btn-brand btn-sm">Open</a>
        </div>
      </div>
    </div>

  </div>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
