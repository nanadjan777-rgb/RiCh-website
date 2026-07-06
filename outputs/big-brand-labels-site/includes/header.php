<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('index.php') ?>">
      <span class="brand-mark">B</span><span><?= e(APP_NAME) ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link <?= active_class('index.php') ?>" href="<?= url('index.php') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= active_class('music.php') ?>" href="<?= url('music.php') ?>">Music</a></li>
        <li class="nav-item"><a class="nav-link <?= active_class('artists.php') ?>" href="<?= url('artists.php') ?>">Artists</a></li>
        <li class="nav-item"><a class="nav-link <?= active_class('charts.php') ?>" href="<?= url('charts.php') ?>">Charts</a></li>
        <li class="nav-item"><a class="nav-link <?= active_class('genres.php') ?>" href="<?= url('genres.php') ?>">Genres</a></li>
        <li class="nav-item"><a class="nav-link <?= active_class('plans.php') ?>" href="<?= url('plans.php') ?>">Plans</a></li>
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="<?= url($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php') ?>">Dashboard</a></li>
          <li class="nav-item"><a class="btn btn-outline-gold btn-sm ms-lg-2" href="<?= url('logout.php') ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-outline-gold btn-sm ms-lg-2" href="<?= url('login.php') ?>">Login</a></li>
          <li class="nav-item"><a class="btn btn-gold btn-sm ms-lg-2" href="<?= url('register.php') ?>">Sign Up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main>
<?php foreach (flashes() as $item): ?>
  <div class="container mt-3"><div class="alert alert-<?= e($item['type']) ?> mb-0"><?= e($item['message']) ?></div></div>
<?php endforeach; ?>

