<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Current Ph.D. Scholars &amp; Research Topics | PCCoE Pune</title>
  <meta name="description"
    content="See the list of current Ph.D. scholars in the Mechanical Engineering Department at PCCoE, Pune. Browse their diverse research topics and assigned faculty guides.">
  <meta name="keywords"
    content="PCCoE PhD students, PhD research topics, mechanical engineering research, list of PhD scholars Pune, SPPU PhD research, PCCoE research center">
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
          <span class="current">Registered PhD Scholars</span>
        </nav>
        <h1 class="page-title">Registered Ph.D. Scholars</h1>
        <p class="page-subtitle">List of Registered PhD Students and Research Topics — PCCoE Pune</p>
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
                <li class="sidebar-nav-item"><a href="phd-guides.php">PhD Guides Vacancy Positions <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="phd-scholars.php">List of Registered PhD Students and Research Topic <i class="fa-solid fa-angle-right"></i></a></li>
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
          <div class="row g-4 align-items-start" id="phdScholarsGrid"></div>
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
      var scholars = [
        {
          name: "Mr. Shrikant Dinkar Hade",
          regDate: "31/08/2023",
          supervisor: "Dr. U. G. Potdar",
          title: "Design and Development of Miniature Liquid Fuel Combustor for Thermoelectric Power Conversion",
          img: "https://mechanical.pccoepune.com/research/img/doctors-1.jpg"
        },
        {
          name: "Prajakta Bhaurao Pimpalkar",
          regDate: "31/08/2023",
          supervisor: "Dr. C. L. Ladekar",
          title: "Heat Exchanger Performance and Fault Detection using Digital Twin Approach",
          img: "https://mechanical.pccoepune.com/phd/img/Prajakta_Pimpalkar.webp"
        },
        {
          name: "Mr. Ankush Sadam Patil",
          regDate: "31/08/2023",
          supervisor: "Dr. S. A. Rawandale",
          title: "Performance Investigation of Polymer Composite Plate Heat Exchanger",
          img: "https://mechanical.pccoepune.com/research/img/doctors-1.jpg"
        },
        {
          name: "Mr. Atul Savkar Kashid",
          regDate: "13/12/2022",
          supervisor: "Dr. N. R. Deore",
          title: "Water evaporation and condensation kinetics of Proton Exchange Membrane Fuel Cell",
          img: "https://mechanical.pccoepune.com/phd/img/ASKashid.jpg"
        },
        {
          name: "Mr. Jitendra Dilip Ganeshkar",
          regDate: "16/06/2022",
          supervisor: "Dr. L. V. Kambale",
          title: "Fail-safe design and analysis of battery pack enclosure for electrical vehicle with numerical investigation",
          img: "https://mechanical.pccoepune.com/phd/img/Jitendra_Ganeshkar.webp"
        },
        {
          name: "Mr. Dhananjay Narayan Mali",
          regDate: "16/06/2022",
          supervisor: "Dr. N. R. Deore",
          title: "Development of Ceramic Materials for Binder Jet Additive Manufacturing Technology and its Structural, Mechanical and Electrical Properties",
          img: "https://mechanical.pccoepune.com/phd/img/Dhananjay%20Mali.jpg"
        },
        {
          name: "Mr. Chetan Mahadev Thakar",
          regDate: "16/06/2022",
          supervisor: "Dr. N. R. Deore",
          title: "Development and performance evaluation of hybrid 3D printing system",
          img: "https://mechanical.pccoepune.com/research/img/doctors-1.jpg"
        },
        {
          name: "Mr. Gaikwad Nilesh V",
          regDate: "02/03/2021",
          supervisor: "Dr. N. R. Deore",
          title: "Numerical analysis and investigation of heat transfer phenomenon in an ultra thin vapour chamber (VC) for the portable electronics application",
          img: "https://mechanical.pccoepune.com/phd/img/NVGaikwad.jpg"
        },
        {
          name: "Ms. Chandana Rameshchandra Shah",
          regDate: "26/02/2020",
          supervisor: "Dr. C. L. Ladekar",
          title: "A Novel Approach In Design And Development of 3D Radial Pulse Measurement System",
          img: "https://mechanical.pccoepune.com/phd/img/Chandana_Shah.jpeg"
        },
        {
          name: "Mr. Gajanan Shravan Datar",
          regDate: "26/02/2020",
          supervisor: "Dr. C. L. Ladekar",
          title: "Performance Improvement of Photovoltaic Solar Cell by Combined Use of Passive Cooling and Wavelength Frequency Band Filters",
          img: "https://mechanical.pccoepune.com/phd/img/Gajanan%20Datar.jpg"
        },
        {
          name: "Mr. Sumant Patil",
          regDate: "-",
          supervisor: "Dr. Sheetalkumar Rawandale",
          title: "Automatic Feature Extraction and CNC Codes Generation in a Computer Aided Process Planning for Manufacturing of Individualized Product",
          img: "https://mechanical.pccoepune.com/phd/img/sumant-patil.jpeg"
        },
        {
          name: "Mr. Atul Sawale",
          regDate: "01/07/2025",
          supervisor: "Dr. Neeta Amol Mandhare",
          title: "Performance Enhancement of a Manufacturing Process Through Reduction of Viscosity of Cutting Oil by Blending Nano Agricultural Waste Additives",
          img: "https://mechanical.pccoepune.com/phd/img/atul-sawale.jpg"
        },
        {
          name: "Mrs. Anagha Shasrabuddhe",
          regDate: "08/01/2026",
          supervisor: "Dr. Neeta Amol Mandhare",
          title: "-",
          img: "https://mechanical.pccoepune.com/phd/img/anagha-sahasrabudhe.jpg"
        }
      ];

      var grid = document.getElementById("phdScholarsGrid");
      if (!grid) return;

      grid.innerHTML = scholars.map(function (s, i) {
        var cid = "scholarMore" + (i + 1);
        return (
          '<div class="col-12 col-lg-4 col-md-6">' +
            '<article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">' +
              '<div class="text-center mb-3">' +
                '<div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">' +
                  '<img src="' + s.img + '" alt="' + s.name + '" class="profile-photo rounded">' +
                '</div>' +
                '<h5 class="faculty-card-name fw-bold mb-1">' + s.name + '</h5>' +
                '<p class="faculty-card-desig text-muted small mb-1">Supervisor: ' + s.supervisor + '</p>' +
                '<div class="small text-muted"><strong>Registered:</strong> ' + s.regDate + '</div>' +
              '</div>' +
              '<div class="mt-auto pt-2 text-center">' +
                '<button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#' + cid + '" aria-expanded="false" aria-controls="' + cid + '">' +
                  'Know More <i class="fa-solid fa-chevron-down ms-1"></i>' +
                '</button>' +
              '</div>' +
              '<div class="collapse mt-3 border-top pt-2 small" id="' + cid + '">' +
                '<div><strong>PhD Research Title:</strong> ' + s.title + '</div>' +
              '</div>' +
            '</article>' +
          '</div>'
        );
      }).join("");
    })();
  </script>
</body>

</html>
