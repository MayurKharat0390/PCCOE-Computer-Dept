<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Ph.D. Graduates &amp; Alumni | Mechanical Eng. | PCCoE Pune</title>
  <meta name="description"
    content="Explore the list of Ph.D. graduates from the Mechanical Engineering research center at PCCoE, Pune. View their successfully defended theses and supervisors.">
  <meta name="keywords"
    content="PCCoE PhD graduates, PhD alumni Pune, completed PhD thesis, mechanical engineering doctorate, SPPU PhD completed, doctoral degrees awarded">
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
          <span class="current">Ph.D. Completed Students</span>
        </nav>
        <h1 class="page-title">Ph.D. Completed Students</h1>
        <p class="page-subtitle">Ph.D. Graduates &amp; Research Topics — PCCoE Pune</p>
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
                <li class="sidebar-nav-item"><a href="phd-scholars.php">List of Registered PhD Students and Research Topic <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="phd-completed.php">Ph.D. completed students <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-coursework.php">Academic calendar and Coursework Details <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-infrastructure.php">Infrastructure Facilities <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="phd-downloads.php">Downloads Important Notices <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="row g-4 align-items-start" id="phdCompletedGrid"></div>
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
      var graduates = [
        {
          name: "Mr. Samantaraya Debabrata Banamali",
          regDate: "12/04/2018",
          compDate: "18/07/22",
          supervisor: "Dr. S. S. Lakade",
          title: "Experimental Investigation of Hard Turning of Automotive Gears Using Polycrystalline Cubic Boron Nitride (PCBN) Tools as an Alternate Machining Process to Grinding.",
          img: "https://mechanical.pccoepune.com/phd/img/Deb.jpg"
        },
        {
          name: "Mr. Solepatil Sandesh Babanrao",
          regDate: "12/04/2018",
          compDate: "20/03/2024",
          supervisor: "Dr. N.R. Deore",
          title: "Design and Performance analysis of Combined Linear and Rotational Micro Positioning System with Compliant Mechanism",
          img: "https://mechanical.pccoepune.com/phd/img/Sandesh_Solepatil.webp"
        },
        {
          name: "Mr. Satone Ishan",
          regDate: "12/09/2018",
          compDate: "29/08/2025",
          supervisor: "Dr. U. G. Potdar",
          title: "Analysis and Investigation for failure reduction and surgical requirement of TIBIA Implant",
          img: "https://mechanical.pccoepune.com/phd/img/Ishansathone.jpg"
        }
      ];

      var grid = document.getElementById("phdCompletedGrid");
      if (!grid) return;

      grid.innerHTML = graduates.map(function (g, i) {
        var cid = "compMore" + (i + 1);
        return (
          '<div class="col-12 col-lg-4 col-md-6">' +
            '<article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">' +
              '<div class="text-center mb-3">' +
                '<div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">' +
                  '<img src="' + g.img + '" alt="' + g.name + '" class="profile-photo rounded">' +
                '</div>' +
                '<h5 class="faculty-card-name fw-bold mb-1">' + g.name + '</h5>' +
                '<p class="faculty-card-desig text-muted small mb-1">Supervisor: ' + g.supervisor + '</p>' +
                '<div class="small text-muted"><strong>Completed:</strong> ' + g.compDate + '</div>' +
              '</div>' +
              '<div class="mt-auto pt-2 text-center">' +
                '<button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#' + cid + '" aria-expanded="false" aria-controls="' + cid + '">' +
                  'Know More <i class="fa-solid fa-chevron-down ms-1"></i>' +
                '</button>' +
              '</div>' +
              '<div class="collapse mt-3 border-top pt-2 small" id="' + cid + '">' +
                '<div class="mb-1"><strong>Registered:</strong> ' + g.regDate + '</div>' +
                '<div><strong>PhD Research Title:</strong> ' + g.title + '</div>' +
              '</div>' +
            '</article>' +
          '</div>'
        );
      }).join("");
    })();
  </script>
</body>

</html>
