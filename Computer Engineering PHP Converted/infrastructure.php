<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="same-origin" name="view-transition"/>
<title>Infrastructure | PCCOE Computer Engineering Department</title>
<meta content="Explore the laboratories, research facilities, digital library, and learning spaces supporting Computer Engineering at PCCOE." name="description"/>
<meta content="co teaching, industry experts, industry academia collaboration, machine learning, computer vision, software engineering, PCCOE Pune" name="keywords"/>
<meta content="PCCOE Department of Computer Engineering" name="author"/>
<!-- Open Graph Meta Tags -->
<meta content="Infrastructure | PCCOE Computer Engineering Department" property="og:title"/>
<meta content="Explore the laboratories, research facilities, digital library, and learning spaces supporting Computer Engineering at PCCOE." property="og:description"/>
<meta content="website" property="og:type"/>
<meta content="https://computer.pccoepune.com/infrastructure" property="og:url"/>
<meta content="https://computer.pccoepune.com/assets/images/PCCoE-LOGO/pccoe-logo.webp" property="og:image"/>
<!-- Favicon -->
<link href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png" rel="icon" sizes="32x32" type="image/png" />
<!-- Google Fonts: Outfit & Plus Jakarta Sans -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Font Awesome 6 Icons -->
<link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" referrerpolicy="no-referrer" rel="stylesheet"/>
<!-- Bootstrap 5.3.3 CSS -->
<link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" rel="stylesheet">
<!-- Core Design System Stylesheet -->
<!-- Shared Design System & Component Styles (assets/css/style.css) -->
<link href="../assets/css/style.css?v=20261216-rwd" rel="stylesheet"/>

</link></head>
<body>
<!-- ==========================================================================
       1. TOP UTILITY STRIP (Contacts, Socials, Direct Admissions & Accessibility)
       ========================================================================== -->
<?php require __DIR__ . '/partials/site-header.php'; ?>
<!-- ==========================================================================
       4. PAGE HEADER BANNER (Breadcrumb & Title)
       ========================================================================== -->
<!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav aria-label="Breadcrumbs" class="breadcrumbs-nav">
<a href="./"><i class="fa-solid fa-house"></i> Home</a>
<i class="fa-solid fa-chevron-right"></i>
<span>Academics</span>
<i class="fa-solid fa-chevron-right"></i>
<span class="current-page">Infrastructure</span>
</nav>
<h1 class="page-title">Infrastructure &amp; Labs</h1>
<p class="page-subtitle">
        Explore the laboratories, research facilities, digital library, and learning spaces supporting Computer Engineering at PCCOE.
      </p>
</div>
</section>
<!-- ==========================================================================
       5. MAIN CONTENT WITH SIDEBAR (Bootstrap 5 Grid System)
       ========================================================================== -->
