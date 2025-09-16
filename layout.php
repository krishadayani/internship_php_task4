<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($title ?? 'My App'); ?></title>
  <link rel="stylesheet" href="/assets/styles.css">
  <script defer src="/assets/validation.js"></script>
</head>
<body>
  <div class="container">
    <header class="header">
      <div class="brand">
        <div class="brand-badge"></div>
        <div>Secure App</div>
      </div>
      <nav class="nav">
        <?php if (Auth::check()): ?>
          <a href="/dashboard.php">Dashboard</a>
          <a href="/logout.php">Logout</a>
        <?php else: ?>
          <a href="/">Login</a>
          <a href="/register.php">Register</a>
        <?php endif; ?>
      </nav>
    </header>

    <?php echo $content ?? ''; ?>

    <footer class="footer">
      <div class="kicker">Task 4: Prepared statements, validation, CSRF, and RBAC.</div>
    </footer>
  </div>
</body>
</html>
