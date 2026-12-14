/**
 * PCCOE Department of Computer Engineering
 * Modern Frontend Logic & Interactivity
 * Author: Senior Web Developer & Frontend Architect
 */

function initPortalInteractions() {
  if (window.__pccoePortalInteractionsReady || !document.querySelector('.site-navigation')) return;
  window.__pccoePortalInteractionsReady = true;
  initStickyNav();
  initHeroSlider();
  initTestimonialSlider();
  initCounters();
  initMobileNav();
  initBackToTop();
  initSearchModal();
  initAccessibility();
  initImageFallbacks();
  initPageTransitions();
}

document.addEventListener('DOMContentLoaded', initPortalInteractions);
document.addEventListener('pccoe:site-shell-ready', initPortalInteractions);

/* ==========================================================================
   1. STICKY NAV ELEVATION
   ========================================================================== */
function initStickyNav() {
  const nav = document.querySelector('.site-navigation');
  if (!nav) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 40) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }, { passive: true });
}

/* ==========================================================================
   2. HERO INTERACTIVE SLIDER
   ========================================================================== */
function initHeroSlider() {
  const slides = document.querySelectorAll('.slide-item');
  const dots = document.querySelectorAll('.indicator-dot');
  const prevBtn = document.querySelector('.slider-arrow-btn.prev, .slider-clean-arrow.prev, .slider-arrow.prev');
  const nextBtn = document.querySelector('.slider-arrow-btn.next, .slider-clean-arrow.next, .slider-arrow.next');
  const sliderContainer = document.querySelector('.hero-slider');
  const captionEl = document.getElementById('slideCaptionText');

  const slideCaptions = [
    "Team Computer Engineering Faculty & Academic Mentors",
    "PCCOE Signs MoU with Big Zero Technology LLP",
    "Distinguished Global Expert Lecture: Dr. Ashutosh Kotwal",
    "Algix Technology Patent Grant & Innovation Milestones",
    "Record Placements & Top Marquee Recruiter Offers"
  ];

  if (!slides.length) return;

  let currentSlide = 0;
  let slideInterval = null;
  const slideDuration = 5500;

  function showSlide(index) {
    slides.forEach((s, i) => {
      s.classList.toggle('active', i === index);
    });
    dots.forEach((d, i) => {
      d.classList.toggle('active', i === index);
    });
    if (captionEl && slideCaptions[index]) {
      captionEl.textContent = slideCaptions[index];
    }
    currentSlide = index;
  }

  function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    showSlide(next);
  }

  function prevSlide() {
    let prev = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(prev);
  }

  function startAutoplay() {
    stopAutoplay();
    slideInterval = setInterval(nextSlide, slideDuration);
  }

  function stopAutoplay() {
    if (slideInterval) clearInterval(slideInterval);
  }

  if (nextBtn) nextBtn.addEventListener('click', () => {
    nextSlide();
    startAutoplay();
  });

  if (prevBtn) prevBtn.addEventListener('click', () => {
    prevSlide();
    startAutoplay();
  });

  dots.forEach((dot, idx) => {
    dot.addEventListener('click', () => {
      showSlide(idx);
      startAutoplay();
    });
  });

  if (sliderContainer) {
    sliderContainer.addEventListener('mouseenter', stopAutoplay);
    sliderContainer.addEventListener('mouseleave', startAutoplay);

    // Touch Swipe Support
    let touchStartX = 0;
    let touchEndX = 0;

    sliderContainer.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
      stopAutoplay();
    }, { passive: true });

    sliderContainer.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      if (touchStartX - touchEndX > 50) {
        nextSlide();
      } else if (touchEndX - touchStartX > 50) {
        prevSlide();
      }
      startAutoplay();
    }, { passive: true });
  }

  startAutoplay();
}

/* ==========================================================================
   3. TESTIMONIAL SLIDER
   ========================================================================== */
