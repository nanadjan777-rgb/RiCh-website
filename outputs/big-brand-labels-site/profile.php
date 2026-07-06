<?php
$pageTitle='Profile';
require_once __DIR__ . '/includes/header.php';
$user = require_auth();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    db()->prepare('UPDATE users SET name=?, bio=? WHERE id=?')->execute([trim($_POST['name']), trim($_POST['bio']), $user['id']]);
    if (!empty($_POST['password'])) {
        db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($_POST['password'], PASSWORD_DEFAULT), $user['id']]);
    }
    flash('success','Profile updated.');
    redirect('profile.php');
}
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Profile</h1>
<form class="surface p-4 row g-3" method="post">
  <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($user['name']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">New Password</label><input class="form-control" type="password" name="password" minlength="8" placeholder="Leave blank to keep current"></div>
  <div class="col-12"><label class="form-label">Bio</label><textarea class="form-control" name="bio" rows="5"><?= e($user['bio']) ?></textarea></div>
  <div class="col-12"><button class="btn btn-gold">Save Changes</button></div>
</form></section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

