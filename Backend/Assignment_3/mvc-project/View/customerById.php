<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Find customer by ID</h2>

  <div class="card app-card p-4 mb-4" style="max-width: 480px;">
    <?php if (!empty($errors)): ?>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" action="index.php?Report/customerById" class="d-flex gap-2">
      <input type="number" name="id" class="form-control" placeholder="Enter customer ID" required>
      <button type="submit" class="btn btn-brand">Search</button>
    </form>
  </div>

  <?php if (!empty($customer)): ?>
    <div class="card app-card p-4">
      <h5 class="mb-3">Customer #<?= htmlspecialchars($customer['id']) ?></h5>
      <div class="row g-3">
        <div class="col-md-4"><strong>First Name:</strong> <?= htmlspecialchars($customer['first_name']) ?></div>
        <div class="col-md-4"><strong>Last Name:</strong> <?= htmlspecialchars($customer['last_name']) ?></div>
        <div class="col-md-4"><strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></div>
        <div class="col-md-4"><strong>Gender:</strong> <?= htmlspecialchars($customer['gender']) ?></div>
        <div class="col-md-4"><strong>Money:</strong> $<?= number_format($customer['money'], 2) ?></div>
        <div class="col-md-4"><strong>City:</strong> <?= htmlspecialchars($customer['city']) ?></div>
        <div class="col-md-4"><strong>Country:</strong> <?= htmlspecialchars($customer['country']) ?></div>
        <div class="col-md-4"><strong>Country Code:</strong> <?= htmlspecialchars($customer['country_code']) ?></div>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
