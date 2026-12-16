<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>HOD's Message &amp; Profile: Dr. Sonali D. Patil | PCCOE Pune Computer</title>
  <meta name="description"
    content="Read the message from Dr. Sonali Patil, Head of Computer Engineering at PCCOE Pune. Explore her vision for students and the department's future.">
  <meta name="keywords"
    content="HOD's message computer engineering, Dr. Sonali Patil PCCOE, Head of Department message, PCCOE Pune computer HOD, engineering college leadership, faculty message to students, Pimpri Chinchwad College of Engineering, computer HOD profile, vision for engineering students">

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

  <!-- Core Custom Stylesheet -->
  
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
        <span class="current-page">HOD Desk</span>
      </nav>
      <h1 class="page-title">Head of Department (HOD) Desk</h1>
      <p class="page-subtitle">
        Message and educational philosophy from Dr. Sonali D. Patil, Professor and Head of the Department of Computer Engineering.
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
        <li class="active"><a href="hod-desk.php"><i class="fa-solid fa-chevron-right"></i> HOD Desk</a></li>
        <li><a href="bos.php"><i class="fa-solid fa-chevron-right"></i> Board Of Studies</a></li>
        <li><a href="dab.php"><i class="fa-solid fa-chevron-right"></i> Department Advisory Board (DAB)</a></li>
      </ul>

      <!-- PCCOE Virtual Tour Video Section -->
      <?php require __DIR__ . '/partials/video-card.php'; ?>
    </aside>

    <!-- Main Message Article (col-lg-9 col-md-8) -->
    <article class="col-12 col-lg-9 col-md-8 page-article">

      <!-- Message from Honorable HOD -->
      <section class="content-card">
        <div class="content-card-header">
          <h2 class="content-card-title">
            <i class="fa-solid fa-quote-left"></i> MESSAGE FROM HONORABLE HOD
          </h2>
          <span class="content-card-badge">Department Leadership</span>
        </div>

        <div class="hod-profile-layout">
          
          <!-- HOD Headshot & Profile Box -->
          <article class="faculty-card profile-card">
            <div class="profile-photo-wrap">
              <img class="profile-photo"
                src="https://computer.pccoepune.com/assets/images/faculty/mrs-sonali-patil.JPG"
                alt="Dr. Sonali D. Patil - Head of Department">
            </div>
            <h3 class="faculty-card-name">Dr. Sonali D. Patil</h3>
            <p class="faculty-card-desig">Professor and Head of Department</p>
          </article>

          <!-- Official Message Content -->
          <div style="font-size: 0.95rem; line-height: 1.8; color: var(--text-secondary); text-align: justify;">
            <p style="margin-bottom: 14px;">
              <strong style="color: var(--pccoe-navy-darkest); font-size: 1.05rem;">The Goal of Education is advancement of knowledge.</strong> The vision of the department is to become a premier hub in Computer Engineering. To achieve this, a student-centric approach is practiced by all faculty members. All the faculties have good expertise in their respective domains and are versatile enough to train the students to meet the current market scenario.
            </p>
            <p style="margin-bottom: 0;">
              State-of-the-art infrastructure is available for conducting laboratory practicals, research, and teaching. Our goal has always been to build a strong academic foundation, discipline, mentoring, counseling, ethics, values, skill building, personality development, showcasing talent, stimulating creativity, alumni relations, and much more.
            </p>
          </div>

        </div>
      </section>

      <!-- Best Practices at Department -->
      <section class="content-card">
        <div class="content-card-header">
          <h2 class="content-card-title">
            <i class="fa-solid fa-star"></i> Best Practices at Department
          </h2>
          <span class="content-card-badge">Excellence Pillars</span>
        </div>
        <div class="outcomes-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
          <div class="outcome-card">
            <div class="outcome-tag"><i class="fa-solid fa-graduation-cap"></i> Academic Structure</div>
            <div class="outcome-title">Academic Coordinators</div>
            <div class="outcome-desc">Dedicated coordinators ensuring personalized academic tracking, course alignment, and curriculum progress.</div>
          </div>
          <div class="outcome-card">
            <div class="outcome-tag"><i class="fa-solid fa-certificate"></i> Specialized Learning</div>
            <div class="outcome-title">Honours &amp; Minor Courses</div>
            <div class="outcome-desc">Advanced specialization opportunities in AI, Cyber Security, Cloud Computing, and Data Science.</div>
          </div>
          <div class="outcome-card">
            <div class="outcome-tag"><i class="fa-solid fa-flask"></i> Scientific Inquiry</div>
            <div class="outcome-title">Research &amp; Development</div>
            <div class="outcome-desc">Empowering student and faculty publication in high-impact Scopus/WoS indexed journals and patents.</div>
          </div>
          <div class="outcome-card">
            <div class="outcome-tag"><i class="fa-solid fa-users-gear"></i> Focus Groups</div>
            <div class="outcome-title">Research Special Interest Groups (SIGs)</div>
            <div class="outcome-desc">Collaborative student-faculty clusters targeting frontier domains like Blockchain, IoT, and Computer Vision.</div>
          </div>
          <div class="outcome-card">
            <div class="outcome-tag"><i class="fa-solid fa-microchip"></i> Infrastructure</div>
            <div class="outcome-title">Specialized Labs</div>
            <div class="outcome-desc">Hands-on computing environments with GPU supercomputing, IoT kits, and industry-sponsored software suites.</div>
          </div>
          <div class="outcome-card">
            <div class="outcome-tag"><i class="fa-solid fa-hands-holding-child"></i> Mentorship</div>
            <div class="outcome-title">Parent Teacher Guardian (PTG) Scheme</div>
            <div class="outcome-desc">Continuous personal mentoring, psychological counseling, and active communication with parents.</div>
          </div>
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
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <!-- JavaScript -->
  
  <script src="../assets/js/main.js"></script>
</body>

</html>
