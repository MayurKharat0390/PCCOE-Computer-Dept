<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>Ph.D. Research Center | Department of Mechanical Engineering | PCCOE Pune</title>
  <meta name="description"
    content="Ph.D. Research Center - Department of Mechanical Engineering at Pimpri Chinchwad College of Engineering (PCCOE), Pune.">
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
        <span>Academics</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Ph.D. Research Center</span>
      </nav>
      <h1 class="page-title">Ph.D. Research Center</h1>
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
          <div class="sidebar-card">
            <div class="sidebar-header">
              <i class="fa-solid fa-angles-right"></i> Ph.D. Mechanical Engineering
            </div>
            <ul class="sidebar-nav-list">
              <li class="sidebar-nav-item active"><a href="phd.php">Mechanical Engineering PhD <i class="fa-solid fa-angle-right"></i></a></li>
              <li class="sidebar-nav-item"><a href="phd-coordinator.php">Coordinator Desk <i class="fa-solid fa-angle-right"></i></a></li>
              <li class="sidebar-nav-item"><a href="phd-guides.php">PhD Guides Vacancy Positions <i class="fa-solid fa-angle-right"></i></a></li>
              <li class="sidebar-nav-item"><a href="phd-scholars.php">List of Registered PhD Students and Research Topic <i class="fa-solid fa-angle-right"></i></a></li>
              <li class="sidebar-nav-item"><a href="phd-completed.php">Ph.D. completed students <i class="fa-solid fa-angle-right"></i></a></li>
              <li class="sidebar-nav-item"><a href="phd-coursework.php">Academic calendar and Coursework Details <i class="fa-solid fa-angle-right"></i></a></li>
              <li class="sidebar-nav-item"><a href="phd-infrastructure.php">Infrastructure Facilities <i class="fa-solid fa-angle-right"></i></a></li>
              <li class="sidebar-nav-item"><a href="phd-downloads.php">Downloads Important Notices <i class="fa-solid fa-angle-right"></i></a></li>
            </ul>
          </div>
          <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>
        <div class="col-12 col-lg-9 col-md-8">
          <div class="card border-0 shadow-sm p-4">
            
<div class="container-fluid p-3 about-section bg-light rounded">
<div class="border-bottom border-1 border-primary">
<p class="fs-4 color-blue">Ph.D. Research Centre  Mechanical Engineering</p>
</div>
<div class="row mt-4">
<div class="col-12 col-lg-12 text-data">
<ul class="para1">
<li>Received permission for Research Center in Mechanical Engineering by letter No CA/453 dated 5/06/2017.</li>
<li>Research Centre Co-ordinator: Dr. N. R. Deore</li>
</ul>
</div>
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
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
</body>

</html>
