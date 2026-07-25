<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Products by total quantity sold</h2>

  <div class="card app-card p-4 mb-4" style="max-width: 480px;">
    <?php if (!empty($errors)): ?>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" action="index.php?Report/productsBySum" class="d-flex gap-2">
      <input type="number" name="quantity" min="100" max="5000" class="form-control" placeholder="Between 100 and 5000" required>
      <button type="submit" class="btn btn-brand">Submit</button>
    </form>
  </div>

  <?php if (!empty($products)): ?>
    <div class="card app-card p-3">
      <div class="table-responsive">
        <table class="table table-app table-hover align-middle mb-0">
          <thead><tr><th>Product</th><th>Total quantity sold</th></tr></thead>
          <tbody>
            <?php foreach ($products as $p): ?>
              <tr>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= (int) $p['total_quantity'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