function initTestimonialSlider() {
  const track = document.querySelector('.testimonial-track');
  const pages = document.querySelectorAll('.testimonial-slide-page');
  const prevBtn = document.querySelector('.testi-nav-btn.prev');
  const nextBtn = document.querySelector('.testi-nav-btn.next');
  const bullets = document.querySelectorAll('.testi-bullet');

  if (!track || !pages.length) return;

  let currentPage = 0;

  function updateTestimonials(pageIndex) {
    track.style.transform = `translateX(-${pageIndex * 100}%)`;
    bullets.forEach((b, i) => b.classList.toggle('active', i === pageIndex));
    currentPage = pageIndex;
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      let next = (currentPage + 1) % pages.length;
      updateTestimonials(next);
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      let prev = (currentPage - 1 + pages.length) % pages.length;
      updateTestimonials(prev);
    });
  }

  bullets.forEach((bullet, idx) => {
    bullet.addEventListener('click', () => updateTestimonials(idx));
  });
}

/* ==========================================================================
   4. ANIMATED KPI COUNTERS
   ========================================================================== */
function initCounters() {
  const counters = document.querySelectorAll('.metric-number');
  if (!counters.length) return;

  let animated = false;

  function countUp(el) {
    const target = parseInt(el.getAttribute('data-target'), 10) || 0;
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 1800;
    const startTime = performance.now();

    function update(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      // easeOutExpo
      const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
      const current = Math.floor(ease * target);
      el.textContent = `${prefix}${current}${suffix}`;

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        el.textContent = `${prefix}${target}${suffix}`;
      }
    }

    requestAnimationFrame(update);
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !animated) {
        animated = true;
        counters.forEach(counter => countUp(counter));
      }
    });
  }, { threshold: 0.3 });

  const metricsSection = document.querySelector('.metrics-section');
  if (metricsSection) {
    observer.observe(metricsSection);
  }
}

/* ==========================================================================
   5. MOBILE NAVIGATION & SUBMENUS
   ========================================================================== */
function initMobileNav() {
  const siteNav = document.querySelector('.site-navigation');
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const closeBtn = document.querySelector('.mobile-drawer-close');
  const navDrawer = document.querySelector('.nav-links-wrapper');
  const navItems = document.querySelectorAll('.nav-item');

  if (!toggleBtn || !navDrawer) return;

  // Backdrop overlay for mobile drawer
  let backdrop = document.querySelector('.mobile-backdrop');
  if (!backdrop) {
    backdrop = document.createElement('div');
    backdrop.className = 'mobile-backdrop';
    backdrop.style.cssText = 'position:fixed;inset:0;background:rgba(4,24,44,0.55);z-index:1040;display:none;';
    document.body.appendChild(backdrop);
  }

  function openDrawer() {
    navDrawer.classList.add('open');
    if (siteNav) siteNav.classList.add('drawer-open');
    backdrop.style.display = 'block';
    document.body.style.overflow = 'hidden';
    toggleBtn.setAttribute('aria-expanded', 'true');
  }

  function closeDrawer() {
    navDrawer.classList.remove('open');
    if (siteNav) siteNav.classList.remove('drawer-open');
    backdrop.style.display = 'none';
    document.body.style.overflow = '';
    toggleBtn.setAttribute('aria-expanded', 'false');
  }

  toggleBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    if (navDrawer.classList.contains('open')) {
      closeDrawer();
    } else {
      openDrawer();
    }
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      closeDrawer();
    });
  }

  backdrop.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && navDrawer.classList.contains('open')) {
      closeDrawer();
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 992 && navDrawer.classList.contains('open')) {
      closeDrawer();
    }
  });

  // Accordion for mobile submenus (always bound so viewport resizes work too)
  navItems.forEach(item => {
    const dropdown = item.querySelector('.nav-dropdown');
    const trigger = item.querySelector('.nav-link-btn');

    if (dropdown && trigger) {
      trigger.addEventListener('click', (e) => {
        if (window.innerWidth <= 992) {
          e.preventDefault();
          const isOpen = item.classList.toggle('open');
          trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
      });
    } else if (trigger) {
      trigger.addEventListener('click', () => {
        if (window.innerWidth <= 992) {
          closeDrawer();
        }
      });
    }
  });

  navDrawer.querySelectorAll('.dropdown-item-link').forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth <= 992) {
        closeDrawer();
      }
    });
  });
}

