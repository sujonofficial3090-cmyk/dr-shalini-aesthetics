/**
 * Dr. Shalini Salim Aesthetics — Lightweight Vanilla JS (Zero dependencies for 85+ Mobile PageSpeed)
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Navigation Drawer
  const navToggle = document.querySelector('[data-nav-toggle]');
  const mobileDrawer = document.querySelector('[data-mobile-drawer]');
  const drawerClose = document.querySelector('[data-drawer-close]');

  if (navToggle && mobileDrawer) {
    navToggle.addEventListener('click', () => {
      mobileDrawer.classList.add('open');
      mobileDrawer.setAttribute('aria-hidden', 'false');
    });
  }
  if (drawerClose && mobileDrawer) {
    drawerClose.addEventListener('click', () => {
      mobileDrawer.classList.remove('open');
      mobileDrawer.setAttribute('aria-hidden', 'true');
    });
  }

  // 2. Before & After Comparison Sliders
  document.querySelectorAll('[data-ba-slider]').forEach((slider) => {
    const range = slider.querySelector('.ba-range');
    const afterLayer = slider.querySelector('.ba-layer--after');
    const handle = slider.querySelector('.ba-handle');
    if (!range || !afterLayer || !handle) return;

    const updateSlider = (val) => {
      const pct = Math.min(98, Math.max(2, Number(val)));
      afterLayer.style.clipPath = `inset(0 0 0 ${pct}%)`;
      handle.style.left = `${pct}%`;
    };

    range.addEventListener('input', (e) => updateSlider(e.target.value));
    updateSlider(range.value || 50);
  });

  // 3. Filterable Before & After Gallery + Journal
  const filterBtns = document.querySelectorAll('[data-filter-btn]');
  const filterItems = document.querySelectorAll('[data-filter-cat]');

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-filter-btn');
      filterBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');

      filterItems.forEach((item) => {
        const cat = item.getAttribute('data-filter-cat');
        item.style.display = (target === 'all' || cat === target) ? '' : 'none';
      });
    });
  });

  // 4. Procedure FAQ Accordion
  document.querySelectorAll('.faq-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach((el) => el.classList.remove('open'));
      if (!isOpen) item.classList.add('open');
    });
  });

  // 5. Consultation Booking Form
  const consultForm = document.querySelector('[data-consult-form]');
  if (consultForm) {
    consultForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const successBox = consultForm.querySelector('.form-success');
      const nameInput = consultForm.querySelector('[name="full_name"]');
      const procInput = consultForm.querySelector('[name="procedure"]');
      const patientName = nameInput ? nameInput.value.trim() : 'Valued Guest';
      const procName = procInput ? procInput.value : 'Private Consultation';

      if (successBox) {
        successBox.innerHTML = `<strong>Thank you, ${patientName}.</strong> Your private request for <em>${procName}</em> has been received by our all-female concierge team. A coordinator will reach out via WhatsApp or phone within 2 clinic hours.`;
        successBox.classList.add('visible');
      }
      consultForm.reset();
    });
  }

  // 6. Certificate Zoom Lightbox
  const lightbox = document.querySelector('[data-lightbox]');
  const lbImg = document.querySelector('[data-lightbox-img]');
  const lbCaption = document.querySelector('[data-lightbox-caption]');
  const lbClose = document.querySelector('[data-lightbox-close]');

  if (lightbox && lbImg) {
    document.querySelectorAll('[data-cert-zoom]').forEach((btn) => {
      btn.addEventListener('click', () => {
        lbImg.src = btn.getAttribute('data-cert-zoom');
        lbImg.alt = btn.getAttribute('data-cert-title') || 'Certificate';
        if (lbCaption) lbCaption.textContent = btn.getAttribute('data-cert-title') || '';
        lightbox.classList.add('open');
        lightbox.setAttribute('aria-hidden', 'false');
      });
    });

    const closeLb = () => {
      lightbox.classList.remove('open');
      lightbox.setAttribute('aria-hidden', 'true');
    };
    if (lbClose) lbClose.addEventListener('click', closeLb);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLb();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && lightbox.classList.contains('open')) closeLb();
    });
  }
});
