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
    academics: {
      title: 'Academics',
      icon: 'fa-graduation-cap',
      items: [
        { href: 'academic-coordinators-desk.html', label: 'Academic Coordinator Desk', icon: 'fa-user-tie' },
        { href: 'B-tech-comp.html', label: 'B.Tech Computer Engineering', icon: 'fa-laptop-code' },
        { href: 'm-tech-about.html', label: 'M.Tech Computer Engineering', icon: 'fa-microchip' },
        { href: 'phd-Coordinators-desk.html', label: 'PhD', icon: 'fa-user-graduate' },
        { href: 'co-teaching.html', label: 'Co-Teaching', icon: 'fa-chalkboard-user' },
        { href: 'infrastructure.html', label: 'Infrastructure', icon: 'fa-building' }
      ]
    },
    mtech: {
      title: 'M.Tech Computer Engineering',
      icon: 'fa-microchip',
      items: [
        { href: 'm-tech-Coordinators-desk.html', label: "Coordinator's Desk", icon: 'fa-user-tie' },
        { href: 'm-tech-about.html', label: 'About M.Tech. Computer', icon: 'fa-circle-info', badge: 'PG' },
        { href: 'm-tech-faculty.html', label: 'Faculty & Staff', icon: 'fa-users' },
        { href: 'm-tech-academic.html', label: 'Academics', icon: 'fa-book-open' },
        { href: 'm-tech-research-dev.html', label: 'Research And Development', icon: 'fa-flask' },
        { href: 'm-tech-industry.html', label: 'Industry Institute Interaction', icon: 'fa-handshake' },
        { href: 'm-tech-activitie.html', label: 'Activities', icon: 'fa-calendar-days' },
        { href: 'm-tech-alumini.html', label: 'Alumni', icon: 'fa-user-graduate' }
      ]
    },
    research: {
      title: 'Research',
      icon: 'fa-flask',
      items: [
        { href: 'research-area-sigs.html', label: 'Research Coordinator Desk', icon: 'fa-user-tie' },
        { href: 'publication.html', label: 'Publication', icon: 'fa-book' },
        { href: 'intellectual-property-rights.html', label: 'Intellectual Property Rights', icon: 'fa-lightbulb' },
        { href: 'research-funding.html', label: 'Research Funding', icon: 'fa-coins' },
        { href: 'consultancy-sponsored-projects.html', label: 'Consultancy / Sponsored Projects', icon: 'fa-briefcase' }
      ]
    },
    student: {
      title: 'Student Corner',
      icon: 'fa-user-graduate',
      items: [
        { href: 'syllabus.html', label: 'Syllabus', icon: 'fa-book-open' },
        { href: 'timetable-examinations.html', label: 'Examination', icon: 'fa-file-lines' },
        { href: 'timetable.html', label: 'Timetable', icon: 'fa-calendar-week' },
        { href: 'academic-calender.html', label: 'Academic Calendar', icon: 'fa-calendar-days' },
        { href: 'stud-sat-index.html', label: 'Student Satisfaction Index', icon: 'fa-chart-line' }
      ]
    },
    industry: {
      title: 'Industry Interaction',
      icon: 'fa-handshake',
      items: [
        { href: 'iii-coordinator.html', label: 'III Coordinator', icon: 'fa-user-tie' },
        { href: 'placements.html', label: 'Placements', icon: 'fa-briefcase' },
        { href: 'top-placement.html', label: 'Top Placements 2026', icon: 'fa-award' },
        { href: 'internships.html', label: 'Internships', icon: 'fa-laptop-code' },
        { href: 'mou.html', label: 'Industry Association', icon: 'fa-building' },
        { href: 'industrial.html', label: 'Industrial Visits', icon: 'fa-industry' },
        { href: 'alumni.html', label: 'Alumni', icon: 'fa-user-graduate' }
      ]
    },
    sdw: {
      title: 'SDW',
      icon: 'fa-people-group',
      items: [
        { href: 'sdw-coordinators-desk.html', label: 'SDW Coordinator\u2019s Desk', icon: 'fa-user-tie' },
        { href: 'sdw-chapters.html', label: 'Professional Student Chapters', icon: 'fa-users' },
        { href: 'sdw-higher-studies.html', label: 'Higher Studies', icon: 'fa-graduation-cap' },
        { href: 'sdw-student-activities.html', label: 'Co-Curricular Activities', icon: 'fa-trophy' },
        { href: 'sdw-extra-curricular-activities.html', label: 'Extra Curricular Activities', icon: 'fa-masks-theater' },
        { href: 'sdw-isr-nss-cell.html', label: 'NSS-ISR Cell', icon: 'fa-hand-holding-heart' },
        { href: 'sdw-student-welfare.html', label: 'Student Welfare', icon: 'fa-heart' },
        { href: 'sdw-magazines.html', label: 'Magazines', icon: 'fa-newspaper' }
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