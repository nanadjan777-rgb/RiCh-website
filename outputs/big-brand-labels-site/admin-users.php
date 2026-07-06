<?php
$pageTitle='Admin Users';
require_once __DIR__ . '/includes/header.php';
$admin = require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST' && (int)$_POST['id'] !== (int)$admin['id']) {
    $role = in_array($_POST['role'], ['fan','artist','admin'], true) ? $_POST['role'] : 'fan';
    $status = in_array($_POST['status'], ['active','suspended'], true) ? $_POST['status'] : 'active';
    db()->prepare('UPDATE users SET role=?, status=? WHERE id=?')->execute([$role,$status,(int)$_POST['id']]);
    flash('success','User updated.');
    redirect('admin-users.php');
}
$users = fetch_all('SELECT * FROM users ORDER BY created_at DESC');
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Users</h1>
<div class="surface p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($users as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td colspan="3"><form method="post" class="d-flex gap-2"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><select class="form-select form-select-sm" name="role"><option <?= $u['role']==='fan'?'selected':'' ?>>fan</option><option <?= $u['role']==='artist'?'selected':'' ?>>artist</option><option <?= $u['role']==='admin'?'selected':'' ?>>admin</option></select><select class="form-select form-select-sm" name="status"><option <?= $u['status']==='active'?'selected':'' ?>>active</option><option <?= $u['status']==='suspended'?'selected':'' ?>>suspended</option></select><button class="btn btn-gold btn-sm">Save</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

