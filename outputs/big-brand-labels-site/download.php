<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int) ($_GET['id'] ?? 0);
$song = fetch_one('SELECT * FROM songs WHERE id=? AND status="approved"', [$id]);
if (!$song) { http_response_code(404); exit('File not found'); }
$user = current_user();
db()->prepare('UPDATE songs SET downloads = downloads + 1 WHERE id = ?')->execute([$id]);
db()->prepare('INSERT INTO downloads (user_id, song_id, ip_address) VALUES (?, ?, ?)')->execute([$user['id'] ?? null, $id, $_SERVER['REMOTE_ADDR'] ?? null]);
$file = UPLOAD_MUSIC_DIR . DIRECTORY_SEPARATOR . $song['audio_file'];
if (!is_file($file)) { http_response_code(404); exit('Missing audio file'); }
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($song['audio_file']) . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;

