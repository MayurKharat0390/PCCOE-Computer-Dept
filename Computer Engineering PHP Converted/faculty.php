<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="same-origin" name="view-transition"/>
<title>Computer Engineering Faculty Profiles | PCCOE Pune</title>
<meta content="Meet the experienced and highly qualified faculty of the Computer Engineering department at PCCOE Pune. Explore profiles of our professors, research expertise, publications, and teaching staff." name="description"/>
<meta content="PCCOE computer faculty, computer engineering professors Pune, PCCOE faculty profiles, Pimpri Chinchwad College of Engineering staff, engineering college faculty, teaching staff computer engineering, assistant professor computer science, PCCOE academic staff, meet the faculty, engineering expert Pune" name="keywords"/>
<meta content="PCCOE Department of Computer Engineering" name="author"/>
<!-- Open Graph Meta Tags -->
<meta content="Computer Engineering Faculty Profiles | PCCOE Pune" property="og:title"/>
<meta content="Explore profiles, research specializations, personal websites, and Google Scholar records of our 50+ faculty mentors and teaching assistants." property="og:description"/>
<meta content="website" property="og:type"/>
<meta content="https://computer.pccoepune.com/faculty.html" property="og:url"/>
<meta content="https://computer.pccoepune.com/assets/images/banner/sized_banner/computer-department-faculty-photo.webp" property="og:image"/>
<!-- Favicon -->
<link href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png" rel="icon" sizes="32x32" type="image/png" />
<!-- Google Fonts: Outfit & Plus Jakarta Sans -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Font Awesome 6 Icons -->
<link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" referrerpolicy="no-referrer" rel="stylesheet">
<!-- Bootstrap 5.3.3 CSS -->
<link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" rel="stylesheet"/>
<!-- Core Design System Stylesheet -->
<!-- Shared Design System & Component Styles (assets/css/style.css) -->
<link href="../assets/css/style.css?v=20261216-rwd" rel="stylesheet"/>
</link></head>
<body>
<!-- ==========================================================================
       1. TOP UTILITY STRIP (Contacts, Socials, Direct Admissions & Accessibility)
       ========================================================================== -->
<?php require __DIR__ . '/partials/site-header.php'; ?>
<!-- ==========================================================================
       4. PAGE HEADER BANNER (Breadcrumb & Title)
       ========================================================================== -->
<!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav aria-label="Breadcrumbs" class="breadcrumbs-nav">
<a href="./"><i class="fa-solid fa-house"></i> Home</a>
<i class="fa-solid fa-chevron-right"></i>
<span>People</span>
<i class="fa-solid fa-chevron-right"></i>
<span class="current-page">Faculty Profile</span>
</nav>
<h1 class="page-title">Faculty Profiles &amp; Research Expertise</h1>
<p class="page-subtitle">
        Meet our experienced and highly qualified faculty pool comprising doctorates, professors, and teaching assistants steering academic excellence, patents, and research in Computer Engineering at PCCOE Pune.
      </p>
</div>
</section>
<!-- ==========================================================================
       5. MAIN CONTENT WITH SIDEBAR (Bootstrap 5 Grid System)
       ========================================================================== -->
<!-- Main Page Content Container (Bootstrap 5 Grid) -->
<main class="container py-4" id="main-content">
<div class="row g-4">
<!-- Left Sidebar: People Navigation & PCCOE Virtual Tour Video (col-lg-3 col-md-4) -->
<aside aria-label="People Directory Navigation" class="col-12 col-lg-3 col-md-4">
<div>
<!-- People Navigation Card -->
<?php $sidebarSection = 'people'; require __DIR__ . '/partials/sidebar.php'; ?>
<!-- PCCOE Virtual Tour Video Card -->
<?php require __DIR__ . '/partials/video-card.php'; ?>
</div>
</aside>
<!-- Right Main Content Area (col-lg-9 col-md-8) -->
<div class="col-12 col-lg-9 col-md-8">
<!-- Faculty Profile Main Card -->
<div class="card shadow-sm border-0 mb-4 overflow-hidden">
<h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 d-flex align-items-center justify-content-between">
<span><b>FACULTY PROFILE</b></span>
<span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
              Showing <span id="visibleCount">53</span> of <span id="totalCount">53</span>
