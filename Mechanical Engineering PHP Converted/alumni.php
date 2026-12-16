<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Alumni Network | Student Corner | Department of Mechanical Engineering | PCCOE Pune</title>
  <meta name="description"
    content="Join the official Mechanical Engineering alumni network of PCCoE, Pune. Explore distinguished alumni, alumni podcasts, guest guidance sessions, and notable alumni.">
  <meta name="keywords"
    content="PCCoE alumni, mechanical engineering alumni, Pimpri Chinchwad College of Engineering alumni, notable alumni PCCoE, Pune engineering alumni">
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
        <span class="breadcrumb-current">Alumni</span>
      </nav>
      <h1 class="page-title">Alumni Network</h1>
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
                <li class="sidebar-nav-item"><a href="alumni.php" class="active">Alumni <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="notices.php">Notices <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="upcoming-events.php">Upcoming Events <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="col-12 col-lg-9 col-md-8">

          <!-- Distinguished Alumni -->
          <div class="content-card mb-4 overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-user-graduate me-2"></i>Distinguished Alumni
            </h6>
            <div class="p-4">
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/student_corner/img/alumini/distinguished-alumni-1.jpg"
                      alt="Distinguished Alumni 1" class="img-fluid rounded" style="max-height: 300px; object-fit: contain;" />
                  </div>
                </div>
                <div class="col-12 col-md-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/student_corner/img/alumini/distinguished-alumni-2.jpg"
                      alt="Distinguished Alumni 2" class="img-fluid rounded" style="max-height: 300px; object-fit: contain;" />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Podcasts with various alumni -->
          <div class="content-card mb-4 overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-microphone-lines me-2"></i>Podcasts with Various Alumni of Mechanical Department
            </h6>
            <div class="p-4">
              <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/student_corner/img/alumini/podcasts-alumni-1.jpg"
                      alt="Alumni Podcast 1" class="img-fluid rounded" style="max-height: 250px; object-fit: contain;" />
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/student_corner/img/alumini/podcasts-alumni-2.jpg"
                      alt="Alumni Podcast 2" class="img-fluid rounded" style="max-height: 250px; object-fit: contain;" />
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/student_corner/img/alumini/podcasts-alumni-3.png"
                      alt="Alumni Podcast 3" class="img-fluid rounded" style="max-height: 250px; object-fit: contain;" />
                  </div>
                </div>
              </div>

              <div class="row g-3 border-top pt-3">
                <div class="col-12 col-md-6">
                  <div class="card h-100 border p-2 bg-light">
                    <div class="bg-white rounded p-2 d-flex align-items-center justify-content-center mb-2">
                      <img src="https://mechanical.pccoepune.com/student_corner/img/alumini/prathmesh-palhade-2024-batch.png"
                        alt="Guidance by alumni Mr. Prathmesh Palhade (2024 Batch)" class="img-fluid rounded" style="max-height: 260px; object-fit: contain;" />
                    </div>
                    <p class="small fw-bold text-dark text-center mb-0 px-2 py-1">
                      Guidance by alumni Mr. Prathmesh Palhade (2024 Batch) regarding Internship
                    </p>
                  </div>
                </div>
                <div class="col-12 col-md-6">
                  <div class="card h-100 border p-2 bg-light">
                    <div class="bg-white rounded p-2 d-flex align-items-center justify-content-center mb-2">
                      <img src="https://mechanical.pccoepune.com/student_corner/img/alumini/rima-topagi-2018-batch.jpg"
                        alt="Ms. Rima Topagi (2018 Batch) visit for Higher Study Cell Inauguration" class="img-fluid rounded" style="max-height: 260px; object-fit: contain;" />
                    </div>
                    <p class="small fw-bold text-dark text-center mb-0 px-2 py-1">
                      Ms. Rima Topagi (2018 Batch) visit for Higher Study Cell Inaguration
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Notable Alumni -->
          <div class="content-card overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-award me-2"></i>Notable Alumni of Mechanical Department
            </h6>
            <div class="p-4">
              <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle small mb-0">
                  <thead class="table-dark">
                    <tr>
                      <th class="text-center" style="width: 60px;">Sr. No.</th>
                      <th>Full Name of Alumni</th>
                      <th>Profession</th>
                      <th>About Student Experience</th>
                      <th>Achievements</th>
                      <th>Department</th>
                      <th class="text-center" style="width: 110px;">Year of Passing</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="text-center">1</td>
                      <td class="fw-semibold">Mr. Prasad Shrirame</td>
                      <td>Product and International Business Head at Godrej and Boyce</td>
                      <td>14 years</td>
                      <td>Nil</td>
                      <td>Mechanical</td>
                      <td class="text-center">2011</td>
                    </tr>
                    <tr>
                      <td class="text-center">2</td>
                      <td class="fw-semibold">Mr. Namdeo Sakore</td>
                      <td>Manager at Vanderlande</td>
                      <td>12 years 1.Kone Cranes - 6 years - Senior Design Engineer Vanderlande - 6 - Manager</td>
                      <td>Best project of year in Vanderlande</td>
                      <td>Mechanical</td>
                      <td class="text-center">2012</td>
                    </tr>
                    <tr>
                      <td class="text-center">3</td>
                      <td class="fw-semibold">Mr. Lakhan A. Patil</td>
                      <td>State Tax Inspector(STI) at GST Office</td>
                      <td>&nbsp;</td>
                      <td>
                        1)Served as Sector Officer during Loksabha and Vidhansabha Elections 2019 for 184-Byculla constituency<br />
                        2) Taken various actions on return defaulters and have taken actions as per law to recover dues from dealers.<br />
                        3) Assisted higher authority in scrutiny and assessment of dealers.<br />
                        4)Served as assistant nodal officer in Loksabha and Vidhansabha Elections 2024 for 208-Vadgavsheri constituency
                      </td>
                      <td>Mechanical</td>
                      <td class="text-center">2012</td>
                    </tr>
                    <tr>
                      <td class="text-center">4</td>
                      <td class="fw-semibold">Mr. Vinesh More</td>
                      <td>Associate Director at Distil Education &amp; Technology Pvt. Ltd.</td>
                      <td>12 years in Distil Education</td>
                      <td>1. Assisted more than 10000 students to get jobs and technical skills thorugh his work 2. North Maharashtra Best Businessman Award by Lokmat</td>
                      <td>Mechanical</td>
                      <td class="text-center">2012</td>
                    </tr>
                    <tr>
                      <td class="text-center">5</td>
                      <td class="fw-semibold">Shubham S. Karad</td>
                      <td>Manager at ENPRO</td>
                      <td>5 years in ENPRO as Operation Specialist</td>
                      <td>Represented company at national level, SAP Implementation, S-4HANA Implementation</td>
                      <td>Mechanical</td>
                      <td class="text-center">2019</td>
                    </tr>
                    <tr>
                      <td class="text-center">6</td>
                      <td class="fw-semibold">Aakash Masaram</td>
                      <td>Manager at Infosys</td>
                      <td>3 years 1. Infosys - 2.5 years - Senior onsultanat 2. Infogain - 6 months - Senior Executive</td>
                      <td>Insta Award Winner at Infosys</td>
                      <td>Mechanical</td>
                      <td class="text-center">2018</td>
                    </tr>
                    <tr>
                      <td class="text-center">7</td>
                      <td class="fw-semibold">Mr. Yash Dhake</td>
                      <td>3D EXCITE Industry Process Consultant Consultant at Dassault Systemes</td>
                      <td>06 Years</td>
                      <td>1. 3DS Innovation Forwards</td>
                      <td>Mechanical</td>
                      <td class="text-center">2018</td>
                    </tr>
                    <tr>
                      <td class="text-center">8</td>
                      <td class="fw-semibold">Ms. Shubhada Padwal</td>
                      <td>Sales Excellence Specialist at Herman</td>
                      <td>
                        I. 2019-2020 - Quantiphi Analytics, Mumbai ; Product Strategist;<br />
                        II. 2020-2022- Technical University of Munich (TUM), Germany- Masters in Management Degree<br />
                        III. 2023-2024- Harman International, Pune; Product Strategist<br />
                        IV. 2024- Harman International, Pune; Sales Excellence Specialist
                      </td>
                      <td>Nil</td>
                      <td>Mechanical</td>
                      <td class="text-center">2019</td>
                    </tr>
                    <tr>
                      <td class="text-center">9</td>
                      <td class="fw-semibold">Mr. Nitin Shinde</td>
                      <td>Engineering Assistant at ONGC</td>
                      <td>05 years in ONGC</td>
                      <td>NA</td>
                      <td>Mechanical</td>
                      <td class="text-center">2019</td>
                    </tr>
                    <tr>
                      <td class="text-center">10</td>
                      <td class="fw-semibold">Ms. Sejal Baser</td>
                      <td>Engineer at Dassault Sstemes</td>
                      <td>2.5 Years 1. Coditas - 1.8 Years - Software Engineer 2. Dassault Systems - 8 months - Software Engineer</td>
                      <td>Patent on Emersion Cooling</td>
                      <td>Mechanical</td>
                      <td class="text-center">2022</td>
                    </tr>
                  </tbody>
                </table>
              </div>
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
