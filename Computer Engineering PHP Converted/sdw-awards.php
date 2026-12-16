<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Student Awards &amp; Recognition | PCCOE Computer Engineering</title>
  <meta name="description"
    content="Discover student awards, academic achievements, competition victories, innovation recognitions, and excellence awards earned by PCCOE Computer Engineering students.">
  <meta name="keywords"
    content="student awards, academic excellence, innovation awards, competition winners, student recognition, PCCOE Computer Engineering">
  <meta name="author" content="PCCOE Department of Computer Engineering">

  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Student Awards & Recognition | PCCOE Computer Engineering">
  <meta property="og:description"
    content="Discover student awards, academic achievements, competition victories, innovation recognitions, and excellence awards earned by PCCOE Computer Engineering students.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://computer.pccoepune.com/sdw-awards.html">
  <meta property="og:image"
    content="https://computer.pccoepune.com/assets/images/CESA/awards/award-2024.jpg">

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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Core Design System Stylesheet -->
  
  <!-- Shared Design System & Component Styles (assets/css/style.css) -->
  <link rel="stylesheet" href="../assets/css/style.css?v=20261216-rwd">
</head>

<body>

  
  <?php require __DIR__ . '/partials/site-header.php'; ?>


  <!-- ==========================================================================
       PAGE HEADER BANNER (Breadcrumb & Title)
       ========================================================================== -->
  
  <!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
  <section class="page-header-banner" aria-label="Page Title & Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="./"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>Achievements</span>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="current-page">SDW Awards</span>
      </nav>
      <h1 class="page-title">Student Awards &amp; Recognition</h1>
      <p class="page-subtitle">
        Discover student awards, academic achievements, competition victories, innovation recognitions, and excellence awards earned by PCCOE Computer Engineering students.
      </p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN CONTENT WITH SIDEBAR (Bootstrap 5 Grid System)
       ========================================================================== -->
  
  <!-- Main Page Content Container (Bootstrap 5 Grid) -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <!-- Left Sidebar: Achievements Navigation & PCCOE Virtual Tour Video (col-lg-3 col-md-4) -->
      <aside class="col-12 col-lg-3 col-md-4" aria-label="Achievements Directory Navigation">
        <div>

          <?php $sidebarSection = 'achievements'; require __DIR__ . '/partials/sidebar.php'; ?>

          <!-- PCCOE Virtual Tour Video Card -->
          <?php require __DIR__ . '/partials/video-card.php'; ?>

        </div>
      </aside>

      <!-- Right Main Content Area (col-lg-9 col-md-8) -->
      <div class="col-12 col-lg-9 col-md-8">

        <!-- Student Chapter Awards Card -->
        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
          <div class="card-header bg-info text-white py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="m-0 fw-bold text-uppercase d-flex align-items-center gap-2">
              <i class="fa-solid fa-trophy text-warning"></i> Student Chapter Awards
            </h5>
            <span class="badge bg-light text-dark fw-semibold px-3 py-2 rounded-pill">
              <i class="fa-solid fa-medal me-1 text-warning"></i> 8 National &amp; Chapter Recognitions
            </span>
          </div>
          <div class="card-body p-4">

            <div class="row g-4">

              <!-- Award 1: 2025 ACM -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2025</span>
                    <span class="award-ribbon">ACM</span>
                    <img src="https://drive.google.com/thumbnail?id=1GQV9whbESUuidzZdUraopGD30uyrcBgw&amp;sz=w600"
                      alt="Outstanding Chapter Website Award 2025">
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Outstanding Chapter Website Award</h6>
                  </div>
                </div>
              </div>

              <!-- Award 2: 2025 ACM-W -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2025</span>
                    <span class="award-ribbon">ACM-W</span>
                    <img src="https://pccoeacmw.acm.org/award.png"
                      alt="Outstanding Community Services Award 2025"
                      onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="award-fallback-placeholder">
                      <i class="fa-solid fa-award"></i>
                      <span class="small fw-semibold">ACM-W Award 2025</span>
                    </div>
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Outstanding Community Services Award</h6>
                  </div>
                </div>
              </div>

              <!-- Award 3: 2024 ACM -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2024</span>
                    <span class="award-ribbon">ACM</span>
                    <img src="https://computer.pccoepune.com/assets/images/CESA/awards/award-2024.jpg"
                      alt="Outstanding Chapter Award 2024">
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Outstanding Chapter Award</h6>
                  </div>
                </div>
              </div>

              <!-- Award 4: 2023 ACM -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2023</span>
                    <span class="award-ribbon">ACM</span>
                    <img src="https://computer.pccoepune.com/assets/images/CESA/awards/award-2023.jpg"
                      alt="Outstanding Chapter Activities Award 2023">
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Outstanding Chapter Activities Award</h6>
                  </div>
                </div>
              </div>

              <!-- Award 5: 2022 ACM -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2022</span>
                    <span class="award-ribbon">ACM</span>
                    <img src="https://computer.pccoepune.com/assets/images/CESA/awards/award-2022.jpg"
                      alt="Outstanding Community Services Award 2022">
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Outstanding Community Services Award</h6>
                  </div>
                </div>
              </div>

              <!-- Award 6: 2021 ACM -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2021</span>
                    <span class="award-ribbon">ACM</span>
                    <img src="https://computer.pccoepune.com/assets/images/CESA/awards/award-2021.jpg"
                      alt="Best Student Chapter Award 2021">
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Best Student Chapter Award</h6>
                  </div>
                </div>
              </div>

              <!-- Award 7: 2020 ACM -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2020</span>
                    <span class="award-ribbon">ACM</span>
                    <img src="https://computer.pccoepune.com/assets/images/CESA/awards/award-2020.jpg"
                      alt="Runner-up for Best Student Chapter 2020">
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Runner-up for Best Student Chapter</h6>
                  </div>
                </div>
              </div>

              <!-- Award 8: 2018 ACM -->
              <div class="col-12 col-lg-4 col-md-6">
                <div class="award-card-wrap">
                  <div class="award-img-area">
                    <span class="year-badge">2018</span>
                    <span class="award-ribbon">ACM</span>
                    <img src="https://computer.pccoepune.com/assets/images/CESA/awards/award-2018.jpg"
                      alt="Runner-Up for Best Student Chapter 2018">
                  </div>
                  <div class="award-card-body">
                    <h6 class="award-card-title">Runner-Up for Best Student Chapter</h6>
                  </div>
                </div>
              </div>

            </div>

          </div>
        </div>

      </div>
    </div>
  </main>

  
  <?php require __DIR__ . '/partials/site-footer.php'; ?>


  <!-- Bootstrap 5.3.3 Bundle JS -->
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JavaScript -->
  
  <script src="../assets/js/main.js"></script>
</body>

</html>
