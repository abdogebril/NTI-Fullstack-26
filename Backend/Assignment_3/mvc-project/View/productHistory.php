<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Product sales history</h2>

  <div class="card app-card p-4 mb-4" style="max-width: 480px;">
    <?php if (!empty($errors)): ?>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" action="index.php?Report/productHistory" class="d-flex gap-2">
      <input type="number" name="product_id" class="form-control" placeholder="Enter product ID" required>
      <button type="submit" class="btn btn-brand">Search</button>
    </form>
  </div>

  <?php if (!empty($info)): ?>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card app-card p-3 text-center">
          <h6 class="text-muted">Times sold</h6>
          <h2 class="fw-bold"><?= (int) $info['times_sold'] ?></h2>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card app-card p-3">
          <h6 class="text-muted mb-2">Order IDs</h6>
          <?php if (empty($info['order_ids'])): ?>
            <p class="text-muted mb-0">No orders found for this product.</p>
          <?php else: ?>
            <?php foreach ($info['order_ids'] as $id): ?>
              <span class="badge bg-secondary me-1 mb-1">#<?= htmlspecialchars($id) ?></span>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12">
        <div class="card app-card p-3">
          <h6 class="text-muted mb-3">Customers who bought this product (richest to poorest)</h6>
          <div class="table-responsive">
            <table class="table table-app table-hover align-middle mb-0">
              <thead><tr><th>Customer</th><th>Money</th></tr></thead>
              <tbody>
                <?php if (empty($info['customers'])): ?>
                  <tr><td colspan="2" class="text-center text-muted py-3">No buyers found.</td></tr>
                <?php else: ?>
                  <?php foreach ($info['customers'] as $c): ?>
                    <tr>
                      <td><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></td>
                      <td>$<?= number_format($c['money'], 2) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
