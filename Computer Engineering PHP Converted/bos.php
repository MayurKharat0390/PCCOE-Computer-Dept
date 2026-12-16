<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Computer Engineering Board of Studies (BOS) | PCCOE Pune</title>
  <meta name="description"
    content="Meet the Board of Studies (BOS) for Computer Engineering at PCCOE Pune. Our board features top academicians and industry experts shaping our contemporary autonomous curriculum.">
  <meta name="keywords"
    content="PCCOE Board of Studies, computer engineering BOS Pune, B.Tech curriculum design, PCCOE syllabus committee, Pimpri Chinchwad College of Engineering, academic governance, PCCOE BOS members, industry expert academic board, computer engineering curriculum 2026, top engineering syllabus Pune">
  <meta name="author" content="PCCOE Computer Engineering Dept">

  <!-- Favicon -->
  <link href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png" rel="icon" sizes="32x32" type="image/png" />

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

  <!-- Core Design System Stylesheet -->
  
  <!-- Shared Design System & Component Styles (assets/css/style.css) -->
  <link rel="stylesheet" href="../assets/css/style.css?v=20261216-rwd">
</head>

<body>

  <!-- ==========================================================================
       1. TOP UTILITY STRIP (Contacts, Socials, Direct Admissions & Accessibility)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-header.php'; ?>


  <!-- ==========================================================================
       4. PAGE HEADER BANNER
       ========================================================================== -->
  
  <!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
  <section class="page-header-banner" aria-label="Page Title & Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="./"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>About us</span>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="current-page">Board Of Studies</span>
      </nav>
      <h1 class="page-title">Board of Studies (BOS)</h1>
      <p class="page-subtitle">
        Curriculum governance, academic policies, and contemporary syllabus design steered by esteemed academicians,
        industry leaders, and research experts.
      </p>
    </div>
  </section>

  <!-- ==========================================================================
       5. MAIN CONTENT WITH SIDEBAR (Bootstrap 5 Grid)
       ========================================================================== -->
  
  <!-- Main Page Content Container (Bootstrap 5 Grid) -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <!-- Left Sidebar: About Us Navigation & Video Section (col-lg-3 col-md-4) -->
      <aside class="col-12 col-lg-3 col-md-4 internal-sidebar" aria-label="About Us Navigation">
        <div class="sidebar-heading">
          <i class="fa-solid fa-compass"></i> About Us
        </div>
        <ul class="sidebar-menu">
          <li><a href="about.php"><i class="fa-solid fa-chevron-right"></i> About Department</a></li>
          <li><a href="hod-desk.php"><i class="fa-solid fa-chevron-right"></i> HOD Desk</a></li>
          <li class="active"><a href="bos.php"><i class="fa-solid fa-chevron-right"></i> Board Of Studies</a></li>
          <li><a href="dab.php"><i class="fa-solid fa-chevron-right"></i> Department Advisory Board (DAB)</a></li>
        </ul>

        <!-- PCCOE Virtual Tour Video Section -->
        <?php require __DIR__ . '/partials/video-card.php'; ?>
      </aside>

      <!-- Main Content Area (col-lg-9 col-md-8) -->
      <article class="col-12 col-lg-9 col-md-8 page-article">

        <!-- 1. BOARD OF STUDIES MEMBERSHIP -->
        <section class="content-card" id="bos-members">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users"></i> BOARD OF STUDIES (BOS) COMMITTEE
            </h2>
            <span class="content-card-badge">Academic Governance</span>
          </div>

          <p class="lead-paragraph">
            The Board of Studies (BOS) in Computer Engineering formulates, reviews, and modernizes the curriculum
            structure, course syllabi, and academic evaluation norms in consultation with industry experts, premier
            institute academicians, alumni, and faculty members.
          </p>

          <!-- Live Search Box -->
          <div class="input-group mb-3 shadow-sm" role="search">
            <span class="input-group-text bg-white border-end-0 text-muted">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </span>
            <input type="search" id="bosMemberSearch" class="form-control border-start-0 ps-0"
              aria-label="Search BOS member by name, category, or role"
              placeholder="Search BOS member by name, category, or role...">
          </div>

          <div class="bos-table-wrap">
            <table class="bos-table" id="bosCommitteeTable">
              <thead>
                <tr>
                  <th style="width: 80px; text-align: center;">Sr. No.</th>
                  <th>Name of Member</th>
                  <th style="width: 250px;">Category</th>
                  <th style="width: 180px;">Nominated by</th>
                </tr>
              </thead>
              <tbody>
                <tr style="background: #fefce8; font-weight: 600;">
                  <td style="text-align: center; color: var(--pccoe-navy); font-weight: 800;">1</td>
                  <td>
                    <strong style="color: var(--pccoe-navy-darkest);">Dr. Sonali Patil</strong>, Professor &amp; Head of
                    Department
                  </td>
                  <td><span
                      style="background: var(--pccoe-gold-soft); color: var(--pccoe-navy-darkest); padding: 3px 10px; border-radius: 4px; font-weight: 700;">Chairman</span>
                  </td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td style="text-align: center;">2</td>
                  <td>Dr. K. Rajeswari, Professor</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td style="text-align: center;">3</td>
                  <td>Dr. Sudeep Thepade, Professor</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td style="text-align: center;">4</td>
                  <td>Dr. Swati Shinde, Professor</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td style="text-align: center;">5</td>
                  <td><strong>Dr. Geetanjali Kale</strong>, Head, Department of Computer Engineering, PICT Pune</td>
                  <td>University Nominee</td>
                  <td>VC-SPPU</td>
                </tr>
                <tr>
                  <td style="text-align: center;">6</td>
                  <td><strong>Dr. H.S. Guruprasad</strong>, Professor, BMS College of Engineering, Bangalore, Karnataka,
                    India</td>
                  <td>Subject Expert other than Parent University</td>
                  <td>Academic Council</td>
                </tr>
                <tr>
                  <td style="text-align: center;">7</td>
                  <td><strong>Dr. O. P. Vyas</strong>, Director, IIT Naya Raipur</td>
                  <td>Subject Expert other than Parent University</td>
                  <td>Academic Council</td>
                </tr>
                <tr>
                  <td style="text-align: center;">8</td>
                  <td><strong>Mr. Manoj Apte</strong>, Global Head - Learning &amp; Development, Persistent University,
                    Persistent Systems</td>
                  <td>Industry Representative</td>
                  <td>Chairman</td>
                </tr>
                <tr>
                  <td style="text-align: center;">9</td>
                  <td><strong>Mr. Ronald Mascarenhas</strong>, Senior Solution Consultant at SAS</td>
                  <td>Alumnus Representative</td>
                  <td>Chairman</td>
                </tr>
                <tr>
                  <td style="text-align: center;">10</td>
                  <td><strong>Dr. Abhijat Vichare</strong>, Abhijat Research and Software Consultant, System Software
                  </td>
                  <td>Invitee from Research Organization</td>
                  <td>Chairman</td>
                </tr>
                <tr>
                  <td style="text-align: center;">11</td>
                  <td><strong>Mr. Rahul Kulkarni</strong>, Co-Founder DoNew Innovations LLP, Pune</td>
                  <td>Invitee from Research Organization</td>
                  <td>Chairman</td>
                </tr>
                <tr>
                  <td style="text-align: center;">12</td>
                  <td>All Department faculties</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- 2. MINUTES OF MEETING (MoM) -->
        <section class="content-card" id="bos-mom">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> MINUTES OF MEETING (MoM)
            </h2>
            <span class="content-card-badge">Official Records</span>
          </div>

          <p style="font-size: 0.925rem; color: var(--text-secondary); margin-bottom: 14px;">
            Access and download verified Minutes of Meetings (MoM) approved by the Computer Engineering Board of
            Studies:
          </p>

          <div class="pdf-grid">
            <!-- 11th BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/11th-BOS-MOM-2025-22-nov.pdf"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">11th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 22 November 2025</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 10th BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/bos-10th-mom-2025-may.pdf"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">10th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 22 May 2025</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 9th BOS MoM -->
            <a class="pdf-card"
              href="https://computer.pccoepune.com/assets/docs/BOS/Computer_MoM_%209th_BoS_29112024-1.pdf"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">9th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 29 November 2024</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 8th BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/8th%20BOS_0001.pdf" target="_blank"
              rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">8th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 07 May 2024</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 7th BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/MoM_7th%20BOS_25_07_2023.PDF"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">7th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 25 July 2023</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 6th BOS MoM -->
            <a class="pdf-card"
              href="https://computer.pccoepune.com/assets/docs/BOS/MoM_6th%20BoS_Computer%20Engg_22.5.23%20(3).pdf"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">6th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 22 May 2023</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 5th BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/MoM_5th%20BOS_27_01_2023.PDF"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">5th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 27 January 2023</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 4th BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/MoM_4th%20BOS_14_06_2022.PDF"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">4th BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 14 June 2022</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 3rd BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/MoM_3rd%20BoS_13_10_2021.pdf"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">3rd BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 13 October 2021</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 2nd BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/MoM_2nd%20BoS_23_06_2021.PDF"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">2nd BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 23 June 2021</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <!-- 1st BOS MoM -->
            <a class="pdf-card" href="https://computer.pccoepune.com/assets/docs/BOS/MoM_1st%20BoS_07_1_2021.PDF"
              target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">1st BOS Minutes of Meeting</span>
                  <span class="pdf-meta"><i class="fa-regular fa-calendar-days"></i> Dt. 07 January 2021</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
          </div>
        </section>

      </article>
    </div>
  </main>

  <!-- ==========================================================================
       6. MASTER FOOTER (Bootstrap 5 Grid)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-footer.php'; ?>


  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

  <!-- JavaScript -->
  
  <script src="../assets/js/main.js"></script>

  <!-- Live BOS Search Filter Script -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const searchInput = document.getElementById('bosMemberSearch');
      const table = document.getElementById('bosCommitteeTable');
      if (searchInput && table) {
        searchInput.addEventListener('input', (e) => {
          const filter = e.target.value.toLowerCase();
          const rows = table.querySelectorAll('tbody tr');
          rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
          });
        });
      }
    });
  </script>
</body>

</html>