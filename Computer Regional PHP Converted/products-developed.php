<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="view-transition" content="same-origin">
    <title>Products Developed | Department of Computer Engineering (Regional Language) | PCCOE Pune</title>
    <meta name="description" content="Discover innovative products, software solutions, prototypes, and technology developments created by students and faculty of PCCOE Pune.">
    <meta name="keywords" content="products developed, software projects, innovation, technology solutions, student projects, PCCOE Pune">
    <meta name="author" content="PCCOE Computer Engineering (Regional Language) Dept">
    <link rel="icon" type="image/x-icon" href="assets/images/branding/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css?v=20261217-pdf-mono">
</head>
<body><script>(function(){try{if(localStorage.getItem("pccoeContrastHigh")==="1"){document.body.classList.add("contrast-high");}}catch(e){}})();</script>
    <?php require __DIR__ . '/partials/site-header.php'; ?>

    <section class="page-header-banner">
        <div class="container">
            <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
                <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
                <span class="breadcrumb-sep">/</span>
                <span>Research</span>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current">Products Developed</span>
            </nav>
            <h1 class="page-title">Products Developed</h1>
            <p class="page-subtitle">Department of Computer Engineering (Regional Language) &bull; PCCOE Pune</p>
        </div>
    </section>

    <main class="page-content-wrapper py-5" id="main-content">
        <div class="container">
            <div class="row g-4">
                <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
                    <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
                        <?php $sidebarSection = 'Research'; require __DIR__ . '/partials/sidebar.php'; ?>
                        <?php require __DIR__ . '/partials/video-card.php'; ?>
                    </div>
                </aside>
                <div class="col-12 col-lg-9 col-md-8">
                    <section class="content-card overflow-hidden">
                        <div class="content-card-header">
                            <h2 class="content-card-title">
                                <i class="fa-solid fa-cubes"></i> Products Developed
                            </h2>
                            <span class="content-card-badge">Innovation</span>
                        </div>
                        <div class="p-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-primary">
                                        <tr>
                                            <th scope="col" class="text-center">Sr. No.</th>
                                            <th scope="col" class="text-center">A.Y.</th>
                                            <th scope="col">Product Name</th>
                                            <th scope="col">Developed By</th>
                                            <th scope="col">Technology / Domain</th>
                                            <th scope="col">Key Features</th>
                                            <th scope="col">Impact / Outcome</th>
                                            <th scope="col" class="text-center">Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">1</td>
                                            <td class="text-center">2025-26</td>
                                            <td class="fw-medium">Karthikeya: Wake Up to Reality</td>
                                            <td>Vardhan Khinvasara, Vishwajeet Bhamre, Devraj Bafna<br><small class="text-muted">Faculty Mentor: Dr. Rachana Patil</small></td>
                                            <td>Game Development, Interactive Storytelling</td>
                                            <td>Cinematic story-driven gameplay, decision-based narrative system similar to interactive games, multiple story outcomes based on player choices</td>
                                            <td>Demonstrates student capability in advanced game design, storytelling, and software development; product published on Epic Games Store</td>
                                            <td class="text-center"><a href="https://store.epicgames.com/p/karthikeya-wake-up-to-reality-677562" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Epic Games</a></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">2</td>
                                            <td class="text-center">2024-25</td>
                                            <td class="fw-medium">Marathi Tiny-Stories App</td>
                                            <td>Guruprasad Pathak<br><small class="text-muted">Faculty Mentor: Dr. Rachana Patil</small></td>
                                            <td>Artificial Intelligence, NLP, Regional Language Computing</td>
                                            <td>AI-based Marathi storytelling app, trained on Marathi story corpus, generates short culturally meaningful stories for learners</td>
                                            <td>Promotes Marathi reading and storytelling, supports language learning and cultural preservation through AI technology</td>
                                            <td class="text-center"><a href="https://play.google.com/store/apps/details?id=com.bhasha_vishwa" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Google Play</a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <?php require __DIR__ . '/partials/site-footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/site-components.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>

