<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Richest 2 customers in a city</h2>

  <div class="card app-card p-4 mb-4" style="max-width: 480px;">
    <?php if (!empty($errors)): ?>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" action="index.php?Report/richestInCity" class="d-flex gap-2">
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
    <div class="row g-4">
      <?php if (empty($customers)): ?>
        <p class="text-muted">No customers found in this city.</p>
      <?php else: ?>
        <?php foreach ($customers as $i => $c): ?>
          <div class="col-md-6">
            <div class="card app-card p-3">
              <span class="badge bg-warning text-dark mb-2" style="width: fit-content;">#<?= $i + 1 ?> richest</span>
              <h5><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></h5>
              <p class="text-muted mb-1"><?= htmlspecialchars($c['email']) ?></p>
              <p class="fw-bold mb-0">$<?= number_format($c['money'], 2) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