</span>
</h6>
<div class="card-body p-4">
<!-- Search Input (legacy id="myinput") -->
<div class="input-group mb-3 shadow-sm" role="search">
<span class="input-group-text bg-white border-end-0 text-muted">
<i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
</span>
<input aria-label="Search Faculty by Name, Area of Interest, or Role" class="form-control border-start-0 ps-0" id="myinput" placeholder="Search Faculty by Name, Area of Interest, or Role..." type="search"/>
<button aria-label="Clear search" class="btn btn-outline-secondary border-start-0" id="clearFacultySearch" style="display: none;" type="button">
<i class="fa-solid fa-xmark" aria-hidden="true"></i>
</button>
</div>
<!-- Category Filter Pills & View Switcher Bar -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
<div class="d-flex flex-wrap align-items-center gap-2" id="categoryFilterWrap">
<button class="filter-pill active" data-category="all">
                  All Faculty <span class="pill-count">53</span>
</button>
<button class="filter-pill" data-category="leadership">
                  Professors &amp; Leadership <span class="pill-count">4</span>
</button>
<button class="filter-pill" data-category="associate">
                  Associate Professors <span class="pill-count">6</span>
</button>
<button class="filter-pill" data-category="assistant">
                  Assistant Professors <span class="pill-count">40</span>
</button>
<button class="filter-pill" data-category="ta">
                  Teaching Assistants <span class="pill-count">3</span>
</button>
</div>
<!-- View Switcher & Actions -->
<div class="d-flex align-items-center gap-2">
<div aria-label="View Switcher" class="btn-group btn-group-sm" role="group">
<button class="btn btn-outline-primary active" id="btnAccordionView" title="Accordion View" type="button">
<i class="fa-solid fa-bars-staggered"></i> Accordion
                  </button>
<button class="btn btn-outline-primary" id="btnGridView" title="Grid View" type="button">
<i class="fa-solid fa-grip"></i> Grid
                  </button>
<button class="btn btn-outline-primary" id="btnTableView" title="Table View" type="button">
<i class="fa-solid fa-table-list"></i> Table
                  </button>
</div>
<button class="btn btn-link btn-sm text-decoration-none p-0 ms-2 text-primary fw-semibold" id="expandAllBtn">
<i class="fa-solid fa-angles-down"></i> Expand
                </button>
<button class="btn btn-link btn-sm text-decoration-none p-0 text-primary fw-semibold" id="collapseAllBtn">
<i class="fa-solid fa-angles-up"></i> Collapse
                </button>
<button class="btn btn-link btn-sm text-decoration-none p-0 text-danger fw-semibold" id="resetFiltersBtn" style="display: none;">
<i class="fa-solid fa-rotate-left"></i> Reset
                </button>
</div>
</div>
<!-- Empty State / Not Found -->
<h3 class="text-danger my-5 text-center" id="para" style="display: none;">
<i class="fa-solid fa-circle-exclamation me-2"></i> Faculty Member Not Found
            </h3>
<!-- 1. ACCORDION VIEW CONTAINER -->
<div class="faculty-accordion-container" id="accordionExample" style="min-height: 50vh;"></div>
<!-- 2. GRID VIEW CONTAINER -->
<div class="faculty-cards-grid" id="facultyCardsGrid" style="display: none;"></div>
<!-- 3. TABLE VIEW CONTAINER -->
<div class="table-responsive faculty-table-wrap" id="facultyTableWrap" style="display: none;">
<table class="table table-hover align-middle mb-0" id="facultyDataTable">
<thead class="table-light">
<tr>
<th class="text-center" style="width: 50px;">#</th>
<th>Faculty Member</th>
<th>Designation</th>
<th>Qualifications</th>
<th>Experience</th>
<th>Area of Interest</th>
<th class="text-center">Profiles</th>
</tr>
</thead>
<tbody id="facultyTableBody"></tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</main>
<!-- ==========================================================================
       6. MASTER COMPACT FOOTER (Bootstrap 5 4-Column Grid + Live Counter)
       ========================================================================== -->
<?php require __DIR__ . '/partials/site-footer.php'; ?>
<script crossorigin="anonymous" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom Portal Scripts -->

