<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Assistant Professors | Mechanical Engineering | PCCoE Pune</title>
  <meta name="description"
    content="Meet the Assistant Professors of the Mechanical Engineering Department at PCCoE, Pune. Browse profiles of our dedicated faculty and discover their areas of expertise.">
  <meta name="keywords"
    content="PCCoE assistant professors, assistant professor mechanical engineering, Pimpri Chinchwad College of Engineering faculty, faculty profiles PCCoE, engineering academics Pune, PCCoE faculty list, mechanical engineering staff">
  <meta name="author" content="Pimpri Chinchwad College of Engineering - Department of Mechanical Engineering">
  <meta name="theme-color" content="#035a91">

  <link rel="icon" type="image/png" sizes="32x32"
    href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../assets/css/style.css?v=20261216-rwd">
</head>

<body>
  <?php require __DIR__ . '/partials/site-header.php'; ?>

  <main id="main-content">
    <section class="page-header-banner">
      <div class="container">
        <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
          <a href="./"><i class="fa-solid fa-house-chimney"></i> Home</a>
          <span class="separator">/</span>
          <a href="faculty.php">Faculty</a>
          <span class="separator">/</span>
          <span class="current">Assistant Professors</span>
        </nav>
        <h1 class="page-title">Assistant Professors</h1>
        <p class="page-subtitle">Department of Mechanical Engineering — PCCoE Pune</p>
      </div>
    </section>

    <div class="container py-5">
      <div class="row g-4">
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <?php $sidebarSection = 'People'; require __DIR__ . '/partials/sidebar.php'; ?>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="professor.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm">Professors (5)</a>
            <a href="associate-professor.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm">Associate Professors (9)</a>
            <a href="assistant-professor.php" class="btn btn-primary rounded-pill px-3 btn-sm">Assistant Professors (32)</a>
          </div>

          <div class="row g-4 align-items-start" id="asstProfGrid"></div>
        </div>
      </div>
    </div>
  </main>

  <?php require __DIR__ . '/partials/site-footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <script src="../assets/js/site-components.js"></script>
  <script src="../assets/js/main.js"></script>
  <script>
    (function () {
      var faculty = [
        {
          name: "Dr. S. R. Wankhede",
          desig: "Assistant Professor",
          exp: "15+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/SRWankhede.jpg",
          web: "https://sites.google.com/pccoepune.org/sagarwankhede",
          email: "sagar.wankhede@pccoepune.org",
          phone: "9371526452",
          qual: "PhD (Mechanical Engineering), M.E. (CAD/CAM), B.E. (Mechanical Engineering)",
          interest: "CAD/CAM",
          scholar: "https://scholar.google.com/citations?user=wE8-z3YAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57211664367",
          wos: "https://www.webofscience.com/wos/author/record/HDO-0253-2022",
          orcid: "https://orcid.org/0000-0002-5637-8518"
        },
        {
          name: "Dr. U. I. Shaikh",
          desig: "Assistant Professor",
          exp: "21+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/u-i-shaikh.jpg",
          web: "https://sites.google.com/view/ummid-i-shaikh",
          email: "ummid.shaikh@pccoepune.org",
          phone: "9226132853",
          qual: "PhD (Pursuing), M. Tech. (Thermal), B.E. (Mechanical Engineering)",
          interest: "Thermal Engineering",
          scholar: "https://scholar.google.com/citations?user=x68QyXgAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=58245426200",
          wos: "https://sites.google.com/view/ummid-i-shaikh"
        },
        {
          name: "Dr. R. S. Pimpalkar",
          desig: "Assistant Professor",
          exp: "13+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/RSPimpalkar.jpg",
          web: "https://sites.google.com/pccoepune.org/ritapimpalkar/home",
          email: "rita.pimpalkar@pccoepune.org",
          phone: "9850723883",
          qual: "PhD, M.E. (Design), B.E. (Mechanical Engineering)",
          interest: "Design Engineering",
          scholar: "https://scholar.google.com/citations?user=2etVz2gAAAAJ",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=58020098500",
          wos: "https://www.webofscience.com/wos/author/record/KLD-9669-2024"
        },
        {
          name: "Dr. S. V. Patil",
          desig: "Assistant Professor",
          exp: "14+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/SVPatil.jpg",
          web: "https://shwetapatil01.wixsite.com/website",
          email: "shweta.patil@pccoepune.org",
          phone: "9767800970",
          qual: "PhD (Mechanical Engineering), M.E. (Heat Power), B.E. (Mechanical Engineering)",
          interest: "CFD, Electric vehicle",
          scholar: "https://scholar.google.com/citations?hl=en&user=ZerMzn4AAAAJ",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=58238088100",
          wos: "https://www.webofscience.com/wos/author/record/OCL-1702-2025"
        },
        {
          name: "Dr. J. P. Wagh",
          desig: "Assistant Professor",
          exp: "14+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/JPWagh.jpg",
          web: "https://sites.google.com/pccoepune.org/jayashriwagh/home",
          email: "jayashri.wagh@pccoepune.org",
          phone: "9960309125",
          qual: "PhD, M.E. (Design), B.E. (Mechanical Engineering)",
          interest: "Design Engineering, Composite Materials",
          scholar: "https://scholar.google.com/citations?user=W3iUbgUAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=58041036500",
          wos: "https://www.webofscience.com/wos/author/record/HDO-3710-2022"
        },
        {
          name: "Dr. G. V Phadtare",
          desig: "Assistant Professor",
          exp: "13+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Gauri_Phadtare.jpeg",
          web: "https://sites.google.com/pccoepune.org/gauriphadtare/home",
          email: "gauri.phadtare@pccoepune.org",
          phone: "9881008732",
          qual: "PhD, M.E. (Heat Power), B.E. (Mechanical Engineering)",
          interest: "Heat Transfer, Solar",
          scholar: "https://scholar.google.com/citations?user=MYfk30sAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57217593017",
          wos: "https://www.webofscience.com/wos/author/record/PMR-7393-2026"
        },
        {
          name: "Dr. G. G. Momin",
          desig: "Assistant Professor",
          exp: "30+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Gaffar_G._Momin.jpg",
          web: "https://sites.google.com/pccoepune.org/gaffar-gulab-momin",
          email: "gaffar.momin@pccoepune.org",
          phone: "7888283241",
          qual: "PhD, M.E. (HPE), B.E. (Mechanical Engineering)",
          interest: "Thermal Engineering",
          scholar: "https://scholar.google.com/citations?hl=en&user=_ZLd-7UAAAAJ",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=59362741200",
          wos: "https://www.webofscience.com/wos/author/record/AFF-7029-2022"
        },
        {
          name: "Dr. I. R. Sathone",
          desig: "Assistant Professor",
          exp: "9+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Ishansathone.jpg",
          web: "https://sites.google.com/view/ishansathone/contact-details",
          email: "ishan.sathone@pccoepune.org",
          phone: "9503391970",
          qual: "PhD, M. Tech. (CAD/CAM), B. E. (Mechanical Engineering)",
          interest: "CAD/CAM, CAE, Biomechanics",
          scholar: "https://scholar.google.com/citations?hl=en&user=5wQBV2wAAAAJ",
          scopus: "https://id.elsevier.com/settings/redirect?code=eIKhbiioDkKb1mxX2Ggmsl9NKPwQmOxrD_IkF6vx",
          wos: "https://www.scopus.com/authid/detail.uri?authorId=58975962100"
        },
        {
          name: "Dr. V. Y. Bhalerao",
          desig: "Assistant Professor",
          exp: "12+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Vrushali%20Bhalerao.jpg",
          web: "https://vrushalibhalerao.com/",
          email: "vrushali.bhalerao@pccoepune.org",
          phone: "9850333565",
          qual: "PhD (Mechanical Engineering), M.E. (Design), B.E. (Mechanical Engineering)",
          interest: "Product Design and Development, Numerical Methods, Optimisation, Surface engineering, Nanomaterials",
          scholar: "https://scholar.google.com/citations?user=43Lw6HAAAAAJ&hl=en&oi=ao",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57579654000",
          wos: "https://www.webofscience.com/wos/author/record/AGX-8332-2022"
        },
        {
          name: "Dr. S. S. Shinde",
          desig: "Assistant Professor",
          exp: "7+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/shinde_sir.webp",
          web: "https://sites.google.com/pccoepune.org/shreyasshinde/home",
          email: "shriyash.shinde@pccoepune.org",
          phone: "8806797308",
          qual: "PhD (Pursuing), M.E. (Design Engineering), B.E. (Mechanical Engineering)",
          interest: "Composite Materials, Product Design and Development",
          scholar: "https://scholar.google.com/citations?user=jxl0Yi4AAAAJ&hl=en&oi=ao",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=58137975800",
          wos: "https://www.webofscience.com/wos/author/record/OBO-2101-2025"
        },
        {
          name: "Dr. H. H. Kadam",
          desig: "Assistant Professor",
          exp: "12+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/HHKadam.jpg",
          web: "https://sites.google.com/pccoepune.org/hemantkumarkadam/home",
          email: "hemant.kadam@pccoepune.org",
          phone: "9960096371",
          qual: "PhD (pursuing), M.E. (HPE), B.E. (Mechanical Engineering)",
          interest: "Heat Transfer",
          scholar: "https://scholar.google.com/citations?user=vZKsSikAAAAJ&hl=en",
          scopus: "https://www.scopus.com/feedback/author/reviewAuthorProfile.uri?authorIds=58091501800",
          wos: "https://www.webofscience.com/wos/author/record/MSX-3851-2025",
          orcid: "https://orcid.org/my-orcid?orcid=0009-0006-5618-6491"
        },
        {
          name: "Dr. A Francis",
          desig: "Assistant Professor",
          exp: "2+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr.%20Amrita%20Francis.jpg",
          web: "https://sites.google.com/view/dr-amrita-francis/home",
          email: "amrita.francis@pccoepune.org",
          phone: "8839196240",
          qual: "PhD (IIT Madras), M.E. (Machine Design), B.E. (Mechanical Engineering)",
          interest: "Computational Mechanics, Biomechanics, Linear and nonlinear Finite Element Method, Polygonal and Polyhedral Finite Element Method, Smoothed Finite Element Method, Stochastic Finite Element Method",
          scholar: "https://scholar.google.com/citations?user=zhZpieUAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57190951685",
          wos: "https://www.webofscience.com/wos/author/rid/AAA-8225-2021"
        },
        {
          name: "Dr. A. B. Lingayat",
          desig: "Assistant Professor",
          exp: "4+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr.%20Abhay%20Lingayat.jpg",
          web: "https://sites.google.com/view/dr-abhay-lingayat/home",
          email: "abhay.lingayat@pccoepune.org",
          phone: "9766906894",
          qual: "Post-Doctoral Fellow (IIT Bombay), PhD Thermal (NIT Warangal), M. Tech. (Heat Power Engineering), B.E. (Mechanical Engineering)",
          interest: "Computational Fluid Dynamics, Heat Transfer, Drying, Heat and mass transfer, Solar thermal, Thermal storage system",
          scholar: "https://scholar.google.com/citations?user=xVckx6cAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57193788311",
          wos: "https://www.webofscience.com/wos/author/record/AAD-3384-2021",
          orcid: "https://orcid.org/0000-0003-0673-4673"
        },
        {
          name: "Dr. M. U. Madgule",
          desig: "Assistant Professor",
          exp: "12+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Mr.%20Mahadev%20Umakant%20Madgule.jpg",
          web: "https://sites.google.com/view/mahadevmadgule/home",
          email: "mahadev.madgule@pccoepune.org",
          phone: "9880811414",
          qual: "PhD (Materials and Manufacturing), M. Tech. (Production Engineering & System Tech), B.E. (Mechanical Engineering)",
          interest: "Production Engineering, Materials Engineering, Composite Materials, Metal Foams, Additive Manufacturing",
          scholar: "https://scholar.google.com/citations?user=dhewmwoAAAAJ&hl=en&oi=ao",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57720276000",
          wos: "https://www.webofscience.com/wos/author/record/ABD-2414-2021",
          orcid: "https://orcid.org/my-orcid?orcid=0000-0001-6584-3787"
        },
        {
          name: "Dr. M. R. Nukulwar",
          desig: "Assistant Professor",
          exp: "8+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr.%20Masnaji%20Nukulwar.JPG",
          web: "https://nukulwar.weebly.com/",
          email: "masnaji.nukulwar@pccoepune.org",
          phone: "7263026572",
          qual: "PhD, M.E. (Design), B.E. (Mechanical Engineering)",
          interest: "Strength of material, Engineering Graphics/Drawing, Heat transfer, Solar thermal Energy, Renewable energy",
          scholar: "https://scholar.google.com/citations?user=nAWDlnUAAAAJ&hl=en&authuser=1",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57217100100",
          wos: "https://www.webofscience.com/wos/author/rid/AAX-1201-2020"
        },
        {
          name: "Dr. Jaya Goyal",
          desig: "Assistant Professor",
          exp: "6+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/jaya%20goyal.jpg",
          web: "https://jayasingh2006.wixsite.com/dr--jaya-goyal",
          email: "jaya.goyal@pccoepune.org",
          phone: "8454845409",
          qual: "PhD (VJIT Mumbai), M. Tech. (Machine Design), B. Tech. (Mechanical Engineering)",
          interest: "Energy Management, Energy system modelling, Renewable Energy systems",
          scholar: "https://scholar.google.com/citations?hl=en&user=u6hAtbgAAAAJ",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57194765354",
          wos: "https://www.webofscience.com/wos/author/record/AAT-7625-2020"
        },
        {
          name: "Dr. R. B. Bhosale",
          desig: "Assistant Professor",
          exp: "10+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr_R_B_BHOSALE.jpg",
          web: "https://nilimamohite7.wixsite.com/rajubhosale",
          email: "raju.bhosale@pccoepune.org",
          phone: "7741001601",
          qual: "Ph.D. (Mechanical-Micromachining), M.Tech. (Mechanical CAD/CAM), B.Tech. (Production Engineering)",
          interest: "Micromachining, Advance Manufacturing Processes, Production Technology, Single and Multi Objective Optimization",
          scholar: "https://scholar.google.co.in/citations?user=ynZuB1EAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57194032965",
          wos: "https://www.webofscience.com/wos/author/record/HDN-8661-2022",
          orcid: "https://orcid.org/0000-0001-9067-0048"
        },
        {
          name: "Dr. G. S. Waghmare",
          desig: "Assistant Professor",
          exp: "13+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Mr.%20G.%20S.%20Waghmare.jpg",
          web: "https://sites.google.com/view/dr-govind-waghmare?usp=sharing",
          email: "govind.waghmare@pccoepune.org",
          phone: "8793545444",
          qual: "PhD, M.Tech (CAD/CAM), B. E. (Mechanical Engineering)",
          interest: "CAD/CAM, Optimization",
          scholar: "https://scholar.google.co.in/citations?hl=en&authuser=1&user=dzjEfxAAAAAJ",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57188960869",
          wos: "https://www.webofscience.com/wos/author/record/GZK-9311-2022",
          orcid: "https://orcid.org/my-orcid?orcid=0000-0003-1320-2763"
        },
        {
          name: "Dr. A. D. Pingale",
          desig: "Assistant Professor",
          exp: "4+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr_Ajay_Pingale.webp",
          web: "https://sites.google.com/view/ajay-p/home",
          email: "ajay.pingale@pccoepune.org",
          phone: "9970598292",
          qual: "PhD (BITS Pilani), M.E. (Design Engineering), B.E. (Mechanical Engineering)",
          interest: "Surface Engineering, Composite Materials, Strength of material, Engineering Graphics/Drawing, Heat transfer",
          scholar: "https://scholar.google.co.in/citations?user=06DO0PwAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57211443246",
          wos: "https://www.webofscience.com/wos/author/record/R-7814-2017",
          orcid: "https://orcid.org/0000-0002-7576-3120"
        },
        {
          name: "Dr. Puja Prakash More",
          desig: "Assistant Professor",
          exp: "0+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/new_puja_more.webp",
          web: "https://sites.google.com/view/drpujapmore/achievements?authuser=1",
          email: "puja.more@pccoepune.org",
          phone: "9096153675",
          qual: "Ph.D., M.E. (Production), B.Tech (Production Engineering)",
          interest: "Tribology, Condition Monitoring, Wear Particle Analysis",
          scholar: "https://scholar.google.com/citations?user=Vp6m2_cAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57210205837",
          wos: "https://www.webofscience.com/wos/author/record/ABA-2894-2021",
          orcid: "https://orcid.org/0000-0002-7369-5208"
        },
        {
          name: "Dr. Upendra K. Maurya",
          desig: "Assistant Professor",
          exp: "5+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr-Upendra-K-Maurya.jpg",
          web: "https://sites.google.com/view/dr-upendra-maurya?usp=sharing",
          email: "upendra.maurya@pccoepune.org",
          phone: "9106485019",
          qual: "PhD (Mechanical Engineering NIT Warangal), M. Tech. (Industrial Tribology and Maintenance Management, NIT Srinagar), B.E. (Mechanical Engineering)",
          interest: "Lubricant Chemistry, Ionic Liquids, Hybrid nano-additives, Tribology, Metal Working Fluid, Nano-tribology, Computational Fluid Dynamics, Fluid-Solid Interaction, Maintenance Management, Optimization Methods, Molecular Dynamics",
          scholar: "https://scholar.google.com/citations?user=Ah83zegAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57397099000",
          wos: "https://www.webofscience.com/wos/author/record/AAE-4993-2022"
        },
        {
          name: "Dr. Rahul A Mali",
          desig: "Assistant Professor",
          exp: "2+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr-Rahul-A-Mali.jpeg",
          web: "https://sites.google.com/view/rahul-a-mali/home?authuser=1",
          email: "rahul.mali@pccoepune.org",
          phone: "9527372646",
          qual: "PhD (VNIT, Nagpur), M. Tech (Mechanical-Production), B.E. (Mechanical Engineering)",
          interest: "CNC machining, Machining of aerospace alloys, Free-form surface milling, Machining process optimization, Metal additive manufacturing",
          scholar: "https://scholar.google.co.in/citations?user=9EsE_tEAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=36114556900",
          wos: "https://www.webofscience.com/wos/author/record/MFJ-2188-2025",
          orcid: "https://orcid.org/0009-0005-4513-5827"
        },
        {
          name: "Dr. Jayesh Subhash Chordiya",
          desig: "Assistant Professor",
          exp: "3+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/Dr-Jayesh-Subhash-Chordiya.jpg",
          web: "https://sites.google.com/view/drjayesh/home",
          email: "jayesh.chordiya@pccoepune.org",
          phone: "7903653421",
          qual: "PGDEMA (Pursuing), Post-Doctorate, Ph.D., M. Tech., B.E. (Mechanical Engineering)",
          interest: "Thermal Engineering, Computational and Numerical Heat Transfer, Porous Media Flows, Computational Fluid Dynamics",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57203618449"
        },
        {
          name: "Mr. V. K. Aher",
          desig: "Assistant Professor",
          exp: "17+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/V._Aher.jpg",
          web: "https://vikramaher.wixsite.com/pccoemech",
          email: "vikram.aher@pccoepune.org",
          phone: "9890005989",
          qual: "PhD (Pursuing), M.E. (Automotive), B.E. (Mechanical Engineering)",
          interest: "Automotive Engineering",
          scholar: "https://scholar.google.com/citations?user=JHrD-1wAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=59210464400",
          wos: "https://www.webofscience.com/wos/author/record/OEM-9160-2025"
        },
        {
          name: "Mrs. V. Y. Gaikhe",
          desig: "Assistant Professor",
          exp: "9+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/VYGaikhe.webp",
          web: "https://www.varshagaikhe.com/",
          email: "varsharani.gaikhe@pccoepune.org",
          phone: "9860491573",
          qual: "PhD (Pursuing), M.Tech (Manufacturing Engineering), B.Tech. (Mechanical Engineering)",
          interest: "Manufacturing Science, Mechanical Metallurgy, Computer Aided Design",
          scholar: "https://scholar.google.com/citations?user=V7_D6qYAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=57204826946",
          wos: "https://www.webofscience.com/wos/author/record/AGX-9149-2022"
        },
        {
          name: "Mr. A. V. Suryavanshi",
          desig: "Assistant Professor",
          exp: "11+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/AVSuryavashi.png",
          web: "https://sites.google.com/pccoepune.org/amolsuryavanshi",
          email: "amol.suryavanshi@pcccopune.org",
          phone: "8805027424",
          qual: "M. Tech. (Automobile Engineering), B.E. (Mechanical Engineering)",
          interest: "Automobile Engineering",
          scholar: "https://scholar.google.com/citations?user=U04hzaoAAAAJ&hl=en",
          scopus: "https://www.scopus.com/authid/detail.uri?authorId=60944698200",
          wos: "https://www.webofscience.com/wos/author/record/PMG-0301-2026"
        },
        {
          name: "Mr. J. D. Ganeshkar",
          desig: "Assistant Professor",
          exp: "11+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/JDGaneshkar.jpg",
          web: "https://sites.google.com/pccoepune.org/jitendraganeshkar/home",
          email: "jitendra.ganeshkar@pccoepune.org",
          phone: "9763013527",
          qual: "PhD (Pursuing), M.E. (CAD/CAM), BE (Mechanical Engineering)",
          interest: "CAD/CAM, Agricultural equipment",
          scholar: "https://scholar.google.com/citations?user=WWoWQSgAAAAJ&hl=en&authuser=1"
        },
        {
          name: "Mr. N. V. Gaikwad",
          desig: "Assistant Professor",
          exp: "9+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/NVGaikwad.jpg",
          web: "https://sites.google.com/pccoepune.org/nileshgaikwad/home",
          email: "nilesh.gaikwad@pccoepune.org",
          phone: "9604700437",
          qual: "PhD (Pursuing), M. Tech. (Heat Power), B.E. (Mechanical Engineering)",
          interest: "Refrigeration and Air conditioning, HVAC, Heat Transfer",
          scholar: "https://scholar.google.com/citations?user=nppZRYAAAAAJ&hl=en",
          scopus: "https://www.scopus.com/feedback/author/reviewAuthorProfile.uri?authorIds=57192554969",
          wos: "https://www.webofscience.com/wos/author/record/KGM-0345-2024"
        },
        {
          name: "Mr. C. R. Ingole",
          desig: "Assistant Professor",
          exp: "9+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/CRIngole.jpg",
          web: "https://sites.google.com/d/1VCPcI0NgOXkTdH3JMjLbU661Ixu9OnBU/p/1kmbJddINQ3Oa9qEzUIcNDorLNtx9aqqZ/edit",
          email: "chandan.ingole@pccoepune.org",
          phone: "9168493899",
          qual: "M.Tech, B.E. (Mechanical Engineering)",
          interest: "Production Engineering",
          scholar: "https://scholar.google.com/citations?user=cuRzxvsAAAAJ&hl=en"
        },
        {
          name: "Mr. G. D. Kale",
          desig: "Assistant Professor",
          exp: "9+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/GDKale.jpg",
          web: "https://sites.google.com/pccoepune.org/ganeshdamodarkale/home",
          email: "ganeshd.kale@pccoepune.org",
          phone: "7875936519",
          qual: "PhD (Pursuing), M. Tech (Prod.), BE (Mechanical Engineering)",
          interest: "Computer Integrated Manufacturing",
          scholar: "https://scholar.google.com/citations?view_op=list_works&hl=en&authuser=1&user=Xo1jtwMAAAAJ"
        },
        {
          name: "Mr. N. J. Surwade",
          desig: "Assistant Professor & NSS Program Officer",
          exp: "6+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/NJSurwade.jpg",
          web: "https://nikhilsurwade.weebly.com/",
          email: "nikhil.surwade@pccoepune.org",
          phone: "9922476715",
          qual: "PhD (Pursuing), ME (AM & MSD), BE (Mechanical Engineering), DME",
          interest: "Advanced Manufacturing & Mechanical System Design (AM & MSD)",
          scholar: "https://scholar.google.com/citations?user=psPE1VgAAAAJ&hl=en"
        },
        {
          name: "Mr. A. S. Kashid",
          desig: "Assistant Professor",
          exp: "7+ Years",
          img: "https://mechanical.pccoepune.com/faculty%20photo/ASKashid.jpg",
          web: "https://sites.google.com/pccoepune.org/atul-kashid",
          email: "atul.kashid140786@gmail.com",
          phone: "9822313214",
          qual: "PhD (Pursuing), M. Tech. - CAD/CAM, B.E. (Mechanical Engineering)",
          interest: "Design Engineering",
          scholar: "https://scholar.google.com/citations?hl=en&user=hFlhOO0AAAAJ"
        }
      ];

      var grid = document.getElementById("asstProfGrid");
      if (!grid) return;

      grid.innerHTML = faculty.map(function (f, i) {
        var cid = "asstMore" + (i + 1);
        var badges = "";
        if (f.scholar) badges += '<a href="' + f.scholar + '" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>';
        if (f.scopus) badges += '<a href="' + f.scopus + '" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus</a>';
        if (f.wos) badges += '<a href="' + f.wos + '" target="_blank" rel="noopener noreferrer" class="badge-wos"><i class="fa-solid fa-book-journal-whills"></i> Web of Science</a>';
        if (f.orcid) badges += '<a href="' + f.orcid + '" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">ORCID</a>';

        return (
          '<div class="col-12 col-lg-4 col-md-6">' +
            '<article class="faculty-card profile-card p-3 border rounded-3 bg-white shadow-sm d-flex flex-column" style="min-height: 480px;">' +
              '<div class="text-center mb-3">' +
                '<div class="profile-photo-wrap mb-2" style="width: 180px; height: 180px;">' +
                  '<img src="' + f.img + '" alt="' + f.name + '" class="profile-photo rounded">' +
                '</div>' +
                '<h5 class="faculty-card-name fw-bold mb-1">' + f.name + '</h5>' +
                '<p class="faculty-card-desig text-muted small mb-2">' + f.desig + '</p>' +
                '<div class="small text-muted mb-2"><strong>Experience:</strong> ' + f.exp + '</div>' +
                '<div class="d-flex justify-content-center gap-3 small mb-2">' +
                  '<a href="' + f.web + '" target="_blank" rel="noopener noreferrer" title="Website"><i class="fa-solid fa-globe"></i></a>' +
                  '<a href="mailto:' + f.email + '" title="Email"><i class="fa-solid fa-envelope"></i></a>' +
                  '<a href="tel:+91' + f.phone + '" title="Phone"><i class="fa-solid fa-phone"></i> ' + f.phone + '</a>' +
                '</div>' +
              '</div>' +
              '<div class="mt-auto pt-2 text-center">' +
                '<button class="btn btn-outline-primary btn-sm rounded-pill w-100" type="button" data-bs-toggle="collapse" data-bs-target="#' + cid + '" aria-expanded="false" aria-controls="' + cid + '">' +
                  'Know More <i class="fa-solid fa-chevron-down ms-1"></i>' +
                '</button>' +
              '</div>' +
              '<div class="collapse mt-3 border-top pt-2 small" id="' + cid + '">' +
                '<div class="mb-1"><strong>Qualification:</strong> ' + f.qual + '</div>' +
                '<div class="mb-2"><strong>Area of Interest:</strong> ' + f.interest + '</div>' +
                '<div class="d-flex flex-wrap gap-1">' + badges + '</div>' +
              '</div>' +
            '</article>' +
          '</div>'
        );
      }).join("");
    })();
  </script>
</body>

</html>
