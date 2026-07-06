<?php
$pageTitle = 'Genres';
require_once __DIR__ . '/includes/header.php';
$genres = fetch_all('SELECT genres.*, COUNT(songs.id) song_count FROM genres LEFT JOIN songs ON songs.genre_id=genres.id AND songs.status="approved" GROUP BY genres.id ORDER BY genres.name');
page_intro('Genres', 'Browse Hip-Hop, Afrobeats, Gospel, Dancehall, R&B, Amapiano, Drill, and Highlife.');
?>
<section class="section-pad"><div class="container"><div class="row g-4"><?php foreach ($genres as $genre): ?><div class="col-sm-6 col-lg-3"><a class="plan-card d-block" href="<?= url('music.php?genre='.(int)$genre['id']) ?>"><h2 class="h5"><?= e($genre['name']) ?></h2><p class="muted mb-0"><?= (int)$genre['song_count'] ?> approved tracks</p></a></div><?php endforeach; ?></div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

