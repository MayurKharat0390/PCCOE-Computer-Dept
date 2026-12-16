<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>M.E. Alumni Network | Mechanical Engineering | PCCoE Pune</title>
  <meta name="description"
    content="Join the official alumni network for M.E. graduates from PCCoE's Mechanical Dept. in Pune. Reconnect with peers, see notable alumni, and register for updates.">
  <meta name="keywords"
    content="PCCoE ME alumni, postgraduate alumni Pune, ME Heat Power alumni, ME Design alumni, Pimpri Chinchwad College of Engineering alumni">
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
        <a href="./"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <a href="me-computational.php">M.Tech Computational Mechanics</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Alumni</span>
      </nav>
      <h1 class="page-title">Alumni</h1>
      <p class="page-subtitle">M.Tech Computational Mechanics &bull; Department of Mechanical Engineering &bull; PCCOE Pune</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <div class="sidebar-card">
              <div class="sidebar-header">
                <i class="fa-solid fa-angles-right"></i> M.Tech Computational Mechanics
              </div>
              <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item"><a href="about-me-computational.php">About the Program <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="me-computational.php">Co-ordinator Desk <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="peoplepage.php">People <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="rnd.php">Research &amp; Development <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="mec-placement.php">Internship &amp; Placement <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="studentcorner.php">Student Corner <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="mec-alumni.php">Alumni <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="mec-contact.php">Contact <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="content-card overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-user-graduate me-2"></i>Alumni
            </h6>
            <div class="p-4">
              <p class="text-muted mb-0">Data not available</p>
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
