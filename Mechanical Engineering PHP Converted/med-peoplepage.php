<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>M.Tech Design Faculty &amp; Guides | PG Program | PCCoE Pune</title>
  <meta name="description"
    content="Meet the expert faculty guiding the M.Tech in Design Engineering program at PCCoE, Pune. Explore profiles, research interests, and expertise of our PG guides.">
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
        <a href="me-design.php">M.Tech Design Engineering</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">People</span>
      </nav>
      <h1 class="page-title">People &mdash; M.Tech Design Engineering</h1>
      <p class="page-subtitle">Faculty &amp; Support Staff &bull; Department of Mechanical Engineering &bull; PCCOE Pune</p>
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
                <i class="fa-solid fa-angles-right"></i> M.Tech Design Engineering
              </div>
              <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item"><a href="about-me-design.php">About the Program <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="me-design.php">Co-ordinator Desk <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="med-peoplepage.php">People <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="med-rnd.php">Research &amp; Development <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="med-placement.php">Internship &amp; Placement <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="med-studentcorner.php">Student Corner <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="med-testimonials.php">Alumni <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="med-contact.php">Contact <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="card border-0 shadow-sm p-4 mb-4">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-4" style="color: var(--pccoe-navy-darkest);">
              <i class="fa-solid fa-chalkboard-user text-primary me-2"></i>Faculty
            </h3>
            <div class="row g-3" id="medFacultyGrid"></div>
          </div>

          <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-4" style="color: var(--pccoe-navy-darkest);">
              <i class="fa-solid fa-id-badge text-primary me-2"></i>Staff
            </h3>
            <div class="row g-3" id="medStaffGrid"></div>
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
  <script>
    (function () {
      var faculty = [
        { name: "Dr. P. R. Kale", desig: "Head of Department and Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/PRKale.webp", web: "https://prkale68.wixsite.com/mysite", email: "pravin.kale@pccoepune.org", phone: "9011085735", qual: "PhD, M.E. (Mechanism and Machine Design)", exp: "28+ Years", domain: "Noise and Vibration, Mechanism and Design", links: [] },
        { name: "Dr. N. R. Deore", desig: "Dean RD & Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/N-Deore-Photo.jpg", web: "https://sites.google.com/pccoepune.org/ndeore", email: "naren.deore@pccoepune.org", phone: "9657707616", qual: "PhD, Aerospace Engg., M.E. (CAD/CAM), B.E. (Mech)", exp: "17+ Years", domain: "Thermal Engineering", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=PVFCHa8AAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=36247167300"]] },
        { name: "Dr. S. B. Matekar", desig: "Dean QA & Associate Professor", img: "https://mechanical.pccoepune.com/pg/facultyphoto/SBMatekar.jpg", web: "https://sites.google.com/view/sanjaymatekar/home", email: "sanjay.matekar@pccoepune.org", phone: "9422365805", qual: "PhD, M.E. (Design), B.E. (Mech)", exp: "26+ Years", domain: "Mechanism synthesis, Robust Design, Optimization", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=8is6LD0AAAAJ&hl=en&authuser=1"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=55180641000"]] },
        { name: "Dr. I. R. Sathone", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Ishansathone.jpg", web: "https://sites.google.com/view/ishansathone/contact-details", email: "ishan.sathone@pccoepune.org", phone: "9503391970", qual: "PhD, M.Tech. (CAD/CAM), B.E. (Mech)", exp: "9+ Years", domain: "CAD/CAM, CAE, Biomechanics", links: [] },
        { name: "Dr. L. V. Awadhani", desig: "Associate Professor", img: "https://mechanical.pccoepune.com/pg/facultyphoto/LVAwadhani.jpg", web: "https://laxmanawadhani.weebly.com/", email: "laxman.awadhani@pccoepune.org", phone: "9028730691", qual: "PhD (Mech), M.Tech. (Design), B.E. (Mech)", exp: "25+ Years", domain: "Design Engineering, Mechanics of Composite", links: [["Google Scholar", "https://scholar.google.com/citations?user=f7Dj61UAAAAJ"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57192559809"]] },
        { name: "Mr. A. A. Panchwadkar", desig: "Associate Dean SDW & Associate Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/amit-a-panchwadkar.webp", web: "https://amitpanchwadkar.weebly.com/", email: "amit.panchwadkar@pccoepune.org", phone: "8149450061", qual: "M.E. (Design), B.E. (Mech)", exp: "24+ Years", domain: "Vibrations, Acoustics, Stress Analysis", links: [["Google Scholar", "https://scholar.google.com/citations?user=lPumnMgAAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57195944196"]] },
        { name: "Dr. N. Vivekanandan", desig: "Associate Professor & Associate Dean Admin", img: "https://mechanical.pccoepune.com/pg/facultyphoto/NVivekanand.jpg", web: "https://sites.google.com/pccoepune.org/vivekanandan-n/home", email: "n.vivekanandan@pccoepune.org", phone: "8408825056", qual: "PhD (Mech), M.Tech. (Industrial Safety - Gold Medalist)", exp: "22+ Years", domain: "Mechanical System Design, Industrial Safety, Mechatronics, MBSE", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=JWiodvQAAAAJ&hl=en"]] },
        { name: "Mr. S. K. Bhoite", desig: "Associate Dean Academics - I & Associate Professor", img: "https://mechanical.pccoepune.com/pg/facultyphoto/SKBhoite.jfif", web: "https://sites.google.com/pccoepune.org/sanjiwanbhoite", email: "sanjiwan.bhoite@pccoepune.org", phone: "9923732004", qual: "PhD (Pursuing), M.E. Process Metallurgy, B.E. (Prod)", exp: "23+ Years", domain: "Production Engineering, Material Science & Metallurgy", links: [["Google Scholar", "https://scholar.google.com/citations?user=eWzGJlkAAAAJ&hl=en"]] },
        { name: "Dr. S. R. Wankhede", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/SRWankhede.jpg", web: "https://sites.google.com/pccoepune.org/sagarwankhede", email: "sagar.wankhede@pccoepune.org", phone: "9371526452", qual: "PhD (Pursuing), M.E. (CAD/CAM), B.E. (Mech)", exp: "15+ Years", domain: "CAD/CAM", links: [["Google Scholar", "https://scholar.google.com/citations?user=wE8-z3YAAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57211664367"]] },
        { name: "Dr. R. S. Pimpalkar", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/RSPimpalkar.jpg", web: "https://sites.google.com/pccoepune.org/ritapimpalkar/home", email: "rita.pimpalkar@pccoepune.org", phone: "9850723883", qual: "PhD, M.E. (Design), B.E. (Mech)", exp: "13+ Years", domain: "Design Engineering", links: [["Google Scholar", "https://scholar.google.com/citations?user=2etVz2gAAAAJ"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=58020098500"]] },
        { name: "Dr. Jaya Goyal", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/jaya%20goyal.jpg", web: "https://jayasingh2006.wixsite.com/dr--jaya-goyal", email: "jaya.goyal@pccoepune.org", phone: "8454845409", qual: "PhD, M.Tech. (Machine Design), B.Tech. (Mech)", exp: "6+ Years", domain: "Energy Management, Renewable Energy systems", links: [["Google Scholar", "https://scholar.google.com/citations?hl=en&user=u6hAtbgAAAAJ"]] },
        { name: "Dr. A. Francis", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Dr.%20Amrita%20Francis.jpg", web: "https://sites.google.com/view/dr-amrita-francis/home", email: "amrita.francis@pccoepune.org", phone: "8839196240", qual: "PhD (Computational Mechanics), M.E. (Machine Design)", exp: "2+ Years", domain: "Computational Mechanics, Biomechanics, FEM", links: [["Google Scholar", "https://scholar.google.com/citations?user=zhZpieUAAAAJ&hl=en"]] },
        { name: "Dr. G. S. Waghmare", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Mr.%20G.%20S.%20Waghmare.jpg", web: "https://sites.google.com/view/dr-govind-waghmare?usp=sharing", email: "govind.waghmare@pccoepune.org", phone: "8793545444", qual: "PhD, M.Tech (CAD/CAM), B.E. (Mech)", exp: "13+ Years", domain: "CAD/CAM, Optimization", links: [["Google Scholar", "https://scholar.google.co.in/citations?hl=en&authuser=1&user=dzjEfxAAAAAJ"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57188960869"]] },
        { name: "Dr. A. D. Pingale", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Dr_Ajay_Pingale.webp", web: "https://sites.google.com/view/ajay-p/home", email: "ajay.pingale@pccoepune.org", phone: "9970598292", qual: "PhD (BITS Pilani), M.E. (Design Engineering)", exp: "4+ Years", domain: "Surface Engineering, Composite Materials, Heat Transfer", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=06DO0PwAAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57211443246"]] }
      ];

      var staff = [
        { name: "Mr. Karan Khare", desig: "Lab Assistant", img: "https://mechanical.pccoepune.com/people/Staff%20Photo/Karan%20Khare.jpg", email: "karan.khare@pccoepune.org", phone: "8855993323", qual: "DME, BE (Mechanical)", exp: "8 Years" },
        { name: "Mr. Rahul Landge", desig: "Lab Attendant", img: "https://mechanical.pccoepune.com/people/Staff%20Photo/Rahul%20Landge.jpg", email: "rahul.landge@pccoepune.org", phone: "7767079090", qual: "ITI", exp: "16 Years" }
      ];

      document.getElementById("medFacultyGrid").innerHTML = faculty.map(function (f) {
        var btns = f.links.map(function (l) {
          var cls = "badge-scholar";
          var icon = '<i class="fa-brands fa-google-scholar"></i> ';
          if (l[0] === "Scopus") {
            cls = "badge-scopus";
            icon = '<i class="fa-solid fa-graduation-cap"></i> ';
          } else if (l[0] === "Web of Science") {
            cls = "badge-wos";
            icon = '<i class="fa-solid fa-book-journal-whills"></i> ';
          }
          return '<a href="' + l[1] + '" target="_blank" rel="noopener noreferrer" class="' + cls + '">' + icon + l[0] + '</a>';
        }).join('');
        return (
          '<div class="col-12 col-md-6">' +
            '<article class="faculty-card profile-card h-100 p-3 border rounded-3 bg-light">' +
              '<div class="text-center mb-2">' +
                '<div class="profile-photo-wrap mb-2"><img src="' + f.img + '" alt="' + f.name + '" class="profile-photo rounded"></div>' +
                '<h6 class="faculty-card-name fw-bold mb-1">' + f.name + '</h6>' +
                '<p class="faculty-card-desig text-primary small fw-semibold mb-1">' + f.desig + '</p>' +
                '<div class="d-flex justify-content-center gap-3 small">' +
                  '<a href="' + f.web + '" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>' +
                  '<a href="mailto:' + f.email + '" title="Email"><i class="fa-solid fa-envelope"></i></a>' +
                  '<a href="tel:+91' + f.phone + '" title="Phone"><i class="fa-solid fa-phone"></i> ' + f.phone + '</a>' +
                '</div>' +
              '</div>' +
              '<div class="border-top pt-2 small">' +
                '<div class="mb-1"><strong>Qualification:</strong> ' + f.qual + '</div>' +
                '<div class="mb-1"><strong>Experience:</strong> ' + f.exp + '</div>' +
                '<div class="mb-2"><strong>Area of Interest:</strong> ' + f.domain + '</div>' +
                (btns ? '<div class="d-flex flex-wrap gap-1">' + btns + '</div>' : '') +
              '</div>' +
            '</article>' +
          '</div>'
        );
      }).join('');

      document.getElementById("medStaffGrid").innerHTML = staff.map(function (s) {
        return (
          '<div class="col-12 col-md-6">' +
            '<article class="faculty-card profile-card h-100 p-3 border rounded-3 bg-light">' +
              '<div class="text-center mb-2">' +
                '<div class="profile-photo-wrap mb-2"><img src="' + s.img + '" alt="' + s.name + '" class="profile-photo rounded"></div>' +
                '<h6 class="faculty-card-name fw-bold mb-1">' + s.name + '</h6>' +
                '<p class="faculty-card-desig text-primary small fw-semibold mb-0">' + s.desig + '</p>' +
              '</div>' +
              '<div class="border-top pt-2 small">' +
                '<div class="mb-1"><strong>Qualification:</strong> ' + s.qual + '</div>' +
                '<div class="mb-1"><strong>Experience:</strong> ' + s.exp + '</div>' +
                '<div class="text-break mb-1"><i class="fa-solid fa-envelope me-1"></i><a href="mailto:' + s.email + '">' + s.email + '</a></div>' +
                '<div><i class="fa-solid fa-phone me-1"></i><a href="tel:+91' + s.phone + '">' + s.phone + '</a></div>' +
              '</div>' +
            '</article>' +
          '</div>'
        );
      }).join('');
    })();
  </script>
</body>

</html>