/* ==========================================================================
   6. BACK TO TOP BUTTON
   ========================================================================== */
function initBackToTop() {
  const btn = document.querySelector('.back-to-top-btn');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 350) {
      btn.classList.add('visible');
    } else {
      btn.classList.remove('visible');
    }
  }, { passive: true });

  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

/* ==========================================================================
   7. QUICK SEARCH MODAL
   ========================================================================== */
function initSearchModal() {
  const searchTriggers = document.querySelectorAll('.trigger-search-modal');
  const modal = document.getElementById('searchModal');
  const closeBtn = document.querySelector('#searchModal .modal-close-btn');
  const searchInput = document.getElementById('siteSearchInput');
  const resultsContainer = document.getElementById('searchResults');

  if (!modal) return;

  const searchableData = [
    { title: 'Faculty Directory & Academic Mentors', cat: 'People', url: 'faculty.html', desc: 'Distinguished doctorates, professors & researchers in Computer Engineering at PCCOE.' },
    { title: "HOD's Desk - Dr. Sonali Patil", cat: 'About Us', url: 'hod-desk.html', desc: 'Message from Head of the Department on academic excellence & research vision.' },
    { title: 'About Department of Computer Engineering', cat: 'About Us', url: 'about.html', desc: 'Department overview, Vision, Mission, PEOs, POs, and PSOs.' },
    { title: 'Board of Studies (BOS)', cat: 'About Us', url: 'bos.html', desc: 'Curriculum governance committee and Minutes of Meeting (MoM) records.' },
    { title: 'Department Advisory Board (DAB)', cat: 'About Us', url: 'dab.html', desc: '16-member advisory council shaping strategic direction and industry alignment.' },
    { title: 'B.Tech in Computer Engineering', cat: 'Academics', url: 'B-tech-comp.html', desc: '4-Year Undergraduate Program with intake of 240 students, NBA Tier-1 accredited.' },
    { title: 'M.Tech in Computer Engineering', cat: 'Academics', url: 'm-tech-about.html', desc: '2-Year PG Program with intake of 18, specializing in AI, Data Science & Advanced Computing.' },
    { title: 'Ph.D. Research Center', cat: 'Research', url: 'phd-Coordinators-desk.html', desc: 'Recognized Research Center under Savitribai Phule Pune University.' },
    { title: 'Placements & Highest Package', cat: 'Industry', url: 'placements.html', desc: 'Over 90% placement rate, ₹61 LPA top package, Tier-1 MNC recruiters.' },
    { title: 'ACM & ACM-W Student Chapters', cat: 'Student Corner', url: 'sdw-chapters.html', desc: 'Best Outstanding Website & Community Service award-winning chapters.' },
    { title: 'Syllabus & Course Structure', cat: 'Student Corner', url: 'syllabus.html', desc: 'Updated Autonomous SPPU Curriculum for FY, SY, TY, Final Year B.Tech.' },
    { title: 'Admission Enquiry 2026-27', cat: 'Admissions', url: 'https://forms.zohopublic.in/dmteampcco1/form/PCETForm/formperma/tYvqjs2MVyQV3phz1vyaomCABN2zsmOV12BKDcKD3ck', desc: 'Apply online for B.Tech, M.Tech and International admissions.' },
    { title: 'Virtual Campus Tour', cat: 'Campus', url: 'https://youtu.be/FKXRu9yoPh4?si=AE0EdyGJeF9-SLi-', desc: 'Take a virtual 360 walk through PCCOE campus, labs, library & computing facilities.' }
  ];

  function openSearch() {
    modal.classList.add('active');
    setTimeout(() => searchInput && searchInput.focus(), 100);
    renderResults(searchableData.slice(0, 5));
  }

  function closeSearch() {
    modal.classList.remove('active');
  }

  searchTriggers.forEach(btn => btn.addEventListener('click', openSearch));
  if (closeBtn) closeBtn.addEventListener('click', closeSearch);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeSearch();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('active')) closeSearch();
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      openSearch();
    }
  });

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      const q = e.target.value.toLowerCase().trim();
      if (!q) {
        renderResults(searchableData.slice(0, 5));
        return;
      }
      const filtered = searchableData.filter(item => 
        item.title.toLowerCase().includes(q) || 
        item.cat.toLowerCase().includes(q) || 
        item.desc.toLowerCase().includes(q)
      );
      renderResults(filtered);
    });
  }

  function renderResults(list) {
    if (!resultsContainer) return;
    if (!list.length) {
      resultsContainer.innerHTML = '<p style="text-align:center;color:#64748b;padding:20px;">No matching results found. Try another query.</p>';
      return;
    }
    resultsContainer.innerHTML = list.map(item => `
      <div style="padding:12px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;transition:background 0.2s;" onmouseover="this.style.background='#fdfaf0'" onmouseout="this.style.background='transparent'">
        <div>
          <span style="font-size:0.7rem;font-weight:800;color:#071c33;background:#fef7e7;border:1px solid #d4af37;padding:2px 8px;border-radius:4px;text-transform:uppercase;">${item.cat}</span>
          <h5 style="margin:4px 0 2px;font-size:0.95rem;font-weight:700;"><a href="${item.url}" target="_blank" style="color:#071c33;">${item.title}</a></h5>
          <p style="font-size:0.785rem;color:#64748b;margin:0;">${item.desc}</p>
        </div>
        <a href="${item.url}" target="_blank" style="font-size:0.8rem;color:#071c33;font-weight:700;white-space:nowrap;padding:4px 12px;background:#fef7e7;border:1px solid #d4af37;border-radius:4px;">Visit &rarr;</a>
      </div>
    `).join('');
  }
}

