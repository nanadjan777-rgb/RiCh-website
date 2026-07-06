<?php
$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = in_array($_POST['role'] ?? 'fan', ['fan','artist'], true) ? $_POST['role'] : 'fan';
    if (strlen($_POST['password'] ?? '') < 8) {
        flash('warning', 'Password must be at least 8 characters.');
    } else {
        try {
            db()->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)')->execute([
                trim($_POST['name']), trim($_POST['email']), password_hash($_POST['password'], PASSWORD_DEFAULT), $role
            ]);
            $_SESSION['user_id'] = (int) db()->lastInsertId();
            flash('success', 'Account created.');
            redirect('dashboard.php');
        } catch (Throwable $e) { flash('danger', 'That email is already registered.'); }
    }
}
page_intro('Create Account', 'Join as a fan or artist.');
?>
<section class="section-pad"><div class="container"><form class="surface p-4 mx-auto row g-3" style="max-width:680px" method="post">
  <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
  <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
  <div class="col-md-6"><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="8" required></div>
  <div class="col-md-6"><label class="form-label">Account Type</label><select class="form-select" name="role"><option value="artist">Artist</option><option value="fan">Fan</option></select></div>
  <div class="col-12"><button class="btn btn-gold">Create Account</button></div>
</form></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

