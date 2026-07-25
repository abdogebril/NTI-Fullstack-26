<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Customers by city</h2>

  <div class="card app-card p-4 mb-4" style="max-width: 480px;">
    <?php if (!empty($errors)): ?>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" action="index.php?Report/customersByCity" class="d-flex gap-2">
      <select name="city" class="form-select" required>
        <option value="">Choose a city…</option>
        <?php foreach ($cities as $city): ?>
          <option value="<?= htmlspecialchars($city) ?>" <?= $city === ($selectedCity ?? '') ? 'selected' : '' ?>>
            <?= htmlspecialchars($city) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-brand">Submit</button>
    </form>
  </div>

  <?php if (!empty($selectedCity)): ?>
    <div class="card app-card p-3">
      <div class="table-responsive">
        <table class="table table-app table-hover align-middle mb-0">
          <thead><tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th></tr></thead>
          <tbody>
            <?php if (empty($customers)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">No customers in this city.</td></tr>
            <?php else: ?>
              <?php foreach ($customers as $c): ?>
                <tr>
                  <td><?= htmlspecialchars($c['id']) ?></td>
                  <td><?= htmlspecialchars($c['first_name']) ?></td>
                  <td><?= htmlspecialchars($c['last_name']) ?></td>
                  <td><?= htmlspecialchars($c['email']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
