<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>R&amp;D in M.Tech Design | Research Projects &amp; Publications | PCCoE</title>
  <meta name="description"
    content="Discover the Research and Development (R&D) in the M.Tech Design program at PCCoE, Pune. Explore publications, research facilities, patents, and copyrights.">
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
        <span class="breadcrumb-current">Research &amp; Development</span>
      </nav>
      <h1 class="page-title">Research &amp; Development</h1>
      <p class="page-subtitle">M.Tech Design Engineering &bull; Department of Mechanical Engineering &bull; PCCOE Pune</p>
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
                <li class="sidebar-nav-item"><a href="med-peoplepage.php">People <i class="fa-solid fa-angle-right"></i></a></li>
                <li class="sidebar-nav-item active"><a href="med-rnd.php">Research &amp; Development <i class="fa-solid fa-angle-right"></i></a></li>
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
          <div class="card border-0 shadow-sm p-4">
            <div class="accordion" id="medRndAccordion">

              <!-- 1. Research Publications -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#rndPub" aria-expanded="true">Research Publications</button>
                </h2>
                <div id="rndPub" class="accordion-collapse collapse show" data-bs-parent="#medRndAccordion">
                  <div class="accordion-body">
                    <h6 class="fw-bold text-success mb-2">Journal Publications</h6>
                    <div class="table-responsive mb-4">
                      <table class="table table-hover table-bordered align-middle small">
                        <thead class="table-primary">
                          <tr>
                            <th>Year</th>
                            <th>Faculty / Students Name</th>
                            <th>Journal Publication (Title)</th>
                            <th>Journal Name / Volume (Issue)</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr><th rowspan="5">2025</th><td>Dr. Pravin Kale, Prof. Amit Panchwadkar, Dr. Ajay Pingale, Omkar Kondale</td><td>Enhancing Crush Box Energy Absorption Capacity: A Numerical Investigation Under Quasi-Static Axial Crushing</td><td>UPB Scientific Bulletin, Series D: Mechanical Engineering, Vol. 2025, Issue 4 (Scopus)</td></tr>
                          <tr><td>Dr. Pravin Kale, Prof. Amit Panchwadkar, Dr. Ajay Pingale, Sumit Kumbhar</td><td>Bead Pattern Optimization for Sheet Metal Panel using 3D Experience Platform</td><td>Journal of Mines, Metals and Fuels, Vol. 73, Issue 2 (Scopus)</td></tr>
                          <tr><td>Dr. Pravin Kale, Dr. Ajay Pingale, Omkar Dhage, Arman Ahmad, Chandrakant Jogdand</td><td>Analysis of Lifting Eye Bolt for Different Materials and Cross Sections</td><td>Journal of Mines, Metals and Fuels, Vol. 73, Issue 2 (Scopus)</td></tr>
                          <tr><td>Dr. Pravin Kale, Dr. Ajay Pingale, Sumit Kumbhar, Snehal Chaudhari, Shubham Mune</td><td>Virtual Drop Test Analysis of Corrugated Box Packaging for Material Handling</td><td>Journal of Mines, Metals and Fuels, Vol. 73, Issue 2 (Scopus)</td></tr>
                          <tr><td>Dr. Pravin Kale, Dr. Ajay Pingale, Kaustubh Dandavate, Rushikesh Wagh</td><td>Design and Analysis of Crane Hook with Trapezoidal Cross-Section: A Study on Static Structural and Modal Analysis</td><td>Journal of Mines, Metals and Fuels, Vol. 73, Issue 2 (Scopus)</td></tr>
                          <tr><th>2021</th><td>Palkondwar, P., and Panchwadkar, A. A.</td><td>Effect of parametric changes on the natural frequency of metallic bellow for constant bellow diameter (d) to cavity diameter (D) ratio</td><td>International Journal for Research in Applied Science &amp; Technology, Vol. 8, pp. 77-82</td></tr>
                          <tr><th rowspan="6">2020</th><td>Vivekanandan, N., Fulambarkar, A. M.</td><td>Experimental evaluation of anti-lock braking system performance of rough road</td><td>IJMPERD, Vol. 10, No. 2, pp. 589-604 (Scopus)</td></tr>
                          <tr><td>Vivekanandan, N., Fulambarkar, A. M., and Waghmare, S</td><td>Experimental validation of fuzzy logic based anti-lock braking system used in quarter car model</td><td>International Journal of Control and Automation, Vol. 13, No. 2, pp. 332–348 (Scopus)</td></tr>
                          <tr><td>Shinde, N. N., and Panchwadkar, A. A.</td><td>Thermo-structural analysis of runner of exhaust manifold</td><td>IRJET, Vol. 7, No. 3, pp. 3048-3052</td></tr>
                          <tr><td>Shinde, A. B., and Panchawadkar, A. A.</td><td>Parametric study of micro electro mechanical system capacitive type accelerometer</td><td>IRJET, Vol. 7, No. 3, pp. 155-159</td></tr>
                          <tr><td>Gaykar, A., Jujaray, A., Mutalik, S., Waghmode, P., Matekar, S. B.</td><td>Design and analysis of 3D scanning system for scanning an object</td><td>IJERT, Vol. 9, No. 6, pp. 768-773</td></tr>
                          <tr><td>Somwanshi, A. A., and Matekar, S. B., 2019</td><td>Design and manufacturing of automatic classroom vacuum cleaning robot</td><td>IJERT, Vol. 8, No. 10, pp. 266-269</td></tr>
                          <tr><th rowspan="3">2019</th><td>Matekar, S. B., and Fulambarkar, A. M., 2020</td><td>Displacement analysis of slider in slider-crank mechanism with joint clearance</td><td>Australian Journal of Mechanical Engineering, pp. 1-10 (ESCI &amp; Scopus)</td></tr>
                          <tr><td>Matekar, S. B., Fulambarkar, A. M.</td><td>Tolerance design of path generating four bar mechanism</td><td>International Review of Mechanical Engineering, Vol. 13, No. 12, pp. 700-709 (Scopus)</td></tr>
                          <tr><td>Solepatil, S., and Deore, N.</td><td>Displacement analysis of compliant mechanism</td><td>IJEAT, Vol. 9, No. 1, pp. 4028-4032</td></tr>
                          <tr><th rowspan="2">2018</th><td>Matekar, S. B., and Fulambarkar, A. M.</td><td>Simulation and experimental validation of slider displacement in slider crank mechanism</td><td>International Review of Mechanical Engineering, Vol. 12, No. 12, pp. 965-974 (Scopus)</td></tr>
                          <tr><td>Budale, S., Dhanrale, A., Joshi, A., and Matekar, S. B.</td><td>Design and manufacturing of shuttle cock throwing robot</td><td>IJCET, Vol. 8, No. 4, pp. 963-967</td></tr>
                        </tbody>
                      </table>
                    </div>

                    <h6 class="fw-bold text-success mb-2">Conference Publications</h6>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered align-middle small mb-0">
                        <thead class="table-primary">
                          <tr><th>Year</th><th>Author Name</th><th>Title</th><th>Proceedings / DOI</th></tr>
                        </thead>
                        <tbody>
                          <tr><th rowspan="2">2021</th><td>Matekar, S., and Fulambarkar, A.</td><td>Robust design of deterministically synthesized four-bar mechanism</td><td>Springer LNME (Scopus)</td></tr>
                          <tr><td>Matekar, S., and Fulambarkar, A.</td><td>Robust synthesis of path generating four-bar mechanism</td><td>Springer LNME (Scopus)</td></tr>
                          <tr><th rowspan="2">2020</th><td>Samantaraya, D., Lakade, S.</td><td>Environmentally friendly machining for hardened steels</td><td>Techno-Societal 2018, Springer (Scopus)</td></tr>
                          <tr><td>Samantaraya, D., Lakade, S.</td><td>Hard turning cutting tool materials used in automotive and bearing manufacturing applications</td><td>IOP Conf. Series: MSE 814 (Scopus)</td></tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 2. Research Competencies in Design -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#rndComp">Research Competencies in Design</button>
                </h2>
                <div id="rndComp" class="accordion-collapse collapse" data-bs-parent="#medRndAccordion">
                  <div class="accordion-body">
                    <div class="row g-2 small">
                      <div class="col-12 col-md-4"><ul class="mb-0"><li>Vehicle Dynamics</li><li>Stress Analysis</li><li>Fatigue and Fracture Analysis</li><li>Noise Vibration &amp; Harshness (NVH)</li><li>Safety Engineering</li><li>Reliability Engineering</li><li>Research Methodology</li></ul></div>
                      <div class="col-12 col-md-4"><ul class="mb-0"><li>Machine Design</li><li>Optimization</li><li>Mechanism Synthesis</li><li>Aerodynamics</li><li>Vibration Analysis</li><li>Computer Aided Design</li><li>Biomechanics</li></ul></div>
                      <div class="col-12 col-md-4"><ul class="mb-0"><li>Finite Element Method</li><li>Computational Mechanics</li><li>Composites</li><li>Surface Engineering</li><li>Nanomaterials</li><li>Material Science</li></ul></div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3. Research Facilities -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#rndFac">Research Facilities</button>
                </h2>
                <div id="rndFac" class="accordion-collapse collapse" data-bs-parent="#medRndAccordion">
                  <div class="accordion-body small">
                    <ul class="mb-0 lh-lg">
                      <li><strong>PG Design Engineering Lab (9512A):</strong> 23+ PCs &amp; Workstations, MSC Adams, MSC Fatigue, MSC Nastran, Patran, Simufact, Digimat, HyperWorks FEA (25 Users), ANSYS Academic Research Mechanical &amp; CFD (2021 R1 Perpetual).</li>
                      <li><strong>NVH Lab:</strong> 4-Channel FFT Analyzer, B&amp;K Microphone, Tri-Axial Accelerometer, Electrodynamics Shaker (100 kg), Impact Hammer, Sound Calibrator.</li>
                      <li><strong>3D PLM Lab:</strong> 10 HP Core i7 PCs, Lego Mindstorms, Poppy Humanoid Robot, Lulzbot Taz6 3D Printer, Dassault 3DExperience Software.</li>
                      <li><strong>Ph.D. Research Lab:</strong> 20 PCs + 2 HP ML350 Gen10 Servers with NVIDIA Quadro K2000.</li>
                      <li><strong>Reliability &amp; Adhesive Technology Lab (by Henkel Ltd):</strong> Solar Modules &amp; Weibull++ License.</li>
                      <li><strong>Central Workshop, Turnitin &amp; Grammarly:</strong> Full prototyping workshop and plagiarism/grammar tools for all PG students.</li>
                    </ul>
                  </div>
                </div>
              </div>

              <!-- 4. Patent Filed By Students -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#rndPatent">Patent Filed By Students</button>
                </h2>
                <div id="rndPatent" class="accordion-collapse collapse" data-bs-parent="#medRndAccordion">
                  <div class="accordion-body text-center">
                    <img src="https://mechanical.pccoepune.com/pg/toppers/research1.jpg" alt="Patents Filed by M.Tech Design Students" class="img-fluid rounded">
                  </div>
                </div>
              </div>

              <!-- 5. Copyright by Students -->
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#rndCopy">Copyright by Students</button>
                </h2>
                <div id="rndCopy" class="accordion-collapse collapse" data-bs-parent="#medRndAccordion">
                  <div class="accordion-body">
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered align-middle small mb-0">
                        <thead class="table-primary">
                          <tr>
                            <th>Sr. No.</th>
                            <th>Title</th>
                            <th>Applicants</th>
                            <th>Date of Filing</th>
                            <th>Diary Number</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr><td>1</td><td>Numerical Investigation of perforated baffle for fuel tank sloshing</td><td>Kalyani Jadhav, Narendra R. Deore, Rahul Gujar</td><td>28/02/2026</td><td>LD-9188/2026-CO</td><td>Registered</td></tr>
                          <tr><td>2</td><td>Correlation of Experimental and Finite Element Analysis of engine oil pan fatigue under operational loads</td><td>Priyanka S Dahale, Amit Panchwadkar, Rahul Gujar</td><td>21/04/2026</td><td>LD-18397/2026-CO</td><td>Registered</td></tr>
                          <tr><td>3</td><td>Biaxial Analysis of Composite Materials Under Combined Loading</td><td>Vikas Khole, Laxman Awadhani, Rahul Gujar</td><td>03/03/2026</td><td>LD-9247/2026-CO</td><td>Registered</td></tr>
                          <tr><td>4</td><td>Failure Prediction In Connecting Rod Bearings Via Elasto Hydrodynamic Modeling</td><td>Sunil Ghotekar, Amrita Francis, Rahul Gujar</td><td>28/02/2026</td><td>LD-9194/2026-CO</td><td>Registered</td></tr>
                          <tr><td>5</td><td>Design &amp; Development of Rover for Manoeuvrings on Uneven Terrain</td><td>Suyash Joshi, Sanjay Matekar, Rahul Gujar</td><td>28/02/2026</td><td>LD-9193/2026-CO</td><td>Registered</td></tr>
                          <tr><td>6</td><td>Investigation of nanoparticle addition in adhesives to assess joint strength</td><td>Chandrakant Uttamrao Jogdand, A. A. Panchwadkar, Rahul Gujar</td><td>03/03/2026</td><td>LD-9624/2026-CO</td><td>Filed</td></tr>
                          <tr><td>7</td><td>Design and performance optimization of Archimedes Spiral wind turbine using Ansys Fluent</td><td>Hrushikesh Shinde, Abhay Lingayat, Rahul Gujar</td><td>28/02/2026</td><td>LD-9215/2026-CO</td><td>Filed</td></tr>
                          <tr><td>8</td><td>Improving the Performance of LMV Brake Rotor Using Composite Materials</td><td>Shardul Jagadale, Dr. L. V. Awadhani, Dr. Rahul Gujar</td><td>28/02/2026</td><td>LD-9202/2026-CO</td><td>Filed</td></tr>
                          <tr><td>9</td><td>Fatigue Performance Evaluation of Welded Joint through CAE-Based Approach &amp; Testing</td><td>Rupesh Patil, Pravin Kale, Rahul Gujar</td><td>28/02/2026</td><td>LD-9184/2026-CO</td><td>Filed</td></tr>
                          <tr><td>10</td><td>Design and Development of an IP54 rated variable frequency drive (VFD) enclosure</td><td>Suyash Vankhande, Sanjiwan Bhoite, Rahul Gujar</td><td>27/04/2026</td><td>LD-20077/2026-CO</td><td>Filed</td></tr>
                          <tr><td>11</td><td>Development of modular vehicle architecture for electric vehicles</td><td>Pratik Avhad, Sanjay Matekar, Rahul Gujar</td><td>28/02/2026</td><td>LD-9204/2026-CO</td><td>Filed</td></tr>
                          <tr><td>12</td><td>Analysis &amp; investigation of different factors on pull out strength of orthopedic screw</td><td>Pranjali Patil, Ishan Sathone, Rahul Gujar</td><td>28/02/2026</td><td>LD-9186/2026-CO</td><td>Filed</td></tr>
                          <tr><td>13</td><td>Real time road surface detection and tracking using image processing</td><td>Vinay Thete, N. Vivekanandan, Rahul Gujar</td><td>28/02/2026</td><td>LD-9197/2026-CO</td><td>Filed</td></tr>
                          <tr><td>14</td><td>AI-Based Industrial Visual Inspection System for Automated Quality Control</td><td>Prachi Patil, A. A. Panchwadkar, Rahul Gujar</td><td>28/02/2026</td><td>LD-9757/2026-CO</td><td>Filed</td></tr>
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
