<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Dr. Sujata Kolhe - Academic Coordinator | Computer Engineering | PCCOE</title>
  <meta name="description"
    content="Meet Dr. Sujata Kolhe, Academic Coordinator at PCCOE Computer Engineering (Regional). Leading innovative teaching practices, holistic development &amp; academic excellence.">
  <meta name="keywords"
    content="academic coordinator, Dr. Sujata Kolhe, computer engineering regional, teaching learning, academic excellence, NAAC accredited, NBA accredited">
  <meta name="author" content="PCCOE Computer Engineering (Regional Language) Dept">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="assets/images/branding/favicon.ico">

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
  <link rel="stylesheet" href="assets/css/style.css?v=20261217-pdf-mono">
</head>

<body><script>(function(){try{if(localStorage.getItem("pccoeContrastHigh")==="1"){document.body.classList.add("contrast-high");}}catch(e){}})();</script>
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
        <span>Academics</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Academic Coordinator</span>
      </nav>
      <h1 class="page-title">Academic Coordinator</h1>
      <p class="page-subtitle">Department of Computer Engineering (Regional Language) &bull; PCCOE Pune</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <!-- Left Sidebar: Academics -->
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <?php $sidebarSection = 'Academics'; require __DIR__ . '/partials/sidebar.php'; ?>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="col-12 col-lg-9 col-md-8">
          <section class="content-card overflow-hidden">
            <div class="content-card-header">
              <h2 class="content-card-title">
                <i class="fa-solid fa-user-check"></i> Academic Coordinator
              </h2>
              <span class="content-card-badge">Academics</span>
            </div>
            <div class="p-4">
              <div class="row g-4 align-items-start">
                <div class="col-12 col-md-4 col-lg-3">
                  <article class="faculty-card profile-card">
                    <div class="profile-photo-wrap">
                      <img src="assets/images/faculty/dr-sujata-kolhe.webp"
                        alt="Dr. Sujata Kolhe" class="profile-photo">
                    </div>
                    <h3 class="faculty-card-name">Dr. Sujata Kolhe</h3>
                    <p class="faculty-card-desig mb-0">Academic Coordinator</p>
                  </article>
                </div>
                <div class="col-12 col-md-8 col-lg-9">
                  <p class="text-muted lh-lg mb-0" style="text-align: justify;">
                    At Department of Computer Engineering ( Regional Language), we are committed to foster an
                    environment of academic excellence and holistic development. Our academic practices emphasize
                    effective teaching with innovative pedagogical initiatives designed to engage and inspire our
                    students. We ensure timely attendance monitoring to maintain discipline and encourage consistent
                    participation. Our fair evaluation system employs multiple criteria to assess performance
                    comprehensively, ensuring that every student&rsquo;s strengths and areas for improvement are
                    accurately identified. We provide numerous activities and opportunities for students to identify
                    and nurture their talents, promoting both personal and professional growth. Our curriculum
                    incorporates values-based education to support holistic development, ensuring our graduates are not
                    only knowledgeable but also ethical and socially responsible. We believe in the power of
                    continuous improvement and actively seek feedback from students, faculty, and stakeholders to
                    enhance our academic practices. We actively encourage student participation in group projects,
                    fostering teamwork and collaboration, essential skills for their future careers. Through these
                    initiatives, we strive to create a conducive learning environment where every student can thrive.
                  </p>
                </div>
              </div>
            </div>
          </section>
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
  <script src="assets/js/site-components.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>

