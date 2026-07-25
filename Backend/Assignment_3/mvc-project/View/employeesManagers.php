<?php include __DIR__ . '/layout/header.php'; ?>

<main class="container my-5">
  <h2 class="section-title">Employees and their managers</h2>

  <div class="card app-card p-3">
    <div class="table-responsive">
      <table class="table table-app table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Employee</th>
            <th>Manager</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['employee_name']) ?></td>
              <td><?= $row['manager_name'] ? htmlspecialchars($row['manager_name']) : '<span class="text-muted">— top level —</span>' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
