/**
 * Shared PCCOE page shell loader.
 * Header, navigation, footer, back-to-top and search dialog live in partials/.
 */
(function () {
  var scriptUrl = document.currentScript && document.currentScript.src;
  var siteRoot = new URL('../../', scriptUrl || window.location.href);

  async function loadPartial(selector, file) {
    var slots = Array.from(document.querySelectorAll(selector));
    if (!slots.length) return;

    var response = await fetch(new URL(file, siteRoot), { cache: 'no-store' });
    if (!response.ok) throw new Error('Could not load ' + file + ': ' + response.status);
    var html = await response.text();
    slots.forEach(function (slot) { slot.innerHTML = html; });
  }

  function setActiveNavigation() {
    var pathname = window.location.pathname;
    var currentPage = decodeURIComponent(pathname.split('/').filter(Boolean).pop() || 'index.html').toLowerCase();
    var aliases = {
      'm-tech-coordinators-desk.html': 'm-tech-about.html',
      'm-tech-faculty.html': 'm-tech-about.html',
      'm-tech-academic.html': 'm-tech-about.html',
      'm-tech-research-dev.html': 'm-tech-about.html',
      'm-tech-industry.html': 'm-tech-about.html',
      'm-tech-activitie.html': 'm-tech-about.html',
      'm-tech-alumini.html': 'm-tech-about.html',
      'computer-phd.html': 'phd-coordinators-desk.html',
      'phd-scholar-detail.html': 'phd-coordinators-desk.html'
    };
    var activePage = aliases[currentPage] || currentPage;
    var links = Array.from(document.querySelectorAll('.site-navigation a.nav-link-btn, .site-navigation a.dropdown-item-link'));

    links.forEach(function (link) {
      var href = link.getAttribute('href');
      if (!href || href === '#') return;

      var linkUrl;
      try { linkUrl = new URL(href, window.location.href); } catch (_) { return; }
      if (linkUrl.origin !== window.location.origin) return;

      var linkPage = decodeURIComponent(linkUrl.pathname.split('/').filter(Boolean).pop() || 'index.html').toLowerCase();
      var matches = linkPage === activePage || (currentPage === 'index.html' && href === './');
      if (!matches) return;

      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
      var navItem = link.closest('.nav-item');
      if (navItem) navItem.classList.add('active');
    });
  }

  Promise.all([
    loadPartial('[data-pccoe-header]', 'partials/site-header.html'),
    loadPartial('[data-pccoe-video]', 'partials/video-card.html'),
    loadPartial('[data-pccoe-footer]', 'partials/site-footer.html')
  ]).then(function () {
    setActiveNavigation();
    document.dispatchEvent(new CustomEvent('pccoe:site-shell-ready'));
  }).catch(function (error) {
    console.error('PCCOE shared components failed to load.', error);
  });
})();