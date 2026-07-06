<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
$stats = app_stats();
$songs = fetch_all('SELECT songs.*, users.name artist_name, genres.name genre_name FROM songs JOIN users ON users.id=songs.user_id LEFT JOIN genres ON genres.id=songs.genre_id WHERE songs.status="approved" ORDER BY songs.featured DESC, songs.created_at DESC LIMIT 6');
?>
<section class="hero">
  <div class="container">
    <p class="eyebrow">Discover - Download - Promote - Succeed</p>
    <h1>All Music <span>Genuine Promotion</span></h1>
    <p class="hero-copy my-4">Discover new sounds, download favorite tracks, and promote music with artist dashboards, admin approval, charts, genres, and download tracking.</p>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-gold" href="<?= url('music.php') ?>"><i class="bi bi-music-note-list"></i> Browse Music</a>
      <a class="btn btn-outline-gold" href="<?= url('upload.php') ?>"><i class="bi bi-cloud-upload"></i> Upload Music</a>
    </div>
    <div class="row g-3 mt-4">
      <div class="col-6 col-md-3"><div class="stat-card"><h2><?= $stats['songs'] ?>+</h2><p class="muted mb-0">Songs</p></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><h2><?= $stats['artists'] ?>+</h2><p class="muted mb-0">Artists</p></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><h2><?= $stats['downloads'] ?>+</h2><p class="muted mb-0">Downloads</p></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><h2>24/7</h2><p class="muted mb-0">Access</p></div></div>
    </div>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4"><div><p class="eyebrow">Trending</p><h2>Featured Songs</h2></div><a href="<?= url('music.php') ?>">View all</a></div>
    <div class="row g-4">
      <?php foreach ($songs as $song): ?><div class="col-sm-6 col-lg-4"><?php song_card($song); ?></div><?php endforeach; ?>
      <?php if (!$songs): ?><div class="col"><div class="surface p-4">No approved songs yet. Upload the first track from the artist dashboard.</div></div><?php endif; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

