<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Customers with balance over 20,000</h2>

  <div class="card app-card p-3">
    <div class="table-responsive">
      <table class="table table-app table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Money</th>
            <th>City</th>
            <th>Country</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($customers)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">No customers found above this threshold.</td></tr>
          <?php else: ?>
            <?php foreach ($customers as $c): ?>
              <tr>
                <td><?= htmlspecialchars($c['id']) ?></td>
                <td><?= htmlspecialchars($c['first_name']) ?></td>
                <td><?= htmlspecialchars($c['last_name']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><span class="badge bg-success">$<?= number_format($c['money'], 2) ?></span></td>
                <td><?= htmlspecialchars($c['city']) ?></td>
                <td><?= htmlspecialchars($c['country']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
