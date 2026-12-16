<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Faculty Research Groups &amp; Ph.D. Supervisors | Mechanical | PCCOE Pune</title>
  <meta name="description"
    content="Meet the dedicated faculty research team at PCCOE Pune. Our Ph.D. supervisors and research groups specialize in Design, Thermal, and Manufacturing engineering, driving innovation.">
  <meta name="keywords"
    content="mechanical engineering research groups, phd research supervisor pune, pccoe research faculty, find phd guide mechanical, research in design engineering">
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
          <a href="research-team.php">Research</a>
          <span class="separator">/</span>
          <span class="current">Research Team</span>
        </nav>
        <h1 class="page-title">Research Team</h1>
        <p class="page-subtitle">Department of Mechanical Engineering — PCCOE Pune</p>
      </div>
    </section>

    <div class="container py-5">
      <div class="row g-4">
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <?php $sidebarSection = 'Research'; require __DIR__ . '/partials/sidebar.php'; ?>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="row g-4 align-items-start" id="researchTeamGrid"></div>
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
      var team = [
        {
          name: "Dr. N.A. Mandhare",
          role: "R & D coordinator, Research publications",
          img: "https://mechanical.pccoepune.com/faculty%20photo/neeta-a-mandhare.PNG"
        },
        {
          name: "Dr. Rahul A. Mali",
          role: "Funded Research",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr-Rahul-A-Mali.jpeg"
        },
        {
          name: "Dr. Jaya Goyal",
          role: "Consultancy & Revenue Generation",
          img: "https://mechanical.pccoepune.com/faculty%20photo/jaya%20goyal.jpg"
        },
        {
          name: "Dr. J. S. Chordia",
          role: "Consultancy & Revenue Generation",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr-Jayesh-Subhash-Chordiya.jpg"
        },
        {
          name: "Dr. C. L. Ladekar",
          role: "Incubation, Start-up and Entrepreneurship Development; IIC",
          img: "https://mechanical.pccoepune.com/faculty%20photo/CLLadekar.jpg"
        },
        {
          name: "Dr. Rahul Gujar",
          role: "Special Interest Group (SIG), Intellectual property rights (IPR)",
          img: "https://mechanical.pccoepune.com/faculty%20photo/RAGujar.webp"
        },
        {
          name: "Dr. G. V. Phadtare",
          role: "R&D Activities and Students and Faculty Contributions and Achievements",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Gauri_Phadtare.jpeg"
        },
        {
          name: "Dr. J. A. Goyal",
          role: "Institute Innovation Council (IIC)",
          img: "https://mechanical.pccoepune.com/faculty%20photo/jaya%20goyal.jpg"
        }
      ];

      var grid = document.getElementById("researchTeamGrid");
      if (!grid) return;

      grid.innerHTML = team.map(function (m) {
        return (
          '<div class="col-12 col-lg-4 col-md-6">' +
            '<article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column text-center" style="min-height: 360px;">' +
              '<div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">' +
                '<img src="' + m.img + '" alt="' + m.name + '" class="profile-photo rounded">' +
              '</div>' +
              '<h5 class="faculty-card-name fw-bold mb-1">' + m.name + '</h5>' +
              '<p class="faculty-card-desig text-muted small mb-0">' + m.role + '</p>' +
            '</article>' +
          '</div>'
        );
      }).join("");
    })();
  </script>
</body>

</html>
