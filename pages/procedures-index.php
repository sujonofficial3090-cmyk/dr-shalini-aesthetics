<?php
$page_title = 'Core Procedures | Dr. Shalini Salim Aesthetics Dubai';
require __DIR__ . '/../includes/header.php';
?>

<section class="proc-hero">
  <div class="container">
    <span class="eyebrow">Signature Procedures</span>
    <h1>Surgical &amp; aesthetic precision tailored to you.</h1>
    <p class="lead" style="max-width:650px;margin:0;">
      Explore Dr. Shalini Salim’s core procedures across facial rejuvenation, breast surgery, and body contouring—each powered by a unified, easy-to-manage clinical template.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-3">
      <?php foreach ($procedures as $p): ?>
        <article class="card">
          <div class="card__media">
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy">
          </div>
          <div class="card__body">
            <span class="card__meta"><?= htmlspecialchars($p['category']) ?></span>
            <h2 style="font-size:1.6rem;margin-bottom:0.6rem;">
              <a href="/procedure/<?= htmlspecialchars($p['slug']) ?>"><?= htmlspecialchars($p['title']) ?></a>
            </h2>
            <p style="font-size:0.94rem;"><?= htmlspecialchars($p['subtitle']) ?></p>
            <p style="font-size:0.82rem;color:var(--french-beige);font-weight:600;margin-bottom:1rem;">
              <?= htmlspecialchars($p['duration']) ?> · Downtime: <?= htmlspecialchars($p['downtime']) ?>
            </p>
            <div class="card__footer">
              <span><?= htmlspecialchars($p['setting']) ?></span>
              <a href="/procedure/<?= htmlspecialchars($p['slug']) ?>">View Details &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
