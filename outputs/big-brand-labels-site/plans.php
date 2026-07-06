<?php $pageTitle='Plans'; require_once __DIR__.'/includes/header.php'; page_intro('Promotion Plans','Choose a package and submit proof from your dashboard.'); $plans=[['Starter',25,'Homepage spotlight'],['Growth',75,'Charts push and newsletter'],['Premium',150,'Featured placement and campaign support']]; ?>
<section class="section-pad"><div class="container"><div class="row g-4"><?php foreach($plans as $p): ?><div class="col-md-4"><div class="plan-card"><p class="eyebrow"><?= e($p[0]) ?></p><h2>$<?= (int)$p[1] ?></h2><p class="muted"><?= e($p[2]) ?></p><a class="btn btn-gold" href="<?= url('promote.php?package='.urlencode($p[0])) ?>">Start</a></div></div><?php endforeach; ?></div></div></section>
<?php require_once __DIR__.'/includes/footer.php'; ?>

