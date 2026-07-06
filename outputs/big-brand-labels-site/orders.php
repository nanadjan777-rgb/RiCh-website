<?php
$pageTitle='Orders';
require_once __DIR__ . '/includes/header.php';
$user = require_auth();
$orders = fetch_all('SELECT promotion_orders.*, songs.title song_title FROM promotion_orders LEFT JOIN songs ON songs.id=promotion_orders.song_id WHERE promotion_orders.user_id=? ORDER BY promotion_orders.created_at DESC', [$user['id']]);
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Promotion Orders</h1>
<div class="surface p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Package</th><th>Song</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead><tbody><?php foreach($orders as $o): ?><tr><td><?= e($o['package_name']) ?></td><td><?= e($o['song_title'] ?? 'General') ?></td><td>$<?= number_format((float)$o['amount'],2) ?></td><td><span class="badge badge-gold"><?= e($o['status']) ?></span></td><td><?= e($o['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
</section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

