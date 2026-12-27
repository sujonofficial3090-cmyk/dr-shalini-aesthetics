<?php
$page_title = 'Dr. Shalini Salim | Female Plastic & Reconstructive Surgeon in Dubai';
require __DIR__ . '/../includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Hello! This is Dr. Shalini · Dubai</span>
      <h1 class="hero__title">Natural, Refined <em>Aesthetic Surgery</em> in Dubai.</h1>
      <p class="lead">
        Gold-medalist Plastic &amp; Reconstructive Surgeon Dr. Shalini Salim combines international surgical precision with personalized, compassionate care—helping you achieve balanced, confident results at Quttainah Specialized Hospital.
      </p>
      <div class="hero__actions">
        <a href="/contact#book" class="btn btn--primary">Book Your Consultation</a>
        <a href="/before-after" class="btn btn--outline">View Before &amp; Afters</a>
        <a href="<?= htmlspecialchars(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn--whatsapp">WhatsApp Us</a>
      </div>

      <div class="hero__trust">
        <div class="hero__trust-item">
          <strong>Gold Medalist</strong>
          <span>Stanley Medical College</span>
        </div>
        <div class="hero__trust-item">
          <strong>All-Female</strong>
          <span>Care &amp; Privacy Focus</span>
        </div>
        <div class="hero__trust-item">
          <strong>ISAPS · IAAPS</strong>
          <span>DHA-Licensed Specialist</span>
        </div>
      </div>
    </div>

    <div class="hero__media">
      <div class="hero__frame">
        <img src="/assets/real/Homepage-Hero-v2.png" alt="Dr. Shalini Salim, Female Plastic & Reconstructive Surgeon in Dubai" width="720" height="960" style="object-position:top center;">
      </div>
      <div class="hero__badge-card">
        <span>Quttainah Specialized Hospital</span>
        <strong>Al Wasl Rd · Umm Suqeim 3, Dubai</strong>
      </div>
    </div>
  </div>
</section>

<div class="pillar-strip">
  <div class="container pillar-grid">
    <div class="pillar-item">
      <strong>All-Female Care</strong>
      <span>Female surgeon, anesthesiologist &amp; recovery nurses</span>
    </div>
    <div class="pillar-item">
      <strong>Natural Harmony</strong>
      <span>Preservation-first facial &amp; body proportions</span>
    </div>
    <div class="pillar-item">
      <strong>Private Villa Suite</strong>
      <span>Discreet entrance &amp; calm recovery lounges</span>
    </div>
    <div class="pillar-item">
      <strong>Direct Concierge</strong>
      <span>Seamless WhatsApp &amp; fly-in patient support</span>
    </div>
  </div>
</div>

<!-- Philosophy & Sanctuary -->
<section class="section">
  <div class="container grid grid-2" style="align-items:center;">
    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-card);border:1px solid var(--border-warm);">
      <img src="/assets/real/About-Us.png" alt="Dr. Shalini Salim in her Dubai aesthetic clinic" loading="lazy" width="753" height="1024" style="width:100%;max-height:560px;object-fit:cover;object-position:top center;">
    </div>
    <div>
      <span class="eyebrow">Meet Dr. Shalini Salim</span>
      <h2>Meticulous surgical technique, natural-looking outcomes, and warm, patient-first care.</h2>
      <p>
        Dr. Shalini Salim is a DHA-licensed Specialist Plastic &amp; Reconstructive Surgeon. She earned her specialty training at the prestigious Stanley Medical College—globally recognized for reconstructive and hand surgery—where she was awarded the University Gold Medal for ranking first in her cohort.
      </p>
      <p>
        An active member of ISAPS, IAAPS, and EMA, Dr. Shalini consults at Quttainah Specialized Hospital on Al Wasl Road, creating bespoke surgical and non-surgical treatment plans tailored to each patient’s unique anatomy and goals.
      </p>
      <a href="/about" class="btn btn--outline" style="margin-top:0.5rem;">About The Doctor &amp; Team</a>
    </div>
  </div>
