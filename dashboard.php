<?php
$title = 'Dashboard';
$user = Auth::user();
ob_start();
?>
<div class="grid">
  <section class="card">
    <h2>Welcome, <?php echo e($user['name']); ?>!</h2>
    <p class="kicker">You are signed in as <strong><?php echo e($user['role']); ?></strong>.</p>
    <div class="actions">
      <a class="btn btn-ghost" href="/logout.php">Logout</a>
    </div>
  </section>
  <?php if (Rbac::is('admin')): ?>
    <section class="card">
      <h2>Admin Area</h2>
      <p class="kicker">Only admins see this section.</p>
      <ul>
        <li>Manage users (placeholder)</li>
        <li>Security overview (placeholder)</li>
      </ul>
    </section>
  <?php endif; ?>
  <?php if (Rbac::is('editor','admin')): ?>
    <section class="card">
      <h2>Editor Area</h2>
      <p class="kicker">Editors and admins see this section.</p>
      <ul>
        <li>Draft content (placeholder)</li>
        <li>Review queue (placeholder)</li>
      </ul>
    </section>
  <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
