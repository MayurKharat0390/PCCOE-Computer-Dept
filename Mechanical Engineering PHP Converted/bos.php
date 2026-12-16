<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>Board of Studies (BoS) | Mechanical Engineering Dept. | PCCOE Pune</title>
  <meta name="description"
    content="Meet the esteemed Board of Studies (BoS) at PCCOE Pune's Mechanical Dept. Our board features top industry experts & academicians shaping our industry-aligned curriculum.">
  <meta name="keywords"
    content="Board of Studies mechanical engineering, PCCOE BoS, mechanical engineering curriculum pune, academic council pccoe">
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
        <span>About us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Board Of Studies (BOS)</span>
      </nav>
      <h1 class="page-title">Board of Studies (BoS)</h1>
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
          <?php $sidebarSection = 'About us'; require __DIR__ . '/partials/sidebar.php'; ?>
          <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="card border-0 shadow-sm p-4 mb-4">
            <p class="text-muted lh-lg mb-4">
              The Board of Studies of Pimpri Chinchwad College of Engineering (PCCoE) has been constituted for a term
              of three years commencing from 2nd January 2021 to 31st Dec 2023 as per UGC Guidelines for Autonomous Colleges.
            </p>

            <div class="table-responsive mb-4">
              <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary">
                  <tr>
                    <th class="text-center" style="width: 70px;">Sr. No.</th>
                    <th>Name of Member</th>
                    <th>Category</th>
                    <th>Nominated by</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><td class="text-center">1</td><td>Dr. P. R. Kale, Professor<br>Head of Department</td><td>Chairman</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">2</td><td>Dr. Padmakar A. Deshmukh, Professor<br>Specialization - Heat Power Engineering</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">3</td><td>Dr. Narendra R. Deore, Professor<br>Specialization: Computational Fluid Dynamics</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">4</td><td>Dr. C. L. Ladekar, Associate Professor<br>Specialization: Heat Transfer</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">5</td><td>Dr. U. G. Potdar, Professor<br>Specialization: Combustion</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">6</td><td>Dr. Sanjay P. Salve, Associate Professor<br>Specialization: Refrigeration &amp; Air Conditioning</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">7</td><td>Dr. N. Vivekanandan, Associate Professor<br>Specialization: Industrial Safety</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">8</td><td>Dr. S. B. Matekar – Associate Professor<br>PG Coordinator: Design Engineering<br>Specialization: CAD/CAM</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">9</td><td>Dr. Mrs. N. A. Mandhare - Associate Professor<br>Specialization: Turbomachines</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">10</td><td>Mr. A. A. Panchawadkar, Associate Professor<br>Specialization: Noise Vibration &amp; Harshness</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">11</td><td>Dr. Mrs. J. A. Goyal - Assistant Professor<br>Specialization: Energy Engineering</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">12</td><td>Mr. Sanjiwan K. Bhoite, Associate Professor<br>Module Coordinator - Manufacturing Engineering</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">13</td><td>Mr. U. I. Shaikh – Asst. Professor<br>Module Coordinator – Thermal Engineering</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">14</td><td>Dr. R. A. Gujar - Associate Professor<br>Module Coordinator - Robotics and Automation Engg</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">15</td><td>Dr. L. V Awadhani – Associate Professor<br>Module Coordinator – Design Engineering</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">16</td><td>Dr. A. B. Lingayat, Asst. Professor, PG Coordinator - Computational Mechanics<br>Module Coordinator - Proficiency Courses</td><td>Subject Expert</td><td>Ex-officio</td></tr>
                  <tr><td class="text-center">17</td><td>Dr. Gautam S. Chandekar<br>HOD, Mechanical Engineering Department, Cummins College of Engineering, Pune<br>Gautam.chandekar@cumminscollege.in, 7020196272</td><td>University Nominee</td><td>VC. SPPU</td></tr>
                  <tr><td class="text-center">18</td><td>Dr. D. G. Thakur, Professor<br>Department of Mechanical Engineering, Defense Institute of Advanced Technology, Pune</td><td>Subject Expert other than Parent University</td><td>Academic Council</td></tr>
                  <tr><td class="text-center">19</td><td>Dr. Suhas S. Mohite, Professor<br>Mechanical Department, COEP, Pune</td><td>Subject Expert other than Parent University</td><td>Academic Council</td></tr>
                  <tr><td class="text-center">20</td><td>Dr. Hemant Raghunath Sonawane<br>Executive Director Pune Metro, Pune<br>9309526096, hemantrsonawane@gmail.com</td><td>Industry Representative</td><td>Director. PCCOE</td></tr>
                  <tr><td class="text-center">21</td><td>Mr. Rahul Yadav<br>Vice President, Anand Group of Industries, Chakan Pune<br>9667715469, rahul.yadav@anandgroupindia.com</td><td>Industry Representative</td><td>Director. PCCOE</td></tr>
                  <tr><td class="text-center">22</td><td>Ms. Shubhda Padwal<br>Harman International Pvt Ltd, Pune<br>9850229045, shubhdapadwal53@gmail.com</td><td>Alumni Representative</td><td>Director. PCCOE</td></tr>
                  <tr><td class="text-center">23</td><td>Mr. Vidyul Mhetras<br>Founder and CEO, VINIDAS Gurukulam of Entrepreneurship and HRD<br>vidyut-training@hotmail.com, 9665722228</td><td>Experts for special courses of Studies</td><td>Director. PCCOE</td></tr>
                  <tr><td class="text-center">24</td><td>Mr. Rajendra Londhe<br>GM, Kubota Agriculture Machinery (I) Pvt. Ltd, Pune<br>Raju_londhe@reddiffmail.com, 9922921173</td><td>Experts for special courses of Studies</td><td>Director. PCCOE</td></tr>
                  <tr><td class="text-center">25</td><td>Dr. Nitin Gulhane, Professor, VJTI Mumbai</td><td>Academic Representative</td><td>Invitee</td></tr>
                  <tr><td class="text-center">26</td><td>Dr. Santosh S. Hosmani<br>Professor, Department of Metallurgical Engineering and Materials Science, IIT, Indore<br>09752804241, sshosmani@iiti.ac.in, santosh.hosa@gmail.com</td><td>Academic Representative</td><td>Invitee</td></tr>
                  <tr><td class="text-center">27</td><td>Dr. Nitesh P. Yelve<br>Assistant Professor, Mechanical Engineering Department, IIT, Bombay, Mumbai<br>9223345096, nilesh.yevle@iib.ac.in</td><td>Academic Representative</td><td>Invitee</td></tr>
                </tbody>
              </table>
            </div>

            <h4 class="fw-bold mb-3" style="color: var(--pccoe-navy-darkest);">Functions of Board of Studies</h4>
            <ul class="text-muted lh-lg mb-4">
              <li>To assist in preparing syllabi for various courses keeping in view the objectives of the college, interest of the stakeholders and national requirement for consideration and approval of the Academic Council;</li>
              <li>Suggest methodologies for innovative teaching and evaluation techniques;</li>
              <li>Co-ordinate research, teaching, extension and other academic activities in the department/college.</li>
            </ul>

            <h4 class="fw-bold mb-3" style="color: var(--pccoe-navy-darkest);">Minutes of Meetings</h4>
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 7 Jan 2021)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/BOS-Mechanical-MOM-7-1-21.PDF" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 25 June 2021)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/BOS-MOM-2nd-25.06.2021.PDF" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 12 Oct 2021)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/MOM_BoS_3_dated%2012.10.2021.pdf" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 09 June 2022)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/MOM_of_4th_BOS_meeting.PDF" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 18 Jan 2023)</div>
                      <div class="pdf-meta">5th BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/5th%20BOS%20meeting%20MOM_dated%2018%20Jan%202023.pdf" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 30 Nov 2024)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/Minutes-of-Meeting-(Dt.%2030%20Nov%202024).pdf" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 28 May 2025)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/Minutes-of-Meeting-(Dt-28-May-2025).pdf" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 29 Nov 2025)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/MOM_Dt_29Nov2025.pdf" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="pdf-card">
                  <div class="pdf-card-left">
                    <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="pdf-info">
                      <div class="pdf-title">Minutes of Meeting (Dt. 29 Apr 2026)</div>
                      <div class="pdf-meta">BOS Meeting</div>
                    </div>
                  </div>
                  <a href="https://mechanical.pccoepune.com/vender/files/bos_minute_meet/MOM_Dt_29Apr2026.pdf" target="_blank" rel="noopener noreferrer" class="pdf-download-btn" title="Download PDF" aria-label="Download PDF"><i class="fa-solid fa-download"></i></a>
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