/* ==========================================================================
   8. ACCESSIBILITY CONTROLS
   ========================================================================== */
function initAccessibility() {
  const fontInc = document.getElementById('fontIncrease');
  const fontDec = document.getElementById('fontDecrease');
  const fontReset = document.getElementById('fontReset');
  const contrastToggle = document.getElementById('contrastToggle');

  const MIN_SCALE = 86;
  const MAX_SCALE = 121;
  const STEP = 7;

  let currentScale = parseInt(localStorage.getItem('pccoeFontScale') || '100', 10);
  if (Number.isNaN(currentScale) || currentScale < MIN_SCALE || currentScale > MAX_SCALE) {
    currentScale = 100;
  }

  function applyScale(scale) {
    currentScale = Math.min(MAX_SCALE, Math.max(MIN_SCALE, scale));
    document.documentElement.style.fontSize = currentScale === 100 ? '' : `${currentScale}%`;
    localStorage.setItem('pccoeFontScale', String(currentScale));
  }

  function applyContrast(enabled) {
    document.body.classList.toggle('contrast-high', enabled);
    if (contrastToggle) {
      contrastToggle.classList.toggle('active', enabled);
      contrastToggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
    }
    localStorage.setItem('pccoeContrastHigh', enabled ? '1' : '0');
  }

  applyScale(currentScale);
  applyContrast(localStorage.getItem('pccoeContrastHigh') === '1');

  if (fontInc) {
    fontInc.addEventListener('click', () => applyScale(currentScale + STEP));
  }

  if (fontDec) {
    fontDec.addEventListener('click', () => applyScale(currentScale - STEP));
  }

  if (fontReset) {
    fontReset.addEventListener('click', () => {
      applyScale(100);
      applyContrast(false);
    });
  }

  if (contrastToggle) {
    contrastToggle.addEventListener('click', () => {
      applyContrast(!document.body.classList.contains('contrast-high'));
    });
  }
}

/* ==========================================================================
   9. IMAGE FALLBACKS
   ========================================================================== */
function initImageFallbacks() {
  const images = document.querySelectorAll('img');
  images.forEach(img => {
    img.addEventListener('error', function() {
      if (this.dataset.fallbackApplied) return;
      this.dataset.fallbackApplied = 'true';
      // If an image fails to load, gracefully provide a styled SVG placeholder
      const altText = this.alt || 'PCCOE Computer Dept';
      this.src = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"><rect fill="%23092540" width="100%" height="100%"/><text fill="%23ffffff" x="50%" y="45%" font-family="sans-serif" font-weight="bold" font-size="18" text-anchor="middle">PCCOE Computer Engg</text><text fill="%230098db" x="50%" y="60%" font-family="sans-serif" font-size="13" text-anchor="middle">${encodeURIComponent(altText)}</text></svg>`;
    });
  });
}

