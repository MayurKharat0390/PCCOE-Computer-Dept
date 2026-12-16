<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Professor of Practice | PCCOE Computer Engineering</title>
  <meta name="description"
    content="Learn from industry leaders and domain experts through the Professor of Practice initiative at PCCOE Computer Engineering, bridging academia and industry.">
  <meta name="keywords"
    content="professor of practice, industry experts, academia industry collaboration, expert mentoring, industry experience, PCCOE Computer Engineering">
  <meta name="author" content="PCCOE Department of Computer Engineering">

  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Professor of Practice | PCCOE Computer Engineering">
  <meta property="og:description"
    content="Learn from industry leaders and domain experts through the Professor of Practice initiative at PCCOE Computer Engineering, bridging academia and industry.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://computer.pccoepune.com/professor-of-practice.html">
  <meta property="og:image"
    content="https://computer.pccoepune.com/assets/images/PCCoE-LOGO/pccoe-logo.webp">

  <!-- Favicon -->
  <link href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png" rel="icon" sizes="32x32" type="image/png" />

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
  <link rel="stylesheet" href="../assets/css/style.css?v=20261216-rwd">
</head>

<body>

  <!-- ==========================================================================
       1. TOP UTILITY STRIP (Contacts, Socials, Direct Admissions & Accessibility)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-header.php'; ?>


  <!-- ==========================================================================
       4. PAGE HEADER BANNER (Breadcrumb & Title)
       ========================================================================== -->
  
  <!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
  <section class="page-header-banner" aria-label="Page Title & Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="./"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>People</span>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="current-page">Professor of Practice</span>
      </nav>
      <h1 class="page-title">Professor of Practice</h1>
      <p class="page-subtitle">
        Learn from industry leaders and domain experts through the Professor of Practice initiative at PCCOE Computer Engineering, bridging academia and industry.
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
      <aside class="col-12 col-lg-3 col-md-4" aria-label="People Directory Navigation">
        <div>

          <?php $sidebarSection = 'people'; require __DIR__ . '/partials/sidebar.php'; ?>

          <?php require __DIR__ . '/partials/video-card.php'; ?>

        </div>
      </aside>

      <!-- Right Main Content Area (col-lg-9 col-md-8) -->
      <div class="col-12 col-lg-9 col-md-8">

        <!-- Section Header Card -->
        <div class="content-block-card mb-4">
          <div class="block-header">
            <h2 class="block-header-title">
              <i class="fa-solid fa-user-tie"></i> Professor of Practice
            </h2>
            <span class="block-badge">Industry Experts</span>
          </div>
          <div class="block-body">
            <p class="mb-0" style="color: var(--text-secondary); line-height: 1.7;">
              The <strong>Professor of Practice</strong> initiative brings seasoned industry leaders, technologists, and enterprise architects directly into the Department of Computer Engineering to mentor students, co-teach emerging technologies, and strengthen academia-industry collaboration.
            </p>
          </div>
        </div>

        <!-- Toolbar: Expand / Collapse All -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div class="text-muted small fw-semibold">
            Showing <span class="text-primary fw-bold">3</span> Industry Mentors
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary" id="expandAllPopBtn">
              <i class="fa-solid fa-angles-down me-1"></i> Expand All
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="collapseAllPopBtn">
              <i class="fa-solid fa-angles-up me-1"></i> Collapse All
            </button>
          </div>
        </div>

        <!-- Professor of Practice Accordion List -->
        <div class="faculty-accordion-container" id="popAccordionContainer">

          <!-- 1. Dr. R. Venkateaswharan -->
          <div class="faculty-accordion-item open">
            <button class="faculty-accordion-header" type="button" aria-expanded="true" aria-controls="collapse147">
              <div class="faculty-header-left">
                <img src="https://computer.pccoepune.com/assets/images/faculty2/r-venkateaswharan.jpg"
                  alt="Dr. R. Venkateaswharan" class="faculty-thumb-img">
                <div class="faculty-header-title">
                  <span>Dr.R.Venkateaswharan</span>
                  <span class="faculty-header-badge leadership">17+ Years Experience</span>
                </div>
              </div>
              <i class="fa-solid fa-chevron-down faculty-header-chevron"></i>
            </button>
            <div class="faculty-accordion-body" id="collapse147">
              <div class="faculty-profile-split">
                <article class="faculty-card profile-card">
                  <div class="profile-photo-wrap">
                    <img src="https://computer.pccoepune.com/assets/images/faculty2/r-venkateaswharan.jpg"
                      alt="Dr. R. Venkateaswharan" class="profile-photo">
                  </div>
                  <h3 class="faculty-card-name">Dr.R.Venkateaswharan</h3>
                  <p class="faculty-card-desig">Professor of Practice</p>
                </article>
                <div class="table-responsive">
                  <table class="faculty-detail-table">
                    <tbody>
                      <tr>
                        <th scope="row">Company</th>
                        <td>Persistent Systems Limited</td>
                      </tr>
                      <tr>
                        <th scope="row">Experience</th>
                        <td>17+ Years</td>
                      </tr>
                      <tr>
                        <th scope="row">Email ID</th>
                        <td><a href="mailto:rv20000@yahoo.com">rv20000@yahoo.com</a></td>
                      </tr>
                      <tr>
                        <th scope="row">Phone</th>
                        <td><a href="tel:+919922434675">+91-99224-34675</a></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- 2. Rahul Kulkarni -->
          <div class="faculty-accordion-item open">
            <button class="faculty-accordion-header" type="button" aria-expanded="true" aria-controls="collapse1118">
              <div class="faculty-header-left">
                <img src="https://computer.pccoepune.com/assets/images/faculty2/rahul-kulkarni.jpg"
                  alt="Rahul Kulkarni" class="faculty-thumb-img">
                <div class="faculty-header-title">
                  <span>Rahul Kulkarni</span>
                  <span class="faculty-header-badge leadership">20+ Years Experience</span>
                </div>
              </div>
              <i class="fa-solid fa-chevron-down faculty-header-chevron"></i>
            </button>
            <div class="faculty-accordion-body" id="collapse1118">
              <div class="faculty-profile-split">
                <article class="faculty-card profile-card">
                  <div class="profile-photo-wrap">
                    <img src="https://computer.pccoepune.com/assets/images/faculty2/rahul-kulkarni.jpg"
                      alt="Rahul Kulkarni" class="profile-photo">
                  </div>
                  <h3 class="faculty-card-name">Rahul Kulkarni</h3>
                  <p class="faculty-card-desig">Professor of Practice</p>
                </article>
                <div class="table-responsive">
                  <table class="faculty-detail-table">
                    <tbody>
                      <tr>
                        <th scope="row">Company</th>
                        <td>Co-founder and Partner, DoNew | Chief Technologist, Samagra</td>
                      </tr>
                      <tr>
                        <th scope="row">Experience</th>
                        <td>20+ Years</td>
                      </tr>
                      <tr>
                        <th scope="row">Email ID</th>
                        <td><a href="mailto:rahul10100@gmail.com">rahul10100@gmail.com</a></td>
                      </tr>
                      <tr>
                        <th scope="row">Phone</th>
                        <td><a href="tel:9604701505">9604701505</a></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- 3. Hemant Selmokar -->
          <div class="faculty-accordion-item open">
            <button class="faculty-accordion-header" type="button" aria-expanded="true" aria-controls="collapse1114">
              <div class="faculty-header-left">
                <img src="https://computer.pccoepune.com/assets/images/faculty2/hemant-selmokar.jpg"
                  alt="Hemant Selmokar" class="faculty-thumb-img">
                <div class="faculty-header-title">
                  <span>Hemant Selmokar</span>
                  <span class="faculty-header-badge leadership">24 Years Experience</span>
                </div>
              </div>
              <i class="fa-solid fa-chevron-down faculty-header-chevron"></i>
            </button>
            <div class="faculty-accordion-body" id="collapse1114">
              <div class="faculty-profile-split">
                <article class="faculty-card profile-card">
                  <div class="profile-photo-wrap">
                    <img src="https://computer.pccoepune.com/assets/images/faculty2/hemant-selmokar.jpg"
                      alt="Hemant Selmokar" class="profile-photo">
                  </div>
                  <h3 class="faculty-card-name">Hemant Selmokar</h3>
                  <p class="faculty-card-desig">Professor of Practice</p>
                </article>
                <div class="table-responsive">
                  <table class="faculty-detail-table">
                    <tbody>
                      <tr>
                        <th scope="row">Company</th>
                        <td>Group Project Manager Infosys</td>
                      </tr>
                      <tr>
                        <th scope="row">Experience</th>
                        <td>24 Years</td>
                      </tr>
                      <tr>
                        <th scope="row">Email ID</th>
                        <td><a href="mailto:hemantselmokar@gmail.com">hemantselmokar@gmail.com</a></td>
                      </tr>
                      <tr>
                        <th scope="row">Phone</th>
                        <td><a href="tel:9860034940">9860034940</a></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </main>

  <!-- ==========================================================================
       6. MASTER FOOTER (Bootstrap 5 Grid)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-footer.php'; ?>


  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <!-- JavaScript -->
  
  <script src="../assets/js/main.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const items = document.querySelectorAll('#popAccordionContainer .faculty-accordion-item');
      const expandAllBtn = document.getElementById('expandAllPopBtn');
      const collapseAllBtn = document.getElementById('collapseAllPopBtn');

      items.forEach(item => {
        const btn = item.querySelector('.faculty-accordion-header');
        if (!btn) return;
        btn.addEventListener('click', () => {
          const isOpen = item.classList.toggle('open');
          btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
      });

      if (expandAllBtn) {
        expandAllBtn.addEventListener('click', () => {
          items.forEach(item => {
            item.classList.add('open');
            const btn = item.querySelector('.faculty-accordion-header');
            if (btn) btn.setAttribute('aria-expanded', 'true');
          });
        });
      }

      if (collapseAllBtn) {
        collapseAllBtn.addEventListener('click', () => {
          items.forEach(item => {
            item.classList.remove('open');
            const btn = item.querySelector('.faculty-accordion-header');
            if (btn) btn.setAttribute('aria-expanded', 'false');
          });
        });
      }
    });
  </script>
</body>

</html>
