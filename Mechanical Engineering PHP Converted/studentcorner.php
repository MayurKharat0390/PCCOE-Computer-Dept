<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>M.Tech Computational Mechanics Student Corner | Syllabus &amp; Timetables | PCCoE</title>
  <meta name="description"
    content="Your hub for M.Tech Computational Mechanics resources at PCCoE. Get the official syllabus, academic calendar, university toppers, and admission details.">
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
        <a href="me-computational.php">M.Tech Computational Mechanics</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Student Corner</span>
      </nav>
      <h1 class="page-title">Student Corner</h1>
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
                <li class="sidebar-nav-item active"><a href="studentcorner.php">Student Corner <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="mec-alumni.php">Alumni <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="mec-contact.php">Contact <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="card border-0 shadow-sm p-4">
            <div class="accordion" id="compStudentAccordion">

              <!-- 1. ADMISSION -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compAdmission" aria-expanded="true">Admission</button>
                </h2>
                <div id="compAdmission" class="accordion-collapse collapse show" data-bs-parent="#compStudentAccordion">
                  <div class="accordion-body small lh-lg">
                    <h6 class="fw-bold text-primary">P.G. Engineering (M.Tech.) Admission</h6>
                    <p>The P.G. Engineering program is a full-time two-year post graduation programme aimed towards all-round development of students for industry, academia and research.</p>
                    <h6 class="fw-bold">Eligibility Criteria</h6>
                    <ol>
                      <li><strong>Maharashtra Candidature &amp; All India Candidature Candidates:</strong> Indian National; Bachelor Degree in relevant Engineering/Technology with at least 50% marks (45% for Backward class/PwD of Maharashtra); valid GATE score; for sponsored candidates, minimum 2 years full-time work experience.</li>
                      <li><strong>NRI / OCI / PIO / Foreign National:</strong> Bachelor Degree in relevant Engineering/Technology with at least 50% marks and criteria declared by appropriate authority.</li>
                    </ol>
                    <h6 class="fw-bold mt-3">Documents Required at the Time of Admission</h6>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-primary"><tr><th style="width: 70px;">Sr. No.</th><th>Documents</th></tr></thead>
                        <tbody>
                          <tr><td>1</td><td>Allotment Letter and ARC Confirmation Letter</td></tr>
                          <tr><td>2</td><td>MHT-CET / GATE Exam Score Card</td></tr>
                          <tr><td>3</td><td>Statement of Marks – SSC (10th)</td></tr>
                          <tr><td>4</td><td>Statement of Marks – HSC (12th)</td></tr>
                          <tr><td>5</td><td>Diploma / Degree Mark sheet</td></tr>
                          <tr><td>6</td><td>Leaving Certificate / Transfer Certificate</td></tr>
                          <tr><td>7</td><td>Equivalent / Migration Certificate (if applicable)</td></tr>
                          <tr><td>8</td><td>Certificate of Indian Nationality in the name of the Candidate</td></tr>
                          <tr><td>9</td><td>Domicile Certificate (if applicable)</td></tr>
                          <tr><td>10</td><td>Caste Certificate (if applicable)</td></tr>
                          <tr><td>11</td><td>Caste Validity</td></tr>
                          <tr><td>12</td><td>Non-Creamy Layer Certificate (if applicable)</td></tr>
                          <tr><td>13</td><td>Tahsildar Income Certificate</td></tr>
                          <tr><td>14</td><td>Certificates in Performa A, B, C, D, E, G, J, K, L, O, U and V as applicable</td></tr>
                          <tr><td>15</td><td>Gap Certificate (if applicable)</td></tr>
                          <tr><td>16</td><td>Aadhaar Card and PAN Card (True Copy)</td></tr>
                          <tr><td>17</td><td>Any other relevant document</td></tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 2. SYLLABUS -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compSyllabus">Syllabus</button>
                </h2>
                <div id="compSyllabus" class="accordion-collapse collapse" data-bs-parent="#compStudentAccordion">
                  <div class="accordion-body">
                    <a href="syllabus-pg.php" class="btn btn-primary rounded-pill px-4">View Postgraduate Syllabus</a>
                  </div>
                </div>
              </div>

              <!-- 3. ACADEMIC CALENDAR -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compCalendar">Academic Calendar</button>
                </h2>
                <div id="compCalendar" class="accordion-collapse collapse" data-bs-parent="#compStudentAccordion">
                  <div class="accordion-body">
                    <div class="pdf-card">
                      <div class="pdf-card-left">
                        <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                        <div class="pdf-info">
                          <div class="pdf-title">M.E. Heat Power SY - 2021-22 Academic Calendar</div>
                          <div class="pdf-meta">PDF Document</div>
                        </div>
                      </div>
                      <a href="https://mechanical.pccoepune.com/pg/vender/files/academic_calendar/SY%20M.Tech%202021-22.pdf" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 4. UNIVERSITY RANK HOLDERS -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compRanks">University Rank Holders</button>
                </h2>
                <div id="compRanks" class="accordion-collapse collapse" data-bs-parent="#compStudentAccordion">
                  <div class="accordion-body text-center">
                    <h6 class="fw-bold mb-3">University Toppers</h6>
                    <div class="row g-3 mb-4">
                      <div class="col-12 col-md-6"><img src="https://mechanical.pccoepune.com/pg/toppers/university-toppers-1.jfif" class="img-fluid rounded shadow-sm" alt="University Toppers 1"></div>
                      <div class="col-12 col-md-6"><img src="https://mechanical.pccoepune.com/pg/toppers/university-toppers-2.jfif" class="img-fluid rounded shadow-sm" alt="University Toppers 2"></div>
                    </div>
                    <h6 class="fw-bold mb-3">2019-20 SEM-I TOPPERS</h6>
                    <img src="https://mechanical.pccoepune.com/pg/toppers/university-toppers-3.jpg" class="img-fluid rounded shadow-sm" alt="2019-20 Sem-I Toppers">
                  </div>
                </div>
              </div>

              <!-- 5. EXAMINATION -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compExam">Examination</button>
                </h2>
                <div id="compExam" class="accordion-collapse collapse" data-bs-parent="#compStudentAccordion">
                  <div class="accordion-body">
                    <a href="http://www.pccoepune.com/timetable-examinations.php" target="_blank" rel="noopener noreferrer" class="btn btn-primary rounded-pill px-4">Examination Timetable</a>
                  </div>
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
