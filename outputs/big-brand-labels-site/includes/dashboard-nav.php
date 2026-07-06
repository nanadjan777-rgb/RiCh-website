<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>
<aside class="sidebar-panel">
  <h2 class="h5 mb-3">Dashboard</h2>
  <a class="<?= $current==='dashboard.php'?'active':'' ?>" href="<?= url('dashboard.php') ?>"><i class="bi bi-speedometer2"></i> Overview</a>
  <a class="<?= $current==='upload.php'?'active':'' ?>" href="<?= url('upload.php') ?>"><i class="bi bi-cloud-upload"></i> Upload Music</a>
  <a class="<?= $current==='promote.php'?'active':'' ?>" href="<?= url('promote.php') ?>"><i class="bi bi-megaphone"></i> Promote</a>
  <a class="<?= $current==='orders.php'?'active':'' ?>" href="<?= url('orders.php') ?>"><i class="bi bi-receipt"></i> Orders</a>
  <a class="<?= $current==='profile.php'?'active':'' ?>" href="<?= url('profile.php') ?>"><i class="bi bi-person"></i> Profile</a>
  <?php if (is_admin()): ?>
    <hr class="border-secondary">
    <a class="<?= $current==='admin.php'?'active':'' ?>" href="<?= url('admin.php') ?>"><i class="bi bi-grid"></i> Admin Home</a>
    <a class="<?= $current==='admin-songs.php'?'active':'' ?>" href="<?= url('admin-songs.php') ?>"><i class="bi bi-music-note"></i> Song Review</a>
    <a class="<?= $current==='admin-users.php'?'active':'' ?>" href="<?= url('admin-users.php') ?>"><i class="bi bi-people"></i> Users</a>
    <a class="<?= $current==='admin-orders.php'?'active':'' ?>" href="<?= url('admin-orders.php') ?>"><i class="bi bi-cash-stack"></i> Orders</a>
    <a class="<?= $current==='admin-messages.php'?'active':'' ?>" href="<?= url('admin-messages.php') ?>"><i class="bi bi-envelope"></i> Messages</a>
  <?php endif; ?>
</aside>

