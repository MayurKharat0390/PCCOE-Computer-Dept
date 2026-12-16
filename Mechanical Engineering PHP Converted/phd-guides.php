<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Ph.D. Guides &amp; Vacancies | Mechanical Eng. | PCCoE Pune</title>
  <meta name="description"
    content="Find approved Ph.D. guides and current vacancy positions at the Mechanical Engineering research center of PCCoE, Pune. Explore supervisor profiles and available slots.">
  <meta name="keywords"
    content="PhD guide PCCoE, PhD vacancy Pune, mechanical engineering PhD supervisor, PCCoE PhD admissions, research guide mechanical, doctoral vacancies, SPPU PhD guide">
  <meta name="author" content="Pimpri Chinchwad College of Engineering - Department of Mechanical Engineering">
  <meta name="theme-color" content="#035a91">

  <link rel="icon" type="image/png" sizes="32x32"
    href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../assets/css/style.css?v=20261216-rwd">
</head>

<body>
  <?php require __DIR__ . '/partials/site-header.php'; ?>

  <main id="main-content">
    <section class="page-header-banner">
      <div class="container">
        <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
          <a href="./"><i class="fa-solid fa-house-chimney"></i> Home</a>
          <span class="separator">/</span>
          <a href="phd.php">Ph.D. Research Center</a>
          <span class="separator">/</span>
          <span class="current">PhD Guides &amp; Vacancies</span>
        </nav>
        <h1 class="page-title">Ph.D. Guides &amp; Vacancy Positions</h1>
        <p class="page-subtitle">Ph.D. Mechanical Engineering — PCCoE Pune</p>
      </div>
    </section>

    <div class="container py-5">
      <div class="row g-4">
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <div class="sidebar-card">
              <div class="sidebar-header">
                <i class="fa-solid fa-angles-right"></i> Ph.D. Mechanical Engineering
              </div>
              <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item"><a href="phd.php">Mechanical Engineering PhD <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-coordinator.php">Coordinator Desk <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="phd-guides.php">PhD Guides Vacancy Positions <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-scholars.php">List of Registered PhD Students and Research Topic <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-completed.php">Ph.D. completed students <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-coursework.php">Academic calendar and Coursework Details <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-infrastructure.php">Infrastructure Facilities <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-downloads.php">Downloads Important Notices <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="row g-4 align-items-start" id="phdGuidesGrid"></div>
        </div>
      </div>
    </div>
  </main>

  <?php require __DIR__ . '/partials/site-footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
  <script>
    (function () {
      var guides = [
        {
          name: "Dr. N. R. Deore",
          desig: "Professor and Dean R&D",
          qual: "PhD Aerospace Engg., M.E. (CAD/CAM), B.E. (Mech.)",
          reg: "04", vac: "02", comp: "01",
          img: "https://mechanical.pccoepune.com/phd/img/NRDeore.PNG",
          web: "https://sites.google.com/pccoepune.org/ndeore",
          scholar: "https://scholar.google.co.in/citations?user=LpabufwAAAAJ&hl=en",
          scopus: "https://www.scopus.com/pages/preview/error?statusCode=400"
        },
        {
          name: "Dr. L. V. Kamble",
          desig: "Principal, Dy Patil School of Engineering, Ambi, Pune",
          qual: "-",
          reg: "01", vac: "00", comp: "00",
          img: "https://mechanical.pccoepune.com/phd/img/kambale.jpg"
        },
        {
          name: "Prof. (Dr.) Chandrakishor Ladekar",
          desig: "Associate Professor and Ph.D. Program Coordinator (Mechanical)",
          qual: "Ph.D. (Mechanical Engg.), M.Tech (Thermal Engg.), B.E. (Mechanical Engg.)",
          reg: "03", vac: "01", comp: "00",
          img: "https://mechanical.pccoepune.com/phd/img/prof-c-ladekar-01.jpg",
          web: "https://sites.google.com/view/ladekar",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57194607505",
          wos: "https://www.webofscience.com/wos/author/rid/AAS-4602-2021"
        },
        {
          name: "Dr. Shitalkumar A. Rawandale",
          desig: "Professor, Dean Industry Institute Interaction, Training and Placement Officer",
          qual: "PhD",
          reg: "03", vac: "03", comp: "00",
          img: "https://mechanical.pccoepune.com/faculty%20photo/rawandle.jpg"
        },
        {
          name: "Dr. U. G. Potdar",
          desig: "Professor",
          qual: "PhD (Aerospace Engg.), M.E. (HP), B.E. (Mechanical Engineering)",
          reg: "01", vac: "02", comp: "01",
          img: "https://mechanical.pccoepune.com/faculty%20photo/UGPotdar.jpeg",
          web: "https://sites.google.com/view/ugpotdar",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57197772125",
          wos: "https://www.webofscience.com/wos/author/record/2320922"
        },
        {
          name: "Dr. Neeta Amol Mandhare",
          desig: "Associate Professor",
          qual: "PhD, M.E. (Heat Power), B.E. (Mechanical Engineering)",
          reg: "02", vac: "02", comp: "00",
          img: "https://mechanical.pccoepune.com/faculty%20photo/neeta_mandhare.webp",
          web: "https://sites.google.com/pccoepune.org/dr-neeta-amol-mandhare",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57209968781#",
          wos: "https://www.webofscience.com/wos/author/record/HJJ-0869-2023"
        },
        {
          name: "Dr. A. N. Kore",
          desig: "Assistant Professor",
          qual: "Ph.D. Mechanical",
          reg: "00", vac: "04", comp: "00",
          img: "https://mechanical.pccoepune.com/faculty%20photo/ANKore.jpg",
          web: "https://sites.google.com/pccoepune.org/abhijeetkore/home",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=58155312000",
          wos: "https://www.webofscience.com/wos/author/record/AGX-8324-2022"
        },
        {
          name: "Dr. R. A. Gujar",
          desig: "Associate Professor",
          qual: "Ph.D. Mechanical",
          reg: "01", vac: "03", comp: "00",
          img: "https://mechanical.pccoepune.com/faculty%20photo/RAGujar.webp",
          web: "https://rahulgujar.wixsite.com/pccoemech",
          scopus: "https://id.elsevier.com/settings/redirect?code=eIKhbiioDkKb1mxX2Ggmsl9NKPwQmOxrD_IkF6vx",
          wos: "https://www.webofscience.com/wos/author/rid/ACK-5237-2022"
        },
        {
          name: "Dr. Sagar Wankhede",
          desig: "Asst. Professor",
          qual: "Ph.D. Mechanical",
          reg: "00", vac: "04", comp: "00",
          img: "https://mechanical.pccoepune.com/faculty%20photo/SRWankhede.jpg",
          web: "https://sites.google.com/pccoepune.org/sagarwankhede",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57211664367",
          wos: "https://www.webofscience.com/wos/author/record/HDO-0253-2022"
        }
      ];

      var grid = document.getElementById("phdGuidesGrid");
      if (!grid) return;

      grid.innerHTML = guides.map(function (g, i) {
        var cid = "guideMore" + (i + 1);
        var badges = "";
        if (g.web) badges += '<a href="' + g.web + '" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-globe me-1"></i>Website</a>';
        if (g.scholar) badges += '<a href="' + g.scholar + '" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>';
        if (g.scopus) badges += '<a href="' + g.scopus + '" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus</a>';
        if (g.wos) badges += '<a href="' + g.wos + '" target="_blank" rel="noopener noreferrer" class="badge-wos"><i class="fa-solid fa-book-journal-whills"></i> Web of Science</a>';

        return (
          '<div class="col-12 col-lg-4 col-md-6">' +
            '<article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">' +
              '<div class="text-center mb-3">' +
                '<div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">' +
                  '<img src="' + g.img + '" alt="' + g.name + '" class="profile-photo rounded">' +
                '</div>' +
                '<h5 class="faculty-card-name fw-bold mb-1">' + g.name + '</h5>' +
                '<p class="faculty-card-desig text-muted small mb-2">' + g.desig + '</p>' +
                '<div class="d-flex justify-content-center gap-2 small mb-1">' +
                  '<span class="badge bg-primary-subtle text-primary">Reg: ' + g.reg + '</span>' +
                  '<span class="badge bg-success-subtle text-success">Vacancy: ' + g.vac + '</span>' +
                  '<span class="badge bg-secondary-subtle text-secondary">Comp: ' + g.comp + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="mt-auto pt-2 text-center">' +
                '<button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#' + cid + '" aria-expanded="false" aria-controls="' + cid + '">' +
                  'Know More <i class="fa-solid fa-chevron-down ms-1"></i>' +
                '</button>' +
              '</div>' +
              '<div class="collapse mt-3 border-top pt-2 small" id="' + cid + '">' +
                '<div class="mb-2"><strong>Qualification:</strong> ' + g.qual + '</div>' +
                (badges ? '<div class="d-flex flex-wrap gap-1">' + badges + '</div>' : '') +
              '</div>' +
            '</article>' +
          '</div>'
        );
      }).join("");
    })();
  </script>
</body>

</html>