</section>

<!-- Core Procedures (Powered by 1 Reusable Procedure Template) -->
<section class="section section--cream">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1.5rem;margin-bottom:3rem;">
      <div style="max-width:600px;">
        <span class="eyebrow">Signature Procedures</span>
        <h2 style="margin-bottom:0.4rem;">Tailored surgical &amp; restorative artistry.</h2>
        <p style="margin:0;">Every procedure is planned around your unique anatomy, recovery timeline, and natural proportions.</p>
      </div>
      <a href="/procedures" class="btn btn--outline">Explore All Procedures</a>
    </div>

    <div class="grid grid-3">
      <?php foreach ($procedures as $p): ?>
        <article class="card">
          <div class="card__media">
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy">
          </div>
          <div class="card__body">
            <span class="card__meta"><?= htmlspecialchars($p['category']) ?></span>
            <h3 style="font-size:1.55rem;margin-bottom:0.65rem;">
              <a href="/procedure/<?= htmlspecialchars($p['slug']) ?>"><?= htmlspecialchars($p['title']) ?></a>
            </h3>
            <p style="font-size:0.94rem;"><?= htmlspecialchars($p['subtitle']) ?></p>
            <div class="card__footer">
              <span>Downtime: <?= htmlspecialchars($p['downtime']) ?></span>
              <a href="/procedure/<?= htmlspecialchars($p['slug']) ?>">Explore &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- All-Female Team Spotlight -->
<section class="section">
  <div class="container grid grid-2" style="align-items:center;">
    <div>
      <span class="eyebrow">All-Female Care Team</span>
      <h2>Every hand that cares for you is female.</h2>
      <p>
        Our commitment to privacy extends into the operating theatre itself. Dr. Shalini operates alongside a dedicated female consultant anesthesiologist, female scrub nurses, and female post-operative recovery specialists.
      </p>
      <ul style="padding-left:1.2rem;color:var(--ink-muted);margin-bottom:1.75rem;">
        <li style="margin-bottom:0.5rem;">Private female-only imaging &amp; pre-op markings</li>
        <li style="margin-bottom:0.5rem;">Opioid-sparing, gentle female anesthesia protocols</li>
        <li>Dedicated Arabic, English &amp; Hindi patient concierges</li>
      </ul>
      <a href="/about" class="btn btn--primary">Explore Our Care Team</a>
    </div>
    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-card);border:1px solid var(--border-warm);">
      <img src="/assets/images/female-care-team.jpg" alt="All-female surgical and care team at Dr. Shalini Aesthetics" loading="lazy" width="1200" height="675">
    </div>
  </div>
</section>

<!-- Before & After Preview -->
<section class="section section--beige">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1.5rem;margin-bottom:2.5rem;">
      <div style="max-width:600px;">
        <span class="eyebrow">Clinical Results</span>
        <h2 style="margin-bottom:0.4rem;">Before &amp; After Transformations</h2>
        <p style="margin:0;">Slide across each case to compare clinical outcomes. Full high-resolution private portfolios are also available during in-clinic consultations.</p>
      </div>
      <a href="/before-after" class="btn btn--primary">Filter All Cases</a>
    </div>

    <div class="grid grid-3">
      <?php foreach (array_slice($gallery_cases, 0, 3) as $case): ?>
        <div class="ba-card">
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
            <input type="range" class="ba-range" min="0" max="100" value="50" aria-label="Compare before and after for <?= htmlspecialchars($case['procedure']) ?>">
          </div>
          <div style="padding:1.4rem;">
            <span class="card__meta"><?= htmlspecialchars($case['category']) ?></span>
            <h3 style="font-size:1.3rem;margin-bottom:0.35rem;"><?= htmlspecialchars($case['procedure']) ?></h3>
            <p style="font-size:0.84rem;margin-bottom:0.75rem;"><?= htmlspecialchars($case['patient']) ?></p>
            <a href="/procedure/<?= htmlspecialchars($case['slug']) ?>" style="font-size:0.82rem;font-weight:600;color:var(--forest);">View Procedure Details &rarr;</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Real Google Customer Reviews -->
