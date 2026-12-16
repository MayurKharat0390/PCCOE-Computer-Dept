<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>Meet Our Expert Faculty | Mechanical Engineering Dept. | PCCOE Pune</title>
  <meta name="description"
    content="Explore the profiles of our expert faculty at PCCOE's Mechanical Engineering department in Pune. Our experienced professors specialize in design, manufacturing, and robotics.">
  <meta name="keywords"
    content="mechanical engineering faculty pune, pccoe mechanical professors, top engineering faculty, b.tech faculty pune, m.tech design engineering faculty">
  <meta name="author" content="PCCOE Mechanical Engineering Dept">

  <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="32x32"
    href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png">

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

  <!-- Shared Design System & Component Styles (assets/css/style.css) -->
  <link rel="stylesheet" href="../assets/css/style.css?v=20261216-rwd">
</head>

<body>

  <!-- Shared Site Header & Navigation -->
  <?php require __DIR__ . '/partials/site-header.php'; ?>

  <!-- ==========================================================================
       PAGE HEADER BANNER & BREADCRUMBS
       ========================================================================== -->
  <section class="page-header-banner">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
        <a href="./"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span>People</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Faculty Directory</span>
      </nav>
      <h1 class="page-title">Faculty Directory</h1>
      <p class="page-subtitle">Department of Mechanical Engineering &bull; PCCOE Pune</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class=\'sticky-lg-top\' style=\'top: 85px; z-index: 10;\'>
          <?php $sidebarSection = 'People'; require __DIR__ . '/partials/sidebar.php'; ?>
          <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="card border-0 shadow-sm p-4 mb-4">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-4" style="color: var(--pccoe-navy-darkest);">
              <i class="fa-solid fa-chalkboard-user text-primary me-2"></i>Faculty Strength Overview
            </h3>

            <!-- Chart & Summary -->
            <div class="row g-4 align-items-center mb-4">
              <div class="col-12 col-md-6">
                <div class="mx-auto" style="max-width: 300px;">
                  <canvas id="facultyChart" aria-label="Faculty distribution chart"></canvas>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <p class="text-muted lh-lg mb-3">
                  The Department of Mechanical Engineering has a strong team of <strong>46</strong> experienced
                  faculty members across Design, Thermal, Manufacturing, and Robotics &amp; Automation domains.
                </p>
                <ul class="list-unstyled small mb-0">
                  <li class="mb-2"><i class="fa-solid fa-circle text-primary me-2"></i><strong>Professors:</strong> 5</li>
                  <li class="mb-2"><i class="fa-solid fa-circle text-success me-2"></i><strong>Associate Professors:</strong> 9</li>
                  <li><i class="fa-solid fa-circle text-warning me-2"></i><strong>Assistant Professors:</strong> 32</li>
                </ul>
              </div>
            </div>

            <!-- Category Cards -->
            <div class="row g-3">
              <div class="col-12 col-md-4">
                <a href="professor.php"
                  class="card h-100 border-0 shadow-sm text-decoration-none text-dark bg-light p-4 text-center">
                  <div class="fs-2 text-primary mb-2"><i class="fa-solid fa-user-tie"></i></div>
                  <div class="display-6 fw-bold text-dark">5</div>
                  <div class="fw-semibold text-primary mt-1">Professor</div>
                  <div class="small text-muted mt-1">View Profiles <i class="fa-solid fa-arrow-right ms-1"></i></div>
                </a>
              </div>
              <div class="col-12 col-md-4">
                <a href="associate-professor.php"
                  class="card h-100 border-0 shadow-sm text-decoration-none text-dark bg-light p-4 text-center">
                  <div class="fs-2 text-success mb-2"><i class="fa-solid fa-user-graduate"></i></div>
                  <div class="display-6 fw-bold text-dark">9</div>
                  <div class="fw-semibold text-success mt-1">Associate Professor</div>
                  <div class="small text-muted mt-1">View Profiles <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i></div>
                </a>
              </div>
              <div class="col-12 col-md-4">
                <a href="assistant-professor.php"
                  class="card h-100 border-0 shadow-sm text-decoration-none text-dark bg-light p-4 text-center">
                  <div class="fs-2 text-warning mb-2"><i class="fa-solid fa-user"></i></div>
                  <div class="display-6 fw-bold text-dark">32</div>
                  <div class="fw-semibold text-warning mt-1">Assistant Professor</div>
                  <div class="small text-muted mt-1">View Profiles <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i></div>
                </a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Shared Site Footer, Search Modal & Back-to-Top -->
  <?php require __DIR__ . '/partials/site-footer.php'; ?>

  <!-- Shared Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
  <script>
    const ctx = document.getElementById('facultyChart');
    if (ctx && typeof Chart !== 'undefined') {
      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Professor', 'Associate Professor', 'Assistant Professor'],
          datasets: [{
            data: [5, 9, 32],
            backgroundColor: ['#0d6efd', '#198754', '#ffc107'],
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { position: 'bottom' }
          }
        }
      });
    }
  </script>
</body>

</html>
