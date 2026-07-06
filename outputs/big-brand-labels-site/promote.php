<?php
$pageTitle='Promote';
require_once __DIR__ . '/includes/header.php';
$user = require_auth();
$songs = fetch_all('SELECT id,title FROM songs WHERE user_id=? ORDER BY created_at DESC', [$user['id']]);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $proof = !empty($_FILES['proof']['name']) ? upload_file($_FILES['proof'], UPLOAD_PROOF_DIR, ['image/jpeg','image/png','image/webp','application/pdf'], MAX_PROOF_BYTES) : null;
        db()->prepare('INSERT INTO promotion_orders (user_id, song_id, package_name, amount, proof_file, notes) VALUES (?,?,?,?,?,?)')->execute([$user['id'], $_POST['song_id'] ?: null, $_POST['package_name'], (float)$_POST['amount'], $proof, trim($_POST['notes'])]);
        flash('success','Promotion order submitted.');
        redirect('orders.php');
    } catch (Throwable $e) { flash('danger',$e->getMessage()); }
}
$selected = $_GET['package'] ?? 'Starter';
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Promotion Order</h1>
<form class="surface p-4 row g-3" method="post" enctype="multipart/form-data">
  <div class="col-md-4"><label class="form-label">Package</label><select class="form-select" name="package_name"><option <?= $selected==='Starter'?'selected':'' ?>>Starter</option><option <?= $selected==='Growth'?'selected':'' ?>>Growth</option><option <?= $selected==='Premium'?'selected':'' ?>>Premium</option></select></div>
  <div class="col-md-4"><label class="form-label">Amount</label><input class="form-control" name="amount" type="number" step="0.01" value="25"></div>
  <div class="col-md-4"><label class="form-label">Song</label><select class="form-select" name="song_id"><option value="">General campaign</option><?php foreach($songs as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['title']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-6"><label class="form-label">Payment Proof</label><input class="form-control" type="file" name="proof"></div>
  <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="4"></textarea></div>
  <div class="col-12"><button class="btn btn-gold">Submit Order</button></div>
</form></section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

