<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Academic Results - Computer Engineering | PCCOE Regional</title>
  <meta name="description"
    content="Check academic results for Computer Engineering (Regional Language) at PCCOE. Access exam results, grades, and performance reports for all semesters. NAAC A Grade accredited.">
  <meta name="keywords"
    content="academic results, exam results, computer engineering results, PCCOE results, semester results, NAAC accredited, NBA accredited">
  <meta name="author" content="PCCOE Computer Engineering (Regional Language) Dept">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="assets/images/branding/favicon.ico">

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
  <link rel="stylesheet" href="assets/css/style.css?v=20261217-pdf-mono">

  <!-- Chart.js Library -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="results/results-data.js"></script>
</head>

<body><script>(function(){try{if(localStorage.getItem("pccoeContrastHigh")==="1"){document.body.classList.add("contrast-high");}}catch(e){}})();</script>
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
        <span>Academics</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Academic Results</span>
      </nav>
      <h1 class="page-title">Academic Result</h1>
      <p class="page-subtitle">Department of Computer Engineering (Regional Language) &bull; PCCOE Pune</p>
    </div>
  </section>

  <!-- ==========================================================================
       MAIN PAGE CONTENT & SIDEBAR
       ========================================================================== -->
  <main class="page-content-wrapper py-5" id="main-content">
    <div class="container">
      <div class="row g-4">
        <!-- Left Sidebar: Academics -->
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <?php $sidebarSection = 'Academics'; require __DIR__ . '/partials/sidebar.php'; ?>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="col-12 col-lg-9 col-md-8">

          <!-- Year Tabs & Result Charts -->
          <section class="content-card mb-4 overflow-hidden">
            <div class="content-card-header">
              <h2 class="content-card-title">
                <i class="fa-solid fa-chart-column"></i> Result Analysis
              </h2>
              <span class="content-card-badge">Semester-wise</span>
            </div>
            <div class="p-4">
              <ul class="nav nav-pills gap-2 mb-4" id="results-year-tab" role="tablist"></ul>
              <div class="tab-content" id="results-year-tab-content">
                <div class="text-muted small py-3">Loading academic results...</div>
              </div>
            </div>
          </section>

          <!-- Toppers 2024-25 -->
          <section class="content-card mb-4 overflow-hidden d-none" id="topper-section-2024-25">
            <div class="content-card-header">
              <h2 class="content-card-title">
                <i class="fa-solid fa-trophy"></i> Toppers of the Year (A.Y. 2024-25)
              </h2>
            </div>
            <div class="p-4 text-center">
              <div class="bg-light border rounded-3 p-2 d-inline-block mw-100">
                <img src="assets/images/academic-results/2024-25/topper-list-2024-25.webp"
                  alt="Topper list 2024-25" class="img-fluid rounded" style="width: 100%; max-width: min(100%, 800px); height: auto; object-fit: contain;">
              </div>
            </div>
          </section>

          <!-- Toppers 2025-26 -->
          <section class="content-card overflow-hidden d-none" id="topper-section-2025-26">
            <div class="content-card-header">
              <h2 class="content-card-title">
                <i class="fa-solid fa-trophy"></i> Toppers of the Year (A.Y. 2025-26)
              </h2>
            </div>
            <div class="p-4">
              <div class="row g-3">
                <div class="col-12 col-md-4">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="assets/images/academic-results/2025-26/syb-tech-toppers-2025-26.webp"
                      alt="S.Y. B.Tech Toppers 2025-26" class="img-fluid rounded" style="object-fit: contain;" loading="lazy">
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="assets/images/academic-results/2025-26/tyb-tech-toppers-2025-26.webp"
                      alt="T.Y. B.Tech Toppers 2025-26" class="img-fluid rounded" style="object-fit: contain;" loading="lazy">
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center">
                    <img src="assets/images/academic-results/2025-26/btech-toppers-2025-26.webp"
                      alt="B.Tech Toppers 2025-26" class="img-fluid rounded" style="object-fit: contain;" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </section>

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
  <script src="assets/js/site-components.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      function updateTopperSectionVisibility(yearLabel) {
        const topper2024 = document.getElementById('topper-section-2024-25');
        const topper2025 = document.getElementById('topper-section-2025-26');
        if (topper2024) topper2024.classList.toggle('d-none', yearLabel !== 'A.Y. 2024-25');
        if (topper2025) topper2025.classList.toggle('d-none', yearLabel !== 'A.Y. 2025-26');
      }

      function extractAcademicYear(chartTitle) {
        const match = chartTitle.match(/(20\d{2}-\d{2})/);
        return match ? `A.Y. ${match[1]}` : 'Other';
      }

      function getSortValue(yearLabel) {
        const match = yearLabel.match(/(20\d{2})-\d{2}/);
        return match ? parseInt(match[1], 10) : 0;
      }

      function safeId(label) {
        return label.replace(/[^a-zA-Z0-9]/g, '-').toLowerCase();
      }

      function isSemesterTwo(chartInfo) {
        return /SemII$/i.test(chartInfo.chartId) || /Sem(?:ester)?\s*II\b/i.test(chartInfo.chartTitle);
      }

      function renderChart(container, chartInfo) {
        const block = document.createElement('div');
        block.className = 'mb-4';

        const title = document.createElement('h6');
        title.className = 'fw-bold mb-2';
        title.style.color = 'var(--pccoe-navy-darkest)';
        title.textContent = chartInfo.chartTitle;

        const scrollWrapper = document.createElement('div');
        scrollWrapper.className = 'bg-white border rounded-3 p-3 overflow-auto';

        const canvasContainer = document.createElement('div');
        canvasContainer.style.position = 'relative';
        canvasContainer.style.minWidth = '720px';
        canvasContainer.style.height = '400px';

        const canvas = document.createElement('canvas');
        canvas.id = chartInfo.chartId;
        canvasContainer.appendChild(canvas);
        scrollWrapper.appendChild(canvasContainer);
        block.appendChild(title);
        block.appendChild(scrollWrapper);
        container.appendChild(block);

        new Chart(canvas.getContext('2d'), {
          type: 'bar',
          data: {
            labels: chartInfo.subjects.map(s => s.code),
            datasets: chartInfo.datasets.map(ds => {
              const dataset = { ...ds };
              if (dataset.type !== 'line') {
                dataset.backgroundColor = dataset.label === 'Pass'
                  ? 'rgba(54, 162, 235, 0.6)'
                  : 'rgba(255, 99, 132, 0.6)';
              }
              return dataset;
            })
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
              title: { display: false },
              legend: { position: 'top' },
              tooltip: {
                callbacks: {
                  title: function (tooltipItems) {
                    const dataIndex = tooltipItems[0].dataIndex;
                    const subject = chartInfo.subjects[dataIndex];
                    return `${subject.code}: ${subject.name}`;
                  }
                }
              }
            },
            scales: {
              y: { beginAtZero: true, title: { display: true, text: 'Total Number of Students' } },
              'y-percentage': {
                beginAtZero: true,
                position: 'right',
                title: { display: true, text: '% Result' },
                grid: { drawOnChartArea: false },
                min: 0,
                max: 100
              },
              x: {
                ticks: { minRotation: 90, maxRotation: 90, autoSkip: false }
              }
            }
          }
        });
      }

      async function loadResults() {
        try {
          let data;
          try {
            const response = await fetch('results/results.json');
            if (!response.ok) throw new Error('HTTP ' + response.status);
            data = await response.json();
          } catch (_) {
            if (window.COMPREGIONAL_RESULTS) {
              data = window.COMPREGIONAL_RESULTS;
            } else {
              throw new Error('Results data unavailable');
            }
          }
          const tabsContainer = document.getElementById('results-year-tab');
          const tabContentContainer = document.getElementById('results-year-tab-content');
          tabContentContainer.innerHTML = '';

          const yearGroups = {};
          data.academic_years.forEach(yearData => {
            yearData.charts.forEach(chartInfo => {
              const yearLabel = extractAcademicYear(chartInfo.chartTitle);
              if (!yearGroups[yearLabel]) yearGroups[yearLabel] = [];
              yearGroups[yearLabel].push(chartInfo);
            });
          });

          const orderedYears = Object.keys(yearGroups).sort((a, b) => getSortValue(b) - getSortValue(a));
          orderedYears.forEach((yearLabel, yearIndex) => {
            const safeYearId = safeId(yearLabel);
            const tabItem = document.createElement('li');
            tabItem.className = 'nav-item';
            tabItem.setAttribute('role', 'presentation');

            const tabButton = document.createElement('button');
            tabButton.className = `nav-link border${yearIndex === 0 ? ' active' : ''}`;
            tabButton.id = `pills-${safeYearId}-tab`;
            tabButton.setAttribute('data-bs-toggle', 'pill');
            tabButton.setAttribute('data-bs-target', `#pills-${safeYearId}`);
            tabButton.setAttribute('type', 'button');
            tabButton.setAttribute('role', 'tab');
            tabButton.setAttribute('aria-controls', `pills-${safeYearId}`);
            tabButton.setAttribute('aria-selected', yearIndex === 0 ? 'true' : 'false');
            tabButton.textContent = yearLabel;
            tabButton.addEventListener('click', function () {
              updateTopperSectionVisibility(yearLabel);
            });
            tabItem.appendChild(tabButton);
            tabsContainer.appendChild(tabItem);

            const tabPane = document.createElement('div');
            tabPane.className = `tab-pane fade${yearIndex === 0 ? ' show active' : ''}`;
            tabPane.id = `pills-${safeYearId}`;
            tabPane.setAttribute('role', 'tabpanel');
            tabPane.setAttribute('aria-labelledby', `pills-${safeYearId}-tab`);

            const semTwoCharts = yearGroups[yearLabel].filter(isSemesterTwo);
            const semOneCharts = yearGroups[yearLabel].filter(c => !isSemesterTwo(c));

            const accordion = document.createElement('div');
            accordion.className = 'accordion';

            function createSemesterSection(semesterName, semesterKey, charts) {
              if (charts.length === 0) return;
              const item = document.createElement('div');
              item.className = 'accordion-item mb-3 border rounded overflow-hidden';

              const header = document.createElement('h2');
              header.className = 'accordion-header';

              const btn = document.createElement('button');
              btn.type = 'button';
              btn.className = 'accordion-button fw-bold';
              btn.setAttribute('data-bs-toggle', 'collapse');
              btn.setAttribute('data-bs-target', `#${safeYearId}-${semesterKey}-graphs`);
              btn.setAttribute('aria-expanded', 'true');
              btn.innerHTML = `<i class="fa-solid fa-chart-bar text-primary me-2"></i> Result Analysis ${yearLabel} &ndash; ${semesterName}`;
              header.appendChild(btn);

              const collapse = document.createElement('div');
              collapse.id = `${safeYearId}-${semesterKey}-graphs`;
              collapse.className = 'accordion-collapse collapse show';

              const body = document.createElement('div');
              body.className = 'accordion-body';
              charts.forEach(chartInfo => renderChart(body, chartInfo));

              collapse.appendChild(body);
              item.appendChild(header);
              item.appendChild(collapse);
              accordion.appendChild(item);
            }

            createSemesterSection('Semester II', 'sem-ii', semTwoCharts);
            createSemesterSection('Semester I', 'sem-i', semOneCharts);

            if (semTwoCharts.length === 0 && semOneCharts.length === 0) {
              yearGroups[yearLabel].forEach(chartInfo => renderChart(tabPane, chartInfo));
            } else {
              tabPane.appendChild(accordion);
            }

            tabContentContainer.appendChild(tabPane);
          });

          if (orderedYears.length > 0) {
            updateTopperSectionVisibility(orderedYears[0]);
          }
        } catch (error) {
          console.error("Failed to load or process results.json:", error);
          document.getElementById('results-year-tab-content').innerHTML =
            '<p class="text-danger mb-0">Error: Could not load academic results.</p>';
        }
      }

      loadResults();
    });
  </script>
</body>

</html>

