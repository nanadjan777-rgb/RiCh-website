<?php
$pageTitle='Admin Songs';
require_once __DIR__ . '/includes/header.php';
require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = in_array($_POST['status'] ?? '', ['approved','rejected','pending'], true) ? $_POST['status'] : 'pending';
    db()->prepare('UPDATE songs SET status=?, featured=? WHERE id=?')->execute([$action, isset($_POST['featured']) ? 1 : 0, (int)$_POST['id']]);
    flash('success','Song updated.');
    redirect('admin-songs.php');
}
$songs = fetch_all('SELECT songs.*, users.name artist_name FROM songs JOIN users ON users.id=songs.user_id ORDER BY songs.created_at DESC');
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Song Review</h1>
<div class="surface p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Title</th><th>Artist</th><th>Status</th><th>Featured</th><th>Action</th></tr></thead><tbody><?php foreach($songs as $s): ?><tr><td><?= e($s['title']) ?></td><td><?= e($s['artist_name']) ?></td><td><?= e($s['status']) ?></td><td><?= $s['featured']?'Yes':'No' ?></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><select class="form-select form-select-sm" name="status"><option>pending</option><option <?= $s['status']==='approved'?'selected':'' ?>>approved</option><option <?= $s['status']==='rejected'?'selected':'' ?>>rejected</option></select><label class="form-check-label"><input class="form-check-input" type="checkbox" name="featured" <?= $s['featured']?'checked':'' ?>> Featured</label><button class="btn btn-gold btn-sm">Save</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

