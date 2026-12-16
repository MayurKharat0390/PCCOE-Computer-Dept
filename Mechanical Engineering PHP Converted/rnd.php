<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>R&amp;D in M.Tech Computational Mechanics | Research &amp; Publications | PCCoE</title>
  <meta name="description"
    content="Discover the Research and Development (R&D) in the M.Tech Computational Mechanics program at PCCoE, Pune. Explore funded projects, publications, patents, and consultancy.">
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
        <span class="breadcrumb-current">Research &amp; Development</span>
      </nav>
      <h1 class="page-title">Research &amp; Development</h1>
      <p class="page-subtitle">M.Tech Computational Mechanics &bull; Department of Mechanical Engineering &bull; PCCOE Pune</p>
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
                <li class="sidebar-nav-item"><a href="peoplepage.php">People <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="rnd.php">Research &amp; Development <i class="fa-solid fa-angle-right"></i></a></li>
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
          <div class="card border-0 shadow-sm p-4">
            <div class="accordion" id="compRndAccordion">

              <!-- 1. Research Publications -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compPub" aria-expanded="true">Research Publications</button>
                </h2>
                <div id="compPub" class="accordion-collapse collapse show" data-bs-parent="#compRndAccordion">
                  <div class="accordion-body small">
                    <div class="table-responsive mb-3">
                      <table class="table table-hover table-bordered align-middle text-center">
                        <thead class="table-primary">
                          <tr><th>Sr. No.</th><th>Content</th><th>2013-14</th><th>2014-15</th><th>2015-16</th><th>2016-17</th><th>2017-18</th><th>2018-19</th></tr>
                        </thead>
                        <tbody>
                          <tr><th>1</th><td class="text-start">Publication in International Journal</td><td>0</td><td>10</td><td>07</td><td>16</td><td>09</td><td>06</td></tr>
                          <tr><th>2</th><td class="text-start">Publication In Conference</td><td>07</td><td>07</td><td>05</td><td>11</td><td>18</td><td>04</td></tr>
                          <tr class="table-light fw-bold"><th>3</th><td class="text-start">Total</td><td>07</td><td>17</td><td>12</td><td>27</td><td>27</td><td>10</td></tr>
                        </tbody>
                      </table>
                    </div>
                    <div class="text-center mb-4">
                      <img src="https://mechanical.pccoepune.com/pg/toppers/graph-r&d-HP.png" class="img-fluid rounded shadow-sm" alt="R&D Publications Graph">
                      <p class="fw-bold mt-2 mb-0">Total Number of Publications till 2018-19 is 100</p>
                    </div>

                    <h6 class="fw-bold text-success mb-2">Journal Publication</h6>
                    <div class="table-responsive mb-4">
                      <table class="table table-hover table-bordered align-middle small">
                        <thead class="table-primary">
                          <tr><th>Year</th><th>Faculty / Students Name</th><th>Journal Publication (Title)</th><th>Journal Name / Volume (Issue)</th></tr>
                        </thead>
                        <tbody>
                          <tr><td rowspan="3">2018</td><td>Komal M. Garse</td><td>Heat Transfer Enhancement Using Nano Fluids</td><td>IJRDT, Vol-10, Issue-4, Oct-2018, ISSN 2349-3585</td></tr>
                          <tr><td>Gouri Doijod</td><td>Experimental Evaluation of Green Evaporative Air Cooler</td><td>IJRDT, Vol-10, Issue-4, Nov-2018, ISSN 2349-3585</td></tr>
                          <tr><td>Komal M. Garse</td><td>A Review Paper on Techniques for Heat Transfer Enhancement</td><td>IJRDT, Vol-10, Issue-4, Oct-2018, ISSN 2349-3585</td></tr>
                          <tr><td>2019</td><td>Samiksha Dhokale, Pankaj Anjankar, S S Lakade</td><td>An Experimental Analysis of Car Air-Condition Test Rig using Microchannel Heat exchanger with R1234yF</td><td>The IUP Journal of Mechanical Engg., June 2019 / Vol. XIII Nos. 2&amp;3</td></tr>
                          <tr><td rowspan="2">2020</td><td>S. P. Salve, A. M. Fulambarkar, &amp; P. D. Khune</td><td>Solar Drying System Integrated with Phase Change Material (PCM)</td><td>IJEAT, 9(3), 1897–1902</td></tr>
                          <tr><td>Kailas Deshmukh, P.A. Deshmukh, N.A. Mandhare</td><td>Performance Enhancement of Centrifugal Pump by Minimizing Casing Losses Using Coating</td><td>SN Appl. Sci. 2, 252</td></tr>
                          <tr><td rowspan="2">2021</td><td>Sen, R., Thacker, H., Roy, A., Shete, R., Jadhav, A., Raj, C., &amp; Patil, V.</td><td>Fast Charger for Lead Acid Motive Power Batteries for E-Rickshaw</td><td>International Journal of Sustainable and Green Energy, 10(4): 121-128</td></tr>
                          <tr><td>Chitrangada Bisht, Akshay Pahade, Prachi Jaiswal, Kiran Giri</td><td>Quantitative &amp; Qualitative comparison of the Energy section in the prevalent green building rating system in India</td><td>-</td></tr>
                        </tbody>
                      </table>
                    </div>

                    <h6 class="fw-bold text-success mb-2">Conference Publication</h6>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered align-middle small mb-0">
                        <thead class="table-primary">
                          <tr><th>Year</th><th>Author Name</th><th>Title</th><th>Conference Name</th><th>Proceedings / DOI</th></tr>
                        </thead>
                        <tbody>
                          <tr><td rowspan="3">2019</td><td>Sen R., Roy A., Subramaniyan S., Thacker H</td><td>Performance Degradation and Revival of Old Solar Power Plants &amp; their Batteries</td><td>2019 IEEE INCCES</td><td>DOI: 10.1109/INCCES47820.2019.9167726</td></tr>
                          <tr><td>Parida S, Roy A, Anjankar P</td><td>Design and Experimental Study of Prototype Cold Storage for Various Vegetables Stored</td><td>Techno-Societal 2018</td><td>DOI: 10.1007/978-3-030-16848-3_41</td></tr>
                          <tr><td>A Roy &amp; G N Kulkarni</td><td>Optimization of cleaning periodicity of solar photo-voltaic power plants</td><td>ICAE, Sweden 2019</td><td>Energy Proceedings</td></tr>
                          <tr><td rowspan="3">2020</td><td>Roy A., Sen R., Shete R.</td><td>Investigation on Different Types of Electric Storage Batteries Used in Off-grid Solar Power Plants</td><td>7th ICAER, Springer</td><td>DOI: 10.1007/978-981-15-5955-6_30</td></tr>
                          <tr><td>More A, Roy A</td><td>Design and Weight Minimization of Small Wind Turbine Blade for Operation in Low-Wind Areas</td><td>6th ICAER, Springer</td><td>DOI: 10.1007/978-981-15-2662-6_29</td></tr>
                          <tr><td>Salve S P, Fulambarkar A M</td><td>A solar dryer for drying green chili in a forced convection</td><td>ICSDME 2020</td><td>Materials Today: Proceedings 45(053)</td></tr>
                          <tr><td>2021</td><td>Ambekar, P., and Roy, A</td><td>Design and development of a mixing arrangement for a prototype cold storage</td><td>WCOATEM-2020</td><td>AIP Conf. Proc. 2417, 030003</td></tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 2. Research Competencies -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compAreas">Research Competencies In Heat Power</button>
                </h2>
                <div id="compAreas" class="accordion-collapse collapse" data-bs-parent="#compRndAccordion">
                  <div class="accordion-body small">
                    <ul class="mb-0 lh-lg">
                      <li>Computational Fluid Dynamics</li>
                      <li>Experimental and Numerical Combustion</li>
                      <li>Renewable Energy: Solar &amp; Wind Energy</li>
                      <li>Heat Transfer</li>
                      <li>Refrigeration and Air-Conditioning and HVAC</li>
                    </ul>
                  </div>
                </div>
              </div>

              <!-- 3. Research Facilities -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compFac">Research Facilities</button>
                </h2>
                <div id="compFac" class="accordion-collapse collapse" data-bs-parent="#compRndAccordion">
                  <div class="accordion-body small">
                    <div class="row g-3">
                      <div class="col-12 col-md-6">
                        <h6 class="fw-bold text-primary">Core Facilities</h6>
                        <ul class="mb-0">
                          <li>Battery &amp; Solar Testing Laboratory</li>
                          <li>Variable Compression Diesel Engine Test Rig</li>
                          <li>Diesel Engine Test Rig</li>
                          <li>Mini Power Plant</li>
                          <li>Wind Tunnel</li>
                          <li>Weather station with 12 channel datalogger</li>
                        </ul>
                      </div>
                      <div class="col-12 col-md-6">
                        <h6 class="fw-bold text-primary">Computational Facilities</h6>
                        <ul class="mb-0">
                          <li>Ansys – Structural 13.0 + CFD (Fluent 19.0, CFX)</li>
                          <li>CATIA V5 &amp; AutoCAD</li>
                          <li>MATLAB 2010B</li>
                          <li>ADAMS, NASTRAN &amp; PATRAN</li>
                          <li>3DExperience</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 4. Research Grants Received -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compGrants">Research Grants Received</button>
                </h2>
                <div id="compGrants" class="accordion-collapse collapse" data-bs-parent="#compRndAccordion">
                  <div class="accordion-body">
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered align-middle small mb-0">
                        <thead class="table-primary">
                          <tr><th>Sr.</th><th>Investigator</th><th>Title of Research Project</th><th>Agency</th><th>Duration</th><th>Amount (Rs)</th></tr>
                        </thead>
                        <tbody>
                          <tr><td>1</td><td>Dr. N.R. Deore</td><td>Experimental studies on propagation of premixed flame in diverging meso-scale channels</td><td>BCUD SPPU</td><td>2013-15</td><td>1,40,000</td></tr>
                          <tr><td>2</td><td>Dr. C.L. Ladekar</td><td>Enhancing latent heat energy storage using embedded heat pipe</td><td>BCUD SPPU</td><td>2013-15</td><td>1,90,000</td></tr>
                          <tr><td>3</td><td>Dr. U.G. Potdar</td><td>Experimental investigation on lifted spray flame</td><td>BCUD SPPU</td><td>2015-17</td><td>85,000</td></tr>
                          <tr><td>4</td><td>Prof. S.P. Salve</td><td>Low cost solar air dryer using phase change material</td><td>BCUD SPPU</td><td>2016-18</td><td>1,40,000</td></tr>
                          <tr><td>5</td><td>Dr. Anindita Roy</td><td>Installation of 25 kWp Rooftop Solar PV system</td><td>BCUD QIP Grants</td><td>2016-18</td><td>5,00,000</td></tr>
                          <tr><td>6</td><td>Dr. Anindita Roy</td><td>Development of Solar Passenger Vehicle</td><td>Dassault Systemes Foundation</td><td>2017-18</td><td>4,30,000</td></tr>
                          <tr><td>7</td><td>Dr. Anindita Roy &amp; Dr. N.R. Deore</td><td>Liquid immersion cooling system for Battery Packs of LEVs</td><td>Dassault Systemes Foundation</td><td>2019-20</td><td>4,00,000</td></tr>
                          <tr><td>8</td><td>Prof. N.A. Mandhare</td><td>Minimization of flow instabilities over Impeller eye of Centrifugal Pump</td><td>ASPIRE-BCUD</td><td>2019-20</td><td>3,00,000</td></tr>
                          <tr><td>9</td><td>Dr. U.G. Potdar &amp; Dr. N.R. Deore</td><td>Miniature liquid fuel film combustor for thermoelectric power generation</td><td>SERB-DST</td><td>2021-24</td><td>25,50,800</td></tr>
                          <tr><td>10</td><td>Mrs. G.V. Phadtare, Dr. U.G. Potdar, Dr. P.A. Deshmukh</td><td>Utilization of green energy source for solar system in biomedical application</td><td>AICTE</td><td>2022-24</td><td>12,14,608</td></tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 5. Patents Filed by Students -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compPatents">Patents Filed by Students</button>
                </h2>
                <div id="compPatents" class="accordion-collapse collapse" data-bs-parent="#compRndAccordion">
                  <div class="accordion-body">
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered align-middle small mb-0">
                        <thead class="table-primary">
                          <tr><th>Sr.</th><th>Name of Inventor</th><th>Patent / Application No.</th><th>Title of Patent</th></tr>
                        </thead>
                        <tbody>
                          <tr><td>1</td><td>Ajinkya Wankhade</td><td>455/MUM/2015</td><td>Solar powered portable bucket air conditioner</td></tr>
                          <tr><td>2</td><td>Akash Gurudasani</td><td>3529/MUM/2015</td><td>Automated fuel cock of motorcycle for antitheft of fuel</td></tr>
                          <tr><td>3</td><td>Ramesh Vishwakarma</td><td>3530/MUM/2015</td><td>Diesel-Ethanol soya oil blend as an alternative fuel</td></tr>
                          <tr><td>4</td><td>Siddharth Shandilya &amp; Dr. C.L. Ladekar</td><td>201621022091</td><td>Utilization of heat released during cooking with heat pipe embedded TES</td></tr>
                          <tr><td>5</td><td>Anindita Roy and others</td><td>202121043252</td><td>LWM-Solar Cooker: Simple Low Cost Light Weight Modular Solar Cooker</td></tr>
                          <tr><td>6</td><td>Anindita Roy and Students</td><td>202121044931</td><td>A low density Low Temperature Thermocline Thermal Energy Storage Tank</td></tr>
                          <tr><td>7</td><td>Anindita Roy, N.R. Deore and Students</td><td>202121053766</td><td>Liquid Immersion Cooling System for Battery Packs of High-Performance LEVs</td></tr>
                          <tr><td>8</td><td>Sonali K. Kale, Anindita Roy, S.U. Bhandari, Sonali Patil, Anjali Sakukar, Padmakar Deshmukh</td><td>202121056487</td><td>A Smart Sustainable Portable Cold Storage</td></tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 6. Consultancy -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#compConsult">Consultancy</button>
                </h2>
                <div id="compConsult" class="accordion-collapse collapse" data-bs-parent="#compRndAccordion">
                  <div class="accordion-body">
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered align-middle small mb-0">
                        <thead class="table-primary">
                          <tr><th>Sr.</th><th>Year</th><th>Faculty</th><th>Project Name</th><th>Funds (Rs)</th><th>Industry</th></tr>
                        </thead>
                        <tbody>
                          <tr><td>1</td><td>2017</td><td>Dr. Anindita Roy</td><td>Wind-photovoltaic hybrid project at Rajgurunagar</td><td>Nil</td><td>M/s. Greenerxia Corp., Pune</td></tr>
                          <tr><td>2</td><td>2017</td><td>Mr. Rajarshi Sen, Dr. Anindita Roy</td><td>Testing of Batteries</td><td>16,500</td><td>M/s R-Sun Industries, Pune</td></tr>
                          <tr><td>3</td><td>2018</td><td>Mr. Rajarshi Sen, Dr. Anindita Roy</td><td>Development of O&amp;M manual for off-grid solar power plants</td><td>6,90,558</td><td>M/s. CLEAN Development &amp; Customized Energy Solutions</td></tr>
                          <tr><td>4</td><td>2019</td><td>Mr. Rajarshi Sen, Dr. Anindita Roy</td><td>Development of Fast charging system for E-Rickshaw</td><td>2,70,518</td><td>M/s. Chhabi Electricals &amp; Customized Energy Solutions</td></tr>
                          <tr><td>5</td><td>2019</td><td>Dr. P.A. Deshmukh, Mrs. N.A. Mandhare</td><td>Performance enhancement of Centrifugal pump through coatings</td><td>32,000</td><td>Henkel Adhesives Pvt Ltd.</td></tr>
                          <tr><td>6</td><td>2021</td><td>Dr. Padmakar Deshmukh, Dr. Anindita Roy</td><td>Validation of Diesel Generator Cooling System design</td><td>10,000</td><td>M/s Inventive Business Solutions Pvt Ltd.</td></tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

            </div>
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
</body>

</html>
