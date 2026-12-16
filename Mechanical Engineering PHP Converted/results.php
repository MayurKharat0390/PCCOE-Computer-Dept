<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Results | Student Corner | Department of Mechanical Engineering | PCCOE Pune</title>
  <meta name="description"
    content="Academic results, pass percentages, distinction counts, and result analysis charts for Mechanical Engineering at PCCOE Pune.">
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

  <!-- Shared Design System & Component Styles -->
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
        <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span>Student Corner</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Results</span>
      </nav>
      <h1 class="page-title">Results</h1>
      <p class="page-subtitle">Student Corner &bull; Department of Mechanical Engineering &bull; PCCOE Pune</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <!-- Left Sidebar: Student Corner -->
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <div class="sidebar-card">
              <div class="sidebar-header">
                <i class="fa-solid fa-angles-right"></i> Student Corner
              </div>
              <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item"><a href="admission.php">Admission <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="syllabus-ug.php">Syllabus <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="time-table.php">Time table <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="results.php" class="active">Results <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="university-rank-holders.php">University Rank Holders <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="examinations.php">Examinations <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="downloads.php">Downloads <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="alumni.php">Alumni <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="notices.php">Notices <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item"><a href="upcoming-events.php">Upcoming Events <i class="fa-solid fa-angle-right"></i></a></li>
              </ul>
            </div>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="col-12 col-lg-9 col-md-8">

          <!-- Academic Results -->
          <div class="content-card mb-4 overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-chart-column me-2"></i>Academic Results
            </h6>
            <div class="p-4">
              <div class="row g-4">

                <!-- AY 2024-25 -->
                <div class="col-12 col-lg-6">
                  <h6 class="fw-bold mb-2" style="color: var(--pccoe-navy-darkest);">
                    <i class="fa-solid fa-angles-right text-primary me-1"></i> AY 2024-25
                  </h6>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle small mb-0">
                      <thead class="table-dark">
                        <tr>
                          <th>Year</th>
                          <th class="text-center">SY B. Tech</th>
                          <th class="text-center">TY B. Tech</th>
                          <th class="text-center">Final Year B Tech.</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr><td><strong>Appeared Students</strong></td><td class="text-center">227</td><td class="text-center">214</td><td class="text-center">210</td></tr>
                        <tr><td><strong>All Clear Students</strong></td><td class="text-center">202</td><td class="text-center">180</td><td class="text-center">209</td></tr>
                        <tr><td><strong>All clear %</strong></td><td class="text-center">88.99</td><td class="text-center">84.11</td><td class="text-center">99.52</td></tr>
                        <tr><td><strong>Quality Result (&gt;=60%)</strong></td><td class="text-center">66.96</td><td class="text-center">56.07</td><td class="text-center">98.57</td></tr>
                        <tr><td><strong>Distinction</strong></td><td class="text-center">60</td><td class="text-center">40</td><td class="text-center">185</td></tr>
                        <tr><td><strong>Distinction %</strong></td><td class="text-center">26.43</td><td class="text-center">18.69</td><td class="text-center">88.10</td></tr>
                        <tr><td><strong>First Class</strong></td><td class="text-center">93</td><td class="text-center">80</td><td class="text-center">22</td></tr>
                        <tr><td><strong>First Class %</strong></td><td class="text-center">40.97</td><td class="text-center">37.38</td><td class="text-center">10.48</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- AY 2023-24 -->
                <div class="col-12 col-lg-6">
                  <h6 class="fw-bold mb-2" style="color: var(--pccoe-navy-darkest);">
                    <i class="fa-solid fa-angles-right text-primary me-1"></i> AY 2023-24
                  </h6>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle small mb-0">
                      <thead class="table-dark">
                        <tr>
                          <th>Year</th>
                          <th class="text-center">SY B. Tech</th>
                          <th class="text-center">TY B. Tech</th>
                          <th class="text-center">Final Year B Tech.</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr><td><strong>Appeared Students</strong></td><td class="text-center">226</td><td class="text-center">209</td><td class="text-center">217</td></tr>
                        <tr><td><strong>All Clear Students</strong></td><td class="text-center">172</td><td class="text-center">187</td><td class="text-center">215</td></tr>
                        <tr><td><strong>All clear %</strong></td><td class="text-center">76.11</td><td class="text-center">89.47</td><td class="text-center">99.08</td></tr>
                        <tr><td><strong>Quality Result (&gt;=60%)</strong></td><td class="text-center">53.54</td><td class="text-center">64.59</td><td class="text-center">96.77</td></tr>
                        <tr><td><strong>Distinction</strong></td><td class="text-center">43</td><td class="text-center">54</td><td class="text-center">125</td></tr>
                        <tr><td><strong>Distinction %</strong></td><td class="text-center">19.03</td><td class="text-center">25.84</td><td class="text-center">57.60</td></tr>
                        <tr><td><strong>First Class</strong></td><td class="text-center">78</td><td class="text-center">81</td><td class="text-center">84</td></tr>
                        <tr><td><strong>First Class %</strong></td><td class="text-center">34.51</td><td class="text-center">38.76</td><td class="text-center">38.71</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- AY 2022-23 -->
                <div class="col-12 col-lg-6">
                  <h6 class="fw-bold mb-2" style="color: var(--pccoe-navy-darkest);">
                    <i class="fa-solid fa-angles-right text-primary me-1"></i> AY 2022-23
                  </h6>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle small mb-0">
                      <thead class="table-dark">
                        <tr>
                          <th>Year</th>
                          <th class="text-center">SY B. Tech</th>
                          <th class="text-center">TY B. Tech</th>
                          <th class="text-center">BE</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr><td><strong>Appeared Students</strong></td><td class="text-center">219</td><td class="text-center">221</td><td class="text-center">233</td></tr>
                        <tr><td><strong>All Clear Students</strong></td><td class="text-center">143</td><td class="text-center">183</td><td class="text-center">219</td></tr>
                        <tr><td><strong>All clear %</strong></td><td class="text-center">65.30</td><td class="text-center">82.81</td><td class="text-center">93.99</td></tr>
                        <tr><td><strong>Quality Result (&gt;=60%)</strong></td><td class="text-center">50.23</td><td class="text-center">81.45</td><td class="text-center">93.16</td></tr>
                        <tr><td><strong>Distinction</strong></td><td class="text-center">35</td><td class="text-center">105</td><td class="text-center">201</td></tr>
                        <tr><td><strong>Distinction %</strong></td><td class="text-center">15.98</td><td class="text-center">47.51</td><td class="text-center">86.27</td></tr>
                        <tr><td><strong>First Class</strong></td><td class="text-center">75</td><td class="text-center">75</td><td class="text-center">16</td></tr>
                        <tr><td><strong>First Class %</strong></td><td class="text-center">34.25</td><td class="text-center">33.94</td><td class="text-center">6.87</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- AY 2021-22 -->
                <div class="col-12 col-lg-6">
                  <h6 class="fw-bold mb-2" style="color: var(--pccoe-navy-darkest);">
                    <i class="fa-solid fa-angles-right text-primary me-1"></i> AY 2021-22
                  </h6>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle small mb-0">
                      <thead class="table-dark">
                        <tr>
                          <th>Year</th>
                          <th class="text-center">SY B. Tech</th>
                          <th class="text-center">TE</th>
                          <th class="text-center">BE</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr><td><strong>Appeared Students</strong></td><td class="text-center">225</td><td class="text-center">230</td><td class="text-center">232</td></tr>
                        <tr><td><strong>All Clear Students</strong></td><td class="text-center">194</td><td class="text-center">205</td><td class="text-center">221</td></tr>
                        <tr><td><strong>All clear %</strong></td><td class="text-center">86.22</td><td class="text-center">89.00</td><td class="text-center">95.26</td></tr>
                        <tr><td><strong>Quality Result (&gt;=60%)</strong></td><td class="text-center">59.56</td><td class="text-center">89.00</td><td class="text-center">95.26</td></tr>
                        <tr><td><strong>Distinction</strong></td><td class="text-center">61</td><td class="text-center">203</td><td class="text-center">220</td></tr>
                        <tr><td><strong>Distinction %</strong></td><td class="text-center">27.11</td><td class="text-center">88.26</td><td class="text-center">94.83</td></tr>
                        <tr><td><strong>First Class</strong></td><td class="text-center">73</td><td class="text-center">2</td><td class="text-center">1</td></tr>
                        <tr><td><strong>First Class %</strong></td><td class="text-center">32.44</td><td class="text-center">0.87</td><td class="text-center">0.43</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- AY 2020-21 -->
                <div class="col-12 col-lg-6">
                  <h6 class="fw-bold mb-2" style="color: var(--pccoe-navy-darkest);">
                    <i class="fa-solid fa-angles-right text-primary me-1"></i> AY 2020-21
                  </h6>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle small mb-0">
                      <thead class="table-dark">
                        <tr>
                          <th>Year</th>
                          <th class="text-center">SE</th>
                          <th class="text-center">TE</th>
                          <th class="text-center">BE</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr><td><strong>Appeared Students</strong></td><td class="text-center">237</td><td class="text-center">232</td><td class="text-center">212</td></tr>
                        <tr><td><strong>All Clear Students</strong></td><td class="text-center">234</td><td class="text-center">230</td><td class="text-center">211</td></tr>
                        <tr><td><strong>All clear %</strong></td><td class="text-center">98.73</td><td class="text-center">99.14</td><td class="text-center">99.53</td></tr>
                        <tr><td><strong>Quality Result (&gt;=60%)</strong></td><td class="text-center">98.73</td><td class="text-center">99.14</td><td class="text-center">99.53</td></tr>
                        <tr><td><strong>Distinction</strong></td><td class="text-center">216</td><td class="text-center">230</td><td class="text-center">211</td></tr>
                        <tr><td><strong>Distinction %</strong></td><td class="text-center">91.14</td><td class="text-center">99.14</td><td class="text-center">99.53</td></tr>
                        <tr><td><strong>First Class</strong></td><td class="text-center">18</td><td class="text-center">0</td><td class="text-center">0</td></tr>
                        <tr><td><strong>First Class %</strong></td><td class="text-center">7.59</td><td class="text-center">0.00</td><td class="text-center">0.00</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <!-- Result Analysis -->
          <div class="content-card mb-4 overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-chart-line me-2"></i>Result Analysis
            </h6>
            <div class="p-4">
              <div class="row g-3">
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/result-analysis-2024-2025.JPG" alt="Result Analysis 2024-2025" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/result-analysis-2023-2024.JPG" alt="Result Analysis 2023-2024" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/result-analysis-2022-2023.JPG" alt="Result Analysis 2022-2023" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/result-analysis-2021-2022.JPG" alt="Result Analysis 2021-2022" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/result-analysis-2020-2021.JPG" alt="Result Analysis 2020-2021" class="img-fluid rounded" />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- BE Credit System -->
          <div class="content-card overflow-hidden">
            <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 fw-bold">
              <i class="fa-solid fa-award me-2"></i>BE Credit System
            </h6>
            <div class="p-4">
              <div class="row g-3">
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/BE%20all%20crealred%2020-21-1.JPG" alt="BE All Cleared 2020-21 (1)" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/BE%20quility%2020-21-1.JPG" alt="BE Quality Result 2020-21 (1)" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/BE%20all%20cleared%2020-21-2.JPG" alt="BE All Cleared 2020-21 (2)" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/BE%20quility%2020-21-2.JPG" alt="BE Quality Result 2020-21 (2)" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/chart-mech-5.jpg" alt="BE Credit System Chart 5" class="img-fluid rounded" />
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="https://mechanical.pccoepune.com/vender/files/results/chart-mech-6.jpg" alt="BE Credit System Chart 6" class="img-fluid rounded" />
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </main>

  <!-- Shared Site Footer -->
  <?php require __DIR__ . '/partials/site-footer.php'; ?>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
</body>

</html>
