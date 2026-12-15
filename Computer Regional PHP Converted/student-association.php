<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="view-transition" content="same-origin">
    <title>Student Association (CRESA) | Department of Computer Engineering (Regional Language) | PCCOE Pune</title>
    <meta name="description" content="Explore the Student Association activities, leadership initiatives, technical events, and student engagement programs in Computer Engineering at PCCOE Pune.">
    <meta name="keywords" content="student association, CRESA, student activities, leadership programs, technical events, PCCOE Pune">
    <meta name="author" content="PCCOE Computer Engineering (Regional Language) Dept">
    <link rel="icon" type="image/x-icon" href="https://compregional.pccoepune.com/images/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/site-header.php'; ?>

    <section class="page-header-banner">
        <div class="container">
            <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
                <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
                <span class="breadcrumb-sep">/</span>
                <span>Student Corner</span>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current">Association (CRESA)</span>
            </nav>
            <h1 class="page-title">CRESA (Computer Engineering Regional Student Association)</h1>
            <p class="page-subtitle">Department of Computer Engineering (Regional Language) &bull; PCCOE Pune</p>
        </div>
    </section>

    <main class="page-content-wrapper py-5" id="main-content">
        <div class="container">
            <div class="row g-4">
                <aside class="col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
                    <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
                        <?php $sidebarSection = 'Student Corner'; require __DIR__ . '/partials/sidebar.php'; ?>
                        <?php require __DIR__ . '/partials/video-card.php'; ?>
                    </div>
                </aside>
                <div class="col-lg-9 col-md-8 d-flex flex-column gap-4">
                    <!-- Vision & Mission -->
                    <section class="content-card overflow-hidden">
                        <div class="content-card-header">
                            <h2 class="content-card-title">
                                <i class="fa-solid fa-bullseye"></i> Vision &amp; Mission
                            </h2>
                            <span class="content-card-badge">CRESA</span>
                        </div>
                        <div class="p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="p-3 rounded border bg-light h-100">
                                        <h3 class="h6 fw-bold text-primary mb-2"><i class="fa-solid fa-eye me-2"></i>Vision</h3>
                                        <p class="text-muted mb-0" style="text-align: justify;">
                                            To create a dynamic and inclusive community of computer science students that foster innovation, collaboration and technical excellence while bridging cultural and academic diversity.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded border bg-light h-100">
                                        <h3 class="h6 fw-bold text-primary mb-2"><i class="fa-solid fa-rocket me-2"></i>Mission</h3>
                                        <p class="text-muted mb-0" style="text-align: justify;">
                                            To empower students through innovation, collaboration and industry engagement by providing hands-on learning, technical challenges and research opportunities in computer science.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- CRESA Committee -->
                    <section class="content-card overflow-hidden">
                        <div class="content-card-header">
                            <h2 class="content-card-title">
                                <i class="fa-solid fa-users"></i> CRESA Core Committee
                            </h2>
                            <span class="content-card-badge">16 Members</span>
                        </div>
                        <div class="p-4">
                            <div class="row g-4">
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/president-venu-more.png" alt="Venu More" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Venu More</h3>
                                        <p class="faculty-card-desig mb-0">President</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/vice-president-shagun-chaudhari.png" alt="Shagun Chaudhari" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Shagun Chaudhari</h3>
                                        <p class="faculty-card-desig mb-0">Vice-President</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/vice-president-pankaj-bhagat.png" alt="Pankaj Bhagat" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Pankaj Bhagat</h3>
                                        <p class="faculty-card-desig mb-0">Vice-President</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/secretary-isha-bhamare.png" alt="Isha Bhamare" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Isha Bhamare</h3>
                                        <p class="faculty-card-desig mb-0">Secretary</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/treasurer-sanskruti-soitkar.png" alt="Sanskruti Soitkar" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Sanskruti Soitkar</h3>
                                        <p class="faculty-card-desig mb-0">Treasurer</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/co-treasurer-trushal-katke.png" alt="Trushal Katke" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Trushal Katke</h3>
                                        <p class="faculty-card-desig mb-0">CO-Treasurer</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/management-executive-ayush-patil.png" alt="Ayush Patil" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Ayush Patil</h3>
                                        <p class="faculty-card-desig mb-0">Management Executive</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/technical-head-bhumi-mutha.png" alt="Bhumi Mutha" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Bhumi Mutha</h3>
                                        <p class="faculty-card-desig mb-0">Technical Head</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/web-master-om-deole.png" alt="Om Deole" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Om Deole</h3>
                                        <p class="faculty-card-desig mb-0">Web Master</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/cp-lead-soham-shahapure.png" alt="Soham Shahapure" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Soham Shahapure</h3>
                                        <p class="faculty-card-desig mb-0">CP Lead</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/design-head-dhanshree-moreshiya.png" alt="Dhanshree Moreshiya" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Dhanshree Moreshiya</h3>
                                        <p class="faculty-card-desig mb-0">Design Head</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/pr-and-social-media-head-sanskar-kharad.png" alt="Sanskar Kharad" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Sanskar Kharad</h3>
                                        <p class="faculty-card-desig mb-0">PR &amp; Social Media Head</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/marketing-head-kartik-digraskar.png" alt="Kartik Digraskar" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Kartik Digraskar</h3>
                                        <p class="faculty-card-desig mb-0">Marketing Head</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/cultural-head-prajkta-mogal.png" alt="Prajkta Mogal" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Prajkta Mogal</h3>
                                        <p class="faculty-card-desig mb-0">Cultural Head</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/sports-head-vinay-gaikwad.png" alt="Vinay Gaikwad" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Vinay Gaikwad</h3>
                                        <p class="faculty-card-desig mb-0">Sports Head</p>
                                    </article>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <article class="faculty-card profile-card">
                                        <div class="profile-photo-wrap">
                                            <img src="https://compregional.pccoepune.com/images/cresa/nss-head-arvind-done.png" alt="Arvind Done" class="profile-photo">
                                        </div>
                                        <h3 class="faculty-card-name">Arvind Done</h3>
                                        <p class="faculty-card-desig mb-0">NSS Head</p>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <?php require __DIR__ . '/partials/site-footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="../assets/js/site-components.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
