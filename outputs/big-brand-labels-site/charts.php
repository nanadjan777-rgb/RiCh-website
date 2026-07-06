<?php
$pageTitle = 'Charts';
require_once __DIR__ . '/includes/header.php';
$songs = fetch_all('SELECT songs.*, users.name artist_name, genres.name genre_name FROM songs JOIN users ON users.id=songs.user_id LEFT JOIN genres ON genres.id=songs.genre_id WHERE songs.status="approved" ORDER BY songs.downloads DESC, songs.plays DESC LIMIT 50');
page_intro('Charts', 'Top songs ranked by downloads and plays.');
?>
<section class="section-pad"><div class="container"><div class="surface p-3 table-responsive"><table class="table align-middle"><thead><tr><th>#</th><th>Song</th><th>Artist</th><th>Downloads</th><th>Plays</th><th></th></tr></thead><tbody><?php foreach ($songs as $i => $song): ?><tr><td><?= $i+1 ?></td><td><?= e($song['title']) ?></td><td><?= e($song['artist_name']) ?></td><td><?= (int)$song['downloads'] ?></td><td><?= (int)$song['plays'] ?></td><td><a class="btn btn-outline-gold btn-sm" href="<?= url('song.php?id='.(int)$song['id']) ?>">Open</a></td></tr><?php endforeach; ?></tbody></table></div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

