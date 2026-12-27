<?php
$page_title = 'Filterable Before & After Gallery | Dr. Shalini Salim Dubai';
require __DIR__ . '/../includes/header.php';
$categories = ['All', 'Facial Aesthetics', 'Breast Surgery', 'Body Contouring'];
?>

<section class="proc-hero">
  <div class="container">
    <span class="eyebrow">Before &amp; After Gallery</span>
    <h1>Clinical transformations with natural proportion.</h1>
    <p class="lead" style="max-width:660px;margin:0;">
      Filter cases by specialty and drag each comparison slider to review pre-operative baselines alongside post-operative outcomes.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="ba-filter-bar" role="tablist" aria-label="Filter Before and After cases">
      <?php foreach ($categories as $idx => $cat): ?>
        <?php $val = $cat === 'All' ? 'all' : $cat; ?>
        <button type="button" class="filter-btn <?= $idx === 0 ? 'active' : '' ?>" data-filter-btn="<?= htmlspecialchars($val) ?>">
          <?= htmlspecialchars($cat) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="grid grid-3">
      <?php foreach ($gallery_cases as $case): ?>
        <article class="ba-card" data-filter-cat="<?= htmlspecialchars($case['category']) ?>">
          <div class="ba-slider" data-ba-slider>
            <span class="ba-label ba-label--before">Before</span>
            <span class="ba-label ba-label--after">After</span>
            <div class="ba-layer ba-layer--before">
              <img src="<?= htmlspecialchars($case['before_img']) ?>" alt="Before <?= htmlspecialchars($case['procedure']) ?>" loading="lazy">
            </div>
            <div class="ba-layer ba-layer--after">
              <img src="<?= htmlspecialchars($case['after_img']) ?>" alt="After <?= htmlspecialchars($case['procedure']) ?>" loading="lazy">
            </div>
            <div class="ba-handle"></div>
            <input type="range" class="ba-range" min="0" max="100" value="50" aria-label="Before and After slider for <?= htmlspecialchars($case['procedure']) ?>">
          </div>

          <div style="padding:1.5rem;">
            <span class="card__meta"><?= htmlspecialchars($case['category']) ?></span>
            <h2 style="font-size:1.4rem;margin-bottom:0.35rem;"><?= htmlspecialchars($case['procedure']) ?></h2>
            <p style="font-size:0.82rem;color:var(--french-beige);font-weight:600;margin-bottom:0.55rem;"><?= htmlspecialchars($case['patient']) ?></p>
            <p style="font-size:0.9rem;margin-bottom:1rem;"><?= htmlspecialchars($case['notes']) ?></p>
            <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--border-forest);padding-top:0.85rem;font-size:0.84rem;">
              <a href="/procedure/<?= htmlspecialchars($case['slug']) ?>" style="color:var(--forest);font-weight:600;">Procedure Guide &rarr;</a>
              <a href="<?= htmlspecialchars(wa_link('Hello, I would like to see private consultation photos for ' . $case['procedure'])) ?>" target="_blank" rel="noopener" style="color:var(--french-beige);">Inquire &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
