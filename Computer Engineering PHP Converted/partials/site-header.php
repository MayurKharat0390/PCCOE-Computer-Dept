<?php
$currentPage = strtolower(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$aliases = ['m-tech-coordinators-desk.php'=>'m-tech-about.php','m-tech-faculty.php'=>'m-tech-about.php','m-tech-academic.php'=>'m-tech-about.php','m-tech-research-dev.php'=>'m-tech-about.php','m-tech-industry.php'=>'m-tech-about.php','m-tech-activitie.php'=>'m-tech-about.php','m-tech-alumini.php'=>'m-tech-about.php','computer-phd.php'=>'phd-Coordinators-desk.php','phd-scholar-detail.php'=>'phd-Coordinators-desk.php'];
$activePage = strtolower(pathinfo($aliases[$currentPage] ?? $currentPage, PATHINFO_FILENAME));
ob_start();
?><header class="top-strip" role="region" aria-label="Top Contact and Admission Strip">
  <div class="container">
    <div class="top-strip-inner">

      <!-- Contact Highlights & Social Links -->
      <div class="top-contact-info">
        <div class="top-contact-item">
          <i class="fa-solid fa-phone-volume"></i>
          <a href="tel:+918087174347" title="Call Admissions Office">+91 - 8087174347</a>
        </div>
        <span class="strip-divider">|</span>
        <div class="top-contact-item">
          <i class="fa-solid fa-envelope"></i>
          <a href="mailto:computer_quries@pccoepune.org"
            title="Email PCCOE Computer Dept">computer_quries@pccoepune.org</a>
        </div>
        <div class="top-social-group">
          <a href="https://www.facebook.com/pages/PCCOE/725095680876531" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://www.linkedin.com/company/pccoe-pune" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="https://twitter.com/pccoe_pune" target="_blank" rel="noopener noreferrer" class="top-social-link"
            title="X (Twitter)"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="https://www.instagram.com/pccoepune/" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>

      <!-- Fast Admission Links & Accessibility -->
      <div class="top-links">
        <a class="top-enquiry-link"
          href="https://forms.zohopublic.in/dmteampcco1/form/PCETForm/formperma/tYvqjs2MVyQV3phz1vyaomCABN2zsmOV12BKDcKD3ck"
          target="_blank" rel="noopener noreferrer">
          <i class="fa-solid fa-bolt"></i> Admission Enquiry 2026-27
        </a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="https://www.pccoepune.com/nirf.php" target="_blank"
          rel="noopener noreferrer">NIRF</a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="https://www.aicte-india.org/feedback/index.php" target="_blank"
          rel="noopener noreferrer">AICTE</a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="nba-docs" target="_blank"
          rel="noopener noreferrer">NBA Portal</a>

        <!-- Accessibility Switchers -->
        <div class="access-tools" title="Accessibility Adjustments">
          <button class="access-btn" id="fontDecrease" title="Decrease Font Size"
            aria-label="Decrease Font Size">A-</button>
          <button class="access-btn" id="fontReset" title="Normal Font Size" aria-label="Normal Font Size">A</button>
          <button class="access-btn" id="fontIncrease" title="Increase Font Size"
            aria-label="Increase Font Size">A+</button>
          <button class="access-btn" id="contrastToggle" title="Toggle High Contrast"
            aria-label="Toggle High Contrast"><i class="fa-solid fa-circle-half-stroke"></i></button>
        </div>
      </div>

    </div>
  </div>
</header>

<!-- ==========================================================================
       2. BRAND IDENTITY HEADER (Institutional Centerpiece)
       ========================================================================== -->
<section class="brand-header" role="banner">
  <div class="container">
    <div class="brand-header-grid">

      <!-- PCCOE Main Emblem -->
      <div class="brand-logo-left">
        <a href="https://www.pccoepune.com/" class="logo-link" title="Pimpri Chinchwad College of Engineering" aria-label="Visit Pimpri Chinchwad College of Engineering website">
          <img src="assets/images/PCCoE-LOGO/pccoe-logo.webp" alt="Pimpri Chinchwad College of Engineering logo"
            class="main-logo-img">
        </a>
      </div>

      <!-- Center Identity Text & Accreditation -->
      <div class="brand-text-center">
        <div class="trust-title">PIMPRI CHINCHWAD EDUCATION TRUST'S (PCET)</div>
        <h1 class="college-name">PIMPRI CHINCHWAD COLLEGE OF ENGINEERING</h1>
        <h2 class="dept-title-text">
          <i class="fa-solid fa-laptop-code" aria-hidden="true"></i>
          <span>DEPARTMENT OF <span class="dept-highlight-name">COMPUTER ENGINEERING</span></span>
        </h2>
        <style>
          .brand-text-center .dept-title-text {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            font-family: var(--font-display, 'Outfit', sans-serif);
            font-size: 1.32rem;
            font-weight: 800;
            color: #ffffff;
            background: linear-gradient(135deg, #042847 0%, #064579 55%, #0a63a8 100%);
            border: 2px solid #e0b33a;
            padding: 0.45rem 1.65rem;
            border-radius: 9999px;
            margin-top: 4px;
            margin-bottom: 10px;
            letter-spacing: 0.08em;
            box-shadow: 0 6px 18px rgba(4, 40, 71, 0.25);
          }
          .brand-text-center .dept-title-text i {
            color: #ffe066;
            font-size: 1.25rem;
          }
          .brand-text-center .dept-highlight-name {
            color: #ffe066;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
          }
          @media (max-width: 575.98px) {
            .brand-text-center .dept-title-text {
              font-size: 0.96rem;
              padding: 0.38rem 1rem;
              letter-spacing: 0.04em;
              flex-wrap: wrap;
              text-align: center;
            }
          }
        </style>

        <!-- Accreditation Ribbon -->
        <div class="accreditation-ribbon">
          <span class="accreditation-item">
            <i class="fa-solid fa-award"></i>
            <strong>NBA</strong> Accredited
          </span>
          <span class="accreditation-sep">•</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-star"></i>
            <strong>NAAC</strong> Accredited with <strong>'A'</strong> Grade
          </span>
          <span class="accreditation-sep">•</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-building-columns"></i>
            An <strong>Autonomous</strong> Institute
          </span>
          <span class="accreditation-sep">•</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-check-double"></i>
            <strong>AICTE</strong> Approved
          </span>
          <span class="accreditation-sep">•</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-university"></i>
            Permanently Affiliated to <strong>SPPU</strong>, Pune
          </span>
        </div>
      </div>

      <!-- PCET Trust Logo -->
      <div class="brand-logo-right">
        <a href="http://pcet.org.in/" class="logo-link" title="Pimpri Chinchwad College of Engineering" target="_blank"
          rel="noopener noreferrer" aria-label="Visit Pimpri Chinchwad College of Engineering website">
          <img src="assets/images/PCCoE-LOGO/pcet-trust-logo.webp" alt="PCET Trust Logo"
            class="trust-logo-img">
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ==========================================================================
       3. PRIMARY NAVIGATION BAR (Sticky Glassmorphic Nav + Mega Dropdowns)
       ========================================================================== -->
<nav class="site-navigation" role="navigation" aria-label="Main Navigation">
  <div class="container nav-container">

    <!-- Mobile Brand Label (visible <= 992px) -->
    <a href="./" class="mobile-nav-brand">
      <i class="fa-solid fa-laptop-code" aria-hidden="true"></i>
      <span>PCCOE Computer</span>
    </a>

    <!-- Navigation Links -->
    <div class="nav-links-wrapper" id="mobileNavDrawer">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">
          <i class="fa-solid fa-laptop-code" aria-hidden="true"></i> Computer Engg.
        </span>
        <button type="button" class="mobile-drawer-close" aria-label="Close Navigation Menu">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <ul class="nav-list">

        <!-- HOME -->
        <li class="nav-item">
          <a href="./" class="nav-link-btn">
            <i class="fa-solid fa-house-chimney"></i> HOME
          </a>
        </li>

        <!-- ABOUT US -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            About us <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="about"><i class="fa-solid fa-angle-right"></i> About
                Department</a></li>
            <li><a class="dropdown-item-link" href="hod-desk"><i class="fa-solid fa-angle-right"></i> HOD Desk</a>
            </li>
            <li><a class="dropdown-item-link" href="bos"><i class="fa-solid fa-angle-right"></i> Board Of Studies
                (BOS)</a></li>
            <li><a class="dropdown-item-link" href="dab"><i class="fa-solid fa-angle-right"></i> Department
                Advisory Board (DAB)</a></li>
          </ul>
        </li>

        <!-- PEOPLE -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            People <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="faculty"><i class="fa-solid fa-angle-right"></i> Faculty
                Directory</a></li>
            <li><a class="dropdown-item-link" href="professor-of-practice"><i class="fa-solid fa-angle-right"></i>
                Professor of Practice</a></li>
            <li><a class="dropdown-item-link" href="admin-staff-profile"><i class="fa-solid fa-angle-right"></i>
                Admin Staff Profile</a></li>
            <li><a class="dropdown-item-link" href="staff-sat-index"><i class="fa-solid fa-angle-right"></i> Staff
                Satisfaction Index</a></li>
          </ul>
        </li>

        <!-- ACADEMICS -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            Academics <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="academic-coordinators-desk"><i
                  class="fa-solid fa-angle-right"></i> Academic Coordinator Desk</a></li>
            <li><a class="dropdown-item-link" href="B-tech-comp"><i class="fa-solid fa-angle-right"></i> B.Tech
                Computer Engineering</a></li>
            <li><a class="dropdown-item-link" href="m-tech-about"><i class="fa-solid fa-angle-right"></i> M.Tech
                Computer Engineering</a></li>
            <li><a class="dropdown-item-link" href="phd-Coordinators-desk"><i class="fa-solid fa-angle-right"></i>
                PhD</a></li>
            <li><a class="dropdown-item-link" href="co-teaching"><i class="fa-solid fa-angle-right"></i>
                Co-Teaching</a></li>
            <li><a class="dropdown-item-link" href="infrastructure"><i class="fa-solid fa-angle-right"></i>
                Infrastructure</a></li>
          </ul>
        </li>

        <!-- RESEARCH -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            Research <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="research-area-sigs"><i class="fa-solid fa-angle-right"></i>
                Research Coordinator Desk</a></li>
            <li><a class="dropdown-item-link" href="publication"><i class="fa-solid fa-angle-right"></i>
                Publication</a></li>
            <li><a class="dropdown-item-link" href="intellectual-property-rights"><i
                  class="fa-solid fa-angle-right"></i> Intellectual Property Rights</a></li>
            <li><a class="dropdown-item-link" href="research-funding"><i class="fa-solid fa-angle-right"></i>
                Research Funding</a></li>
            <li><a class="dropdown-item-link" href="consultancy-sponsored-projects"><i
                  class="fa-solid fa-angle-right"></i> Consultancy/Sponsored Projects</a></li>
          </ul>
        </li>

        <!-- STUDENT CORNER -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            Student Corner <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="syllabus"><i class="fa-solid fa-angle-right"></i> Syllabus</a>
            </li>
            <li><a class="dropdown-item-link" href="timetable-examinations"><i
                  class="fa-solid fa-angle-right"></i> Examination</a></li>
            <li><a class="dropdown-item-link" href="timetable"><i class="fa-solid fa-angle-right"></i>
                Timetable</a></li>
            <li><a class="dropdown-item-link" href="academic-calender"><i class="fa-solid fa-angle-right"></i>
                Academic Calendar</a></li>
            <li><a class="dropdown-item-link" href="stud-sat-index"><i class="fa-solid fa-angle-right"></i> Student
                Satisfaction Index</a></li>
          </ul>
        </li>

        <!-- INDUSTRY INTERACTION -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            Industry Interaction <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="iii-coordinator"><i class="fa-solid fa-angle-right"></i> III
                Coordinator</a></li>
            <li><a class="dropdown-item-link" href="placements"><i class="fa-solid fa-angle-right"></i>
                Placements</a></li>
            <li><a class="dropdown-item-link" href="top-placement"><i class="fa-solid fa-angle-right"></i> Top
                Placements 2026</a></li>
            <li><a class="dropdown-item-link" href="internships"><i class="fa-solid fa-angle-right"></i>
                Internships</a></li>
            <li><a class="dropdown-item-link" href="mou"><i class="fa-solid fa-angle-right"></i> Industry
                Association</a></li>
            <li><a class="dropdown-item-link" href="industrial"><i class="fa-solid fa-angle-right"></i> Industrial
                Visits</a></li>
            <li><a class="dropdown-item-link" href="alumni"><i class="fa-solid fa-angle-right"></i> Alumni</a></li>
          </ul>
        </li>

        <!-- SDW -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            SDW <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="sdw-coordinators-desk"><i class="fa-solid fa-angle-right"></i>
                SDW Coordinator’s Desk</a></li>
            <li><a class="dropdown-item-link" href="sdw-chapters"><i class="fa-solid fa-angle-right"></i>
                Professional Student Chapters</a></li>
            <li><a class="dropdown-item-link" href="sdw-higher-studies"><i class="fa-solid fa-angle-right"></i>
                Higher Studies</a></li>
            <li><a class="dropdown-item-link" href="sdw-student-activities"><i class="fa-solid fa-angle-right"></i>
                Co-Curricular Activities</a></li>
            <li><a class="dropdown-item-link" href="sdw-extra-curricular-activities"><i
                  class="fa-solid fa-angle-right"></i> Extra Curricular Activities</a></li>
            <li><a class="dropdown-item-link" href="sdw-isr-nss-cell"><i class="fa-solid fa-angle-right"></i>
                NSS-ISR Cell</a></li>
            <li><a class="dropdown-item-link" href="sdw-student-welfare"><i class="fa-solid fa-angle-right"></i>
                Student Welfare</a></li>
            <li><a class="dropdown-item-link" href="sdw-magazines"><i class="fa-solid fa-angle-right"></i>
                Magazines</a></li>
          </ul>
        </li>

        <!-- FDW -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            FDW <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="fdw-coordinators-desk"><i class="fa-solid fa-angle-right"></i>
                Coordinator’s Desk</a></li>
            <li><a class="dropdown-item-link" href="fdp-organized"><i class="fa-solid fa-angle-right"></i> FDP
                Organized</a></li>
            <li><a class="dropdown-item-link" href="fdp-attended"><i class="fa-solid fa-angle-right"></i> FDP
                Attended</a></li>
          </ul>
        </li>

        <!-- ACHIEVEMENTS -->
        <li class="nav-item">
          <a href="#" class="nav-link-btn" role="button" aria-haspopup="true" aria-expanded="false">
            Achievements <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link" href="faculty-awards"><i class="fa-solid fa-angle-right"></i> Faculty
                Achievements</a></li>
            <li><a class="dropdown-item-link" href="sdw-student-achievements"><i
                  class="fa-solid fa-angle-right"></i> Student Achievements</a></li>
            <li><a class="dropdown-item-link" href="sdw-awards"><i class="fa-solid fa-angle-right"></i> SDW
                Awards</a></li>
          </ul>
        </li>

        <!-- CONTACT -->
        <li class="nav-item">
          <a href="contact" class="nav-link-btn">CONTACT</a>
        </li>
      </ul>
    </div>

    <!-- Quick Nav Actions -->
    <div class="nav-actions">
      <button class="mobile-menu-toggle" aria-label="Open Navigation Menu">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>

  </div>
</nav><?php
$headerHtml = ob_get_clean();
$headerHtml = preg_replace_callback('~<a\b[^>]*>~i', function ($match) use ($activePage, $currentPage) {
  $tag = $match[0];
  if (!preg_match("~href=[\"']([^\"']+)[\"']~i", $tag, $hm)) return $tag;
  $href = $hm[1];
  $page = strtolower(basename(parse_url($href, PHP_URL_PATH) ?: ''));
  $home = $currentPage === 'index.php' && ($href === './' || $href === 'index.php');
  if (!$home && (!$page || $page !== $activePage)) return $tag;
  if (preg_match("~class=[\"']([^\"']*)[\"']~i", $tag, $cm)) {
    if (!preg_match('~\bactive\b~', $cm[1])) $tag = str_replace($cm[0], 'class="' . trim($cm[1] . ' active') . '"', $tag);
  } else {
    $tag = preg_replace('~^<a\b~i', '<a class="active"', $tag, 1);
  }
  if (!preg_match('~aria-current=~i', $tag)) $tag = preg_replace('~>$~', ' aria-current="page">', $tag, 1);
  return $tag;
}, $headerHtml);
$headerHtml = preg_replace_callback('~(<li class="nav-item">)(.*?)(^[ \t]{8}</li>)~ms', function ($match) {
  if (!preg_match('~<a\b[^>]*\bactive\b~i', $match[2])) return $match[0];
  return '<li class="nav-item active">' . $match[2] . $match[3];
}, $headerHtml);
echo $headerHtml;
?>