<!-- Main Page Content Container (Bootstrap 5 Grid) -->
<main class="container py-4" id="main-content">
<div class="row g-4">
<!-- Left Sidebar: Academics Navigation & PCCOE Virtual Tour Video (col-lg-3 col-md-4) -->
<aside aria-label="Academics Directory Navigation" class="col-12 col-lg-3 col-md-4">
<div>
<!-- Academics Navigation Card -->
<?php $sidebarSection = 'academics'; require __DIR__ . '/partials/sidebar.php'; ?>
<!-- PCCOE Virtual Tour Video Card -->
<?php require __DIR__ . '/partials/video-card.php'; ?>
</div>
</aside>
<!-- Right Main Content Area (col-lg-9 col-md-8) -->
<div class="col-12 col-lg-9 col-md-8 infra-page">
<div class="card">
<h6 class="card-header bg-info text-light text-uppercase">Labs</h6>
<div class="card-body">
<div class="mb-3">
<label class="form-label fw-semibold" for="labSearchInput">Search laboratories</label>
<div class="input-group">
<span aria-hidden="true" class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
<input aria-controls="labsTable" autocomplete="off" class="form-control" id="labSearchInput" placeholder="Search by lab, room, in-charge, or assistant" type="search"/>
</div>
<p aria-live="polite" class="form-text mb-0 mt-2" id="labSearchStatus"></p>
</div>
<div class="infra-table-wrap">
<table cellpadding="0" cellspacing="0" class="infra-table labs-table" id="labsTable">
<thead>
<tr>
<th>Sr. No.</th>
<th>Laboratory Name</th>
<th>Location</th>
<th>Lab InCharge</th>
<th>Lab Assistant</th>
</tr>
</thead>
<tbody>
<tr>
<td>1</td>
<td>Digital Library</td>
<td>6004DL</td>
<td>Dr. Amruta Mahajan</td>
<td>Mr. Gunwant Bendale</td>
</tr>
<tr>
<td>2</td>
<td>Algorithm and Programming Laboratory-I</td>
<td>6009LA</td>
<td>Prof. Kapil Tajane</td>
<td>Mrs. Manisha Kokane</td>
</tr>
<tr>
<td>3</td>
<td>Algorithm and Programming Laboratory-II</td>
<td>6010LA</td>
<td>Mr. Rahul Pitale</td>
<td>Mrs. Manisha Kokane</td>
</tr>
<tr>
<td>4</td>
<td>Object Oriented Programming Laboratory</td>
<td>6104LA</td>
<td>Dr. Mubin Tamboli</td>
<td>Mr. Gunwant Bendale</td>
</tr>
<tr>
<td>5</td>
<td>PG Laboratory</td>
<td>6105LA</td>
<td>Dr. Aparna Joshi</td>
<td>Mrs. Mangal Nawale</td>
</tr>
<tr>
<td>6</td>
<td>PG Research Laboratory</td>
<td>6107LA</td>
<td>Dr. Asmita Manna</td>
<td>Mrs. Mangal Nawale</td>
</tr>
<tr>
<td>7</td>
<td>Cloud Computing Laboratory</td>
<td>6115LA</td>
<td>Dr. Srinivas Ambala</td>
<td>Mr. Sagar Joshi</td>
</tr>
<tr>
<td>8</td>
<td>System Software Development Laboratory</td>
<td>6118LA</td>
<td>Mrs. Mahalakshmi B.</td>
<td>Mrs. Pratiksha Hinge</td>
</tr>
<tr>
<td>9</td>
<td>Computer Vision Laboratory-I</td>
<td>6119LA</td>
<td>Prof. Swati Chandurkar</td>
<td>Mrs. Pooja Kute</td>
</tr>
<tr>
<td>10</td>
<td>Computer Vision Laboratory-II</td>
<td>6120LA</td>
<td>Prof. Harshada Mhaske</td>
<td>Mrs. Pooja Kute</td>
</tr>
<tr>
<td>11</td>
<td>Internet of Things Laboratory</td>
<td>6206LA</td>
<td>Dr. Smita Khaimar</td>
<td>Mr. Rajendra Chaudhari</td>
</tr>
<tr>
<td>12</td>
<td>Networks and Communication Laboratory</td>
<td>6208LA</td>
<td>Dr. Meghana Lokhande</td>
<td>Ms. Rajkamal Thete</td>
</tr>
<tr>
<td>13</td>
<td>Information Security Laboratory</td>
<td>6209LA</td>
<td>Mrs. Shivani Pande</td>
<td>Ms. Rajkamal Thete</td>
</tr>
<tr>
<td>14</td>
<td>Database &amp; Information Management Laboratory</td>
<td>6210LA</td>
<td>Prof. Sushma Vispute</td>
<td>Mrs. Priti Jadhav</td>
</tr>
<tr>
<td>15</td>
<td>Data Analytics Laboratory</td>
<td>6211LA</td>
<td>Prof. Archana Kadam</td>
<td>Mr. Sachin Gadade</td>
</tr>
<tr>
<td>16</td>
<td>Skill Development Laboratory</td>
<td>6216LA</td>
<td>Mr. Atul Pawar</td>
<td>Mrs. Swapnali Wagh</td>
</tr>
<tr>
<td>17</td>
<td>Hardware Laboratory-I</td>
<td>6218LA</td>
<td>Dr. Priya Surana</td>
<td>Mr. Sachin Gadade</td>
</tr>
<tr>
<td>18</td>
<td>Full Stack Development Laboratory-I</td>
<td>6221LA</td>
<td>Prof. Ganesh Kadam</td>
<td>Mr. Minesh Suryavanshi</td>
</tr>
<tr>
<td>19</td>
<td>Full Stack Development Laboratory-II</td>
<td>6222LA</td>
<td>Dr. Namrata Gawande</td>
<td>Mr. Minesh Suryavanshi</td>
</tr>
<tr>
<td>20</td>
<td>Data Structure Laboratory</td>
<td>9102LA</td>
<td>Dr. Pravin Game</td>
<td>Mr. Prathamesh Waiker</td>
</tr>
<tr>
<td>21</td>
<td>Programming Laboratory-I</td>
<td>90001LA</td>
<td>Mrs. Manisha Pawar</td>
<td>Mrs. Snehal Pohokar</td>
</tr>
<tr>
<td>22</td>
<td>Programming Laboratory-II</td>
<td>90002LA</td>
<td>Mr. Kavita Kolpe</td>
<td>Mrs. Snehal Pohokar</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
<div class="card">
<h6 class="card-header bg-info text-light text-uppercase">Specialized Labs</h6>
<div class="card-body">
<ul class="list-clean">
<li>Centre of Excellence in Cyber Security with Softech Data Securities Ltd.</li>
<li>Centre of Excellence in Machine Learning with Castalia Research Lab Pvt. Ltd.</li>
<li>AICTE Sponsored Artificial Intelligence, Robotics and Vision Lab</li>
<li>Big Data Analytics Lab</li>
<li>Virtualization Lab</li>
<li>Parallel &amp; Distributed Computing Lab supported by NVIDIA</li>
<li>Health Care Data Analytics Centre by Sneha Chikitsalaya</li>
</ul>
</div>
</div>
<div class="card">
<h6 class="card-header bg-info text-light text-uppercase">Research Center</h6>
<div class="card-body">
<div class="row lab-grid">
<div class="col-12 col-md-6">
<div class="card mb-3 lab-card">
<div class="row">
<div class="col-12 col-md-4">
<img alt="PG Lab" class="lab-img" src="https://computer.pccoepune.com/assets/images/m-tech/lab/pg-lab.jpg"/>
</div>
<div class="col-12 col-md-8">
<div class="card-body">
<a href="m-tech-about.php">
<h5 class="card-title">PG Lab</h5>
</a>
</div>
</div>
</div>
</div>
</div>
<div class="col-12 col-md-6">
<div class="card mb-3 lab-card">
<div class="row">
<div class="col-12 col-md-4">
<img alt="PG Research Lab" class="lab-img" src="https://computer.pccoepune.com/assets/images/m-tech/lab/pg-research-lab.jpg"/>
</div>
<div class="col-12 col-md-8">
<div class="card-body">
<a href="m-tech-about.php">
<h5 class="card-title">PG Research Lab</h5>
</a>
</div>
</div>
</div>
</div>
</div>
<div class="col-12 col-md-6">
<div class="card mb-3 lab-card">
<div class="row">
<div class="col-12 col-md-4">
<img alt="Parallel and Distributed Computing Lab" class="lab-img" src="https://computer.pccoepune.com/assets/images/m-tech/lab/parallel-distributed-computing-02.jpg"/>
</div>
<div class="col-12 col-md-8">
<div class="card-body">
<a href="m-tech-about.php">
<h5 class="card-title">Parallel &amp; Distributed Computing Lab</h5>
</a>
</div>
</div>
</div>
</div>
</div>
<div class="col-12 col-md-6">
<div class="card mb-3 lab-card">
<div class="row">
<div class="col-12 col-md-4">
<img alt="PG and PhD Research Center" class="lab-img" src="https://computer.pccoepune.com/assets/images/m-tech/lab/pg-phd-research-center-01.jpg"/>
</div>
<div class="col-12 col-md-8">
<div class="card-body">
<a href="m-tech-about.php">
<h5 class="card-title">PG/Ph.D Research Center</h5>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="card">
<h6 class="card-header bg-info text-light text-uppercase">Library</h6>
<div class="card-body">
<p><b>Summary</b></p>
<div class="infra-table-wrap">
<table cellpadding="0" cellspacing="0" class="infra-table">
<thead>
<tr>
<th>Sr. No</th>
<th>Details</th>
<th>Number</th>
</tr>
</thead>
<tbody style="text-align: center;">
<tr>
<td style="text-align: center;">1</td>
<td>Titles</td>
<td>1801</td>
</tr>
<tr>
<td style="text-align: center;">2</td>
<td>Volumes</td>
<td>10626</td>
</tr>
<tr>
<td style="text-align: center;">3</td>
<td>Journals (Print)</td>
<td>36</td>
</tr>
<tr>
<td style="text-align: center;">4</td>
<td>Magazines</td>
<td>20</td>
</tr>
<tr>
<td style="text-align: center;">5</td>
<td>CD Title</td>
<td>2996</td>
</tr>
<tr>
<td style="text-align: center;">6</td>
<td>E-Journals</td>
<td>45701</td>
</tr>
</tbody>
</table>
</div>
<p><b>Digital Resources</b></p>
<ul class="list-clean">
<li>E-Books - ProQuest Engineering, Computer &amp; Management Collections</li>
<li>Knimbus e-library</li>
<li>QuillBot Online Software</li>
<li>Drillbit Online Software</li>
<li>iThenticate PG2 + AI Detection Plagiarism Software</li>
</ul>
<p><b>E-Journals Subscription</b></p>
<div class="infra-table-wrap">
<table cellpadding="0" cellspacing="0" class="infra-table">
<thead>
<tr>
<th>Name of Society / Institute / Publication</th>
<th>No. of Journals</th>
<th>Annual Subscription (Rs.)</th>
</tr>
</thead>
<tbody>
<tr>
<td>IEEE ASPP + POP All (Institute of Electrical and Electronics Engineers)</td>
<td>230 + 33176</td>
<td>15,82,739.00</td>
</tr>
<tr>
<td>Elsevier's Science Direct</td>
<td>294</td>
<td>8,79,450.00</td>
</tr>
<tr>
<td>ACM Journals + Proceedings (Association for Computing Machinery)</td>
<td>64 + 11937</td>
<td>6,43,076.00</td>
</tr>
<tr>
<td><strong>Total</strong></td>
<td><strong>45701</strong></td>
<td><strong>31,05,265.00</strong></td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</main>
<!-- Session Report Modal -->
<div aria-hidden="true" class="session-modal" id="sessionModal">
<div class="session-modal-backdrop" data-close-modal=""></div>
<div aria-labelledby="sessionModalTitle" aria-modal="true" class="session-modal-dialog" role="dialog">
<div class="session-modal-header">
<h3 class="session-modal-title" id="sessionModalTitle"></h3>
<button aria-label="Close modal" class="session-modal-close" data-close-modal="" type="button">×</button>
</div>
<div class="session-modal-body">
<div class="session-modal-grid">
<div class="session-modal-field">
<span class="session-modal-field-label">Class</span>
<p class="session-modal-field-value" id="sessionModalClass"></p>
</div>
<div class="session-modal-field">
<span class="session-modal-field-label">Dates</span>
<p class="session-modal-field-value" id="sessionModalDates"></p>
</div>
<div class="session-modal-field">
<span class="session-modal-field-label">Resource Person</span>
<p class="session-modal-field-value" id="sessionModalPerson"></p>
</div>
<div class="session-modal-field">
<span class="session-modal-field-label">Designation</span>
<p class="session-modal-field-value" id="sessionModalRole"></p>
</div>
</div>
<p class="session-modal-summary" id="sessionModalSummary"></p>
</div>
</div>
</div>
<!-- ==========================================================================
       6. MASTER FOOTER (Bootstrap 5 Grid)
       ========================================================================== -->