/* ==========================================================================
   10. SEAMLESS PAGE TRANSITIONS
   ========================================================================== */
function initPageTransitions() {
  const content = document.querySelector('main') || document.querySelector('.page-content-wrapper') || document.querySelector('.homepage-content-wrapper');

  // Intercept internal page link clicks for silky smooth transition
  document.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (!link) return;

    const href = link.getAttribute('href');
    const target = link.getAttribute('target');

    // Skip if hash link on same page, tel, mailto, javascript, external, or target blank
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:') || target === '_blank') {
      return;
    }

    // Only handle internal relative links (e.g. 'index.html', 'about.html', 'hod-desk.html', './')
    const isInternal = !href.startsWith('http://') && !href.startsWith('https://') && !href.startsWith('//');
    if (!isInternal) return;

    // Avoid transitions on same-page clicks with hashes
    const currentPath = window.location.pathname.split('/').pop() || 'index.html';
    const targetPath = href.split('#')[0].split('?')[0].split('/').pop() || 'index.html';
    if (currentPath === targetPath && href.includes('#')) {
      return; // Handled by hash scroll
    }

    // Native view transition
    if (document.startViewTransition) {
      // Modern Chromium supports navigation: auto view-transitions natively
      return;
    }

    // Fallback animation
    e.preventDefault();
    if (content) {
      content.classList.add('page-transitioning');
    }
    setTimeout(() => {
      window.location.href = href;
    }, 180);
  });
}

/* ==========================================================================
   11. REUSABLE DIRECTORY ACCORDION & SEARCH HELPERS (window.PCCOE_UI)
   ========================================================================== */
window.PCCOE_UI = {
  bindAccordion(containerSelector, expandBtnSelector, collapseBtnSelector) {
    const container = document.querySelector(containerSelector);
    if (!container) return;

    container.addEventListener('click', (e) => {
      const btn = e.target.closest('.faculty-accordion-header');
      if (!btn || btn.dataset.accordionBound) return;
      const item = btn.closest('.faculty-accordion-item');
      if (!item) return;
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    const expandBtn = expandBtnSelector ? document.querySelector(expandBtnSelector) : null;
    const collapseBtn = collapseBtnSelector ? document.querySelector(collapseBtnSelector) : null;

    if (expandBtn) {
      expandBtn.addEventListener('click', () => {
        container.querySelectorAll('.faculty-accordion-item').forEach(item => {
          item.classList.add('open');
          const btn = item.querySelector('.faculty-accordion-header');
          if (btn) btn.setAttribute('aria-expanded', 'true');
        });
      });
    }

    if (collapseBtn) {
      collapseBtn.addEventListener('click', () => {
        container.querySelectorAll('.faculty-accordion-item').forEach(item => {
          item.classList.remove('open');
          const btn = item.querySelector('.faculty-accordion-header');
          if (btn) btn.setAttribute('aria-expanded', 'false');
        });
      });
    }
  },

  bindSearchFilter({ inputSelector, itemSelector, emptySelector, countSelector, totalLabel = 'Items' }) {
    const input = document.querySelector(inputSelector);
    if (!input) return;
    const items = Array.from(document.querySelectorAll(itemSelector));
    const emptyEl = emptySelector ? document.querySelector(emptySelector) : null;
    const countEl = countSelector ? document.querySelector(countSelector) : null;

    input.addEventListener('input', () => {
      const q = input.value.toLowerCase().trim();
      let visible = 0;
      items.forEach(el => {
        const match = !q || el.textContent.toLowerCase().includes(q);
        el.style.display = match ? '' : 'none';
        if (match) visible++;
      });
      if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
      if (countEl) countEl.innerHTML = `Showing <span class="text-primary fw-bold">${visible}</span> of ${items.length} ${totalLabel}`;
    });
  }
};
