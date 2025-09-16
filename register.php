<?php
$title = 'Register';
ob_start();
?>
<div class="grid">
  <section class="card">
    <h2>Register</h2>
    <form method="post" action="/register.php" data-validate novalidate>
      <?php echo Csrf::field(); ?>
      <div class="field">
        <label>Name</label>
        <input type="text" name="name" required minlength="2" maxlength="100" value="<?php echo e($old['name'] ?? ''); ?>">
        <?php if (!empty($errors['name'])): ?><div class="error"><?php echo e(implode(', ', $errors['name'])); ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" required maxlength="255" value="<?php echo e($old['email'] ?? ''); ?>">
        <?php if (!empty($errors['email'])): ?><div class="error"><?php echo e(implode(', ', $errors['email'])); ?></div><?php endif; ?>
      </div>
      <div class="row">
        <div class="field" style="flex:1">
          <label>Password</label>
          <input type="password" name="password" required minlength="6" maxlength="100">
          <?php if (!empty($errors['password'])): ?><div class="error"><?php echo e(implode(', ', $errors['password'])); ?></div><?php endif; ?>
        </div>
        <div class="field" style="flex:1">
          <label>Confirm Password</label>
          <input type="password" name="password_confirmation" required minlength="6" maxlength="100">
          <?php if (!empty($errors['password_confirmation'])): ?><div class="error"><?php echo e(implode(', ', $errors['password_confirmation'])); ?></div><?php endif; ?>
        </div>
      </div>
      <div class="field">
        <label>Role</label>
        <select name="role" required>
          <option value="user" <?php echo (($old['role'] ?? '')==='user')?'selected':''; ?>>User</option>
          <option value="editor" <?php echo (($old['role'] ?? '')==='editor')?'selected':''; ?>>Editor</option>
          <option value="admin" <?php echo (($old['role'] ?? '')==='admin')?'selected':''; ?>>Admin</option>
        </select>
      </div>
      <div class="actions">
        <a class="btn btn-ghost" href="/">Back to login</a>
        <button class="btn btn-primary" type="submit">Create account</button>
      </div>
    </form>
  </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
