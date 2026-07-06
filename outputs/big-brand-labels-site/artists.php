<?php
$pageTitle = 'Artists';
require_once __DIR__ . '/includes/header.php';
$artists = fetch_all('SELECT users.*, COUNT(songs.id) song_count FROM users LEFT JOIN songs ON songs.user_id=users.id AND songs.status="approved" WHERE users.role IN ("artist","admin") GROUP BY users.id ORDER BY song_count DESC, users.name');
page_intro('Artists', 'Explore creators powering the BiG BrAnd Labels catalog.');
?>
<section class="section-pad"><div class="container"><div class="row g-4">
<?php foreach ($artists as $artist): ?><div class="col-md-4"><div class="artist-card"><h2 class="h4"><?= e($artist['name']) ?></h2><p class="muted"><?= e($artist['bio'] ?: 'Independent artist') ?></p><p><span class="badge badge-gold"><?= (int)$artist['song_count'] ?> songs</span></p><a class="btn btn-outline-gold btn-sm" href="<?= url('artist.php?id='.(int)$artist['id']) ?>">View Artist</a></div></div><?php endforeach; ?>
</div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

