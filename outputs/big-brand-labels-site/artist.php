<?php
$pageTitle = 'Artist';
require_once __DIR__ . '/includes/header.php';
$id = (int) ($_GET['id'] ?? 0);
$artist = fetch_one('SELECT * FROM users WHERE id=?', [$id]);
if (!$artist) { http_response_code(404); exit('Artist not found'); }
$songs = fetch_all('SELECT songs.*, users.name artist_name, genres.name genre_name FROM songs JOIN users ON users.id=songs.user_id LEFT JOIN genres ON genres.id=songs.genre_id WHERE songs.user_id=? AND songs.status="approved" ORDER BY songs.created_at DESC', [$id]);
page_intro($artist['name'], $artist['bio'] ?: 'Artist profile and approved releases.');
?>
<section class="section-pad"><div class="container"><div class="row g-4"><?php foreach ($songs as $song): ?><div class="col-sm-6 col-lg-3"><?php song_card($song); ?></div><?php endforeach; ?></div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

