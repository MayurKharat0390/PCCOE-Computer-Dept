<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>Mechanical Engineering Faculty | Professors | PCCoE Pune</title>
  <meta name="description"
    content="Meet the distinguished Professors of the Mechanical Engineering Department at PCCoE, Pune.">
  <meta name="keywords"
    content="PCCoE mechanical faculty, PCCoE professors, faculty list mechanical engineering, Pimpri Chinchwad College of Engineering faculty">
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
        <a href="faculty.php">Faculty Directory</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Professors</span>
      </nav>
      <h1 class="page-title">Professors</h1>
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
          <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="professor.php" class="btn btn-primary rounded-pill px-3 btn-sm">Professors (5)</a>
            <a href="associate-professor.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm">Associate Professors (9)</a>
            <a href="assistant-professor.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm">Assistant Professors (32)</a>
          </div>

          <div class="row g-4 align-items-start">
            <!-- 1. Dr. P. R. Kale -->
            <div class="col-12 col-lg-4 col-md-6">
              <article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">
                <div class="text-center mb-3">
                  <div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">
                    <img src="https://mechanical.pccoepune.com/faculty%20photo/PRKale.webp" alt="Dr. P. R. Kale" class="profile-photo rounded">
                  </div>
                  <h5 class="faculty-card-name fw-bold mb-1">Dr. P. R. Kale</h5>
                  <p class="faculty-card-desig text-muted small mb-2">Head of Department and Professor</p>
                  <div class="small text-muted mb-2"><strong>Experience:</strong> 28+ Years</div>
                  <div class="d-flex justify-content-center gap-3 small mb-2">
                    <a href="https://prkale68.wixsite.com/mysite" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>
                    <a href="mailto:pravin.kale@pccoepune.org" title="Email"><i class="fa-solid fa-envelope"></i></a>
                    <a href="tel:+919011085735" title="Phone"><i class="fa-solid fa-phone"></i> 9011085735</a>
                  </div>
                </div>
                <div class="mt-auto pt-2 text-center">
                  <button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#profMore1" aria-expanded="false" aria-controls="profMore1">
                    Know More <i class="fa-solid fa-chevron-down ms-1"></i>
                  </button>
                </div>
                <div class="collapse mt-3 border-top pt-2 small" id="profMore1">
                  <div class="mb-1"><strong>Qualification:</strong> M Tech (Mechanism &amp; M/C design), PhD (Mechanical Vibration)</div>
                  <div class="mb-2"><strong>Area of Interest:</strong> Noise and Vibration, Mechanism and Design</div>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="https://scholar.google.com/citations?user=9ToptzkAAAAJ&hl=en" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>
                    <a href="https://www.scopus.com/authid/detail.uri?authorId=57942392000" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus</a>
                    <a href="https://www.webofscience.com/wos/author/record/MSX-4544-2025" target="_blank" rel="noopener noreferrer" class="badge-wos"><i class="fa-solid fa-book-journal-whills"></i> Web of Science</a>
                    <a href="https://orcid.org/0000-0001-7159-3235" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">ORCID</a>
                  </div>
                </div>
              </article>
            </div>

            <!-- 2. Dr. N. R. Deore -->
            <div class="col-12 col-lg-4 col-md-6">
              <article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">
                <div class="text-center mb-3">
                  <div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">
                    <img src="https://mechanical.pccoepune.com/faculty%20photo/N-Deore-Photo.jpg" alt="Dr. N. R. Deore" class="profile-photo rounded">
                  </div>
                  <h5 class="faculty-card-name fw-bold mb-1">Dr. N. R. Deore</h5>
                  <p class="faculty-card-desig text-muted small mb-2">Dean RD &amp; Professor</p>
                  <div class="small text-muted mb-2"><strong>Experience:</strong> 17+ Years</div>
                  <div class="d-flex justify-content-center gap-3 small mb-2">
                    <a href="https://sites.google.com/pccoepune.org/ndeore" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>
                    <a href="mailto:naren.deore@pccoepune.org" title="Email"><i class="fa-solid fa-envelope"></i></a>
                    <a href="tel:+919657707616" title="Phone"><i class="fa-solid fa-phone"></i> 9657707616</a>
                  </div>
                </div>
                <div class="mt-auto pt-2 text-center">
                  <button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#profMore2" aria-expanded="false" aria-controls="profMore2">
                    Know More <i class="fa-solid fa-chevron-down ms-1"></i>
                  </button>
                </div>
                <div class="collapse mt-3 border-top pt-2 small" id="profMore2">
                  <div class="mb-1"><strong>Qualification:</strong> B.E. (Mech), M.E. (Mech), Ph.D. (IIT) Aerospace</div>
                  <div class="mb-2"><strong>Area of Interest:</strong> Thermal Engineering</div>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="https://scholar.google.co.in/citations?user=PVFCHa8AAAAJ&hl=en" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>
                    <a href="https://www.scopus.com/authid/detail.uri?authorId=36247167300" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus</a>
                  </div>
                </div>
              </article>
            </div>

            <!-- 3. Dr. P. A. Deshmukh -->
            <div class="col-12 col-lg-4 col-md-6">
              <article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">
                <div class="text-center mb-3">
                  <div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">
                    <img src="https://mechanical.pccoepune.com/faculty%20photo/PADeshmukh.jpg" alt="Dr. P. A. Deshmukh" class="profile-photo rounded">
                  </div>
                  <h5 class="faculty-card-name fw-bold mb-1">Dr. P. A. Deshmukh</h5>
                  <p class="faculty-card-desig text-muted small mb-2">Dean SDW &amp; Professor</p>
                  <div class="small text-muted mb-2"><strong>Experience:</strong> 24+ Years</div>
                  <div class="d-flex justify-content-center gap-3 small mb-2">
                    <a href="https://padmakardeshmukh.wixsite.com/mysite" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>
                    <a href="mailto:padmakar.deshmukh@pccoepune.org" title="Email"><i class="fa-solid fa-envelope"></i></a>
                    <a href="tel:+919422239532" title="Phone"><i class="fa-solid fa-phone"></i> 9422239532</a>
                  </div>
                </div>
                <div class="mt-auto pt-2 text-center">
                  <button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#profMore3" aria-expanded="false" aria-controls="profMore3">
                    Know More <i class="fa-solid fa-chevron-down ms-1"></i>
                  </button>
                </div>
                <div class="collapse mt-3 border-top pt-2 small" id="profMore3">
                  <div class="mb-1"><strong>Qualification:</strong> PhD (Mechanical), M.E. (Heat Power)</div>
                  <div class="mb-2"><strong>Area of Interest:</strong> Heat Transfer Augmentation, Heat Spreaders, Fluid Flow and Heat Transfer Modelling, CFD</div>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="https://scholar.google.co.in/citations?user=4JINfkwAAAAJ&hl=en&oi=sra" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>
                    <a href="https://www.scopus.com/authid/detail.uri?authorId=36128421100" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus</a>
                    <a href="https://www.webofscience.com/wos/author/rid/W-8336-2019" target="_blank" rel="noopener noreferrer" class="badge-wos"><i class="fa-solid fa-book-journal-whills"></i> Web of Science</a>
                  </div>
                </div>
              </article>
            </div>

            <!-- 4. Dr. U. G. Potdar -->
            <div class="col-12 col-lg-4 col-md-6">
              <article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">
                <div class="text-center mb-3">
                  <div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">
                    <img src="https://mechanical.pccoepune.com/faculty%20photo/UGPotdar.jpeg" alt="Dr. U. G. Potdar" class="profile-photo rounded">
                  </div>
                  <h5 class="faculty-card-name fw-bold mb-1">Dr. U. G. Potdar</h5>
                  <p class="faculty-card-desig text-muted small mb-2">Professor</p>
                  <div class="small text-muted mb-2"><strong>Experience:</strong> 15+ Years</div>
                  <div class="d-flex justify-content-center gap-3 small mb-2">
                    <a href="https://sites.google.com/view/ugpotdar" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>
                    <a href="mailto:umesh.potdar@pccoepune.org" title="Email"><i class="fa-solid fa-envelope"></i></a>
                    <a href="tel:+919370223675" title="Phone"><i class="fa-solid fa-phone"></i> 9370223675</a>
                  </div>
                </div>
                <div class="mt-auto pt-2 text-center">
                  <button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#profMore4" aria-expanded="false" aria-controls="profMore4">
                    Know More <i class="fa-solid fa-chevron-down ms-1"></i>
                  </button>
                </div>
                <div class="collapse mt-3 border-top pt-2 small" id="profMore4">
                  <div class="mb-1"><strong>Qualification:</strong> B.E. (Mech.), M.E. (Mech.), Ph.D (IIT)</div>
                  <div class="mb-2"><strong>Area of Interest:</strong> Spray combustion, Numerical Combustion, Micro Combustion</div>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="https://scholar.google.co.in/citations?user=PysEaC4AAAAJ&hl=en" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>
                    <a href="https://www.scopus.com/authid/detail.uri?authorId=57197772125" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus</a>
                    <a href="https://www.webofscience.com/wos/author/record/2320922" target="_blank" rel="noopener noreferrer" class="badge-wos"><i class="fa-solid fa-book-journal-whills"></i> Web of Science</a>
                  </div>
                </div>
              </article>
            </div>

            <!-- 5. Dr. N. Vivekanandan -->
            <div class="col-12 col-lg-4 col-md-6">
              <article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">
                <div class="text-center mb-3">
                  <div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">
                    <img src="https://mechanical.pccoepune.com/faculty%20photo/NVivekanand.jpg" alt="Dr. N. Vivekanandan" class="profile-photo rounded">
                  </div>
                  <h5 class="faculty-card-name fw-bold mb-1">Dr. N. Vivekanandan</h5>
                  <p class="faculty-card-desig text-muted small mb-2">Professor and Associate Dean Administration</p>
                  <div class="small text-muted mb-2"><strong>Experience:</strong> 22+ Years</div>
                  <div class="d-flex justify-content-center gap-3 small mb-2">
                    <a href="https://sites.google.com/pccoepune.org/vivekanandan-n/home" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>
                    <a href="mailto:n.vivekanandan@pccoepune.org" title="Email"><i class="fa-solid fa-envelope"></i></a>
                    <a href="tel:+918408825056" title="Phone"><i class="fa-solid fa-phone"></i> 8408825056</a>
                  </div>
                </div>
                <div class="mt-auto pt-2 text-center">
                  <button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#profMore5" aria-expanded="false" aria-controls="profMore5">
                    Know More <i class="fa-solid fa-chevron-down ms-1"></i>
                  </button>
                </div>
                <div class="collapse mt-3 border-top pt-2 small" id="profMore5">
                  <div class="mb-1"><strong>Qualification:</strong> PhD (Mechanical Engineering), M.Tech. (Industrial Safety Engg. - Gold Medalist), B.E. (Mechanical)</div>
                  <div class="mb-2"><strong>Area of Interest:</strong> Mechanical System Design, Design for X, Industrial Safety Engineering, Mechatronics, Mechanical Vibrations, MBSE</div>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="https://scholar.google.co.in/citations?user=JWiodvQAAAAJ&hl=en" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>
                    <a href="https://www.scopus.com/authid/detail.uri?authorId=57191574778" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus</a>
                    <a href="https://www.webofscience.com/wos/author/rid/AAS-4696-2021" target="_blank" rel="noopener noreferrer" class="badge-wos"><i class="fa-solid fa-book-journal-whills"></i> Web of Science</a>
                  </div>
                </div>
              </article>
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
