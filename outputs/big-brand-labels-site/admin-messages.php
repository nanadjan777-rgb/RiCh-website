<?php
$pageTitle='Admin Messages';
require_once __DIR__ . '/includes/header.php';
require_admin();
if (isset($_GET['read'])) { db()->prepare('UPDATE messages SET status="read" WHERE id=?')->execute([(int)$_GET['read']]); redirect('admin-messages.php'); }
$messages = fetch_all('SELECT * FROM messages ORDER BY created_at DESC');
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Messages</h1>
<div class="row g-3"><?php foreach($messages as $m): ?><div class="col-lg-6"><div class="surface p-3"><div class="d-flex justify-content-between"><h2 class="h5"><?= e($m['subject']) ?></h2><span class="badge badge-gold"><?= e($m['status']) ?></span></div><p class="muted"><?= e($m['name']) ?> - <?= e($m['email']) ?></p><p><?= nl2br(e($m['message'])) ?></p><a class="btn btn-outline-gold btn-sm" href="<?= url('admin-messages.php?read='.(int)$m['id']) ?>">Mark Read</a></div></div><?php endforeach; ?></div>
</section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

