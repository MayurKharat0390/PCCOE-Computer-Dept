<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Computer Engineering Board of Studies | PCCOE Regional</title>
  <meta name="description"
    content="Explore PCCOE's Computer Engineering Board of Studies members, meeting minutes, and academic governance. NBA &amp; NAAC accredited autonomous institute.">
  <meta name="keywords"
    content="board of studies, computer engineering, PCCOE regional, academic governance, faculty profiles, NBA accredited, NAAC accredited, academic calendar">
  <meta name="author" content="PCCOE Computer Engineering (Regional Language) Dept">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="https://compregional.pccoepune.com/images/favicon.ico">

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
  <link rel="stylesheet" href="../assets/css/style.css">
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
        <span>About Us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">BOS</span>
      </nav>
      <h1 class="page-title">Board Of Studies</h1>
      <p class="page-subtitle">Department of Computer Engineering (Regional Language) &bull; PCCOE Pune</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <!-- Left Sidebar: About Us -->
        <aside class="col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <?php $sidebarSection = 'About Us'; require __DIR__ . '/partials/sidebar.php'; ?>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="col-lg-9 col-md-8">

          <!-- BOS Members Table -->
          <section class="content-card mb-4 overflow-hidden">
            <div class="content-card-header">
              <h2 class="content-card-title">
                <i class="fa-solid fa-users-gear"></i> Board Of Studies
              </h2>
              <span class="content-card-badge">15 Members</span>
            </div>
            <div class="p-4">
              <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                  <thead class="table-dark">
                    <tr>
                      <th class="text-center" style="width: 80px;">Sr. No.</th>
                      <th>Name</th>
                      <th>Category</th>
                      <th>Nominated by</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr><td class="text-center">1.</td><td>Dr. G. B. Sambare</td><td>Chairman</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">2.</td><td>Dr. Rachana Patil</td><td>Subject Head</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">3.</td><td>Dr. Sujata Kolhe</td><td>Subject Head</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">4.</td><td>Mr. Anandkumar Birajdar</td><td>Subject Head</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">5.</td><td>Mr. Ganesh Deshmukh</td><td>Subject Head</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">6.</td><td>Mrs. Rucha Shinde</td><td>Subject Head</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">7.</td><td>Mrs. Minal Shahakar</td><td>Subject Head</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">8.</td><td>Dr. Vinayak Malavade</td><td>Subject Head</td><td>Ex-officio</td></tr>
                    <tr><td class="text-center">9.</td><td>Dr. Pramod Patil</td><td>University Nominee</td><td>VC - SPPU</td></tr>
                    <tr><td class="text-center">10.</td><td>Dr.H.S.Guruprasad</td><td>Subject Expert other than parent University</td><td>Academic Council</td></tr>
                    <tr><td class="text-center">11.</td><td>Dr.O.P.Vyas</td><td>Subject Expert other than parent University</td><td>Academic Council</td></tr>
                    <tr><td class="text-center">12.</td><td>Mr. Manoj Apte</td><td>Industry Representative</td><td>Chairman</td></tr>
                    <tr><td class="text-center">13.</td><td>Dr. Aamod Sane</td><td>Invitee from Research Organization</td><td>Chairman</td></tr>
                    <tr><td class="text-center">14.</td><td>Dr. Abhijat Vichare</td><td>Invitee from Research Organization</td><td>Chairman</td></tr>
                    <tr><td class="text-center">15.</td><td>Mr. Rahul Kulkarni</td><td>Industry Representative</td><td>Chairman</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>

          <!-- Minutes of Meetings (MoM) -->
          <section class="content-card overflow-hidden">
            <div class="content-card-header">
              <h2 class="content-card-title">
                <i class="fa-solid fa-file-pdf"></i> Minutes of Meetings (MoM)
              </h2>
              <span class="content-card-badge">8 Documents</span>
            </div>
            <div class="p-4">
              <div class="row g-3">
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MoM_4th%20BOS_14_06_2022.PDF" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MoM_4th BOS_14_06_2022</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MoM_5th%20BOS_27_01_2023.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MoM_5th BOS_27_01_2023</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MoM_6th%20BOS_22_5_2023.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MoM_6th BOS_22_5_2023</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MoM_7th%20BOS_25_07_2023.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MoM_7th BOS_25_07_2023</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MOM_8th%20BOS_07_05_2024.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MOM_8th BOS_07_05_2024</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MOM_9th%20BOS_29_11_2024.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MOM_9th BOS_29_11_2024</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MOM_10th%20BOS_22_05_2025.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MOM_10th BOS_22_05_2025</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="https://compregional.pccoepune.com/pdf/mom/MOM_11th%20BOS_22_11_2025.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info">
                        <span class="pdf-title">MOM_11th BOS_22_11_2025</span>
                        <span class="pdf-meta">BOS Meeting</span>
                      </div>
                    </div>
                    <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                  </a>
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
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
</body>

</html>
