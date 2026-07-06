<?php require_once __DIR__ . '/functions.php'; ?>
</main>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <div class="d-flex align-items-center gap-2 mb-3"><span class="brand-mark">B</span><strong><?= e(APP_NAME) ?></strong></div>
        <p class="muted">A premium music discovery and promotion platform for artists, DJs, labels, and fans.</p>
      </div>
      <div class="col-md-7">
        <div class="footer-links">
          <a href="<?= url('about.php') ?>">About</a>
          <a href="<?= url('contact.php') ?>">Contact</a>
          <a href="<?= url('faq.php') ?>">FAQ</a>
          <a href="<?= url('privacy.php') ?>">Privacy</a>
          <a href="<?= url('terms.php') ?>">Terms</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= url('assets/js/app.js') ?>"></script>
</body>
</html>

