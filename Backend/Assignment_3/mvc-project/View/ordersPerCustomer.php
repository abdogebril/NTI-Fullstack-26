<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Number of orders per customer</h2>

  <div class="card app-card p-3">
    <div class="table-responsive">
      <table class="table table-app table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Customer</th>
            <th>Orders count</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
              <td><span class="badge bg-primary"><?= (int) $row['orders_count'] ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