<section class="section">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1.5rem;margin-bottom:2.5rem;">
      <div style="max-width:620px;">
        <span class="eyebrow">Google Customer Reviews · 5.0 ★★★★★</span>
        <h2 style="margin-bottom:0.35rem;">Verified patient experiences on Google.</h2>
        <p style="margin:0;">Real reviews from patients treated by Dr. Shalini Salim at Quttainah Specialized Hospital, Dubai.</p>
      </div>
      <a href="<?= htmlspecialchars($site['google_maps']) ?>" target="_blank" rel="noopener" class="btn btn--outline">View on Google Maps &rarr;</a>
    </div>
    <div class="grid grid-3">
      <?php foreach ($testimonials as $t): ?>
        <article class="card">
          <div class="card__body">
            <span class="card__meta" style="display:flex;align-items:center;gap:0.45rem;">
              <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/><path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/></svg>
              Google Review · <?= htmlspecialchars($t['time']) ?>
            </span>
            <p style="font-size:0.94rem;color:var(--ink);font-style:italic;">“<?= htmlspecialchars($t['text']) ?>”</p>
            <div class="card__footer">
              <strong><?= htmlspecialchars($t['name']) ?></strong>
              <span style="color:#C58B2B;">★★★★★</span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Luxury Editorial Journal Spread (17 migrated posts) -->
<section class="section section--cream">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1.5rem;margin-bottom:2.75rem;">
      <div style="max-width:600px;">
        <span class="eyebrow">The Editorial Journal</span>
        <h2 style="margin-bottom:0.35rem;">Thoughtful surgical guidance, written for you.</h2>
        <p style="margin:0;">17 evidence-based articles by Dr. Shalini Salim covering preparation, scarring, longevity, and calm recovery.</p>
      </div>
      <a href="/journal" class="btn btn--outline">Explore All 17 Articles &rarr;</a>
    </div>

    <?php $lead_post = $blog_posts[0]; $side_posts = array_slice($blog_posts, 1, 3); ?>
    <div class="journal-spread">
      <article class="journal-featured">
        <div class="journal-featured__img">
          <img src="<?= htmlspecialchars($lead_post['image']) ?>" alt="<?= htmlspecialchars($lead_post['title']) ?>" loading="lazy">
        </div>
        <div class="journal-featured__body">
          <span class="card__meta"><?= htmlspecialchars($lead_post['cat']) ?> · <?= htmlspecialchars($lead_post['read']) ?></span>
          <h3 style="font-size:1.85rem;margin-bottom:0.75rem;">
            <a href="/journal"><?= htmlspecialchars($lead_post['title']) ?></a>
          </h3>
          <p style="font-size:0.96rem;margin-bottom:1.5rem;"><?= htmlspecialchars($lead_post['excerpt']) ?></p>
          <div class="card__footer">
            <span>By Dr. Shalini Salim · <?= htmlspecialchars($lead_post['date']) ?></span>
            <a href="/journal">Read Editorial &rarr;</a>
          </div>
        </div>
      </article>

      <div class="journal-list">
        <?php foreach ($side_posts as $post): ?>
          <article class="journal-list-item">
            <div class="journal-list-item__thumb">
              <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
            </div>
            <div>
              <span class="card__meta" style="margin-bottom:0.3rem;display:block;"><?= htmlspecialchars($post['cat']) ?> · <?= htmlspecialchars($post['read']) ?></span>
              <h3 style="font-size:1.22rem;line-height:1.22;margin-bottom:0.4rem;">
                <a href="/journal"><?= htmlspecialchars($post['title']) ?></a>
              </h3>
              <span style="font-size:0.8rem;color:var(--ink-muted);"><?= htmlspecialchars($post['date']) ?> · <a href="/journal" style="color:var(--forest);font-weight:600;">Read &rarr;</a></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
