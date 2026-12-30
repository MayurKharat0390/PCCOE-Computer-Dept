<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Department Advisory Board (DAB) | PCCOE Computer Engineering</title>
  <meta name="description"
    content="Learn about the Department Advisory Board of PCCOE Computer Engineering supporting curriculum enhancement, industry collaboration, research, and academic excellence.">
  <meta name="keywords"
    content="department advisory board, DAB, curriculum development, industry collaboration, academic excellence, PCCOE Computer Engineering">
  <meta name="author" content="PCCOE Computer Engineering Dept">

  <!-- Favicon -->
  <link href="assets/images/fav/pccoe-favicon.webp" rel="icon" sizes="32x32" type="image/webp" />

  <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Font Awesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Bootstrap 5.3.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Core Design System Stylesheet -->
  
  <!-- Shared Design System & Component Styles (assets/css/style.css) -->
  <link rel="stylesheet" href="assets/css/style.css?v=20261228-overview-order">
</head>

<body><script>(function(){try{if(localStorage.getItem("pccoeContrastHigh")==="1"){document.body.classList.add("contrast-high");}}catch(e){}})();</script>

  <!-- ==========================================================================
       1. TOP UTILITY STRIP (Contacts, Socials, Direct Admissions & Accessibility)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-header.php'; ?>
