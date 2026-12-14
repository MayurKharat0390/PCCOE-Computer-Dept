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

  var SIDEBAR_SECTIONS = {
    about: {
      title: 'About Us',
      icon: 'fa-building-columns',
      items: [
        { href: 'about.html', label: 'About Department', icon: 'fa-circle-info' },
        { href: 'hod-desk.html', label: 'HOD Desk', icon: 'fa-user-tie' },
        { href: 'bos.html', label: 'Board of Studies', icon: 'fa-users' },
        { href: 'dab.html', label: 'Department Advisory Board', icon: 'fa-handshake' }
      ]
    },
    people: {
      title: 'People',
      icon: 'fa-users',
      items: [
        { href: 'faculty.html', label: 'Faculty Profile', icon: 'fa-chalkboard-user', badge: '53' },
        { href: 'professor-of-practice.html', label: 'Professor of Practice', icon: 'fa-user-tie', badge: '3' },
        { href: 'admin-staff-profile.html', label: 'Admin Staff Profile', icon: 'fa-id-badge', badge: '19' },
        { href: 'staff-sat-index.html', label: 'Staff Satisfaction Index', icon: 'fa-chart-line', badge: '88.13' }
      ]
    },
    fdw: {
      title: 'FDW',
      icon: 'fa-chalkboard-user',
      items: [
        { href: 'fdw-coordinators-desk.html', label: 'Coordinator\u2019s Desk', icon: 'fa-user-tie' },
        { href: 'fdp-organized.html', label: 'FDP Organized', icon: 'fa-calendar-check' },
        { href: 'fdp-attended.html', label: 'FDP Attended', icon: 'fa-certificate' }
      ]
    },
    achievements: {
      title: 'Achievements',
      icon: 'fa-trophy',
      items: [
        { href: 'faculty-awards.html', label: 'Faculty Achievements', icon: 'fa-award', badge: '17' },
        { href: 'sdw-student-achievements.html', label: 'Student Achievements', icon: 'fa-user-graduate', badge: '11' },
        { href: 'sdw-awards.html', label: 'SDW Awards', icon: 'fa-medal', badge: '8' }
      ]
    }
  };

  function renderSidebars() {
    var pathname = window.location.pathname;
    var currentPage = decodeURIComponent(pathname.split('/').filter(Boolean).pop() || 'index.html').toLowerCase();

    document.querySelectorAll('[data-pccoe-sidebar]').forEach(function (slot) {
      var key = (slot.getAttribute('data-pccoe-sidebar') || '').toLowerCase();
      var section = SIDEBAR_SECTIONS[key];
      if (!section) return;

      var itemsHtml = section.items.map(function (item) {
        var isActive = item.href.toLowerCase() === currentPage;
        var activeCls = isActive ? ' active' : '';
        var iconCls = isActive ? ' text-warning' : '';
        var ariaCurrent = isActive ? ' aria-current="page"' : '';
        var badgeHtml = item.badge
          ? '<span class="badge ' + (isActive ? 'bg-warning text-dark' : 'bg-light text-dark border') + ' rounded-pill">' + item.badge + '</span>'
          : '';
        return '<a href="' + item.href + '" class="list-group-item list-group-item-action' + activeCls + ' d-flex justify-content-between align-items-center"' + ariaCurrent + '>' +
          '<span><i class="fa-solid ' + item.icon + ' me-2' + iconCls + '"></i> ' + item.label + '</span>' +
          badgeHtml +
          '</a>';
      }).join('');

      slot.innerHTML =
        '<div class="card shadow-sm border-0 mb-4 overflow-hidden">' +
          '<h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">' +
            '<i class="fa-solid ' + section.icon + '"></i> <b>' + section.title + '</b>' +
          '</h6>' +
          '<div class="list-group list-group-flush">' + itemsHtml + '</div>' +
        '</div>';
    });
  }

  renderSidebars();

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