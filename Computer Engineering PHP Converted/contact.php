<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Contact Us | PCCOE Computer Engineering Dept., Pune</title>
  <meta name="description"
    content="Contact us for admission inquiries. Find all contact details for PCCOE's Computer Engineering dept. in Pune. Get our address, phone number, email, and directions.">
  <meta name="keywords"
    content="PCCOE contact, computer engineering department contact, Pimpri Chinchwad College of Engineering address, PCCOE Pune phone number, contact PCCOE admissions, PCCOE location, computer department HOD contact, engineering college Pune contact, PCCOE map, reach PCCOE Pune, college contact form">
  <meta name="author" content="PCCOE Department of Computer Engineering">

  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Contact Us | PCCOE Computer Engineering Dept., Pune">
  <meta property="og:description"
    content="Contact us for admission inquiries. Find all contact details for PCCOE's Computer Engineering dept. in Pune. Get our address, phone number, email, and directions.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://computer.pccoepune.com/contact.html">
  <meta property="og:image"
    content="assets/images/PCCoE-LOGO/pccoe-logo.webp">

  <!-- Favicon -->
  <link href="assets/images/fav/pccoe-favicon.webp" rel="icon" sizes="32x32" type="image/webp" />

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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Core Design System Stylesheet -->
  
  <!-- Shared Design System & Component Styles (assets/css/style.css) -->
  <link rel="stylesheet" href="assets/css/style.css?v=20261228-overview-order">
</head>

<body><script>(function(){try{if(localStorage.getItem("pccoeContrastHigh")==="1"){document.body.classList.add("contrast-high");}}catch(e){}})();</script>

  
  <?php require __DIR__ . '/partials/site-header.php'; ?>
<?php require __DIR__ . '/partials/spotlight.php'; ?>


  <!-- ==========================================================================
       PAGE HEADER BANNER (Breadcrumb & Title)
       ========================================================================== -->
  
  <!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
  <section class="page-header-banner" aria-label="Page Title & Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="./"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="current-page">Contact</span>
      </nav>
      <h1 class="page-title">Contact Us</h1>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN CONTENT WITH SIDEBAR (Bootstrap 5 Grid System)
       ========================================================================== -->
  
  <!-- Main Page Content Container (Bootstrap 5 Grid) -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <!-- Left Sidebar: PCCOE Virtual Tour Video (col-lg-3 col-md-4) -->
      <aside class="col-12 col-lg-3 col-md-4" aria-label="Campus Tour Sidebar">
        <div>

          <!-- PCCOE Virtual Tour Video Card -->
          <?php require __DIR__ . '/partials/video-card.php'; ?>

        </div>
      </aside>

      <!-- Right Main Content Area (col-lg-9 col-md-8) -->
      <div class="col-12 col-lg-9 col-md-8">

        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
          <div class="card-header bg-info text-white py-3 px-4">
            <h5 class="m-0 fw-bold text-uppercase d-flex align-items-center gap-2">
              <i class="fa-solid fa-envelope text-warning"></i> Contact us
            </h5>
          </div>
          <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold text-center mb-3" style="color: var(--pccoe-navy-darkest);">Contact us</h2>
            <p class="text-center text-muted mx-auto mb-5" style="max-width: 680px;">
              Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you
              within a matter of hours to help you.
            </p>

            <div class="row g-4 align-items-stretch">
              <!-- Contact Form Column -->
              <div class="col-12 col-lg-8 col-md-7">
                <form id="contact-form" method="POST" novalidate>
                  <div class="row g-3">
                    <div class="col-12 col-md-6">
                      <label for="name" class="form-label contact-form-label">Your name</label>
                      <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>
                    <div class="col-12 col-md-6">
                      <label for="email" class="form-label contact-form-label">Your email</label>
                      <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <div class="col-12">
                      <label for="subject" class="form-label contact-form-label">Subject</label>
                      <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter subject" required>
                    </div>
                    <div class="col-12">
                      <label for="message" class="form-label contact-form-label">Your message</label>
                      <textarea id="message" name="message" rows="4" class="form-control" placeholder="Write your message here..." required></textarea>
                    </div>
                    <div class="col-12 pt-2">
                      <button class="btn btn-danger px-4 fw-semibold" type="submit" name="send">
                        <i class="fa-solid fa-paper-plane me-2"></i>Send
                      </button>
                    </div>
                    <div class="col-12">
                      <div id="contact-status" class="status mt-2" aria-live="polite"></div>
                    </div>
                  </div>
                </form>
              </div>

              <!-- Direct Contact Details Column -->
              <div class="col-12 col-lg-4 col-md-5">
                <div class="contact-info-box text-center d-flex flex-column justify-content-center">
                  <ul class="list-unstyled mb-0">
                    <li class="contact-info-item">
                      <i class="fas fa-map-marker-alt fa-2x contact-info-icon" aria-hidden="true"></i>
                      <p class="contact-info-text">India</p>
                    </li>
                    <li class="contact-info-item">
                      <i class="fas fa-phone fa-2x contact-info-icon" aria-hidden="true"></i>
                      <p class="contact-info-text">
                        <a href="tel:02027653168" class="text-decoration-none text-dark">020-27653168-116</a>
                      </p>
                    </li>
                    <li class="contact-info-item">
                      <i class="fas fa-envelope fa-2x contact-info-icon" aria-hidden="true"></i>
                      <p class="contact-info-text">
                        <a href="mailto:computer_quries@pccoepune.org" class="text-decoration-none text-dark">computer_quries@pccoepune.org</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </main>

  
  <?php require __DIR__ . '/partials/site-footer.php'; ?>


  <!-- Bootstrap 5.3.3 Bundle JS -->
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JavaScript -->
  
  <script src="assets/js/main.js?v=20261217-sidebar-js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var form = document.getElementById('contact-form');
      var statusEl = document.getElementById('contact-status');
      if (!form || !statusEl) return;

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var name = (document.getElementById('name').value || '').trim();
        var email = (document.getElementById('email').value || '').trim();
        var subject = (document.getElementById('subject').value || '').trim();
        var message = (document.getElementById('message').value || '').trim();

        if (!name || !email || !subject || !message) {
          statusEl.innerHTML = '<div class="alert alert-danger py-2 px-3 mb-0 small">Please fill in all fields before sending your message.</div>';
          return;
        }

        statusEl.innerHTML = '<div class="alert alert-success py-2 px-3 mb-0 small">Thank you, ' +
          name.replace(/[<>&"']/g, '') +
          '. Your inquiry has been noted. For immediate assistance, please email <a href="mailto:computer_quries@pccoepune.org" class="alert-link">computer_quries@pccoepune.org</a>.</div>';
        form.reset();
      });
    });
  </script>
</body>

</html>
