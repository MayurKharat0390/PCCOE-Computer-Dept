/**
 * Shared PCCOE page shell loader.
 * Header, navigation, footer, back-to-top and search dialog live in partials/.
 */
(function () {
  var baseAttrEl = document.querySelector('[data-pccoe-base]');
  var basePath = baseAttrEl ? baseAttrEl.getAttribute('data-pccoe-base') : '';
  var siteRoot = new URL(basePath || './', window.location.href);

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

  function markActiveSidebarLinks(container, currentPage) {
    container.querySelectorAll('a.list-group-item, .sidebar-nav-item a').forEach(function (a) {
      var href = (a.getAttribute('href') || '').split('#')[0].split('/').pop().toLowerCase();
      if (href && href === currentPage) {
        a.classList.add('active');
        a.setAttribute('aria-current', 'page');
        var item = a.closest('.sidebar-nav-item');
        if (item) item.classList.add('active');
      }
    });
  }

  async function loadSidebars() {
    var slots = Array.from(document.querySelectorAll('[data-pccoe-sidebar]'));
    if (!slots.length) return;

    var pathname = window.location.pathname;
    var currentPage = decodeURIComponent(pathname.split('/').filter(Boolean).pop() || 'index.html').toLowerCase();

    var aliases = {
      about: 'about us',
      student: 'student corner',
      industry: 'industry interaction',
      'placement and internships': 'placement & internships',
      placement: 'placement & internships'
    };

    var navItems = Array.from(document.querySelectorAll('.site-navigation .nav-item'));

    await Promise.all(slots.map(async function (slot) {
      var rawKey = (slot.getAttribute('data-pccoe-sidebar') || '').toLowerCase().trim();
      var targetName = aliases[rawKey] || rawKey;

      // 1. Try matching a top-level dropdown in partials/site-header.html
      var matchedItem = navItems.find(function (item) {
        var btn = item.querySelector('.nav-link-btn');
        var dropdown = item.querySelector('.nav-dropdown');
        if (!btn || !dropdown) return false;
        return btn.textContent.trim().toLowerCase() === targetName;
      });

      if (matchedItem) {
        var titleText = matchedItem.querySelector('.nav-link-btn').textContent.trim();
        var links = Array.from(matchedItem.querySelectorAll('.dropdown-item-link'));
        var linksHtml = links.map(function (link) {
          var href = link.getAttribute('href') || '#';
          var label = link.textContent.trim();
          return '<a href="' + href + '" class="list-group-item list-group-item-action">' +
            '<i class="fa-solid fa-angle-right me-2"></i> ' + label +
            '</a>';
        }).join('');

        slot.innerHTML =
          '<div class="card shadow-sm border-0 mb-4 overflow-hidden">' +
            '<h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">' +
              '<i class="fa-solid fa-compass"></i> <b>' + titleText + '</b>' +
            '</h6>' +
            '<div class="list-group list-group-flush">' + linksHtml + '</div>' +
          '</div>';
        markActiveSidebarLinks(slot, currentPage);
        return;
      }

      // 2. Fallback for sub-sections not in top navbar (e.g. partials/sidebar-mtech.html)
      var partialPath = 'partials/sidebar-' + rawKey + '.html';
      try {
        var resp = await fetch(new URL(partialPath, siteRoot), { cache: 'no-store' });
        if (!resp.ok) return;
        slot.innerHTML = await resp.text();
        markActiveSidebarLinks(slot, currentPage);
      } catch (_) {}
    }));
  }

  Promise.all([
    loadPartial('[data-pccoe-header]', 'partials/site-header.html'),
    loadPartial('[data-pccoe-video]', 'partials/video-card.html'),
    loadPartial('[data-pccoe-footer]', 'partials/site-footer.html')
  ]).then(function () {
    setActiveNavigation();
    var pathname = window.location.pathname;
    var currentPage = decodeURIComponent(pathname.split('/').filter(Boolean).pop() || 'index.html').toLowerCase();
    document.querySelectorAll('.sidebar-wrapper, aside').forEach(function (sb) {
      markActiveSidebarLinks(sb, currentPage);
    });
    return loadSidebars();
  }).then(function () {
    document.dispatchEvent(new CustomEvent('pccoe:site-shell-ready'));
  }).catch(function (error) {
    console.error('PCCOE shared components failed to load.', error);
  });
})();