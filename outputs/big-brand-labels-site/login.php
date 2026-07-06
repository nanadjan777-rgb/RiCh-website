<?php
$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = fetch_one('SELECT * FROM users WHERE email=? AND status="active"', [trim($_POST['email'] ?? '')]);
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        $_SESSION['user_id'] = (int) $user['id'];
        flash('success', 'Welcome back, ' . $user['name'] . '.');
        redirect($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
    }
    flash('danger', 'Invalid login details.');
}
page_intro('Login', 'Access your artist, fan, or admin dashboard.');
?>
<section class="section-pad"><div class="container"><form class="surface p-4 mx-auto" style="max-width:520px" method="post">
  <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
  <button class="btn btn-gold w-100">Login</button>
  <p class="muted mt-3 mb-0">Demo password for seeded accounts: <code>password</code></p>
</form></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