<?php require __DIR__ . '/partials/spotlight.php'; ?>


  <!-- ==========================================================================
       4. PAGE HEADER BANNER
       ========================================================================== -->
  
  <!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
  <section class="page-header-banner" aria-label="Page Title & Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="./"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>About us</span>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="current-page">Department of Advisory Board (DAB)</span>
      </nav>
      <h1 class="page-title">Department of Advisory Board (DAB)</h1>
    </div>
  </section>

  <!-- ==========================================================================
       5. MAIN CONTENT WITH SIDEBAR (Bootstrap 5 Grid)
       ========================================================================== -->
  
  <!-- Main Page Content Container (Bootstrap 5 Grid) -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <!-- Left Sidebar: About Us Navigation & Video Section (col-lg-3 col-md-4) -->
      <aside class="col-12 col-lg-3 col-md-4 internal-sidebar" aria-label="About Us Navigation">
      <div class="sidebar-heading">
        <i class="fa-solid fa-compass"></i> About Us
      </div>
      <ul class="sidebar-menu">
        <li><a href="about"><i class="fa-solid fa-chevron-right"></i> About Department</a></li>
        <li><a href="hod-desk"><i class="fa-solid fa-chevron-right"></i> HOD Desk</a></li>
        <li><a href="bos"><i class="fa-solid fa-chevron-right"></i> Board Of Studies</a></li>
        <li class="active"><a href="dab"><i class="fa-solid fa-chevron-right"></i> Department of Advisory Board (DAB)</a></li>
      </ul>

      <!-- Video Section -->
      <?php require __DIR__ . '/partials/video-card.php'; ?>
    </aside>

    <!-- Main Content Area (col-lg-9 col-md-8) -->
    <article class="col-12 col-lg-9 col-md-8 page-article">
      <section class="content-card">
        <div class="content-card-header">
          <h2 class="content-card-title">
            <i class="fa-solid fa-users"></i> Department of Advisory Board (DAB)
          </h2>
        </div>

        <div style="padding: 1rem 0 0 0;">
          <!-- Live Search Bar for DAB Members -->
          <div class="input-group mb-3 shadow-sm" role="search">
            <span class="input-group-text bg-white border-end-0 text-muted">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </span>
            <input type="search" id="dabMemberSearch" class="form-control border-start-0 ps-0"
              aria-label="Search DAB member by name, role, designation, or organization"
              placeholder="Search DAB member by name, role, designation, or organization (e.g. Infosys, COEP, Sonali Patil, Capgemini)...">
          </div>

          <div class="dab-table-wrap">
            <table class="dab-table" id="dabCommitteeTable" cellpadding="0" cellspacing="0">
              <tbody>
                <tr id="dab-row-1">
                  <td class="role-cell" width="50">
                    <p><strong>Chairman</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr. G. N. Kulkarni, Director, PCCOE</p>
                  </td>
                </tr>
                <tr id="dab-row-2">
                  <td class="role-cell" width="50">
                    <p><strong>Secretary</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr. Sonali Patil, Head, Computer Engineering</p>
                  </td>
                </tr>
                <tr id="dab-row-3">
                  <td class="role-cell" width="50" rowspan="3">
                    <p><strong>Member (Academics)</strong></p>
                  </td>
                  <td width="366">
                    <p>
                      Dr. Vahida Attar, Dean, School of Computational Sciences<br>
                      Dept. of CSE, COEP Tech, Pune
                    </p>
                  </td>
                </tr>
                <tr id="dab-row-4">
                  <td class="role-cell" width="50" style="display: none;">
                    <p><strong>Member (Academics)</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr. Nilesh Uke, Principal, Indira College of Engineering and Management, Pune</p>
                  </td>
                </tr>
                <tr id="dab-row-5">
                  <td class="role-cell" width="50" style="display: none;">
                    <p><strong>Member (Academics)</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr. Sunil Dhore, Professor and Head, Department of Computer Engineering, Army Institute of Technology, Pune</p>
                  </td>
                </tr>
                <tr id="dab-row-6">
                  <td class="role-cell" width="50" rowspan="2">
                    <p><strong>Member (Industry)</strong></p>
                  </td>
                  <td width="366">
                    <p>Mr. Hemant Selmokar, Delivery Manager at Infosys</p>
                  </td>
                </tr>
                <tr id="dab-row-7">
                  <td class="role-cell" width="50" style="display: none;">
                    <p><strong>Member (Industry)</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr Snehkumar N Shahani, Lead AI Engineer – GenAI, FinTech</p>
                  </td>
                </tr>
                <tr id="dab-row-8">
                  <td class="role-cell" width="50">
                    <p><strong>Member (Research)</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr. R. Venkateswaran, Professor of Practice, PCCOE</p>
                  </td>
                </tr>
                <tr id="dab-row-9">
                  <td class="role-cell" width="50">
                    <p><strong>Member (Professional Body)</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr. Abhijat Vichare, Member ACM, Pune Chapter</p>
                  </td>
                </tr>
                <tr id="dab-row-10">
                  <td class="role-cell" width="50" rowspan="2">
                    <p><strong>Member (Parents)</strong></p>
                  </td>
                  <td width="366">
                    <p>Mr. Sachin Pande, Lecture, GCOE, Yavtmal</p>
                  </td>
                </tr>
                <tr id="dab-row-11">
                  <td class="role-cell" width="50" style="display: none;">
                    <p><strong>Member (Parents)</strong></p>
                  </td>
                  <td width="366">
                    <p>Mr. Girish Deshmukh, Collector</p>
                  </td>
                </tr>
                <tr id="dab-row-12">
                  <td class="role-cell" width="50" rowspan="2">
                    <p><strong>Member (Alumni)</strong></p>
                  </td>
                  <td width="366">
                    <p>Ms. Apurva Jagtap, Data Analyst at Cognizant</p>
                  </td>
                </tr>
                <tr id="dab-row-13">
                  <td class="role-cell" width="50" style="display: none;">
                    <p><strong>Member (Alumni)</strong></p>
                  </td>
                  <td width="366">
                    <p>Mr. Devang Kamble, Data Analyst at Capgemini</p>
                  </td>
                </tr>
                <tr id="dab-row-14">
                  <td class="role-cell" width="50" rowspan="2">
                    <p><strong>Member (Student Representative)</strong></p>
                  </td>
                  <td width="366">
                    <p>Mr. Ajinkya Deshmane, FY MTech</p>
                  </td>
                </tr>
                <tr id="dab-row-15">
                  <td class="role-cell" width="50" style="display: none;">
                    <p><strong>Member (Student Representative)</strong></p>
                  </td>
                  <td width="366">
                    <p>Mr. Aditya Atre, SY BTech</p>
                  </td>
                </tr>
                <tr id="dab-row-16">
                  <td class="role-cell" width="50">
                    <p><strong>Member (Faculty)</strong></p>
                  </td>
                  <td width="366">
                    <p>Dr. Aparna Joshi, Department NBA Coordinator</p>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- No Results Indicator -->
          <div id="dabNoResults" style="display: none; padding: 20px; text-align: center; color: var(--text-muted); font-size: 0.9rem;">
            <i class="fa-solid fa-circle-exclamation" style="font-size: 1.4rem; color: var(--pccoe-gold-primary); margin-bottom: 6px; display: block;"></i>
            No matching DAB members found.
          </div>
        </div>
      </section>
    </article>
    </div>
  </main>

  <!-- ==========================================================================
       6. MASTER FOOTER (Bootstrap 5 Grid)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-footer.php'; ?>


  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <!-- JavaScript -->
  
  <script src="assets/js/main.js?v=20261217-sidebar-js"></script>

  <!-- Live DAB Member Search Script with Dynamic Rowspan Adaptation -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const searchInput = document.getElementById('dabMemberSearch');
      const noResults = document.getElementById('dabNoResults');
      if (!searchInput) return;

      const groups = [
        { role: 'Chairman', rows: [document.getElementById('dab-row-1')] },
        { role: 'Secretary', rows: [document.getElementById('dab-row-2')] },
        { role: 'Member (Academics)', rows: [document.getElementById('dab-row-3'), document.getElementById('dab-row-4'), document.getElementById('dab-row-5')] },
        { role: 'Member (Industry)', rows: [document.getElementById('dab-row-6'), document.getElementById('dab-row-7')] },
        { role: 'Member (Research)', rows: [document.getElementById('dab-row-8')] },
        { role: 'Member (Professional Body)', rows: [document.getElementById('dab-row-9')] },
        { role: 'Member (Parents)', rows: [document.getElementById('dab-row-10'), document.getElementById('dab-row-11')] },
        { role: 'Member (Alumni)', rows: [document.getElementById('dab-row-12'), document.getElementById('dab-row-13')] },
        { role: 'Member (Student Representative)', rows: [document.getElementById('dab-row-14'), document.getElementById('dab-row-15')] },
        { role: 'Member (Faculty)', rows: [document.getElementById('dab-row-16')] }
      ];

      searchInput.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase().trim();
        let totalVisible = 0;

        groups.forEach(g => {
          const matchingRows = g.rows.filter(r => {
            if (!r) return false;
            const text = (g.role + ' ' + r.textContent).toLowerCase();
            return !q || text.includes(q);
          });

          g.rows.forEach(r => { if (r) r.style.display = 'none'; });

          if (matchingRows.length > 0) {
            totalVisible += matchingRows.length;
            matchingRows.forEach((r, idx) => {
              r.style.display = '';
              const roleCell = r.querySelector('.role-cell');
              if (idx === 0) {
                if (roleCell) {
                  roleCell.style.display = '';
                  roleCell.rowSpan = matchingRows.length;
                }
              } else {
                if (roleCell) {
                  roleCell.style.display = 'none';
                }
              }
            });
          }
        });

        if (noResults) {
          noResults.style.display = totalVisible === 0 ? 'block' : 'none';
        }
      });
    });
  </script>
</body>

</html>
