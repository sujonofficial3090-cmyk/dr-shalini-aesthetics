<?php
$page_title = 'Contact & Private Consultation Booking | Dr. Shalini Salim Dubai';
require __DIR__ . '/../includes/header.php';
?>

<section class="proc-hero">
  <div class="container">
    <span class="eyebrow">Private Consultation</span>
    <h1>Book your discreet appointment in Dubai.</h1>
    <p class="lead" style="max-width:640px;margin:0;">
      Connect directly with our all-female patient concierge via the form below or instant WhatsApp messaging.
    </p>
  </div>
</section>

<section class="section" id="book">
  <div class="container grid grid-2" style="align-items:start;">
    <div class="form-card">
      <span class="eyebrow">Consultation Request</span>
      <h2 style="font-size:2rem;">Reserve Your Private Session</h2>
      <p style="font-size:0.92rem;">All inquiries are handled with strict medical confidentiality by our female concierge team.</p>

      <form data-consult-form>
        <div class="form-group">
          <label for="full_name">Full Name *</label>
          <input id="full_name" name="full_name" type="text" class="form-control" placeholder="e.g. Mariam Al-Suwaidi" required>
        </div>

        <div class="grid grid-2" style="gap:1rem;">
          <div class="form-group">
            <label for="phone">Phone / WhatsApp *</label>
            <input id="phone" name="phone" type="tel" class="form-control" placeholder="+971 50 000 0000" required>
          </div>
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input id="email" name="email" type="email" class="form-control" placeholder="you@example.com" required>
          </div>
        </div>

        <div class="form-group">
          <label for="procedure">Area of Interest</label>
          <select id="procedure" name="procedure" class="form-control">
            <?php foreach ($procedures as $p): ?>
              <option value="<?= htmlspecialchars($p['title']) ?>"><?= htmlspecialchars($p['title']) ?></option>
            <?php endforeach; ?>
            <option value="General Aesthetic Consultation">General Aesthetic Consultation</option>
          </select>
        </div>

        <div class="form-group">
          <label for="notes">Preferred Date or Questions (Optional)</label>
          <textarea id="notes" name="notes" rows="4" class="form-control" placeholder="Share preferred consultation days or whether you are flying in to Dubai..."></textarea>
        </div>

        <button type="submit" class="btn btn--primary" style="width:100%;">Submit Private Request</button>
        <div class="form-success" role="status" aria-live="polite"></div>
      </form>
    </div>

    <div>
      <div style="background:var(--cream-light);border:1px solid var(--border-warm);border-radius:var(--radius-lg);padding:2.25rem;margin-bottom:2rem;">
        <span class="eyebrow">Direct WhatsApp Concierge</span>
        <h3 style="font-size:1.7rem;">Prefer immediate WhatsApp assistance?</h3>
        <p style="font-size:0.95rem;">Speak directly with Amina, our female patient coordinator, for availability, pricing ranges, and fly-in surgery scheduling.</p>
        <a href="<?= htmlspecialchars(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn--whatsapp" style="width:100%;">Chat on WhatsApp Now</a>
      </div>

      <div style="background:#ffffff;border:1px solid var(--border-forest);border-radius:var(--radius-lg);padding:2.25rem;">
        <span class="eyebrow">Jumeirah 1 Sanctuary</span>
        <h3 style="font-size:1.55rem;">Clinic Details</h3>
        <p style="margin-bottom:0.85rem;"><strong>Address:</strong><br><?= htmlspecialchars($site['address']) ?></p>
        <p style="margin-bottom:0.85rem;"><strong>Hours:</strong><br><?= htmlspecialchars($site['hours']) ?></p>
        <p style="margin-bottom:0.85rem;"><strong>Telephone:</strong><br><a href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>" style="color:var(--forest);font-weight:600;"><?= htmlspecialchars($site['phone']) ?></a></p>
        <p style="margin-bottom:1.25rem;"><strong>Email:</strong><br><a href="mailto:<?= htmlspecialchars($site['email']) ?>" style="color:var(--forest);"><?= htmlspecialchars($site['email']) ?></a></p>
        <a href="<?= htmlspecialchars($site['google_maps']) ?>" target="_blank" rel="noopener" class="btn btn--outline" style="width:100%;">Open in Google Maps &rarr;</a>
        <div class="social-row" style="margin-top:1.25rem;">
          <a href="<?= htmlspecialchars($site['socials']['instagram']) ?>" target="_blank" rel="noopener" class="social-pill social-pill--dark">Instagram</a>
          <a href="<?= htmlspecialchars($site['socials']['tiktok']) ?>" target="_blank" rel="noopener" class="social-pill social-pill--dark">TikTok</a>
          <a href="<?= htmlspecialchars($site['socials']['youtube']) ?>" target="_blank" rel="noopener" class="social-pill social-pill--dark">YouTube</a>
          <a href="<?= htmlspecialchars($site['socials']['facebook']) ?>" target="_blank" rel="noopener" class="social-pill social-pill--dark">Facebook</a>
        </div>
      </div>
    </div>
  </div>

  <div class="container" style="margin-top:2.5rem;">
    <div style="background:#ffffff;border:1px solid var(--border-warm);border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-soft);">
      <iframe title="Dr. Shalini Salim Clinic Location Map" src="https://maps.google.com/maps?q=Dr.+Shalini+Salim,+Quttainah+Specialized+Hospital,+Al+Wasl+Rd,+Umm+Suqeim+3,+Dubai&t=&z=16&ie=UTF8&iwloc=&output=embed" width="100%" height="360" style="border:0;display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
