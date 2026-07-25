<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Search customers by name</h2>

  <div class="card app-card p-4 mb-4" style="max-width: 480px;">
    <?php if (!empty($errors)): ?>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" action="index.php?Report/customerByName" class="d-flex gap-2">
      <input type="text" name="name" class="form-control" placeholder="Enter a name" required>
      <button type="submit" class="btn btn-brand">Search</button>
    </form>
  </div>

  <?php if (!empty($searched)): ?>
    <div class="card app-card p-3">
      <div class="table-responsive">
        <table class="table table-app table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>City</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($customers)): ?>
              <tr><td colspan="5" class="text-center text-muted py-4">No matching customers.</td></tr>
            <?php else: ?>
              <?php foreach ($customers as $c): ?>
                <tr>
                  <td><?= htmlspecialchars($c['id']) ?></td>
                  <td><?= htmlspecialchars($c['first_name']) ?></td>
                  <td><?= htmlspecialchars($c['last_name']) ?></td>
                  <td><?= htmlspecialchars($c['email']) ?></td>
                  <td><?= htmlspecialchars($c['city']) ?></td>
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
