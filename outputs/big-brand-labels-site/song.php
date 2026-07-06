<?php
$pageTitle = 'Song';
require_once __DIR__ . '/includes/header.php';
$id = (int) ($_GET['id'] ?? 0);
$song = fetch_one('SELECT songs.*, users.name artist_name, users.bio, genres.name genre_name FROM songs JOIN users ON users.id=songs.user_id LEFT JOIN genres ON genres.id=songs.genre_id WHERE songs.id=? AND songs.status="approved"', [$id]);
if (!$song) { http_response_code(404); exit('Song not found'); }
db()->prepare('UPDATE songs SET plays = plays + 1 WHERE id = ?')->execute([$id]);
page_intro($song['title'], 'By ' . $song['artist_name']);
?>
<section class="section-pad"><div class="container"><div class="row g-4 align-items-start">
  <div class="col-md-4"><img class="song-cover" src="<?= e(cover_url($song['cover_file'])) ?>" alt=""></div>
  <div class="col-md-8">
    <div class="surface p-4">
      <span class="badge badge-gold mb-3"><?= e($song['genre_name'] ?? 'Music') ?></span>
      <p class="muted"><?= nl2br(e($song['description'] ?: 'Premium independent release.')) ?></p>
      <audio class="w-100 my-3" controls src="<?= url('uploads/music/' . $song['audio_file']) ?>"></audio>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-gold" href="<?= url('download.php?id=' . (int)$song['id']) ?>"><i class="bi bi-download"></i> Download</a>
        <a class="btn btn-outline-gold" href="<?= url('artist.php?id=' . (int)$song['user_id']) ?>">Artist Profile</a>
      </div>
    </div>
  </div>
</div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

