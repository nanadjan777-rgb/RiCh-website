<?php
$pageTitle='Upload Music';
require_once __DIR__ . '/includes/header.php';
$user = require_auth();
$genres = fetch_all('SELECT * FROM genres ORDER BY name');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $audio = upload_file($_FILES['audio'], UPLOAD_MUSIC_DIR, ['audio/mpeg','audio/mp3','audio/wav','audio/x-wav','audio/ogg'], MAX_AUDIO_BYTES);
        $cover = !empty($_FILES['cover']['name']) ? upload_file($_FILES['cover'], UPLOAD_COVER_DIR, ['image/jpeg','image/png','image/webp'], MAX_IMAGE_BYTES) : null;
        db()->prepare('INSERT INTO songs (user_id, genre_id, title, description, audio_file, cover_file) VALUES (?,?,?,?,?,?)')->execute([$user['id'], (int)$_POST['genre_id'], trim($_POST['title']), trim($_POST['description']), $audio, $cover]);
        flash('success','Song uploaded for admin review.');
        redirect('dashboard.php');
    } catch (Throwable $e) { flash('danger', $e->getMessage()); }
}
?>
<div class="dashboard-shell"><?php require __DIR__.'/includes/dashboard-nav.php'; ?><section class="dashboard-main"><h1>Upload Music</h1>
<form class="surface p-4 row g-3" method="post" enctype="multipart/form-data">
  <div class="col-md-6"><label class="form-label">Song Title</label><input class="form-control" name="title" required></div>
  <div class="col-md-6"><label class="form-label">Genre</label><select class="form-select" name="genre_id"><?php foreach($genres as $g): ?><option value="<?= (int)$g['id'] ?>"><?= e($g['name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4"></textarea></div>
  <div class="col-md-6"><label class="form-label">Audio File</label><input class="form-control" type="file" name="audio" accept="audio/*" required></div>
  <div class="col-md-6"><label class="form-label">Cover Art</label><input class="form-control" type="file" name="cover" accept="image/*" data-cover-preview="#coverPreview"><img id="coverPreview" class="song-cover d-none mt-3" alt=""></div>
  <div class="col-12"><button class="btn btn-gold">Submit for Review</button></div>
</form></section></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>

