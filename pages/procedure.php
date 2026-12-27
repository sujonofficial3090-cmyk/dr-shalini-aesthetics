<?php
/**
 * 1 Reusable Procedure Template — dynamically renders every procedure from $procedure
 * Maps cleanly to WordPress single-procedure.php
 */
$page_title = $procedure['title'] . ' | Dr. Shalini Salim Dubai';
$page_desc  = $procedure['subtitle'];
require __DIR__ . '/../includes/header.php';
?>

<section class="proc-hero">
  <div class="container">
    <span class="eyebrow"><?= htmlspecialchars($procedure['category']) ?> · Reusable Procedure Template</span>
    <h1 style="max-width:820px;"><?= htmlspecialchars($procedure['title']) ?></h1>
    <p class="lead" style="max-width:680px;margin:0;"><?= htmlspecialchars($procedure['subtitle']) ?></p>
  </div>
</section>

<div class="container">
  <div class="proc-facts">
    <div class="proc-fact">
      <span>Procedure Time</span>
      <strong><?= htmlspecialchars($procedure['duration']) ?></strong>
    </div>
    <div class="proc-fact">
      <span>Anesthesia</span>
      <strong><?= htmlspecialchars($procedure['anesthesia']) ?></strong>
    </div>
    <div class="proc-fact">
      <span>Social Downtime</span>
      <strong><?= htmlspecialchars($procedure['downtime']) ?></strong>
    </div>
    <div class="proc-fact">
      <span>Surgical Setting</span>
      <strong><?= htmlspecialchars($procedure['setting']) ?></strong>
    </div>
  </div>
</div>

<section class="section">
  <div class="container proc-layout">
    <div>
      <span class="eyebrow">Overview</span>
      <h2>Surgical Philosophy &amp; Technique</h2>
      <p class="lead"><?= htmlspecialchars($procedure['overview']) ?></p>

      <hr style="border:none;border-top:1px solid var(--border-warm);margin:2.5rem 0;">

      <div class="grid grid-2" style="gap:2rem;">
        <div>
          <span class="eyebrow">Ideal Candidacy</span>
          <h3 style="font-size:1.5rem;">Who benefits most</h3>
          <ul style="padding-left:1.2rem;color:var(--ink-muted);">
            <?php foreach ($procedure['candidacy'] as $item): ?>
              <li style="margin-bottom:0.65rem;"><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <span class="eyebrow">Dr. Shalini’s Approach</span>
          <h3 style="font-size:1.5rem;">Precision &amp; artistry</h3>
          <ul style="padding-left:1.2rem;color:var(--ink-muted);">
            <?php foreach ($procedure['approach'] as $item): ?>
              <li style="margin-bottom:0.65rem;"><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <hr style="border:none;border-top:1px solid var(--border-warm);margin:2.5rem 0;">

      <span class="eyebrow">Recovery Timeline</span>
      <h2>What to expect week by week</h2>
      <div style="display:grid;gap:1rem;margin-top:1.5rem;">
        <?php foreach ($procedure['recovery'] as $step): ?>
          <div style="display:grid;grid-template-columns:130px 1fr;gap:1rem;padding:1.25rem;background:var(--cream-light);border:1px solid var(--border-warm);border-radius:var(--radius-md);">
            <strong style="font-family:var(--font-display);font-size:1.25rem;color:var(--forest);"><?= htmlspecialchars($step[0]) ?></strong>
            <p style="margin:0;"><?= htmlspecialchars($step[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <hr style="border:none;border-top:1px solid var(--border-warm);margin:2.5rem 0;">

      <span class="eyebrow">Questions &amp; Answers</span>
      <h2>Frequently Asked Questions</h2>
      <div style="margin-top:1rem;">
        <?php foreach ($procedure['faqs'] as $idx => $faq): ?>
          <div class="faq-item <?= $idx === 0 ? 'open' : '' ?>">
            <button type="button" class="faq-btn">
              <span><?= htmlspecialchars($faq[0]) ?></span>
              <span style="font-size:1.4rem;color:var(--french-beige);">+</span>
            </button>
            <div class="faq-answer">
              <p><?= htmlspecialchars($faq[1]) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <aside class="proc-sidebar">
      <span class="eyebrow">Private Inquiry</span>
      <h3 style="font-size:1.6rem;">Consult on <?= htmlspecialchars($procedure['title']) ?></h3>
      <p style="font-size:0.9rem;">Speak confidentially with Dr. Shalini’s all-female team to receive personalized candidacy guidance.</p>

      <div style="display:flex;flex-direction:column;gap:0.75rem;margin-bottom:2rem;">
        <a href="/contact#book" class="btn btn--primary">Book In-Clinic Consultation</a>
        <a href="<?= htmlspecialchars(wa_link('Hello, I would like to inquire about ' . $procedure['title'] . ' with Dr. Shalini Salim.')) ?>" target="_blank" rel="noopener" class="btn btn--whatsapp">WhatsApp Procedure Inquiry</a>
        <a href="/before-after" class="btn btn--outline">View Before &amp; Afters</a>
      </div>

      <div style="border-top:1px solid var(--border-warm);padding-top:1.25rem;">
        <span style="font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--french-beige);font-weight:600;display:block;margin-bottom:0.75rem;">Switch Procedure (Same Template)</span>
        <ul class="footer-links">
          <?php foreach ($procedures as $p): ?>
            <li>
              <a href="/procedure/<?= htmlspecialchars($p['slug']) ?>" style="color:<?= $p['slug'] === $procedure['slug'] ? 'var(--forest)' : 'var(--ink-muted)' ?>;font-weight:<?= $p['slug'] === $procedure['slug'] ? '600' : '400' ?>;">
                <?= $p['slug'] === $procedure['slug'] ? '• ' : '' ?><?= htmlspecialchars($p['title']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
