<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path): string
{
    if (BASE_URL !== '') {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return ($base === '' || $base === '.') ? '/' . ltrim($path, '/') : $base . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return fetch_one('SELECT * FROM users WHERE id = ? LIMIT 1', [(int) $_SESSION['user_id']]);
}

function is_admin(): bool
{
    $user = current_user();
    return $user && $user['role'] === 'admin';
}

function require_auth(): array
{
    $user = current_user();
    if (!$user) {
        flash('warning', 'Please log in to continue.');
        redirect('login.php');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_auth();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('403 Forbidden');
    }
    return $user;
}

function active_class(string $file): string
{
    return basename($_SERVER['SCRIPT_NAME']) === $file ? 'active' : '';
}

function upload_file(array $file, string $targetDir, array $allowedTypes, int $maxBytes): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed. Please try again.');
    }
    if (($file['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('The uploaded file is too large.');
    }

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowedTypes, true)) {
        throw new RuntimeException('Unsupported file type.');
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $name = bin2hex(random_bytes(16)) . ($extension ? '.' . $extension : '');
    $target = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $name;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Could not save uploaded file.');
    }

    return $name;
}

function app_stats(): array
{
    return [
        'songs' => (int) (fetch_one('SELECT COUNT(*) count FROM songs WHERE status = "approved"')['count'] ?? 0),
        'artists' => (int) (fetch_one('SELECT COUNT(*) count FROM users WHERE role = "artist"')['count'] ?? 0),
        'downloads' => (int) (fetch_one('SELECT COALESCE(SUM(downloads), 0) count FROM songs')['count'] ?? 0),
        'pending' => (int) (fetch_one('SELECT COUNT(*) count FROM songs WHERE status = "pending"')['count'] ?? 0),
    ];
}

function latest_songs(int $limit = 8): array
{
    return fetch_all(
        'SELECT songs.*, users.name artist_name
         FROM songs JOIN users ON users.id = songs.user_id
         WHERE songs.status = "approved"
         ORDER BY songs.created_at DESC LIMIT ' . (int) $limit
    );
}

function cover_url(?string $file): string
{
    return $file ? url('uploads/covers/' . $file) : 'https://placehold.co/600x600/111111/d6a33b?text=BiG+BrAnd';
}

function song_card(array $song): void
{
    echo '<div class="song-card">';
    echo '<img class="song-cover mb-3" src="' . e(cover_url($song['cover_file'] ?? null)) . '" alt="">';
    echo '<h3 class="h5 mb-1">' . e($song['title']) . '</h3>';
    echo '<p class="muted mb-2">' . e($song['artist_name'] ?? 'Independent Artist') . '</p>';
    echo '<div class="d-flex justify-content-between align-items-center">';
    echo '<span class="badge badge-gold">' . e($song['genre_name'] ?? 'Music') . '</span>';
    echo '<a class="btn btn-outline-gold btn-sm" href="' . url('song.php?id=' . (int) $song['id']) . '"><i class="bi bi-play-fill"></i></a>';
    echo '</div></div>';
}

function page_intro(string $title, string $subtitle): void
{
    echo '<section class="page-band"><div class="container"><p class="eyebrow">' . e(APP_TAGLINE) . '</p><h1>' . e($title) . '</h1><p>' . e($subtitle) . '</p></div></section>';
}
