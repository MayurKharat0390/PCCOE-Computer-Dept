<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>Meet Our Admin &amp; Technical Staff | Mechanical Engineering | PCCOE Pune</title>
  <meta name="description"
    content="Get to know the dedicated administrative and technical support staff of the Mechanical Engineering department at PCCOE Pune.">
  <meta name="keywords"
    content="mechanical engineering admin staff, college technical support, pccoe lab assistants, engineering department staff, pimpri chinchwad college of engineering">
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
        <span>People</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Staff</span>
      </nav>
      <h1 class="page-title">Admin &amp; Technical Staff</h1>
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
          <div class="content-block-card mb-4">
            <div class="block-header">
              <h2 class="block-header-title">
                <i class="fa-solid fa-id-badge"></i> Admin &amp; Technical Staff
              </h2>
              <span class="block-badge">26 Staff Members</span>
            </div>
            <div class="block-body">
              <div class="input-group mb-3" role="search">
                <span class="input-group-text bg-white border-end-0 text-muted">
                  <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="search" class="form-control border-start-0" id="staffSearchInput"
                  placeholder="Search staff by name, designation, or qualification..."
                  aria-label="Search staff members">
              </div>
              <div class="d-flex flex-wrap gap-2">
                <a href="#assistant" class="btn btn-primary rounded-pill px-3 btn-sm">Assistants (14)</a>
                <a href="#instructor" class="btn btn-outline-primary rounded-pill px-3 btn-sm">Instructors (6)</a>
                <a href="#lab-attendent" class="btn btn-outline-primary rounded-pill px-3 btn-sm">Lab Attendants (4)</a>
                <a href="#clerk" class="btn btn-outline-primary rounded-pill px-3 btn-sm">Other Staff (2)</a>
              </div>
            </div>
          </div>

          <!-- 1. ASSISTANTS -->
          <section class="card border-0 shadow-sm p-4 mb-4" id="assistant">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
              Technical &amp; Lab Assistants
            </h3>
            <div class="row g-3" id="staffAssistantGrid"></div>
          </section>

          <!-- 2. INSTRUCTORS -->
          <section class="card border-0 shadow-sm p-4 mb-4" id="instructor">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
              Workshop Instructors
            </h3>
            <div class="row g-3" id="staffInstructorGrid"></div>
          </section>

          <!-- 3. LAB ATTENDANTS -->
          <section class="card border-0 shadow-sm p-4 mb-4" id="lab-attendent">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
              Lab Attendants
            </h3>
            <div class="row g-3" id="staffAttendantGrid"></div>
          </section>

          <!-- 4. OTHER STAFF -->
          <section class="card border-0 shadow-sm p-4" id="clerk">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
              Other Staff
            </h3>
            <div class="row g-3" id="staffOtherGrid"></div>
          </section>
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
  <script>
    (function () {
      var BASE_PHOTO = "https://mechanical.pccoepune.com/people/Staff%20Photo/";
      var staffData = {
        staffAssistantGrid: [
          { name: "Mr. M. N. Landge", desig: "Technical Assistant", qual: "DAE", exp: "18 Years", email: "madhukar.landge@pccoepune.org", phone: "9922344145", img: "Madhukar%20Landge.jpg" },
          { name: "Mr. K. T. Mhaske", desig: "Lab Assistant", qual: "ITI, NCTVT", exp: "15 Years", email: "kanifnath.mhaske@pccoepune.org", phone: "9623728281", img: "Kanifnath%20Mhaske.jpg" },
          { name: "Mr. A. S. Tapkir", desig: "Lab Assistant", qual: "Diploma in Computer Engg, BCA", exp: "12 Years", email: "avinash.tapkir@pccoepune.org", phone: "8888529600", img: "Avinash%20Tapkir.jpg" },
          { name: "Mr. R. S. Gogawale", desig: "Lab Assistant", qual: "DAE", exp: "12 Years", email: "rahul.gogawale@pccoepune.org", phone: "7768087007", img: "Rahul%20Gogawale%202.jpg" },
          { name: "Mr. S. D. Narawade", desig: "Lab Assistant", qual: "ITI, B. Com.", exp: "12 Years", email: "shantaram.narawade25@gmail.com", phone: "9689738746", img: "Shantaram%20Nalawade.jpg" },
          { name: "Mr. S. A. Shinde", desig: "Lab Assistant", qual: "DAE", exp: "11 Years", email: "santosh.shinde@pccoepune.org", phone: "9881139881", img: "Santosh%20Shinde%203.jpg" },
          { name: "Mr. B. D. Daundkar", desig: "Lab Assistant", qual: "DME, BE Pursuing", exp: "10 Years", email: "balasaheb.daundkar@pccoepune.org", phone: "8237151098", img: "daundkar.jpg" },
          { name: "Mr. A. R. Kumkar", desig: "Lab Assistant", qual: "DAE, B.A. Pursuing", exp: "5 Years", email: "ashish.kumkar@pccoepune.org", phone: "9168831401", img: "Ashish%20Kumkar.jpg" },
          { name: "Mr. L. K. Raskar", desig: "Lab Assistant", qual: "BE (Computer)", exp: "8 Years", email: "laxmikant.raskar@pccoepune.org", phone: "9011859794", img: "Laxmikant%20Raskar.jpg" },
          { name: "Mr. G. D. Bendale", desig: "Lab Assistant", qual: "DME", exp: "26 Years", email: "gunwant.bendale@pccoepune.org", phone: "9922504560", img: "gunwand_bendale.jpg" },
          { name: "Mr. A. K. Phuge", desig: "Lab Assistant", qual: "DAE", exp: "6.3 Years", email: "abhijeet.phuge@pcccoepune.org", phone: "9657733882", img: "AbhiPhuge.jpg" },
          { name: "Mr. M. S. More", desig: "Lab Assistant", qual: "DAE, B.Sc. (Automobile Engineering)", exp: "8 Years", email: "mahesh.more@pccoepune.org", phone: "9730278737", img: "Mahesh%20More.jpg" },
          { name: "Mr. K. B. Khare", desig: "Lab Assistant", qual: "DME, BE (Mechanical)", exp: "7 Years", email: "karan.khare@pccoepune.org", phone: "8855993323", img: "Karan%20Khare.jpg" },
          { name: "Mr. U. D. Sorte", desig: "Lab Assistant", qual: "DME", exp: "5 Years", email: "utkarsh.sorte@pccoepune.org", phone: "9689108062", img: "Utkarsh%20Sorte.jpg" }
        ],
        staffInstructorGrid: [
          { name: "Mr. A. D. Gadekar", desig: "Instructor", qual: "ITI, NCTVT", exp: "30 Years", email: "ashok.gadekar@pccoepune.org", phone: "9850827424", img: "Ashok%20gadekar.jpg" },
          { name: "Mr. R. D. Bhandari", desig: "Instructor", qual: "ITI, NCTVT, SYBA, DME (Pursuing)", exp: "11+ Years", email: "bhandarirahul122@gmail.com", phone: "8975616218", img: "R.%20D.%20Bhandari.jpg" },
          { name: "Mr. Y. N. Godambe", desig: "Instructor", qual: "ITI Fitting", exp: "12 Years", email: "yogesh.godambe@pccoepune.org", phone: "8796015050", img: "Y.%20N.%20Godambe.jpg" },
          { name: "Mr. S. S. Chavan", desig: "Workshop Instructor", qual: "ITI (Machinist), NCTVT, BA", exp: "18 Years", email: "shantaramchavan82@gmail.com", phone: "9922052294", img: "Shantaram%20Chavan.jpg" },
          { name: "Mr. V. R. Kalbhor", desig: "Instructor", qual: "ITI, NCTVT, MA", exp: "17 Years", email: "vinod.kalbhor@pccoepune.org", phone: "8484063631", img: "Vinod%20Kalbhor.jpeg" },
          { name: "Mr. A. N. Pinjan", desig: "Workshop Instructor", qual: "SSC", exp: "9 Years", email: "akshaypinjan@gmail.com", phone: "9850789272", img: "A.%20N.%20Pinjan.jpg" }
        ],
        staffAttendantGrid: [
          { name: "Mr. S. B. Dhoke", desig: "Lab Attendant", qual: "H.S.C.", exp: "22 Years", email: "sunil.dhoke110475@gmail.com", phone: "7385063310", img: "S.B.%20Dhoke.jpg" },
          { name: "Mr. A. D. Lagad", desig: "Lab Attendant", qual: "5th, Course Artizen To Technocrat", exp: "30 Years", email: "ankushlagad3431@gmail.com", phone: "9552303431", img: "A.%20D.%20Lagad.jpg" },
          { name: "Mr. M. R. Kute", desig: "Lab Attendant", qual: "H.S.C.", exp: "9 Years", email: "mangesh.kute7747@gmail.com", phone: "8379998683", img: "M.%20R.%20Kute.jpg" },
          { name: "Mr. R. N. Landge", desig: "Lab Attendant", qual: "ITI (Instrument Mechanic)", exp: "13 Years", email: "rahul.landge@pccoepune.org", phone: "7767079090", img: "Rahul%20Landge.jpg" }
        ],
        staffOtherGrid: [
          { name: "Mrs. S. S. Jagtap", desig: "Jr. Clerk", qual: "B. Sc.", exp: "13 Years", email: "sarla.mule@pccoepune.org", phone: "7387538831", img: "S.%20D.%20Mule.jpg" },
          { name: "Mr. D. S. Phuge", desig: "Peon", qual: "H.S.C.", exp: "3 Years", email: "dhananjayphuge1001@gmail.com", phone: "8796971005", img: "d.%20s.%20pHUGE.jpg" }
        ]
      };

      Object.keys(staffData).forEach(function (gridId) {
        var container = document.getElementById(gridId);
        if (!container) return;
        container.innerHTML = staffData[gridId].map(function (s) {
          return (
            '<div class="col-12 col-lg-4 col-md-6">' +
              '<article class="faculty-card profile-card h-100 p-3 border rounded-3 bg-light">' +
                '<div class="text-center mb-3">' +
                  '<div class="profile-photo-wrap mb-2">' +
                    '<img src="' + BASE_PHOTO + s.img + '" alt="' + s.name + '" class="profile-photo rounded">' +
                  '</div>' +
                  '<h6 class="faculty-card-name fw-bold mb-1">' + s.name + '</h6>' +
                  '<p class="faculty-card-desig text-primary fw-semibold mb-0">' + s.desig + '</p>' +
                '</div>' +
                '<div class="small border-top pt-2 text-start">' +
                  '<div class="text-muted mb-1"><strong>Qualification:</strong> ' + s.qual + '</div>' +
                  '<div class="text-muted mb-1"><strong>Experience:</strong> ' + s.exp + '</div>' +
                  '<div class="text-muted text-break mb-1"><i class="fa-solid fa-envelope me-1"></i><a href="mailto:' + s.email + '">' + s.email + '</a></div>' +
                  '<div class="text-muted"><i class="fa-solid fa-phone me-1"></i><a href="tel:+91' + s.phone + '">' + s.phone + '</a></div>' +
                '</div>' +
              '</article>' +
            '</div>'
          );
        }).join('');
      });

      var searchInput = document.getElementById('staffSearchInput');
      if (searchInput) {
        searchInput.addEventListener('input', function () {
          var q = searchInput.value.trim().toLowerCase();
          document.querySelectorAll('#assistant .col-md-6, #instructor .col-md-6, #lab-attendent .col-md-6, #clerk .col-md-6').forEach(function (col) {
            var text = col.textContent.toLowerCase();
            col.style.display = text.indexOf(q) !== -1 ? '' : 'none';
          });
        });
      }
    })();
  </script>
</body>

</html>