<?php require __DIR__ . '/partials/site-footer.php'; ?>
<script crossorigin="anonymous" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- JavaScript -->

<script src="../assets/js/main.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
      var modal = document.getElementById('sessionModal');
      if (!modal) return;

      var modalTitle = document.getElementById('sessionModalTitle');
      var modalClass = document.getElementById('sessionModalClass');
      var modalDates = document.getElementById('sessionModalDates');
      var modalPerson = document.getElementById('sessionModalPerson');
      var modalRole = document.getElementById('sessionModalRole');
      var modalSummary = document.getElementById('sessionModalSummary');

      function openModal(button) {
        modalTitle.textContent = button.getAttribute('data-subject') || '';
        modalClass.textContent = button.getAttribute('data-class') || '';
        modalDates.textContent = button.getAttribute('data-dates') || '';
        modalPerson.textContent = button.getAttribute('data-resource-person') || '';
        modalRole.textContent = button.getAttribute('data-resource-role') || '';
        modalSummary.textContent = button.getAttribute('data-summary') || '';
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
      }

      function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
      }

      document.querySelectorAll('.js-open-session-modal').forEach(function (button) {
        button.addEventListener('click', function () {
          openModal(button);
        });
      });

      modal.querySelectorAll('[data-close-modal]').forEach(function (button) {
        button.addEventListener('click', closeModal);
      });

      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
          closeModal();
        }
      });
    });
  </script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
      var searchInput = document.getElementById('labSearchInput');
      var table = document.getElementById('labsTable');
      var status = document.getElementById('labSearchStatus');
      if (!searchInput || !table || !status) return;

      var rows = Array.from(table.tBodies[0].rows);
      function filterLabs() {
        var query = searchInput.value.trim().toLocaleLowerCase();
        var visibleCount = 0;
        rows.forEach(function (row) {
          var matches = row.textContent.toLocaleLowerCase().includes(query);
          row.hidden = !matches;
          if (matches) visibleCount++;
        });
        status.textContent = visibleCount === 0
          ? 'No laboratories match your search.'
          : 'Showing ' + visibleCount + ' of ' + rows.length + ' laboratories.';
      }

      searchInput.addEventListener('input', filterLabs);
      filterLabs();
    });
  </script>
</body>
</html>
