<?php
$pageTitle='Admin';
require_once __DIR__ . '/includes/header.php';
require_admin();
$stats = app_stats();
$users = (int)(fetch_one('SELECT COUNT(*) count FROM users')['count'] ?? 0);
$orders = (int)(fetch_one('SELECT COUNT(*) count FROM promotion_orders WHERE status="pending"')['count'] ?? 0);
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Admin Panel</h1><p class="muted">Moderate songs, users, promotion orders, and messages.</p>
<div class="row g-3"><div class="col-md-3"><div class="dash-card"><h2><?= $stats['pending'] ?></h2><p class="muted mb-0">Pending Songs</p></div></div><div class="col-md-3"><div class="dash-card"><h2><?= $users ?></h2><p class="muted mb-0">Users</p></div></div><div class="col-md-3"><div class="dash-card"><h2><?= $orders ?></h2><p class="muted mb-0">Pending Orders</p></div></div><div class="col-md-3"><div class="dash-card"><h2><?= $stats['downloads'] ?></h2><p class="muted mb-0">Downloads</p></div></div></div>
<div class="surface p-3 mt-4"><canvas id="downloadsChart" height="90" data-values="[18,24,31,28,36,43,55]"></canvas></div>
</section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

