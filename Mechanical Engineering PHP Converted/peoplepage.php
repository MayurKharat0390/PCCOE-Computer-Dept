<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>M.Tech Computational Mechanics Faculty &amp; Guides | PCCoE Pune</title>
  <meta name="description"
    content="Meet the expert faculty guiding the M.Tech in Computational Mechanics program at PCCoE, Pune.">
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
        <span class="breadcrumb-current">People</span>
      </nav>
      <h1 class="page-title">People &mdash; M.Tech Computational Mechanics</h1>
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
                <i class="fa-solid fa-angles-right"></i> M.Tech Computational Mechanics
              </div>
              <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item"><a href="about-me-computational.php">About the Program <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="me-computational.php">Co-ordinator Desk <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="peoplepage.php">People <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="rnd.php">Research &amp; Development <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="mec-placement.php">Internship &amp; Placement <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="studentcorner.php">Student Corner <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="mec-alumni.php">Alumni <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="mec-contact.php">Contact <i class="fa-solid fa-angle-right"></i></a></li>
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
            <div class="row g-3 align-items-start" id="compFacultyGrid"></div>
          </div>

          <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold border-bottom border-primary pb-2 mb-4" style="color: var(--pccoe-navy-darkest);">
              <i class="fa-solid fa-id-badge text-primary me-2"></i>Staff
            </h3>
            <div class="row g-3 align-items-start" id="compStaffGrid"></div>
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
        { name: "Dr. P. A. Deshmukh", desig: "Dean SDW & Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/PADeshmukh.jpg", web: "https://padmakardeshmukh.wixsite.com/mysite", email: "padmakar.deshmukh@pccoepune.org", phone: "9422239532", qual: "PhD, M.E. (Heat Power), B.E. (Mech)", exp: "24+ Years", domain: "Heat Transfer Augmentation, Heat Spreaders, CFD", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=4JINfkwAAAAJ&hl=en&oi=sra"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=36128421100"], ["Web of Science", "https://www.webofscience.com/wos/author/rid/W-8336-2019"]] },
        { name: "Dr. A. B. Lingayat", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Dr.%20Abhay%20Lingayat.jpg", web: "https://sites.google.com/view/dr-abhay-lingayat/home", email: "abhay.lingayat@pccoepune.org", phone: "9766906894", qual: "Post-Doc (IIT Bombay), PhD Thermal (NIT Warangal), M.Tech.", exp: "4+ Years", domain: "CFD, Heat Transfer, Drying, Solar Thermal, Thermal Storage", links: [["Google Scholar", "https://scholar.google.com/citations?user=xVckx6cAAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57193788311"], ["Web of Science", "https://www.webofscience.com/wos/author/record/AAD-3384-2021"]] },
        { name: "Dr. C. L. Ladekar", desig: "Associate Professor & Ph.D. Coordinator", img: "https://mechanical.pccoepune.com/faculty%20photo/CLLadekar.jpg", web: "https://sites.google.com/view/ladekar", email: "chandrakishor.ladekar@pccoepune.org", phone: "9049967430", qual: "PhD, M.Tech. (Thermal), B.E. (Mech)", exp: "18+ Years", domain: "Heat Pipe, Thermal Engineering", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=SzVowsEAAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57194607505"], ["Web of Science", "https://www.webofscience.com/wos/author/rid/AAS-4602-2021"]] },
        { name: "Dr. U. G. Potdar", desig: "B.Voc & Associate Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/UGPotdar.jpeg", web: "https://sites.google.com/view/ugpotdar", email: "umesh.potdar@pccoepune.org", phone: "9370223675", qual: "PhD (Aerospace Engg.), M.E. (HP), B.E. (Mech)", exp: "15+ Years", domain: "Spray combustion, Numerical Combustion, Micro Combustion", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=PysEaC4AAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57197772125"], ["Web of Science", "https://www.webofscience.com/wos/author/record/2320922"]] },
        { name: "Mr. N. V. Gaikwad", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/NVGaikwad.jpg", web: "https://sites.google.com/pccoepune.org/nileshgaikwad/home", email: "nilesh.gaikwad@pccoepune.org", phone: "9604700437", qual: "PhD (Pursuing), M.Tech. (Heat Power), B.E. (Mech)", exp: "9+ Years", domain: "Refrigeration & Air Conditioning, HVAC, Heat Transfer", links: [["Google Scholar", "https://scholar.google.com/citations?user=nppZRYAAAAAJ&hl=en"]] },
        { name: "Mr. U. I. Shaikh", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/UIShaikh.jpg", web: "https://sites.google.com/view/ummid-i-shaikh-/home?authuser=1", email: "ummid.shaikh@pccoepune.org", phone: "9226132853", qual: "PhD (Pursuing), M.Tech. (Thermal), B.E. (Mech)", exp: "21+ Years", domain: "Thermal Engineering", links: [["Google Scholar", "https://scholar.google.com/citations?user=x68QyXgAAAAJ&hl=en"]] },
        { name: "Dr. A. N. Kore", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/ANKore.jpg", web: "https://sites.google.com/pccoepune.org/abhijeetkore/home", email: "abhijeet.kore@pccoepune.org", phone: "9960001477", qual: "PhD (SPPU), M.E. (Heat Power), B.E. (Mech)", exp: "15+ Years", domain: "Thermal Engineering", links: [["Google Scholar", "https://scholar.google.com/citations?view_op=list_works&hl=en&authuser=1&user=Jtoc9psAAAAJ"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=58155312000"], ["Web of Science", "https://www.webofscience.com/wos/author/record/AGX-8324-2022"]] },
        { name: "Dr. N. A. Mandhare", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Neeta_A_Mandhare.jpg", web: "https://sites.google.com/pccoepune.org/dr-neeta-amol-mandhare", email: "neeta.mandhare@pccoepune.org", phone: "8830365147", qual: "PhD, M.E. (Heat Power), B.E. (Mech)", exp: "15+ Years", domain: "Heat Power", links: [["Google Scholar", "https://scholar.google.co.in/citations?user=qbQ9TpcAAAAJ&hl=en"], ["Scopus", "https://www.scopus.com/authid/detail.uri?authorId=57209968781#"]] },
        { name: "Dr. Jaya Goyal", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/jaya%20goyal.jpg", web: "https://jayasingh2006.wixsite.com/dr--jaya-goyal", email: "jaya.goyal@pccoepune.org", phone: "8454845409", qual: "PhD, M.Tech. (Machine Design), B.Tech. (Mech)", exp: "6+ Years", domain: "Energy Management, Renewable Energy systems", links: [["Google Scholar", "https://scholar.google.com/citations?hl=en&user=u6hAtbgAAAAJ"]] },
        { name: "Dr. A. Francis", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Dr.%20Amrita%20Francis.jpg", web: "https://sites.google.com/view/dr-amrita-francis/home", email: "amrita.francis@pccoepune.org", phone: "8839196240", qual: "PhD (Computational Mechanics), M.E. (Machine Design)", exp: "2+ Years", domain: "Computational Mechanics, Biomechanics, FEM", links: [["Google Scholar", "https://scholar.google.com/citations?user=zhZpieUAAAAJ&hl=en"], ["Web of Science", "https://www.webofscience.com/wos/author/rid/AAA-8225-2021"]] }
      ];

      var staff = [
        { name: "Mr. Karan Khare", desig: "Lab Assistant", img: "https://mechanical.pccoepune.com/people/Staff%20Photo/Karan%20Khare.jpg", email: "karan.khare@pccoepune.org", phone: "8855993323", qual: "DME, BE (Mechanical)", exp: "8 Years" },
        { name: "Mr. Rahul Landge", desig: "Lab Attendant", img: "https://mechanical.pccoepune.com/people/Staff%20Photo/Rahul%20Landge.jpg", email: "rahul.landge@pccoepune.org", phone: "7767079090", qual: "ITI", exp: "16 Years" }
      ];

      document.getElementById("compFacultyGrid").innerHTML = faculty.map(function (f, i) {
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
        var cid = 'compFacMore' + (i + 1);
        return (
          '<div class="col-12 col-lg-4 col-md-6">' +
            '<article class="faculty-card profile-card p-3 border rounded-3 bg-light d-flex flex-column" style="min-height: 480px;">' +
              '<div class="text-center mb-2">' +
                '<div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;"><img src="' + f.img + '" alt="' + f.name + '" class="profile-photo rounded"></div>' +
                '<h6 class="faculty-card-name fw-bold mb-1">' + f.name + '</h6>' +
                '<p class="faculty-card-desig text-primary small fw-semibold mb-1">' + f.desig + '</p>' +
                '<div class="small text-muted mb-2"><strong>Experience:</strong> ' + f.exp + '</div>' +
                '<div class="d-flex justify-content-center gap-3 small">' +
                  '<a href="' + f.web + '" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>' +
                  '<a href="mailto:' + f.email + '" title="Email"><i class="fa-solid fa-envelope"></i></a>' +
                  '<a href="tel:+91' + f.phone + '" title="Phone"><i class="fa-solid fa-phone"></i> ' + f.phone + '</a>' +
                '</div>' +
              '</div>' +
              '<div class="mt-auto pt-2 text-center">' +
                '<button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#' + cid + '" aria-expanded="false" aria-controls="' + cid + '">' +
                  'Know More <i class="fa-solid fa-chevron-down ms-1"></i>' +
                '</button>' +
              '</div>' +
              '<div class="collapse mt-3 border-top pt-2 small" id="' + cid + '">' +
                '<div class="mb-1"><strong>Qualification:</strong> ' + f.qual + '</div>' +
                '<div class="mb-2"><strong>Area of Interest:</strong> ' + f.domain + '</div>' +
                (btns ? '<div class="d-flex flex-wrap gap-1">' + btns + '</div>' : '') +
              '</div>' +
            '</article>' +
          '</div>'
        );
      }).join('');

      document.getElementById("compStaffGrid").innerHTML = staff.map(function (s, i) {
        var sid = 'compStaffMore' + (i + 1);
        return (
          '<div class="col-12 col-lg-4 col-md-6">' +
            '<article class="faculty-card profile-card p-3 border rounded-3 bg-light d-flex flex-column" style="min-height: 480px;">' +
              '<div class="text-center mb-2">' +
                '<div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;"><img src="' + s.img + '" alt="' + s.name + '" class="profile-photo rounded"></div>' +
                '<h6 class="faculty-card-name fw-bold mb-1">' + s.name + '</h6>' +
                '<p class="faculty-card-desig text-primary small fw-semibold mb-1">' + s.desig + '</p>' +
                '<div class="small text-muted mb-2"><strong>Experience:</strong> ' + s.exp + '</div>' +
              '</div>' +
              '<div class="mt-auto pt-2 text-center">' +
                '<button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#' + sid + '" aria-expanded="false" aria-controls="' + sid + '">' +
                  'Know More <i class="fa-solid fa-chevron-down ms-1"></i>' +
                '</button>' +
              '</div>' +
              '<div class="collapse mt-3 border-top pt-2 small" id="' + sid + '">' +
                '<div class="mb-1"><strong>Qualification:</strong> ' + s.qual + '</div>' +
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
