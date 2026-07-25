<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DataVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<div class="container auth-wrapper">
  <div class="card auth-card p-4">
    <div class="card-body">
      <h3 class="text-center fw-bold mb-1" style="color: var(--brand-primary);">DataVault</h3>
      <p class="text-center text-muted mb-4">Sign in to view the reports</p>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success py-2"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
          <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>
      <?php endif; ?>

      <form method="post" action="index.php?Auth/login">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-brand w-100 mt-2">Login</button>
      </form>

      <p class="text-muted text-center mt-4 mb-0" style="font-size: 0.85rem;">
        Demo account: any seeded customer email, password <code>Password123</code>
      </p>
      <p class="text-muted text-center mt-2 mb-0">
        Don't have an account? <a href="index.php?Auth/register">Create one</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>