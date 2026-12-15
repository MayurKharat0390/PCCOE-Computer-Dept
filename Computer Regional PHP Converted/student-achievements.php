<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="view-transition" content="same-origin">
    <title>Student Achievements | Department of Computer Engineering (Regional Language) | PCCOE Pune</title>
    <meta name="description" content="Explore exceptional student achievements at PCCOE Computer Engineering (Regional). From hackathon wins to prestigious internships, discover how our students excel in innovation and technology.">
    <meta name="keywords" content="student achievements, hackathon winners, internship success, computer engineering awards, PCCOE students, regional language engineering, student excellence">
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
                <span class="breadcrumb-current">Student Achievements</span>
            </nav>
            <h1 class="page-title">Student Achievements</h1>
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
                    <!-- Featured Student Achievements -->
                    <section class="content-card overflow-hidden">
                        <div class="content-card-header">
                            <h2 class="content-card-title">
                                <i class="fa-solid fa-trophy"></i> Student Achievements
                            </h2>
                            <span class="content-card-badge">Student Corner</span>
                        </div>
                        <div class="p-4 d-flex flex-column gap-4">
                            <!-- Visesh Chauhan -->
                            <div class="pb-4 border-bottom">
                                <div class="text-center mb-3">
                                    <img src="https://compregional.pccoepune.com/images/student-achievement/visesh-chauhan-1.webp" alt="Visesh Chauhan" class="img-fluid rounded border shadow-sm">
                                </div>
                                <p class="mb-0" style="text-align: justify;">We are proud to announce that <strong>Mr. Visesh Chauhan</strong>, a B.Tech student of <strong>B.Tech Computer Engineering (Regional Language)</strong>, has secured admission to the <strong>M.Tech Program at IIT Jodhpur</strong>. This achievement reflects his dedication, academic excellence, and commitment to higher education. The Department of Computer Engineering (Regional Language) congratulates him on this remarkable accomplishment and wishes him success in his future academic and professional endeavors.</p>
                            </div>

                            <!-- Ayushi Kumbhare -->
                            <div class="pb-4 border-bottom">
                                <div class="text-center mb-3">
                                    <img src="https://compregional.pccoepune.com/images/student-achievement/ayushi-kumbhare-table-tennis-won.png" alt="Ayushi Kumbhare" class="img-fluid rounded border shadow-sm">
                                </div>
                                <p class="mb-0" style="text-align: justify;">Ayushi Kumbhare, B.Tech student of Computer Engineering (Regional Language) from PCCOE Table Tennis Girls Team won consecutively three times in the Inter Collegiate Table Tennis Competition held at MUCC, Pimpri under Pune District Zonal Sports Committee, SPPU.</p>
                            </div>

                            <!-- Digvijay Borse -->
                            <div class="pb-4 border-bottom">
                                <div class="text-center mb-3">
                                    <img src="https://compregional.pccoepune.com/images/student-achievement/digvijay-borse-iz-swimming-competition.png" alt="Digvijay Borse" class="img-fluid rounded border shadow-sm">
                                </div>
                                <p class="mb-0" style="text-align: justify;">Digvijay Borse, B.Tech from Department of Computer Engineering (Regional Language) got selected in Inter zonal swimming competition.</p>
                            </div>

                            <!-- Sumit Sonawane -->
                            <div class="pb-4 border-bottom">
                                <div class="text-center mb-3">
                                    <img src="https://compregional.pccoepune.com/images/student-achievement/sumit-sonawane-yashobhoomi-cc.png" alt="Sumit Sonawane" class="img-fluid rounded border shadow-sm">
                                </div>
                                <p style="text-align: justify;">We are proud to share that our student <strong>Sumit Sonawane</strong>, student of S.Y. from Department of Computer Engineering (Regional Language) secured 3rd Rank at the <strong>GSMA Open Gateway Hackathon 2025</strong>, held at the Yashobhoomi Convention Centre, New Delhi, and was awarded a cash prize of <strong>&#8377;2,00,000</strong>.</p>
                                <p style="text-align: justify;">The event was organized by GSMA in collaboration with the India Mobile Congress (IMC), Nokia, and Indian Mobile Network Operators, with HackerEarth serving as the official platform partner.</p>
                                <p class="mb-0" style="text-align: justify;">The hackathon, titled &ldquo;India Connected: APIs for a Billion Lives,&rdquo; brought together innovators to develop impactful solutions using Open Gateway APIs.</p>
                            </div>

                            <!-- Carousel -->
                            <div id="achievementsCarousel" class="carousel slide rounded overflow-hidden border shadow-sm" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-14.png" alt="Student Achievement 14"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-15.png" alt="Student Achievement 15"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-16.png" alt="Student Achievement 16"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-17.png" alt="Student Achievement 17"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-01.jpg" alt="Student Achievement 1"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-02.jpg" alt="Student Achievement 2"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-03.jpg" alt="Student Achievement 3"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-04.jpg" alt="Student Achievement 4"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-05.jpg" alt="Student Achievement 5"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-06.jpg" alt="Student Achievement 6"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-07.jpg" alt="Student Achievement 7"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-08.jpg" alt="Student Achievement 8"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-09.jpg" alt="Student Achievement 9"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-10.jpg" alt="Student Achievement 10"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-11.jpg" alt="Student Achievement 11"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-12.jpg" alt="Student Achievement 12"></div>
                                    <div class="carousel-item"><img class="d-block w-100" src="https://compregional.pccoepune.com/images/student-achievement/student-achievements-slider-13.jpg" alt="Student Achievement 13"></div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#achievementsCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#achievementsCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>

                            <!-- Toppers Banners -->
                            <div class="d-flex flex-column gap-3">
                                <img src="https://compregional.pccoepune.com/images/student-achievement/achievements-13.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Toppers 2024-25">
                                <img src="https://compregional.pccoepune.com/images/student-achievement/achievements-12.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Toppers 2024-25">
                                <img src="https://compregional.pccoepune.com/images/student-achievement/achievements-11.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Toppers 2024-25">
                            </div>

                            <!-- Individual & Team Highlights -->
                            <div class="row g-4 align-items-center pt-3 border-top">
                                <div class="col-md-5"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-01.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Sahil Dhanwani"></div>
                                <div class="col-md-7"><p class="mb-0" style="text-align: justify;">Sahil Dhanwani, Gaurav Mahale, Abhishek Bhosale and Mohini Mehta, awarded with TEAM KARN, PCET&rsquo;s Pimpri Chinchwad College of Engineering for recognising as one of the best performing team in the idea pitching session in Innovation, Design and Entrepreneurship (IDE) Bootcamp from 29th January 2024 to 2nd February 2024 at Sri Ramakrishna Engineering College, Coimbatore organised by Ministry of Education&rsquo;s Innovation Cell (MIC) &amp; All India Council for Technical Education (AICTE).</p></div>
                            </div>

                            <div class="row g-4 align-items-center pt-3 border-top">
                                <div class="col-md-5"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-03.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Abhijit Fasate"></div>
                                <div class="col-md-7"><p class="mb-0" style="text-align: justify;">Abhijit Fasate, Chetan Padhen, Akshay Patil secured Second place (First Runner Up) at the &ldquo;Alphabyte&rdquo; National Level Hackathon hosted by Pimpri Chinchwad College of Engineering, Pune, as part of the &ldquo;Anantya&rdquo; Event!</p></div>
                            </div>

                            <div class="row g-4 align-items-center pt-3 border-top">
                                <div class="col-md-5"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-10.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Prajakta Maratkar"></div>
                                <div class="col-md-7"><p class="mb-0" style="text-align: justify;">Prajakta Maratkar, Prajwal More, Shubham Sangle, Prathamesh Theurkar and Deep Dhakate awarded with certificates and a book as the token of appreciation for being selected for an In-campus 30 hour hackathon after presenting their ideas to the judges virtually at KCG college, Chennai in the domain of web development.</p></div>
                            </div>

                            <div class="row g-4 align-items-center pt-3 border-top">
                                <div class="col-md-4"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-05.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Team Ayurmarg"></div>
                                <div class="col-md-8"><p class="mb-0" style="text-align: justify;">Team Ayurmarg: Siddhi Bajpal, Mohit Bagul, Prathamesh Wakade &amp; Mrunal Gaikawad of PCET&rsquo;s PCCOE, Pune has secured &ldquo;1st Runner Up&rdquo; place in one of India&rsquo;s largest Generative AI (Gen AI), data analytics, IoT, AR/VR and Blockchain Hackathons of Cognizant &ldquo;Digital Nurture Technoverse Hackathon 2023&rdquo; - Unleash innovation.</p></div>
                            </div>

                            <div class="row g-4 align-items-center pt-3 border-top">
                                <div class="col-md-4"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-06.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Piyush Parab"></div>
                                <div class="col-md-8"><p class="mb-0" style="text-align: justify;">I, Piyush Parab of PCET&rsquo;s PCCOE, Pune, would like to express my feelings and experience about how I secured an internship at a multinational company Fujitsu Consulting India Pvt Ltd. It was incredibly exciting to get an offer letter for Intern from Japan&rsquo;s number one Company and World&rsquo;s 6th Largest company as IT Service Provider. My success stemmed from a multi-pronged approach. However, I believe the key differentiator was my genuine passion for the company&rsquo;s mission and my insatiable curiosity about the industry, which ultimately made me a standout candidate for the team.</p></div>
                            </div>

                            <div class="row g-4 align-items-center pt-3 border-top">
                                <div class="col-md-4"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-07.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Krishna Girish Kalaspurkar - Vinoduttam Karandak"></div>
                                <div class="col-md-8"><p class="mb-0" style="text-align: justify;">I, Krishna Girish Kalaspurkar from Second year Computer (RL) department got Best set and backstage award at Vinoduttam Karandak state level drama competition on 8th October 2023. I thank PCCOE college for giving me such platform and supporting Artcircle of our college.</p></div>
                            </div>

                            <div class="row g-4 align-items-center pt-3 border-top">
                                <div class="col-md-4"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-08.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Krishna Girish Kalaspurkar - Durgavedh"></div>
                                <div class="col-md-8"><p class="mb-0" style="text-align: justify;">Krishna Girish Kalaspurkar from Second year Computer (RL) department got 2nd prize in judge and voting round of Durgavedh Fort making Competition on 11th November 2023 organized by Pimpri Chinchwad College of Engineering, Akurdi.</p></div>
                            </div>

                            <!-- Additional Gallery -->
                            <div class="row g-3 pt-3 border-top">
                                <div class="col-md-6"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-02.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Student Achievement"></div>
                                <div class="col-md-6"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-04.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Student Achievement"></div>
                                <div class="col-md-6"><img src="https://compregional.pccoepune.com/images/student-achievement/achievements-09.jpg" class="img-fluid rounded border shadow-sm w-100" alt="Student Achievement"></div>
                            </div>
                        </div>
                    </section>

                    <!-- Summary Table -->
                    <section class="content-card overflow-hidden">
                        <div class="content-card-header">
                            <h2 class="content-card-title">
                                <i class="fa-solid fa-award"></i> Achievements Summary
                            </h2>
                            <span class="content-card-badge">Records</span>
                        </div>
                        <div class="p-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-primary">
                                        <tr>
                                            <th scope="col">Name of the Student</th>
                                            <th scope="col">Event</th>
                                            <th scope="col">Organized By</th>
                                            <th scope="col">Prize Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-medium">Aditya Jalindar Lad</td>
                                            <td>SMART INDIA HACKATHON</td>
                                            <td>AICTE India</td>
                                            <td>Finalist</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Akshay Prabodh Patil</td>
                                            <td>Alphabyte Hackathon</td>
                                            <td>CESA PCCOE</td>
                                            <td>First Runner Up</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Piyush Parab</td>
                                            <td>Internship</td>
                                            <td>Multinational Company Fujitsu Consulting India Pvt Ltd.</td>
                                            <td>Secured Internship - Japan&rsquo;s number one Company and World&rsquo;s 6th Largest company as IT Service Provider</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Bhosale Abhishek Vishvas</td>
                                            <td rowspan="4">Smart India Hackathon 2023 Finalist</td>
                                            <td rowspan="4">AICTE &amp; Ministry of Education&rsquo;s Innovation Cell (MIC)</td>
                                            <td>Finalist</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Mehta Mohini Amol</td>
                                            <td>Finalist</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Dhanwani Sahil Amit</td>
                                            <td>Finalist</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Mahale Gaurav Mahendra</td>
                                            <td>Finalist</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Fasate Abhijeet Balasaheb</td>
                                            <td>ICPC Chennai Onsite Round</td>
                                            <td>Indian Institute of Information Technology, Design and Manufacturing Kancheepuram, Tamil Nadu</td>
                                            <td>Selected for ICPC Chennai Onsite</td>
                                        </tr>
                                        <tr>
                                            <td rowspan="2" class="fw-medium">Krishna Girish Kalaspurkar</td>
                                            <td>Vinoduttam Karandak state level drama competition</td>
                                            <td>ArtCircle</td>
                                            <td>2nd Prize for Best set and backstage award</td>
                                        </tr>
                                        <tr>
                                            <td>Durgavedh - Fort making Competition</td>
                                            <td>PCCOE</td>
                                            <td>2nd prize in judge and voting round</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Prajakta Maratkar, Prajwal More, Shubham Sangle, Prathamesh Theurkar and Deep Dhakate</td>
                                            <td>Selected for an In-campus 30 hour hackathon</td>
                                            <td>KCG college, Chennai</td>
                                            <td>Finalist</td>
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
    <script src="../assets/js/site-components.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
