<?php
$title = 'Login';
ob_start();
?>
<div class="grid">
  <section class="card">
    <h2>Login</h2>
    <form method="post" action="/login.php" data-validate novalidate>
      <?php echo Csrf::field(); ?>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" required maxlength="255" value="<?php echo e($old['email'] ?? ''); ?>">
        <?php if (!empty($errors['email'])): ?><div class="error"><?php echo e(implode(', ', $errors['email'])); ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" required minlength="6" maxlength="100">
        <?php if (!empty($errors['password'])): ?><div class="error"><?php echo e(implode(', ', $errors['password'])); ?></div><?php endif; ?>
      </div>
      <div class="actions">
        <a class="btn btn-ghost" href="/register.php">Create account</a>
        <button class="btn btn-primary" type="submit">Login</button>
      </div>
    </form>
  </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
