<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Top selling products</h2>

  <div class="card app-card p-3">
    <div class="table-responsive">
      <table class="table table-app table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Product</th>
            <th>Quantity sold</th>
            <th>Revenue earned</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['name']) ?></td>
              <td><?= (int) $p['total_quantity'] ?></td>
              <td>$<?= number_format($p['total_revenue'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
