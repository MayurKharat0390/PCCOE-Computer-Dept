<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <!-- ==========================================================================
       PAGE SPECIFIC META & TITLE
       ========================================================================== -->
  <title>NBA Program Outcomes (POs) | Mechanical Engineering | PCCOE Pune</title>
  <meta name="description"
    content="Explore the Program Outcomes (POs), Program Specific Outcomes (PSOs), and Program Educational Objectives (PEOs) of PCCOE's Mechanical Engineering department.">
  <meta name="keywords"
    content="program outcomes mechanical engineering, pccoe program outcomes, nba graduate attributes, PSO, PEO, pccoe mechanical engineering">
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
        <span>About us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">PO's / PSO / PEO's</span>
      </nav>
      <h1 class="page-title">PO's, PSO's &amp; PEO's</h1>
      <p class="page-subtitle">Program Outcomes, Program Specific Outcomes &amp; Educational Objectives &bull; Mechanical Engineering</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class=\'sticky-lg-top\' style=\'top: 85px; z-index: 10;\'>
          <?php $sidebarSection = 'About us'; require __DIR__ . '/partials/sidebar.php'; ?>
          <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">

          <!-- 1. PROGRAM EDUCATIONAL OBJECTIVES (PEOs) -->
          <section class="collapsible-card open mb-4" id="peos">
            <button class="collapsible-trigger" type="button" aria-expanded="true" aria-controls="peos-body">
              <div class="collapsible-trigger-content">
                <h3 class="collapsible-title">
                  <i class="fa-solid fa-graduation-cap"></i> PROGRAMME EDUCATIONAL OBJECTIVES (PEOs)
                </h3>
                <span class="content-card-badge">3 Objectives</span>
              </div>
              <div class="collapsible-chevron-box">
                <i class="fa-solid fa-chevron-down"></i>
              </div>
            </button>
            <div class="collapsible-body" id="peos-body">
              <div class="outcomes-grid">
                <div class="outcome-card">
                  <div class="outcome-tag">PEO 1</div>
                  <div class="outcome-desc">To cultivate knowledge and skills in formulating, analyzing, and solving interdisciplinary engineering problems among the mechanical engineering graduates.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PEO 2</div>
                  <div class="outcome-desc">To inculcate right attitude and awareness about codes of professional practice, social commitment, and life-long learning among the mechanical engineering graduates.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PEO 3</div>
                  <div class="outcome-desc">To enhance professional competence for catering to the needs and expectations of society as a profound Mechanical Engineer.</div>
                </div>
              </div>
            </div>
          </section>

          <!-- 2. PROGRAMME SPECIFIC OUTCOMES (PSOs) -->
          <section class="collapsible-card open mb-4" id="psos">
            <button class="collapsible-trigger" type="button" aria-expanded="true" aria-controls="psos-body">
              <div class="collapsible-trigger-content">
                <h3 class="collapsible-title">
                  <i class="fa-solid fa-gears"></i> PROGRAMME SPECIFIC OUTCOMES (PSOs)
                </h3>
                <span class="content-card-badge">3 Outcomes</span>
              </div>
              <div class="collapsible-chevron-box">
                <i class="fa-solid fa-chevron-down"></i>
              </div>
            </button>
            <div class="collapsible-body" id="psos-body">
              <div class="outcomes-grid">
                <div class="outcome-card">
                  <div class="outcome-tag">PSO 1</div>
                  <div class="outcome-desc">Conceptualize, design, model, simulate, and analyze mechanical components, systems and processes in complex interdisciplinary applications.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PSO 2</div>
                  <div class="outcome-desc">Develop sustainable solutions to real-life mechanical engineering problems in products and process industries.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PSO 3</div>
                  <div class="outcome-desc">To practice professional codes and conducts, safety norms, industrial engineering and management principles while working in the industry or as an entrepreneur.</div>
                </div>
              </div>
            </div>
          </section>

          <!-- 3. PROGRAMME OUTCOMES (POs) - Batch 2024-2028 onwards -->
          <section class="collapsible-card mb-4" id="pos-2024">
            <button class="collapsible-trigger" type="button" aria-expanded="false" aria-controls="pos-2024-body">
              <div class="collapsible-trigger-content">
                <h3 class="collapsible-title">
                  <i class="fa-solid fa-award"></i> PROGRAMME OUTCOMES (POs) &mdash; Batch 2024–2028 Onwards
                </h3>
                <span class="content-card-badge">11 Graduate Attributes</span>
              </div>
              <div class="collapsible-chevron-box">
                <i class="fa-solid fa-chevron-down"></i>
              </div>
            </button>
            <div class="collapsible-body" id="pos-2024-body">
              <div class="outcomes-grid">
                <div class="outcome-card"><div class="outcome-tag">PO1: Engineering knowledge</div><div class="outcome-desc">Apply knowledge of mathematics, natural science, computing, engineering fundamentals and an engineering specialization as specified in WK1 to WK4 respectively to develop to the solution of complex engineering problems.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO2: Problem analysis</div><div class="outcome-desc">Identify, formulate, review research literature and analyze complex engineering problems reaching substantiated conclusions with consideration for sustainable development. (WK1 to WK4)</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO3: Design/development of solutions</div><div class="outcome-desc">Design creative solutions for complex engineering problems and design/develop systems/components/processes to meet identified needs with consideration for the public health and safety, whole-life cost, net zero carbon, culture, society and environment as required. (WK5)</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO4: Conduct investigations</div><div class="outcome-desc">Conduct investigations of complex engineering problems using research-based knowledge including design of experiments, modelling, analysis &amp; interpretation of data to provide valid conclusions. (WK8)</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO5: Engineering tool usage</div><div class="outcome-desc">Create, select and apply appropriate techniques, resources and modern engineering &amp; IT tools, including prediction and modelling recognizing their limitations to solve complex engineering problems. (WK2 and WK6)</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO6: The engineer and The World</div><div class="outcome-desc">Analyze and evaluate societal and environmental aspects while solving complex engineering problems for its impact on sustainability with reference to economy, health, safety, legal framework, culture and environment. (WK1, WK5, and WK7)</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO7: Ethics</div><div class="outcome-desc">Apply ethical principles and commit to professional ethics, human values, diversity and inclusion; adhere to national &amp; international laws. (WK9)</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO8: Individual &amp; Collaborative Team work</div><div class="outcome-desc">Function effectively as an individual, and as a member or leader in diverse/multi-disciplinary teams.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO9: Communication</div><div class="outcome-desc">Communicate effectively and inclusively within the engineering community and society at large, such as being able to comprehend and write effective reports and design documentation, make effective presentations considering cultural, language, and learning differences.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO10: Project Management and Finance</div><div class="outcome-desc">Apply knowledge and understanding of engineering management principles and economic decision-making and apply these to one's own work, as a member and leader in a team, and to manage projects and in multidisciplinary environments.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO11: Life-Long Learning</div><div class="outcome-desc">Recognize the need for, and have the preparation and ability for i) independent and life-long learning ii) adaptability to new and emerging technologies and iii) critical thinking in the broadest context of technological change. (WK8)</div></div>
              </div>
            </div>
          </section>

          <!-- 4. PROGRAMME OUTCOMES (POs) - Till 2023-2027 Batch -->
          <section class="collapsible-card" id="pos-2023">
            <button class="collapsible-trigger" type="button" aria-expanded="false" aria-controls="pos-2023-body">
              <div class="collapsible-trigger-content">
                <h3 class="collapsible-title">
                  <i class="fa-solid fa-award"></i> PROGRAMME OUTCOMES (POs) &mdash; Till 2023–2027 Batch
                </h3>
                <span class="content-card-badge">12 Graduate Attributes</span>
              </div>
              <div class="collapsible-chevron-box">
                <i class="fa-solid fa-chevron-down"></i>
              </div>
            </button>
            <div class="collapsible-body" id="pos-2023-body">
              <div class="outcomes-grid">
                <div class="outcome-card"><div class="outcome-tag">PO1: Engineering knowledge</div><div class="outcome-desc">Apply the knowledge of mathematics, science, engineering fundamentals, and an engineering specialization to the solution of complex engineering problems.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO2: Problem analysis</div><div class="outcome-desc">Identify, formulate, review research literature, and analyze complex engineering problems reaching substantiated conclusions using first principles of mathematics, natural sciences, and engineering sciences.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO3: Design/development of solutions</div><div class="outcome-desc">Design solutions for complex engineering problems and design system components or processes that meet the specified needs with appropriate consideration for the public health and safety, and the cultural, societal, and environmental considerations.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO4: Conduct investigations</div><div class="outcome-desc">Use research-based knowledge and research methods including design of experiments, analysis and interpretation of data, and synthesis of the information to provide valid conclusions.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO5: Modern tool usage</div><div class="outcome-desc">Create, select, and apply appropriate techniques, resources, and modern engineering and IT tools including prediction and modeling to complex engineering activities with an understanding of the limitations.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO6: The engineer and society</div><div class="outcome-desc">Apply reasoning informed by the contextual knowledge to assess societal, health, safety, legal and cultural issues and the consequent responsibilities relevant to the professional engineering practice.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO7: Environment and sustainability</div><div class="outcome-desc">Understand the impact of the professional engineering solutions in societal and environmental contexts, and demonstrate the knowledge of, and need for sustainable development.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO8: Ethics</div><div class="outcome-desc">Apply ethical principles and commit to professional ethics and responsibilities and norms of the engineering practice.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO9: Individual and team work</div><div class="outcome-desc">Function effectively as an individual, and as a member or leader in diverse teams, and in multidisciplinary settings.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO10: Communication</div><div class="outcome-desc">Communicate effectively on complex engineering activities with the engineering community and with society at large, such as, being able to comprehend and write effective reports and design documentation, make effective presentations, and give and receive clear instructions.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO11: Project management and finance</div><div class="outcome-desc">Demonstrate knowledge and understanding of the engineering and management principles and apply these to one's own work, as a member and leader in a team, to manage projects and in multidisciplinary environments.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO12: Life-long learning</div><div class="outcome-desc">Recognize the need for, and have the preparation and ability to engage in independent and life-long learning in the broadest context of technological change.</div></div>
              </div>
            </div>
          </section>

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
    document.querySelectorAll('.collapsible-trigger').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var card = btn.closest('.collapsible-card');
        if (!card) return;
        var isOpen = card.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    });
  </script>
</body>

</html>