<script src="../assets/js/main.js"></script>
<!-- Authentic PCCOE Faculty Dataset -->
<script src="data/faculty-data.js"></script>
<!-- Complete Interactive Faculty Controller -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
      const data = typeof pccoeFacultyData !== 'undefined' ? pccoeFacultyData : [];
      
      const accordionContainer = document.getElementById('accordionExample');
      const gridContainer = document.getElementById('facultyCardsGrid');
      const tableBody = document.getElementById('facultyTableBody');
      const tableWrap = document.getElementById('facultyTableWrap');
      const notFoundAlert = document.getElementById('para');
      const searchInput = document.getElementById('myinput');
      const clearSearchBtn = document.getElementById('clearFacultySearch');
      const categoryPills = document.querySelectorAll('#categoryFilterWrap .filter-pill');
      const visibleCountEl = document.getElementById('visibleCount');
      const totalCountEl = document.getElementById('totalCount');
      const resetFiltersBtn = document.getElementById('resetFiltersBtn');
      const emptyStateResetBtn = document.getElementById('emptyStateResetBtn');
      const expandAllBtn = document.getElementById('expandAllBtn');
      const collapseAllBtn = document.getElementById('collapseAllBtn');

      let currentView = 'accordion';
      let activeCategory = 'all';
      let searchText = '';

      if (totalCountEl) totalCountEl.textContent = data.length;

      // 1. RENDER ACCORDION VIEW
      function renderAccordion(list) {
        if (!accordionContainer) return;
        accordionContainer.innerHTML = '';

        list.forEach((f, idx) => {
          const item = document.createElement('div');
          item.className = 'faculty-accordion-item';
          item.dataset.id = f.id;
          item.dataset.category = f.category;

          const isLeadership = f.category === 'leadership';
          const isTA = f.category === 'ta';
          const badgeClass = isLeadership ? 'leadership' : (isTA ? 'ta' : '');

          const personalWebBtn = f.p_web ? `
            <p style="margin: 8px 0 0;">
              <a href="${f.p_web}" class="btn-personal-web" target="_blank" rel="noopener noreferrer">
                <i class="fa-solid fa-globe"></i> Personal Website
              </a>
            </p>` : '';

          const scopusBtn = f.scopus ? `
            <a href="${f.scopus}" target="_blank" rel="noopener noreferrer" class="badge-scopus" title="Scopus Author ID">
              <i class="fa-solid fa-graduation-cap"></i> Scopus Profile
            </a>` : '';

          const scholarBtn = f.googlescholar ? `
            <a href="${f.googlescholar}" target="_blank" rel="noopener noreferrer" class="badge-scholar" title="Google Scholar Profile">
              <i class="fa-brands fa-google-scholar"></i> Google Scholar
            </a>` : '';

          const wosBtn = f.wos ? `
            <a href="${f.wos}" target="_blank" rel="noopener noreferrer" class="badge-wos" title="Web of Science / Publons">
              <i class="fa-solid fa-book-journal-whills"></i> WoS Profile
            </a>` : '';

          const emailLink = f.email ? `<a href="mailto:${f.email}" style="color: var(--pccoe-navy); font-weight: 600;">${f.email}</a>` : 'N/A';

          item.innerHTML = `
            <button class="faculty-accordion-header" type="button" aria-expanded="false">
              <div class="faculty-header-left">
                <img src="${f.image}" alt="${f.name}" class="faculty-thumb-img" loading="lazy"
                  onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(f.name)}&background=035a91&color=ffffff&size=100&bold=true'">
                <div class="faculty-header-title">
                  <span>${f.title}</span>
                  <span class="faculty-header-badge ${badgeClass}">${f.designation}</span>
                </div>
              </div>
              <i class="fa-solid fa-chevron-down faculty-header-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <div class="faculty-profile-split">
                
                <!-- Left Column: Photo & Personal Website -->
                <div class="faculty-profile-left">
                  <img src="${f.image}" alt="${f.name}" class="faculty-full-photo" loading="lazy"
                    onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(f.name)}&background=035a91&color=ffffff&size=300&bold=true'">
                  <div class="faculty-left-name">${f.name}</div>
                  <div class="faculty-left-desig">${f.designation}</div>
                  ${personalWebBtn}
                </div>

                <!-- Right Column: Detail Table -->
                <div class="faculty-profile-right table-responsive">
                  <table class="faculty-detail-table">
                    <tbody>
                      <tr>
                        <th scope="row"><i class="fa-solid fa-id-badge" style="color: var(--pccoe-gold-dark); margin-right: 6px;"></i> Designation</th>
                        <td><strong>${f.designation}</strong></td>
                      </tr>
                      <tr>
                        <th scope="row"><i class="fa-solid fa-user-graduate" style="color: var(--pccoe-navy-mid); margin-right: 6px;"></i> Qualification</th>
                        <td>${f.qualification || 'N/A'}</td>
                      </tr>
                      <tr>
                        <th scope="row"><i class="fa-solid fa-atom" style="color: var(--pccoe-navy-royal); margin-right: 6px;"></i> Area of Interest</th>
                        <td>${f.aoi || 'Computer Science & Engineering'}</td>
                      </tr>
                      <tr>
                        <th scope="row"><i class="fa-solid fa-clock-rotate-left" style="color: var(--pccoe-gold-primary); margin-right: 6px;"></i> Experience</th>
                        <td><strong>${f.experience || 'Experienced Educator'}</strong></td>
                      </tr>
                      <tr>
                        <th scope="row"><i class="fa-solid fa-envelope" style="color: var(--pccoe-navy-mid); margin-right: 6px;"></i> Email Id</th>
                        <td>${emailLink}</td>
                      </tr>
                      ${(scopusBtn || scholarBtn || wosBtn) ? `
                      <tr>
                        <th scope="row"><i class="fa-solid fa-award" style="color: var(--pccoe-gold-dark); margin-right: 6px;"></i> Research Profiles</th>
                        <td>
                          <div class="faculty-scholar-badges">
                            ${scopusBtn}
                            ${scholarBtn}
                            ${wosBtn}
                          </div>
                        </td>
                      </tr>` : ''}
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          `;
          accordionContainer.appendChild(item);
        });

        // Attach click listeners to accordion headers
        accordionContainer.querySelectorAll('.faculty-accordion-header').forEach(btn => {
          btn.addEventListener('click', () => {
            const parent = btn.parentElement;
            const isOpen = parent.classList.contains('open');
            parent.classList.toggle('open', !isOpen);
            btn.setAttribute('aria-expanded', !isOpen);
          });
        });
      }

      // 2. RENDER GRID VIEW
      function renderGrid(list) {
        if (!gridContainer) return;
        gridContainer.innerHTML = '';

        list.forEach(f => {
          const col = document.createElement('div');
          col.className = 'col';
          col.dataset.id = f.id;
          col.dataset.category = f.category;

          const card = document.createElement('article');
          card.className = 'faculty-card h-100 shadow-sm';

          const isLeadership = f.category === 'leadership';
          const isTA = f.category === 'ta';
          const badgeClass = isLeadership ? 'leadership' : '';

          const personalWebBtn = f.p_web ? `
            <a href="${f.p_web}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Personal Website">
              <i class="fa-solid fa-globe"></i>
            </a>` : '';

          const scholarBtn = f.googlescholar ? `
            <a href="${f.googlescholar}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Google Scholar">
              <i class="fa-brands fa-google-scholar"></i>
            </a>` : '';

          const scopusBtn = f.scopus ? `
            <a href="${f.scopus}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Scopus">
              <i class="fa-solid fa-graduation-cap"></i>
            </a>` : '';

          card.innerHTML = `
            <span class="faculty-card-role-badge ${badgeClass}">${f.designation}</span>
            <div class="faculty-avatar-box">
              <img src="${f.image}" alt="${f.name}" class="faculty-avatar-img" loading="lazy"
                onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(f.name)}&background=035a91&color=ffffff&size=200&bold=true'">
            </div>
            <h3 class="faculty-card-name">${f.name}</h3>
            <div class="faculty-card-desig">${f.designation}</div>
            <div class="faculty-card-qual">${f.qualification}</div>
            <div class="faculty-card-exp"><i class="fa-solid fa-briefcase"></i> ${f.experience}</div>
            <div class="faculty-card-domains">
              ${f.aoi ? f.aoi.split(',').slice(0, 3).map(tag => `<span class="faculty-domain-tag">${tag.trim()}</span>`).join('') : ''}
            </div>
            <div class="faculty-card-actions">
              <a href="mailto:${f.email}" class="faculty-btn-bio" style="text-decoration:none;">
                <i class="fa-solid fa-envelope"></i> Email
              </a>
              ${personalWebBtn}
              ${scholarBtn}
              ${scopusBtn}
            </div>
          `;
          col.appendChild(card);
          gridContainer.appendChild(col);
        });
      }

      // 3. RENDER TABLE VIEW
      function renderTable(list) {
        if (!tableBody) return;
        tableBody.innerHTML = '';

        list.forEach((f, idx) => {
          const tr = document.createElement('tr');
          tr.dataset.id = f.id;
          tr.dataset.category = f.category;

          const scholarIcons = [
            f.p_web ? `<a href="${f.p_web}" target="_blank" class="faculty-btn-icon" style="width:24px;height:24px;font-size:0.75rem;" title="Personal Website"><i class="fa-solid fa-globe"></i></a>` : '',
            f.googlescholar ? `<a href="${f.googlescholar}" target="_blank" class="faculty-btn-icon" style="width:24px;height:24px;font-size:0.75rem;" title="Google Scholar"><i class="fa-brands fa-google-scholar"></i></a>` : '',
            f.scopus ? `<a href="${f.scopus}" target="_blank" class="faculty-btn-icon" style="width:24px;height:24px;font-size:0.75rem;" title="Scopus"><i class="fa-solid fa-graduation-cap"></i></a>` : ''
          ].join(' ');

          tr.innerHTML = `
            <td style="text-align: center; font-weight: 700; color: var(--pccoe-navy);">${idx + 1}</td>
            <td>
              <div class="table-faculty-cell">
                <img src="${f.image}" alt="${f.name}" class="table-faculty-avatar" loading="lazy"
                  onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(f.name)}&background=035a91&color=ffffff&size=100&bold=true'">
                <div>
                  <div class="table-faculty-name">${f.name}</div>
                  <div class="table-faculty-role"><a href="mailto:${f.email}" style="color:inherit;">${f.email}</a></div>
                </div>
              </div>
            </td>
            <td><strong>${f.designation}</strong></td>
            <td><span style="font-size: 0.8rem; color: var(--text-secondary);">${f.qualification}</span></td>
            <td style="font-weight: 600; color: var(--pccoe-gold-dark);">${f.experience}</td>
            <td style="font-size: 0.8rem; color: var(--text-secondary); max-width: 250px;">${f.aoi}</td>
            <td style="text-align: center; white-space: nowrap;">
              <div style="display: flex; gap: 4px; justify-content: center;">
                <a href="mailto:${f.email}" class="faculty-btn-icon" style="width:24px;height:24px;font-size:0.75rem;" title="Email"><i class="fa-solid fa-envelope"></i></a>
                ${scholarIcons}
              </div>
            </td>
          `;
          tableBody.appendChild(tr);
        });
      }

      // Main Filter Function
      function applyFilter() {
        const filtered = data.filter(item => {
          const matchesCategory = activeCategory === 'all' || item.category === activeCategory;
          const searchContent = `${item.title} ${item.name} ${item.designation} ${item.aoi} ${item.qualification} ${item.email}`.toLowerCase();
          const matchesSearch = !searchText || searchContent.includes(searchText);
          return matchesCategory && matchesSearch;
        });

        // Update counts
        if (visibleCountEl) visibleCountEl.textContent = filtered.length;

        // Toggle Empty Alert
        if (filtered.length === 0) {
          if (notFoundAlert) notFoundAlert.style.display = 'block';
          if (accordionContainer) accordionContainer.style.display = 'none';
          if (gridContainer) gridContainer.style.display = 'none';
          if (tableWrap) tableWrap.style.display = 'none';
        } else {
          if (notFoundAlert) notFoundAlert.style.display = 'none';
          if (currentView === 'accordion') {
            if (accordionContainer) accordionContainer.style.display = 'flex';
            if (gridContainer) gridContainer.style.display = 'none';
            if (tableWrap) tableWrap.style.display = 'none';
          } else if (currentView === 'grid') {
            if (accordionContainer) accordionContainer.style.display = 'none';
            if (gridContainer) gridContainer.style.display = 'grid';
            if (tableWrap) tableWrap.style.display = 'none';
          } else {
            if (accordionContainer) accordionContainer.style.display = 'none';
            if (gridContainer) gridContainer.style.display = 'none';
            if (tableWrap) tableWrap.style.display = 'block';
          }
        }

        // Toggle Reset Button
        const isFiltering = activeCategory !== 'all' || searchText !== '';
        if (resetFiltersBtn) resetFiltersBtn.style.display = isFiltering ? 'inline-flex' : 'none';

        // Render current views
        renderAccordion(filtered);
        renderGrid(filtered);
        renderTable(filtered);
      }

      // Initial Render
      applyFilter();

      // Search Event Listener (matching legacy id="myinput")
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          searchText = e.target.value.toLowerCase().trim();
          if (clearSearchBtn) clearSearchBtn.style.display = searchText ? 'block' : 'none';
          applyFilter();
        });
      }

      if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', () => {
          searchInput.value = '';
          searchText = '';
          clearSearchBtn.style.display = 'none';
          searchInput.focus();
          applyFilter();
        });
      }

      // Category Pill Filters
      categoryPills.forEach(pill => {
        pill.addEventListener('click', () => {
          categoryPills.forEach(p => p.classList.remove('active'));
          pill.classList.add('active');
          activeCategory = pill.dataset.category;
          applyFilter();
        });
      });

      // Reset All Filters
      function resetAll() {
        activeCategory = 'all';
        searchText = '';
        if (searchInput) searchInput.value = '';
        if (clearSearchBtn) clearSearchBtn.style.display = 'none';
        categoryPills.forEach((p, i) => p.classList.toggle('active', i === 0));
        applyFilter();
      }

      if (resetFiltersBtn) resetFiltersBtn.addEventListener('click', resetAll);
      if (emptyStateResetBtn) emptyStateResetBtn.addEventListener('click', resetAll);

      // Expand / Collapse All Accordions
      if (expandAllBtn) {
        expandAllBtn.addEventListener('click', () => {
          document.querySelectorAll('.faculty-accordion-item').forEach(item => {
            item.classList.add('open');
            const btn = item.querySelector('.faculty-accordion-header');
            if (btn) btn.setAttribute('aria-expanded', 'true');
          });
        });
      }

      if (collapseAllBtn) {
        collapseAllBtn.addEventListener('click', () => {
          document.querySelectorAll('.faculty-accordion-item').forEach(item => {
            item.classList.remove('open');
            const btn = item.querySelector('.faculty-accordion-header');
            if (btn) btn.setAttribute('aria-expanded', 'false');
          });
        });
      }

      // View Switcher Buttons
      const btnAccordion = document.getElementById('btnAccordionView');
      const btnGrid = document.getElementById('btnGridView');
      const btnTable = document.getElementById('btnTableView');

      if (btnAccordion && btnGrid && btnTable) {
        btnAccordion.addEventListener('click', () => {
          currentView = 'accordion';
          btnAccordion.classList.add('active');
          btnGrid.classList.remove('active');
          btnTable.classList.remove('active');
          accordionContainer.style.display = 'flex';
          gridContainer.style.display = 'none';
          tableWrap.style.display = 'none';
        });

        btnGrid.addEventListener('click', () => {
          currentView = 'grid';
          btnGrid.classList.add('active');
          btnAccordion.classList.remove('active');
          btnTable.classList.remove('active');
          accordionContainer.style.display = 'none';
          gridContainer.style.display = 'grid';
          tableWrap.style.display = 'none';
        });

        btnTable.addEventListener('click', () => {
          currentView = 'table';
          btnTable.classList.add('active');
          btnAccordion.classList.remove('active');
          btnGrid.classList.remove('active');
          accordionContainer.style.display = 'none';
          gridContainer.style.display = 'none';
          tableWrap.style.display = 'block';
        });
      }

    });
  </script>
</body>
</html>
