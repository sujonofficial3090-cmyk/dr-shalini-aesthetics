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
      <div style="display:flex;gap:1.25rem;align-items:center;margin-top:1.75rem;flex-wrap:wrap;">
        <img src="/assets/real/Iaaps.jpg" alt="IAAPS Accreditation" style="height:54px;width:auto;border-radius:4px;border:1px solid var(--border-forest);">
        <img src="/assets/real/EMA.jpg" alt="Emirates Medical Association" style="height:54px;width:auto;border-radius:4px;border:1px solid var(--border-forest);">
        <img src="/assets/real/MemberCertificate27954.jpg" alt="Board Membership Certificate" style="height:54px;width:auto;border-radius:4px;border:1px solid var(--border-forest);">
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
      <?php foreach ($team as $member): ?>
        <article class="card">
          <div class="card__media" style="aspect-ratio:16/10;">
            <img src="<?= htmlspecialchars($member['image']) ?>" alt="<?= htmlspecialchars($member['name']) ?>" loading="lazy">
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

<?php require __DIR__ . '/../includes/footer.php'; ?>
