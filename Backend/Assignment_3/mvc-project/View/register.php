<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | DataVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<div class="container auth-wrapper py-5">
  <div class="card auth-card p-4" style="max-width: 520px;">
    <div class="card-body">
      <h3 class="text-center fw-bold mb-1" style="color: var(--brand-primary);">Create your account</h3>
      <p class="text-center text-muted mb-4">Join DataVault to view the reports</p>

      <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
          <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>
      <?php endif; ?>

      <form method="post" action="index.php?Auth/register">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">First name</label>
            <input type="text" name="first_name" class="form-control"
                   value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Last name</label>
            <input type="text" name="last_name" class="form-control"
                   value="<?= htmlspecialchars($old['last_name'] ?? '') ?>" required>
          </div>
          <div class="col-12">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com"
                   value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="At least 6 characters" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirm password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
              <option value="">Choose…</option>
              <option value="M" <?= ($old['gender'] ?? '') === 'M' ? 'selected' : '' ?>>Male</option>
              <option value="F" <?= ($old['gender'] ?? '') === 'F' ? 'selected' : '' ?>>Female</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control"
                   value="<?= htmlspecialchars($old['city'] ?? '') ?>" required>
          </div>
        </div>

        <button type="submit" class="btn btn-brand w-100 mt-4">Create account</button>
      </form>

      <p class="text-muted text-center mt-4 mb-0">
        Already have an account? <a href="index.php?Auth/login">Log in</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>