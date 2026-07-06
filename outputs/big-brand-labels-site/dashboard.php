<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
$user = require_auth();
$songs = fetch_all('SELECT songs.*, genres.name genre_name FROM songs LEFT JOIN genres ON genres.id=songs.genre_id WHERE songs.user_id=? ORDER BY songs.created_at DESC', [$user['id']]);
$orders = fetch_all('SELECT * FROM promotion_orders WHERE user_id=? ORDER BY created_at DESC LIMIT 5', [$user['id']]);
$totals = fetch_one('SELECT COUNT(*) songs, COALESCE(SUM(downloads),0) downloads, COALESCE(SUM(plays),0) plays FROM songs WHERE user_id=?', [$user['id']]);
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main">
  <h1>Welcome, <?= e($user['name']) ?></h1><p class="muted">Manage uploads, downloads, profile, and promotion activity.</p>
  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="dash-card"><h2><?= (int)$totals['songs'] ?></h2><p class="muted mb-0">Uploads</p></div></div>
    <div class="col-md-4"><div class="dash-card"><h2><?= (int)$totals['downloads'] ?></h2><p class="muted mb-0">Downloads</p></div></div>
    <div class="col-md-4"><div class="dash-card"><h2><?= (int)$totals['plays'] ?></h2><p class="muted mb-0">Plays</p></div></div>
  </div>
  <div class="surface p-3 mb-4"><canvas id="downloadsChart" height="90"></canvas></div>
  <div class="surface p-3 table-responsive"><h2 class="h4">My Songs</h2><table class="table"><thead><tr><th>Title</th><th>Status</th><th>Downloads</th><th>Plays</th></tr></thead><tbody><?php foreach($songs as $song): ?><tr><td><?= e($song['title']) ?></td><td><span class="badge badge-gold"><?= e($song['status']) ?></span></td><td><?= (int)$song['downloads'] ?></td><td><?= (int)$song['plays'] ?></td></tr><?php endforeach; ?></tbody></table></div>
</section></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

