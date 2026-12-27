<?php
/**
 * Shared Footer & Floating WhatsApp Click-to-Chat
 * Maps cleanly to WordPress footer.php
 */
?>
  <section class="section section--forest" style="padding:4.5rem 0;">
    <div class="container" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:2rem;">
      <div style="max-width:620px;">
        <span class="eyebrow">Private Dubai Consultation</span>
        <h2 style="margin-bottom:0.6rem;">Begin your journey in complete privacy.</h2>
        <p style="margin:0;">Every consultation, surgical procedure, and post-operative follow-up is led personally by Dr. Shalini Salim and our all-female clinical team.</p>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:1rem;">
        <a href="/contact#book" class="btn btn--cream">Request Consultation</a>
        <a href="<?= htmlspecialchars(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn--outline-cream">Chat on WhatsApp</a>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <img src="/assets/real/logo-1-1.png" alt="Dr. Shalini Salim Plastic Surgeon" class="footer-logo__img">
          <p style="font-size:0.88rem;color:rgba(245,228,198,0.75);max-width:320px;">
            Warm luxury editorial plastic and reconstructive surgery in Dubai—combining surgical precision with an all-female sanctuary of care.
          </p>
          <p style="font-size:0.8rem;color:rgba(245,228,198,0.6);margin:0;">
            <?= htmlspecialchars($site['license']) ?>
          </p>
        </div>

        <div>
          <h4>Procedures</h4>
          <ul class="footer-links">
            <?php foreach ($procedures as $p): ?>
              <li><a href="/procedure/<?= htmlspecialchars($p['slug']) ?>"><?= htmlspecialchars($p['title']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h4>Sanctuary</h4>
          <ul class="footer-links">
            <li><a href="/">Home</a></li>
            <li><a href="/about">About &amp; All-Female Team</a></li>
            <li><a href="/before-after">Before &amp; After Gallery</a></li>
            <li><a href="/journal">Editorial Journal</a></li>
            <li><a href="/contact">Contact &amp; Directions</a></li>
          </ul>
        </div>

        <div>
          <h4>Dubai Clinic</h4>
          <p style="font-size:0.88rem;color:rgba(245,228,198,0.78);margin-bottom:0.6rem;">
            <?= htmlspecialchars($site['address']) ?>
          </p>
          <p style="font-size:0.88rem;color:rgba(245,228,198,0.78);margin-bottom:0.6rem;">
            <?= htmlspecialchars($site['hours']) ?>
          </p>
          <p style="font-size:0.88rem;margin:0;">
            <a href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>" style="color:var(--cream);"><?= htmlspecialchars($site['phone']) ?></a><br>
            <a href="mailto:<?= htmlspecialchars($site['email']) ?>" style="color:rgba(245,228,198,0.8);"><?= htmlspecialchars($site['email']) ?></a>
          </p>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> Dr. Shalini Aesthetics (drshaliniaesthetics.com). All rights reserved.</span>
        <span>Built for lightweight WordPress architecture · Preserved URL structure</span>
      </div>
    </div>
  </footer>

  <a href="<?= htmlspecialchars(wa_link()) ?>" target="_blank" rel="noopener" class="wa-float" aria-label="Chat with Dr. Shalini's team on WhatsApp">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.08c-.24.68-1.42 1.3-1.97 1.38-.51.08-1.15.11-1.86-.12-.43-.14-.99-.32-1.7-.63-2.99-1.29-4.94-4.3-5.09-4.5-.15-.2-1.22-1.62-1.22-3.09 0-1.47.77-2.19 1.04-2.49.27-.3.6-.37.8-.37.2 0 .4 0 .57.01.18.01.43-.07.67.51.24.59.83 2.02.9 2.17.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.45.51-.15.15-.3.31-.13.61.17.3.76 1.26 1.64 2.04 1.13 1 2.08 1.31 2.38 1.46.3.15.48.13.66-.07.18-.2.75-.87.95-1.17.2-.3.4-.25.67-.15.27.1 1.72.81 2.02.96.3.15.5.22.57.35.07.13.07.75-.17 1.43z"/>
    </svg>
    <span>WhatsApp Concierge</span>
  </a>

  <script src="/assets/js/main.js" defer></script>
</body>
</html>
