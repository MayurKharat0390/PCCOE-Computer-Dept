<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Upcoming Events PCCOE Mechanical | Workshops, Seminars &amp; Activities</title>
  <meta name="description"
    content="Stay updated with upcoming events, workshops, seminars, guest lectures, competitions, and academic activities organized by the Mechanical Engineering Department at PCCOE Pune.">
  <meta name="keywords"
    content="upcoming events PCCOE, mechanical engineering events, workshops, seminars, guest lectures, student activities, academic events, PCCOE Pune">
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

  <!-- Shared Design System & Component Styles -->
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
        <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span>Student Corner</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Upcoming Events</span>
      </nav>
      <h1 class="page-title">Upcoming Events</h1>
      <p class="page-subtitle">Student Corner &bull; Department of Mechanical Engineering &bull; PCCOE Pune</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <!-- Left Sidebar: Student Corner -->
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <div class="sidebar-card">
              <div class="sidebar-header">
                <i class="fa-solid fa-angles-right"></i> Student Corner
              </div>
              <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item"><a href="admission.php">Admission <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="syllabus-ug.php">Syllabus <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="time-table.php">Time table <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="results.php">Results <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="university-rank-holders.php">University Rank Holders <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="examinations.php">Examinations <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="downloads.php">Downloads <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="alumni.php">Alumni <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="notices.php">Notices <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="upcoming-events.php" class="active">Upcoming Events <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="col-12 col-lg-9 col-md-8">
          <div class="content-card overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-calendar-check me-2"></i>Upcoming Events
            </h6>
            <div class="p-4">
              <a target="_blank" rel="noopener noreferrer" href="http://i-mace.pccoepune.com/"
                class="d-flex align-items-center justify-content-between gap-3 p-3 rounded border bg-light text-decoration-none">
                <div class="d-flex align-items-start gap-3">
                  <span class="badge bg-primary rounded-pill px-3 py-2 flex-shrink-0">22&ndash;23 Jan 2027</span>
                  <div>
                    <h6 class="fw-bold mb-1" style="color: var(--pccoe-navy-darkest);">
                      5th International Conference on Innovations in Mechanical and Civil Engineering (i-MACE 2027)
                    </h6>
                    <p class="small text-muted mb-0">22nd and 23rd January 2027 &bull; Click to visit official conference portal</p>
                  </div>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square text-primary flex-shrink-0"></i>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <!-- Shared Site Footer -->
  <?php require __DIR__ . '/partials/site-footer.php'; ?>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
</body>

</html>
