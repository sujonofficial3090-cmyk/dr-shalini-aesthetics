<?php
/**
 * Shared Header & Navigation
 * Maps cleanly to WordPress header.php
 */
$current_path = $current_path ?? '/';
$page_title   = $page_title ?? 'Dr. Shalini Salim | Female Plastic & Reconstructive Surgeon Dubai';
$page_desc    = $page_desc ?? 'Warm luxury editorial plastic and reconstructive surgery in Dubai led by Dr. Shalini Salim and an all-female surgical & nursing care team.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($page_desc) ?>">
  <link rel="icon" type="image/png" href="/assets/real/cropped-Website-Icon-192x192.png">
  <link rel="apple-touch-icon" href="/assets/real/cropped-Website-Icon-180x180.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

  <div class="top-bar">
    <div class="container top-bar__inner">
      <span>Dubai · All-Female Surgical &amp; Care Sanctuary · <?= htmlspecialchars($site['license']) ?></span>
      <div style="display:flex;gap:1.25rem;align-items:center;">
        <a href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>"><?= htmlspecialchars($site['phone']) ?></a>
        <a href="<?= htmlspecialchars(wa_link()) ?>" target="_blank" rel="noopener">WhatsApp Concierge &rarr;</a>
      </div>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="/" class="brand-logo" aria-label="Dr. Shalini Aesthetics Home">
        <img src="/assets/real/logo-1-1.png" alt="Dr. Shalini Salim Plastic Surgeon" class="brand-logo__img">
      </a>

      <nav aria-label="Primary Navigation">
        <ul class="nav-links">
          <li><a href="/" class="<?= $current_path === '/' ? 'active' : '' ?>">Home</a></li>
          <li><a href="/about" class="<?= $current_path === '/about' ? 'active' : '' ?>">About &amp; Team</a></li>
          <li><a href="/procedures" class="<?= str_starts_with($current_path, '/procedure') ? 'active' : '' ?>">Procedures</a></li>
          <li><a href="/before-after" class="<?= $current_path === '/before-after' ? 'active' : '' ?>">Before &amp; After</a></li>
          <li><a href="/journal" class="<?= $current_path === '/journal' ? 'active' : '' ?>">Journal</a></li>
          <li><a href="/contact" class="<?= $current_path === '/contact' ? 'active' : '' ?>">Contact</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn--outline-cream" style="padding:0.68rem 1.2rem;font-size:0.75rem;">WhatsApp</a>
        <a href="/contact#book" class="btn btn--cream" style="padding:0.7rem 1.35rem;font-size:0.75rem;">Book Consultation</a>
        <button class="nav-toggle" type="button" data-nav-toggle aria-label="Open menu">Menu</button>
      </div>
    </div>
  </header>

  <div class="mobile-drawer" data-mobile-drawer aria-hidden="true">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <span class="font-display" style="font-size:1.5rem;color:var(--cream);">Dr. Shalini Salim</span>
      <button type="button" data-drawer-close style="background:none;border:1px solid rgba(245,228,198,0.4);color:var(--cream);padding:0.45rem 0.9rem;border-radius:999px;cursor:pointer;">Close</button>
    </div>
    <ul class="mobile-drawer__links">
      <li><a href="/">Home</a></li>
      <li><a href="/about">About &amp; All-Female Team</a></li>
      <li><a href="/procedures">Core Procedures</a></li>
      <li><a href="/before-after">Before &amp; After Gallery</a></li>
      <li><a href="/journal">Editorial Journal (17)</a></li>
      <li><a href="/contact">Contact &amp; Booking</a></li>
    </ul>
    <div style="display:flex;flex-direction:column;gap:0.75rem;">
      <a href="/contact#book" class="btn btn--cream">Book Private Consultation</a>
      <a href="<?= htmlspecialchars(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn--outline-cream">WhatsApp Concierge</a>
    </div>
  </div>
