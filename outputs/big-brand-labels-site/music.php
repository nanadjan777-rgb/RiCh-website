<?php
$pageTitle = 'Music';
require_once __DIR__ . '/includes/header.php';
$q = trim($_GET['q'] ?? '');
$genre = (int) ($_GET['genre'] ?? 0);
$genres = fetch_all('SELECT * FROM genres ORDER BY name');
$sql = 'SELECT songs.*, users.name artist_name, genres.name genre_name FROM songs JOIN users ON users.id=songs.user_id LEFT JOIN genres ON genres.id=songs.genre_id WHERE songs.status="approved"';
$params = [];
if ($q !== '') { $sql .= ' AND (songs.title LIKE ? OR users.name LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($genre > 0) { $sql .= ' AND songs.genre_id = ?'; $params[] = $genre; }
$songs = fetch_all($sql . ' ORDER BY songs.created_at DESC', $params);
page_intro('Music Library', 'Search approved tracks, filter by genre, stream previews, and download releases.');
?>
<section class="section-pad"><div class="container">
  <form class="surface p-3 mb-4 row g-3">
    <div class="col-md-7"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search songs or artists"></div>
    <div class="col-md-3"><select class="form-select" name="genre"><option value="0">All genres</option><?php foreach ($genres as $g): ?><option value="<?= (int)$g['id'] ?>" <?= $genre===(int)$g['id']?'selected':'' ?>><?= e($g['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><button class="btn btn-gold w-100">Search</button></div>
  </form>
  <div class="row g-4"><?php foreach ($songs as $song): ?><div class="col-sm-6 col-lg-3"><?php song_card($song); ?></div><?php endforeach; ?></div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

