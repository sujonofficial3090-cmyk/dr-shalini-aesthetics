<?php
$page_title = 'Editorial Journal (17 Articles) | Dr. Shalini Salim Dubai';
require __DIR__ . '/../includes/header.php';
$post_cats = ['All', 'Patient Guide', 'Recovery', 'Body Contouring', 'Breast Surgery', 'Facial Aesthetics'];
?>

<section class="proc-hero">
  <div class="container">
    <span class="eyebrow">The Editorial Journal · 17 Migrated Articles</span>
    <h1>Clinical insights, preparation &amp; recovery.</h1>
    <p class="lead" style="max-width:650px;margin:0;">
      Preserving all 17 existing WordPress blog posts with intact URLs and a calm, readable editorial layout.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="ba-filter-bar">
      <?php foreach ($post_cats as $idx => $cat): ?>
        <?php $val = $cat === 'All' ? 'all' : $cat; ?>
        <button type="button" class="filter-btn <?= $idx === 0 ? 'active' : '' ?>" data-filter-btn="<?= htmlspecialchars($val) ?>">
          <?= htmlspecialchars($cat) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="grid grid-3">
      <?php foreach ($blog_posts as $i => $post): ?>
        <article class="card" data-filter-cat="<?= htmlspecialchars($post['cat']) ?>">
          <div class="card__media">
            <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
          </div>
          <div class="card__body">
            <span class="card__meta"><?= htmlspecialchars($post['cat']) ?> · <?= htmlspecialchars($post['read']) ?></span>
            <h2 style="font-size:1.38rem;margin-bottom:0.75rem;"><?= htmlspecialchars($post['title']) ?></h2>
            <p style="font-size:0.9rem;"><?= htmlspecialchars($post['excerpt']) ?></p>
            <div class="card__footer">
              <span>Dr. Shalini Salim · <?= htmlspecialchars($post['date']) ?></span>
              <a href="/contact#book">Consult &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
