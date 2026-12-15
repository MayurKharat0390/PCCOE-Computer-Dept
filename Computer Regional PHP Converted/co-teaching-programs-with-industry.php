<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Industry Collaborative Teaching Programs - Computer Engineering | PCCOE</title>
  <meta name="description"
    content="Explore PCCOE's innovative co-teaching programs with industry experts in ML, Gaming, Data Warehousing &amp; more. NBA &amp; NAAC accredited institute offering hands-on learning.">
  <meta name="keywords"
    content="co-teaching programs, industry collaboration, computer engineering, machine learning, data warehousing, gaming development, NBA accredited, NAAC accredited">
  <meta name="author" content="PCCOE Computer Engineering (Regional Language) Dept">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="https://compregional.pccoepune.com/images/favicon.ico">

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
  <link rel="stylesheet" href="../assets/css/style.css">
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
        <span>Academics</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Co Teaching Programs with Industry</span>
      </nav>
      <h1 class="page-title">Co Teaching Programs with Industry</h1>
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
        <aside class="col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <?php $sidebarSection = 'Academics'; require __DIR__ . '/partials/sidebar.php'; ?>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="col-lg-9 col-md-8">
          <section class="content-card overflow-hidden">
            <div class="content-card-header">
              <h2 class="content-card-title">
                <i class="fa-solid fa-handshake"></i> Co Teaching Programs with Industry
              </h2>
              <span class="content-card-badge">Industry Collaboration</span>
            </div>
            <div class="p-4">

              <ul class="nav nav-pills flex-wrap gap-2 mb-4" id="co-teaching-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active border" id="pills-2025-26-tab" data-bs-toggle="pill"
                    data-bs-target="#pills-2025-26" type="button" role="tab" aria-controls="pills-2025-26"
                    aria-selected="true">A.Y. 2025-26</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link border" id="pills-2024-25-tab" data-bs-toggle="pill"
                    data-bs-target="#pills-2024-25" type="button" role="tab" aria-controls="pills-2024-25"
                    aria-selected="false">A.Y. 2024-25</button>
                </li>
              </ul>

              <div class="tab-content" id="co-teaching-tab-content">

                <!-- A.Y. 2025-26 -->
                <div class="tab-pane fade show active" id="pills-2025-26" role="tabpanel"
                  aria-labelledby="pills-2025-26-tab">

                  <h5 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
                    Semester I
                  </h5>
                  <div class="accordion mb-4" id="accordion-2025-sem1">

                    <!-- Machine Learning -->
                    <div class="accordion-item mb-3 border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2025Three">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2025Three" aria-expanded="true" aria-controls="collapse2025Three">
                          Co Teaching - Machine Learning
                        </button>
                      </h2>
                      <div id="collapse2025Three" class="accordion-collapse collapse show" aria-labelledby="heading2025Three">
                        <div class="accordion-body">
                          <p><strong>Speaker:</strong> Dr. Mukul Joshi - Program Director IIT B Trust Lab<br>
                            <strong>Dates:</strong> 28 July 2025, 01, 08, 19 August 2025, 15 Oct 2025<br>
                            <strong>Course Incharge:</strong> Dr. Sujata Kolhe
                          </p>
                          <p><strong>Objective:</strong><br>
                            To provide students with a strong conceptual and practical understanding of supervised machine learning classification techniques through expert-led sessions. The co-teaching by Dr. Mukul Joshi (Program Director, IITB Trust Lab) aimed to expose students to industry-relevant perspectives on Machine Learning algorithms. The sessions also focused on strengthening students' analytical and application-oriented skills through well-designed formative assessments.
                          </p>
                          <p><strong>Topics Covered:</strong><br>
                            Supervised Learning Classification: Logistic regression, naive bayes, support vector machine, Decision trees, Ensemble Learning, confusion metrics, Performance metrics to evaluate classifier:, precision, recall, f-score, AUC-ROC curve.
                          </p>
                          <p><strong>Impact:</strong><br>
                            The co-teaching sessions conducted by Dr. Mukul Joshi (Program Director, IITB Trust Lab) provided valuable academic and industry-oriented insights into supervised machine learning classification techniques. Overall, the sessions significantly enriched the learning experience by bridging theoretical knowledge with real-world applications of machine learning. As part of the formative assessment (FA2), students applied the concepts learned in the sessions to a real-world Inside Airbnb dataset. Students implemented and compared machine learning models evaluating them using standard performance metrics. This hands-on project helped students translate theoretical understanding into practical predictive modeling and data analysis skills.
                          </p>
                          <div class="row g-3">
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p02-01.png" alt="Machine Learning co-teaching session 1" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p02-02.png" alt="Machine Learning co-teaching session 2" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p02-03.png" alt="Machine Learning co-teaching session 3" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Computer Graphics and Gaming -->
                    <div class="accordion-item mb-3 border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2025Two">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2025Two" aria-expanded="true" aria-controls="collapse2025Two">
                          Co Teaching: PEC-1 Computer Graphics and Gaming
                        </button>
                      </h2>
                      <div id="collapse2025Two" class="accordion-collapse collapse show" aria-labelledby="heading2025Two">
                        <div class="accordion-body">
                          <p><strong>Conducted by:</strong> Mr. Ashay Agarwal</p>
                          <p><strong>Affiliation:</strong> Director &ndash; Product Management, Chimple</p>
                          <p><strong>Dates:</strong></p>
                          <ul>
                            <li>01st August 2025, 9.00 to 12.00</li>
                            <li>19th August 2025, 9.00 to 01.00</li>
                            <li>11th September 2025, 10.00 to 11.00</li>
                            <li>10th October 2025, 9.00 to 11.00</li>
                          </ul>
                          <p><strong>Audience:</strong> Third-Year B.Tech Students</p>
                          <p><strong>Course Incharge:</strong> Dr. Rachana Y. Patil</p>
                          <p><strong>Topics Discussed</strong></p>
                          <ul>
                            <li>Introduction to Game Types and Tools</li>
                            <li>Phases of Game Development</li>
                            <li>Hosting and Deployment Platforms</li>
                            <li>Packaging and Optimization</li>
                            <li>Project Review and Feedback</li>
                            <li>Industry Insights</li>
                          </ul>
                          <p><strong>Outcomes</strong><br>By the end of the co-teaching sessions, students:</p>
                          <ul>
                            <li>Understood the complete workflow from game development to hosting and publishing.</li>
                            <li>Gained confidence in independently deploying games to platforms such as itch.io and the Google Play Store.</li>
                            <li>Received personalized feedback to enhance project quality and industry readiness.</li>
                            <li>One project group successfully hosted their game on the Epic Games platform.</li>
                          </ul>
                          <div class="row g-3">
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p04-01.png" alt="Computer Graphics and Gaming co-teaching session 1" class="img-fluid rounded" style="max-height: 240px; object-fit: contain;"></div></div>
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p04-02.png" alt="Computer Graphics and Gaming co-teaching session 2" class="img-fluid rounded" style="max-height: 240px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Data Mining and Warehousing -->
                    <div class="accordion-item border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2025One">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2025One" aria-expanded="true" aria-controls="collapse2025One">
                          Co Teaching - PEC-1 Data Mining and Warehousing
                        </button>
                      </h2>
                      <div id="collapse2025One" class="accordion-collapse collapse show" aria-labelledby="heading2025One">
                        <div class="accordion-body">
                          <p><strong>Speaker:</strong> Mr. Yogesh Parulekar- Data and Analytics Professional<br>
                            <strong>Dates:</strong> 11 August 2025, 18 August 2025<br>
                            <strong>Course Incharge:</strong> Priyanka Gupta
                          </p>
                          <p><strong>Objective:</strong><br>
                            To provide students with a strong conceptual understanding of data warehousing concepts and their role in modern data analytics systems. The co-teaching sessions conducted by Mr. Yogesh Parulekar aimed to introduce students to the fundamentals of data warehouse architecture, ETL processes, multidimensional data modeling, and OLAP operations. The sessions also focused on helping students understand how data warehousing supports effective decision-making and advanced data mining techniques in real-world business environments.
                          </p>
                          <p><strong>Topics Covered:</strong></p>
                          <ul>
                            <li>Data Warehousing Fundamentals: Definition, need, importance, and key characteristics (subject-oriented, integrated, time-variant, non-volatile).</li>
                            <li>Operational Database Systems vs Data Warehouses, OLTP vs OLAP.</li>
                            <li>Relationship between Data Warehousing and Data Mining.</li>
                            <li>Data Warehouse Architecture: ETL processes, staging area, data warehouse, and data marts.</li>
                            <li>Comparison between Data Lake and Data Warehouse.</li>
                            <li>Multidimensional Data Model: facts, dimensions, and measures.</li>
                            <li>Schemas in Data Warehousing: Star Schema, Snowflake Schema, and Fact Constellation (Galaxy) Schema.</li>
                            <li>OLAP Operations: Roll-up, Drill-down, Slice, Dice, and Pivot.</li>
                          </ul>
                          <p><strong>Impact:</strong><br>
                            The co-teaching sessions conducted by Mr. Yogesh Parulekar provided students with valuable insights into the concepts and practical significance of data warehousing in modern data-driven organizations. The sessions helped students understand the architecture and design of data warehouses, the role of ETL in data integration, and the importance of multidimensional modeling for analytical processing. Through discussions and examples, students gained clarity on schema design and OLAP operations used for data analysis and business intelligence. Overall, the sessions enhanced students' conceptual understanding of data warehousing and its integration with data mining and analytics for effective decision-making.
                          </p>
                          <div class="row g-3">
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p06-01.png" alt="Data Mining and Warehousing co-teaching session 1" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p06-02.png" alt="Data Mining and Warehousing co-teaching session 2" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/co-teaching-2025-p06-03.png" alt="Data Mining and Warehousing co-teaching session 3" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>

                  <h5 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
                    Semester II
                  </h5>
                  <div class="accordion" id="accordion-2025-sem2">

                    <!-- Deep Learning -->
                    <div class="accordion-item mb-3 border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2025Eight">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2025Eight" aria-expanded="true" aria-controls="collapse2025Eight">
                          Co Teaching - Deep Learning
                        </button>
                      </h2>
                      <div id="collapse2025Eight" class="accordion-collapse collapse show" aria-labelledby="heading2025Eight">
                        <div class="accordion-body">
                          <p><strong>Name of the Event: Dr. Mukul Joshi - Program Director IIT B Trust Lab</strong></p>
                          <p>
                            <strong>Course Code:</strong> BCER26PE01 &bull;
                            <strong>Course Name:</strong> Deep Learning &bull;
                            <strong>Credit:</strong> 4<br>
                            <strong>Course Faculty:</strong> Dr. Sujata Kolhe<br>
                            <strong>Resource Person Name:</strong> Mr. Guruprasad Pathak, AI Engineer, ATX Labs<br>
                            <strong>No of Hours:</strong> 5 Hours (30/03/2026 10.00 am to 1.00 pm &amp; 16/04/2026 9.00 am to 11.00 am)
                          </p>
                          <p><strong>Objective of the Event:</strong><br>
                            The primary objective of the co-teaching session was to provide students with practical insights and industry-oriented knowledge on Deep Learning. The session aimed to:</p>
                          <ul>
                            <li>Provide students with exposure to advanced deep learning architectures and generative models.</li>
                            <li>Bridge the gap between theoretical concepts and industry-oriented AI applications.</li>
                            <li>To guide students in applying deep learning concepts to their mini-projects.</li>
                            <li>Enhance student&rsquo;s problem-solving abilities in the domains of LLMs, generative AI, and sequence modeling.</li>
                          </ul>
                          <p><strong>Resource Person: Mr. Guruprasad Pathak</strong><br>
                            Mr. Guruprasad Pathak is an AI Engineer specializing in LLM/SLM Training, Monitoring &amp; Inference Optimization, AI Evaluation, and RAG Pipelines. He is also an Oracle 2024 GenAI Certified Professional with strong expertise in problem solving and advanced AI systems. During the co-teaching sessions for the Deep Learning course, Mr. Pathak significantly contributed by delivering industry-oriented insights on advanced deep learning and generative AI concepts. He explained complex topics such as Autoencoders, GANs, Encoder-Decoder architectures, Transformers, BERT, and GPT using practical examples and real-world applications.
                          </p>
                          <p><strong>Number of Participants:</strong> 14</p>
                          <p><strong>Brief Description of the Event:</strong><br>
                            <strong>Day 1: 30/03/2026</strong> &mdash; Topics Covered:</p>
                          <ul>
                            <li>Autoencoders</li>
                            <li>Generative Adversarial Networks (GANs)</li>
                            <li>Encoder-Decoder Architecture</li>
                            <li>Transformers: BERT and GPT</li>
                          </ul>
                          <p>
                            Mr. Guruprasad Pathak also provided students with an assignment on &ldquo;Tone Classification of Marathi Stories using BERT&rdquo;. He explained the problem statement, dataset preparation, preprocessing techniques, and the application of BERT for text classification tasks. The assignment helped students understand the practical implementation of transformer-based models in Natural Language Processing (NLP) and encouraged them to explore language-specific AI applications using deep learning techniques.
                          </p>
                          <p>
                            <strong>Day 2: 16/04/2026</strong><br>
                            On Day 2, Mr. Guruprasad Pathak conducted an interactive doubt-solving session for the students. He discussed the &ldquo;Tone Classification of Marathi Stories using BERT&rdquo; assignment in detail and clarified students&rsquo; doubts related to dataset handling, preprocessing, model training, implementation challenges, and evaluation techniques. He also guided students on improving their approach towards transformer-based NLP projects and provided suggestions for effective mini-project implementation.
                          </p>
                          <p><strong>Outcomes:</strong><br>
                            1. Students understood the concepts of Autoencoders, GANs, Encoder-Decoder models, and Transformer architectures.<br>
                            2. Students gained knowledge of transformer-based models such as BERT and GPT and their applications in NLP tasks.<br>
                            3. Students understood the concepts of Autoencoders, GANs, Encoder-Decoder models, and Transformer architectures.<br>
                            4. Students improved their understanding of dataset preprocessing, model training, evaluation techniques for NLP applications, and gained exposure to current industry practices and emerging trends in Generative AI and LLM.<br>
                            5. Students received guidance for mini-project implementation and clarification of conceptual and technical doubts.
                          </p>
                          <div class="row g-3">
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/deep-learning-2025-26-01.webp" alt="Deep Learning 1" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/deep-learning-2025-26-02.webp" alt="Deep Learning 2" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/deep-learning-2025-26-03.webp" alt="Deep Learning 3" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/deep-learning-2025-26-04.webp" alt="Deep Learning 4" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/deep-learning-2025-26-05.webp" alt="Deep Learning 5" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Cloud Computing -->
                    <div class="accordion-item mb-3 border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2025Nine">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2025Nine" aria-expanded="true" aria-controls="collapse2025Nine">
                          Co Teaching - Cloud Computing
                        </button>
                      </h2>
                      <div id="collapse2025Nine" class="accordion-collapse collapse show" aria-labelledby="heading2025Nine">
                        <div class="accordion-body">
                          <p>
                            <strong>Department:</strong> Computer Engineering (Regional Language)<br>
                            <strong>Course Code:</strong> BCER26PE04 &bull;
                            <strong>Course:</strong> Cloud Computing &bull;
                            <strong>Credits:</strong> 3<br>
                            <strong>Course Faculty:</strong> Mr. Ganesh Deshmukh<br>
                            <strong>Resource Person:</strong> Mr. Ameya Vaidya<br>
                            <strong>Total Hours:</strong> 8
                          </p>
                          <p><strong>Objective:</strong><br>
                            To enhance students&rsquo; understanding of Cloud Computing through industry-oriented co-teaching
                          </p>
                          <p><strong>Schedule:</strong></p>
                          <div class="table-responsive mb-3">
                            <table class="table table-bordered table-striped table-sm align-middle mb-0" style="max-width: 420px;">
                              <thead class="table-dark">
                                <tr><th>Date</th><th>Time</th></tr>
                              </thead>
                              <tbody>
                                <tr><td>05/02/2026</td><td>2-3 PM</td></tr>
                                <tr><td>10/02/2026</td><td>2-3 PM</td></tr>
                                <tr><td>12/02/2026</td><td>2-3 PM</td></tr>
                                <tr><td>03/03/2026</td><td>2-3 PM</td></tr>
                                <tr><td>05/03/2026</td><td>2-3 PM</td></tr>
                                <tr><td>17/03/2026</td><td>2-3 PM</td></tr>
                                <tr><td>31/03/2026</td><td>2-4 PM</td></tr>
                              </tbody>
                            </table>
                          </div>
                          <p><strong>Benefits:</strong><br>
                            Mr. Ameya Vaidya successfully delivered one complete unit of the Cloud Computing course as per the syllabus. The sessions combined theoretical concepts with practical insights, industry examples, and interactive discussions. Students actively participated throughout the sessions and gained a better understanding of cloud architecture, service models, deployment models, and real-world applications.
                          </p>
                          <p><strong>Outcomes:</strong></p>
                          <ul>
                            <li>Improved conceptual understanding.</li>
                            <li>Exposure to industry practices.</li>
                            <li>Better understanding of cloud technologies.</li>
                            <li>Enhanced student engagement.</li>
                          </ul>
                          <div class="row g-3">
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/cloud-computing-2025-26-01.webp" alt="Cloud Computing 1" class="img-fluid rounded" style="max-height: 240px; object-fit: contain;"></div></div>
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/cloud-computing-2025-26-02.webp" alt="Cloud Computing 2" class="img-fluid rounded" style="max-height: 240px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- UI/UX -->
                    <div class="accordion-item border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2025Ten">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2025Ten" aria-expanded="true" aria-controls="collapse2025Ten">
                          Co Teaching - UI/UX
                        </button>
                      </h2>
                      <div id="collapse2025Ten" class="accordion-collapse collapse show" aria-labelledby="heading2025Ten">
                        <div class="accordion-body">
                          <p>
                            <strong>Conducted by:</strong> Mr. Kartik Pandey<br>
                            <strong>Affiliation:</strong> Lead Product Designer YUJ Designs, Pune
                          </p>
                          <p><strong>Dates:</strong></p>
                          <ul>
                            <li>16th Feb 2026, 11.10 to 01.10</li>
                            <li>17th Feb 2026, 03.10 to 05.10</li>
                            <li>30th March 2026, 11.10 to 12.10</li>
                          </ul>
                          <p>
                            <strong>Audience:</strong> Third-Year B.Tech Students<br>
                            <strong>Course Incharge:</strong> Ms. VARSHA PANDAGRE
                          </p>
                          <p><strong>Topics Discussed:</strong></p>
                          <ul>
                            <li>UI Design principles</li>
                            <li>Introduction to Design Systems</li>
                            <li>Prototyping, Usability Testing, and UI Development</li>
                            <li>User testing methods: heuristic evaluation, usability testing</li>
                          </ul>
                          <p><strong>Outcomes:</strong><br>By the end of the co-teaching sessions, students:</p>
                          <ul>
                            <li>Understand and apply fundamental UI design principles in interface creation</li>
                            <li>Explain the role and structure of design systems in modern UI development</li>
                            <li>Develop basic prototypes for user interfaces</li>
                            <li>Apply usability testing methods such as heuristic evaluation and user testing</li>
                            <li>Analyze user feedback to improve interface design</li>
                            <li>Demonstrate industry-relevant UI/UX design practices and workflows</li>
                          </ul>
                          <div class="row g-3">
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/ui-ux-2025-26-01.webp" alt="UI/UX 1" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/ui-ux-2025-26-01.webp" alt="UI/UX 2" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2025-26/co-teaching/ui-ux-2025-26-03.webp" alt="UI/UX 3" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>

                <!-- A.Y. 2024-25 -->
                <div class="tab-pane fade" id="pills-2024-25" role="tabpanel" aria-labelledby="pills-2024-25-tab">

                  <h5 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
                    Semester I &mdash; Co-Teaching Reports
                  </h5>
                  <div class="row g-3 mb-4">
                    <div class="col-md-6">
                      <a href="https://compregional.pccoepune.com/pdf/co-teaching/Co-Teaching-Report-ML.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                        <div class="pdf-card-left">
                          <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                          <div class="pdf-info">
                            <span class="pdf-title">Co Teaching Report ML</span>
                            <span class="pdf-meta">PDF document</span>
                          </div>
                        </div>
                        <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                      </a>
                    </div>
                    <div class="col-md-6">
                      <a href="https://compregional.pccoepune.com/pdf/co-teaching/Co-Teaching-Report-FoB.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                        <div class="pdf-card-left">
                          <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                          <div class="pdf-info">
                            <span class="pdf-title">Co Teaching Report FoB</span>
                            <span class="pdf-meta">PDF document</span>
                          </div>
                        </div>
                        <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                      </a>
                    </div>
                    <div class="col-md-6">
                      <a href="https://compregional.pccoepune.com/pdf/co-teaching/Co-Teaching-Report-OS.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                        <div class="pdf-card-left">
                          <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                          <div class="pdf-info">
                            <span class="pdf-title">Co Teaching Report OS</span>
                            <span class="pdf-meta">PDF document</span>
                          </div>
                        </div>
                        <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                      </a>
                    </div>
                    <div class="col-md-6">
                      <a href="https://compregional.pccoepune.com/pdf/co-teaching/Co-Teaching-Report-ADS.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                        <div class="pdf-card-left">
                          <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                          <div class="pdf-info">
                            <span class="pdf-title">Co Teaching Report ADS</span>
                            <span class="pdf-meta">PDF document</span>
                          </div>
                        </div>
                        <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                      </a>
                    </div>
                    <div class="col-md-6">
                      <a href="https://compregional.pccoepune.com/pdf/co-teaching/Co-Teaching-Report-ADBMS.pdf" target="_blank" rel="noopener noreferrer" class="pdf-card pdf-download-card">
                        <div class="pdf-card-left">
                          <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                          <div class="pdf-info">
                            <span class="pdf-title">Co Teaching Report ADBMS</span>
                            <span class="pdf-meta">PDF document</span>
                          </div>
                        </div>
                        <span class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></span>
                      </a>
                    </div>
                  </div>

                  <h5 class="fw-bold border-bottom border-primary pb-2 mb-3" style="color: var(--pccoe-navy-darkest);">
                    Semester II
                  </h5>
                  <div class="accordion" id="accordion-2024-sem2">

                    <!-- PEC-2 Gaming -->
                    <div class="accordion-item mb-3 border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2024Six">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2024Six" aria-expanded="true" aria-controls="collapse2024Six">
                          PEC-2: Computer Graphics and Gaming Co Teaching: Unit-IV Gaming
                        </button>
                      </h2>
                      <div id="collapse2024Six" class="accordion-collapse collapse show" aria-labelledby="heading2024Six">
                        <div class="accordion-body">
                          <p>
                            <strong>Dates:</strong> 2nd September 2024, 9.00 to 11.00 | 23rd September 2024, 9.00 to 11.00 | 14th October 2024, 9.00 to 11.00 | 26th October 2024, 9.00 to 11.00
                          </p>
                          <p><strong>Course Incharge:</strong> Dr. Rachana Y. Patil</p>
                          <p><strong>Conducted by:</strong> Mr. Rahul Kulkarni (Co-founder and Partner, DoNew | Chief Technologist, Samagra)</p>
                          <p><strong>Audience:</strong> Third-Year B.Tech Students &mdash;
                            Sessions on gaming was conducted for third-year B.Tech students to introduce them to different types of games, essential tools, and various approaches to game development. The objective was to provide insights into the gaming industry and familiarize students with the fundamental concepts and tools required for game development.
                          </p>
                          <p><strong>Topics Discussed:</strong><br>
                            1. Types of Games<br>
                            2. Tools Required for Game Development<br>
                            3. Phenomenology Used by Games<br>
                            4. Different Approaches to Game Development<br>
                            5. Phases of Game Development
                          </p>
                          <div class="row g-3">
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2024-25/computer-graphics-teaching-program-01.jpg" alt="computer graphics teaching program 1" class="img-fluid rounded" style="max-height: 260px; object-fit: contain;"></div></div>
                            <div class="col-md-6"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2024-25/computer-graphics-teaching-program-02.jpg" alt="computer graphics teaching program 2" class="img-fluid rounded" style="max-height: 260px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Building a Data Warehouse -->
                    <div class="accordion-item border rounded overflow-hidden">
                      <h2 class="accordion-header" id="heading2024Seven">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse2024Seven" aria-expanded="true" aria-controls="collapse2024Seven">
                          Expert Lecture on &ldquo;Building a Data Warehouse&rdquo; for the Course PEC-1 Data Mining and Warehousing
                        </button>
                      </h2>
                      <div id="collapse2024Seven" class="accordion-collapse collapse show" aria-labelledby="heading2024Seven">
                        <div class="accordion-body">
                          <p><strong>Speaker:</strong> Mr. Yogesh Parulekar &mdash; Advisor, PibyThree Data Analytics (Seasoned professional with 25+ years of experience)</p>
                          <p><strong>Dates:</strong> 16th &amp; 18th October 2024</p>
                          <p><strong>Objective:</strong> The expert lecture aims to provide a comprehensive understanding of building a robust data pipeline using Microsoft technologies. Participants will gain insights into database management, data extraction, transformation, loading (ETL), and visualization for effective decision-making.</p>
                          <p><strong>Tools Covered:</strong><br>
                            1. Microsoft SQL Server - Source and Target Databases<br>
                            2. Microsoft Visual Studio for SSIS (SQL Server Integration Services) - ETL (Extract, Transform, Load) Process<br>
                            3. Microsoft Power BI - Reporting and Data Visualization
                          </p>
                          <div class="row g-3">
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2024-25/building-data-warehouse-lecture-01.jpg" alt="Building a Data Warehouse 1" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2024-25/building-data-warehouse-lecture-03.jpg" alt="Building a Data Warehouse 2" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                            <div class="col-md-4"><div class="bg-light border rounded-3 p-2 h-100 d-flex align-items-center justify-content-center"><img src="https://compregional.pccoepune.com/images/activities/2024-25/building-data-warehouse-lecture-02.jpg" alt="Building a Data Warehouse 3" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></div></div>
                          </div>
                        </div>
                      </div>
                    </div>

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
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
</body>

</html>
