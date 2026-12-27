<?php
$page_title = 'About Dr. Shalini Salim & All-Female Care Team | Dubai';
require __DIR__ . '/../includes/header.php';
?>

<section class="proc-hero">
  <div class="container">
    <span class="eyebrow">About &amp; All-Female Team</span>
    <h1 style="max-width:780px;">An all-female surgical sanctuary where clinical mastery meets warmth.</h1>
    <p class="lead" style="max-width:660px;margin:0;">
      Founded by Dr. Shalini Salim, FRCS (Plast), our Dubai clinic was designed from the ground up to honor female privacy, cultural sensitivity, and refined, natural surgical artistry.
    </p>
  </div>
</section>

<section class="section">
  <div class="container grid grid-2" style="align-items:center;">
    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-card);border:1px solid var(--border-warm);">
      <img src="/assets/real/About-Us.png" alt="Dr. Shalini Salim portrait" width="753" height="1024" style="width:100%;object-fit:cover;object-position:top center;">
    </div>
    <div>
      <span class="eyebrow">MBBS, MS, M.Ch. (Plastic &amp; Reconstructive Surgery)</span>
      <h2>Dr. Shalini Salim</h2>
      <p>
        Dr. Shalini Salim is a highly trained Plastic, Aesthetic, and Reconstructive Surgeon with extensive experience in cosmetic and reconstructive procedures. She completed her super specialty training at Stanley Medical College, Chennai—awarded the University Gold Medal for securing the top rank in her cohort—followed by advanced aesthetic fellowships in India and Dubai.
      </p>
      <p>
        She strongly believes that aging is a dynamic process requiring personalized care, and advocates holistic well-being—building strong doctor-patient relationships that deliver aesthetically pleasing and emotionally fulfilling results.
      </p>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--border-warm);">
        <div>
          <strong style="display:block;color:var(--forest);font-family:var(--font-display);font-size:1.25rem;">DHA &amp; UK FRCS</strong>
          <span style="font-size:0.86rem;color:var(--ink-muted);">Board-certified Consultant Plastic Surgeon</span>
        </div>
        <div>
          <strong style="display:block;color:var(--forest);font-family:var(--font-display);font-size:1.25rem;">100% Female Suite</strong>
          <span style="font-size:0.86rem;color:var(--ink-muted);">Exclusively female clinical &amp; nursing team</span>
        </div>
      </div>
      <div class="cert-strip">
        <button type="button" class="cert-thumb" data-cert-zoom="/assets/real/Iaaps.jpg" data-cert-title="IAAPS — Indian Association of Aesthetic Plastic Surgeons">
          <img src="/assets/real/Iaaps.jpg" alt="IAAPS Accreditation">
          <span class="cert-hint">Click to Zoom</span>
        </button>
        <button type="button" class="cert-thumb" data-cert-zoom="/assets/real/EMA.jpg" data-cert-title="EMA — Emirates Medical Association">
          <img src="/assets/real/EMA.jpg" alt="Emirates Medical Association">
          <span class="cert-hint">Click to Zoom</span>
        </button>
        <button type="button" class="cert-thumb" data-cert-zoom="/assets/real/MemberCertificate27954.jpg" data-cert-title="ISAPS — International Society of Aesthetic Plastic Surgery">
          <img src="/assets/real/MemberCertificate27954.jpg" alt="ISAPS Board Membership Certificate">
          <span class="cert-hint">Click to Zoom</span>
        </button>
      </div>
    </div>
  </div>
</section>

<section class="section section--cream">
  <div class="container">
    <div style="max-width:650px;margin-bottom:3rem;">
      <span class="eyebrow">Our All-Female Care Team</span>
      <h2>Dedicated women guiding every stage of your care.</h2>
      <p>From anesthesia to lymphatic recovery, you are surrounded by compassionate female specialists.</p>
    </div>

    <div class="grid grid-2">
      <?php foreach ($team as $idx => $member): ?>
        <article class="card">
          <div class="card__media card__media--portrait" style="aspect-ratio:16/10;background:<?= $idx === 0 ? 'var(--forest)' : 'var(--cream)' ?>;">
            <img src="<?= htmlspecialchars($member['image']) ?>" alt="<?= htmlspecialchars($member['name']) ?>" loading="lazy" style="object-fit:<?= $idx === 0 ? 'contain' : 'cover' ?>;object-position:<?= $idx === 0 ? 'bottom center' : 'top center' ?>;">
          </div>
          <div class="card__body">
            <span class="card__meta"><?= htmlspecialchars($member['role']) ?></span>
            <h3 style="font-size:1.5rem;margin-bottom:0.3rem;"><?= htmlspecialchars($member['name']) ?></h3>
            <p style="font-size:0.82rem;color:var(--french-beige);font-weight:600;margin-bottom:0.75rem;"><?= htmlspecialchars($member['creds']) ?></p>
            <p style="margin:0;font-size:0.95rem;"><?= htmlspecialchars($member['bio']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" data-lightbox aria-hidden="true" role="dialog" aria-label="Certificate Preview">
  <div class="lightbox__dialog">
    <button type="button" class="lightbox__close" data-lightbox-close aria-label="Close certificate preview">&times;</button>
    <img src="" alt="" class="lightbox__img" data-lightbox-img>
    <p class="lightbox__caption" data-lightbox-caption></p>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
