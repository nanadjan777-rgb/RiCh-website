<?php
$pageTitle='Admin Orders';
require_once __DIR__ . '/includes/header.php';
require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $status = in_array($_POST['status'], ['pending','approved','rejected'], true) ? $_POST['status'] : 'pending';
    db()->prepare('UPDATE promotion_orders SET status=? WHERE id=?')->execute([$status,(int)$_POST['id']]);
    flash('success','Order updated.');
    redirect('admin-orders.php');
}
$orders = fetch_all('SELECT promotion_orders.*, users.name user_name, songs.title song_title FROM promotion_orders JOIN users ON users.id=promotion_orders.user_id LEFT JOIN songs ON songs.id=promotion_orders.song_id ORDER BY promotion_orders.created_at DESC');
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Promotion Orders</h1>
<div class="surface p-3 table-responsive"><table class="table align-middle"><thead><tr><th>User</th><th>Package</th><th>Song</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($orders as $o): ?><tr><td><?= e($o['user_name']) ?></td><td><?= e($o['package_name']) ?></td><td><?= e($o['song_title'] ?? 'General') ?></td><td>$<?= number_format((float)$o['amount'],2) ?></td><td><?= e($o['status']) ?></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><select class="form-select form-select-sm" name="status"><option>pending</option><option <?= $o['status']==='approved'?'selected':'' ?>>approved</option><option <?= $o['status']==='rejected'?'selected':'' ?>>rejected</option></select><button class="btn btn-gold btn-sm">Save</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

