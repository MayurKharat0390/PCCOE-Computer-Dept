<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title>Special Interest Groups (SIGs) in Mechanical Engineering | PCCOE Pune</title>
  <meta name="description"
    content="Explore the Special Interest Groups (SIGs) at PCCOE's Mechanical Engineering dept. Our SIGs focus on key areas like Design, Mechatronics, and Thermal Engineering to foster research.">
  <meta name="keywords"
    content="special interest groups engineering, pccoe sigs, mechanical engineering research, design engineering sig, thermal engineering sig, mechatronics & automation sig">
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
          <a href="research-team.php">Research</a>
          <span class="separator">/</span>
          <span class="current">Special Interest Groups (SIG)</span>
        </nav>
        <h1 class="page-title">Special Interest Groups (SIG)</h1>
        <p class="page-subtitle">Department of Mechanical Engineering — PCCOE Pune</p>
      </div>
    </section>

    <div class="container py-5">
      <div class="row g-4">
        <aside class="col-12 col-lg-3 col-md-4 sidebar-wrapper" role="complementary">
          <div class="sticky-lg-top" style="top: 85px; z-index: 10;">
            <?php $sidebarSection = 'Research'; require __DIR__ . '/partials/sidebar.php'; ?>
            <?php require __DIR__ . '/partials/video-card.php'; ?>
          </div>
        </aside>

        <div class="col-12 col-lg-9 col-md-8">
          <div class="accordion" id="sigAccordion"></div>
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
      var sigs = [
        {
          title: "A) Robotics & Automation",
          areas: "Mechatronics, Control systems, system engineering, and Biomedical field.",
          convener: { name: "Dr. Sanjay Matekar (Convener) & Team", img: "https://mechanical.pccoepune.com/faculty%20photo/SBMatekar.jpg" },
          banner: "https://mechanical.pccoepune.com/research/img/a.jpg",
          members: [
            { name: "Dr. N. Vivekanandan", role: "Secretary", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/NVivekanand.jpg" },
            { name: "Mr. Radhakrishnan", role: "Industry Mentor", desig: "Director, Pentagon Assembly Automation Pvt. Ltd", img: "https://mechanical.pccoepune.com/faculty%20photo/Mr-R-Radhakrishnan.png" },
            { name: "Dr. Rahul Gujar", role: "Member", desig: "Associate Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/RAGujar.webp" },
            { name: "Mr. Vikram Aher", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Mr-Vikram-Aher.jpg" },
            { name: "Dr. Rita Pimpalkar", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/RSPimpalkar.jpg" },
            { name: "Mr. Nikhil Surwade", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/NJSurwade.jpg" },
            { name: "Mr. Ganesh Kale", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/GDKale.jpg" },
            { name: "Mr. Chandan Ingole", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/CRIngole.jpg" },
            { name: "Mrs. Varsharani Gaikhe", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/VYGaikhe.webp" }
          ]
        },
        {
          title: "B) Renewable & Sustainable Energy",
          areas: "Integration design of Technologies with Renewable Energy sources, Design of innovative products powered by renewable energy, testing of batteries for off-grid solar power plants and electric vehicles, and design of off-grid power plants.",
          convener: { name: "Dr. S. P. Salve (Convener) & Team", img: "https://mechanical.pccoepune.com/faculty%20photo/SPSalve.jpg" },
          banner: "https://mechanical.pccoepune.com/research/img/b.jpg",
          members: [
            { name: "Dr. A. N. Kore", role: "Secretary", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/ANKore.jpg" },
            { name: "Mr. Rajashri Sen", role: "Industry Mentor", desig: "Consultant, IESA", img: "https://mechanical.pccoepune.com/research/img/doctors-1.jpg" },
            { name: "Dr. Hemant Kadam", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/HHKadam.jpg" },
            { name: "Mr. Shriyash Shinde", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/SSShinde.jpg" }
          ]
        },
        {
          title: "C) Composites",
          areas: "Optimization of composite materials, Reliability engineering.",
          convener: { name: "Dr. Laxman Awadhani (Convener) & Team", img: "https://mechanical.pccoepune.com/faculty%20photo/LVAwadhani.jpg" },
          banner: "https://mechanical.pccoepune.com/research/img/c.jpg",
          members: [
            { name: "Dr. V. Y. Bhalerao", role: "Secretary", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Vrushali%20Bhalerao.jpg" },
            { name: "Dr. Raju Kadam", role: "Industry Mentor", desig: "Manager - R&D, Bharat Forge", img: "https://mechanical.pccoepune.com/faculty%20photo/Dr-Raju-Kadam.jpg" },
            { name: "Dr. Jayashri Wagh", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/JPWagh.jpg" }
          ]
        },
        {
          title: "D) NVH & Stress Analysis",
          areas: "Testing in the field of Noise, Vibration, and Harshness.",
          convener: { name: "Prof. Amit Panchwadkar (Convener) & Team", img: "https://mechanical.pccoepune.com/faculty%20photo/AAPanchwadkar.jpg" },
          banner: "https://mechanical.pccoepune.com/research/img/d.jpg",
          members: [
            { name: "Dr. Pravin R. Kale", role: "Secretary", desig: "Dean SDW, Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/PRKale.webp" },
            { name: "Mr. Sachin Sangamnerkar", role: "Industry Mentor", desig: "Technology Head, Urja Disha Boiler Technologies, Pune", img: "https://mechanical.pccoepune.com/faculty%20photo/Mr-Sachin-Sangamnerkar.png" },
            { name: "Mr. Atul S. Kashid", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/ASKashid.jpg" }
          ]
        },
        {
          title: "E) Thermal & Fluidic",
          areas: "Combustion technology, electronic cooling, thermal storage technology, heat pipe technology, computational analysis of heat transfer product & processes, and thermal & fluid systems product and process design.",
          convener: { name: "Dr. Chandrakishore Ladekar (Convener) & Team", img: "https://mechanical.pccoepune.com/faculty%20photo/CLLadekar.jpg" },
          banner: "https://mechanical.pccoepune.com/research/img/e.jpg",
          members: [
            { name: "Dr. Gauri Phadtare", role: "Secretary", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Gauri_Phadtare.jpeg" },
            { name: "Dr. Dadasaheb Shendage", role: "Industry Mentor", desig: "Sr. General Manager, H2E Power Systems Pvt Ltd.", img: "https://mechanical.pccoepune.com/faculty%20photo/Dr-Dadasaheb-Shendage.png" },
            { name: "Dr. Padmakar Deshmukh", role: "Member", desig: "Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/PADeshmukh.jpg" },
            { name: "Dr. Narendra Deore", role: "Member", desig: "Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/NRDeore.PNG" },
            { name: "Dr. Umesh Potdar", role: "Member", desig: "Associate Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/UGPotdar.jpeg" },
            { name: "Mr. Nilesh Gaikwad", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/NVGaikwad.jpg" },
            { name: "Dr. Neeta Mandhare", role: "Member", desig: "Associate Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Neeta_A_Mandhare.jpg" }
          ]
        },
        {
          title: "F) Transportation and Automobile",
          areas: "Battery thermal management for electric vehicle (EV), electric motor technology for EV, alternative fuels for I.C. engines, biomechanics.",
          convener: { name: "Prof. U. I. Shaikh (Convener) & Team", img: "https://mechanical.pccoepune.com/faculty%20photo/UIShaikh.jpg" },
          banner: "https://mechanical.pccoepune.com/research/img/f.jpg",
          members: [
            { name: "Dr. Sagar Wankhede", role: "Secretary", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/SRWankhede.jpg" },
            { name: "Dr. Rutuj Deshpande", role: "Industry Mentor", desig: "Founder & CEO, GoVidyouth Mobility Pvt. Ltd", img: "https://mechanical.pccoepune.com/research/img/doctors-1.jpg" },
            { name: "Dr. Sweta Patil", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/SVPatil.jpg" },
            { name: "Dr. Gaffar Momin", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Gaffar_G._Momin.jpg" },
            { name: "Dr. Ishan Sathone", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/Ishansathone.jpg" },
            { name: "Mr. Jitendra Ganeshkar", role: "Member", desig: "Assistant Professor", img: "https://mechanical.pccoepune.com/faculty%20photo/JDGaneshkar.jpg" }
          ]
        },
        {
          title: "G) Design for Sustainability",
          areas: "Reliability and safety, Renewable and non-conventional energy, Fault diagnosis and failure investigation of electronics, Developments in agriculture, Lithium-ion batteries, Agriculture and food systems. General areas: Happiness and well-being, Education, Health.",
          convener: { name: "Dr. Amrita Francis (Convener)", img: "https://mechanical.pccoepune.com/research/img/design_for_sustain/100KB.jpg" },
          banner: "",
          members: [
            { name: "Dr. Abhay B. Lingayat", role: "Secretary", desig: "abhay.lingayat@pccoepune.org", img: "https://mechanical.pccoepune.com/research/img/design_for_sustain/Dr.%20Abhay%20Lingayat.jpg" },
            { name: "Dr. Sheetal U. Bhandari", role: "Member", desig: "sheetal.bhandari@pccoepune.org", img: "https://mechanical.pccoepune.com/research/img/design_for_sustain/SheetalB.jpg" },
            { name: "Dr. Rita S. Pimpalkar", role: "Member", desig: "rita.pimpalkar@pccoepune.org", img: "https://mechanical.pccoepune.com/research/img/design_for_sustain/RSPimpalkar.jpg" },
            { name: "Dr. Jaya Goyal", role: "Member", desig: "jaya.goyal@pccoepune.org", img: "https://mechanical.pccoepune.com/research/img/design_for_sustain/Jaya%20Photo.jpeg" }
          ]
        }
      ];

      var acc = document.getElementById("sigAccordion");
      if (!acc) return;

      acc.innerHTML = sigs.map(function (s, idx) {
        var hid = "sigHead" + idx;
        var cid = "sigCollapse" + idx;
        var showClass = idx === 0 ? "show" : "";
        var collapsedClass = idx === 0 ? "" : "collapsed";
        var expanded = idx === 0 ? "true" : "false";

        var membersHtml = s.members.map(function (m) {
          return (
            '<div class="col-12 col-lg-4 col-md-6">' +
              '<article class="faculty-card profile-card p-3 border rounded-3 bg-light d-flex flex-column text-center" style="min-height: 290px;">' +
                '<div class="profile-photo-wrap mb-2" style="width: 120px; height: 120px;">' +
                  '<img src="' + m.img + '" alt="' + m.name + '" class="profile-photo rounded">' +
                '</div>' +
                '<h6 class="faculty-card-name fw-bold mb-1">' + m.name + '</h6>' +
                '<span class="badge bg-primary-subtle text-primary mb-2 align-self-center">' + m.role + '</span>' +
                '<p class="text-muted small mb-0 text-break">' + m.desig + '</p>' +
              '</article>' +
            '</div>'
          );
        }).join("");

        return (
          '<div class="accordion-item border-0 shadow-sm mb-3 rounded overflow-hidden">' +
            '<h2 class="accordion-header" id="' + hid + '">' +
              '<button class="accordion-button fw-bold ' + collapsedClass + '" type="button" data-bs-toggle="collapse" data-bs-target="#' + cid + '" aria-expanded="' + expanded + '" aria-controls="' + cid + '">' +
                s.title +
              '</button>' +
            '</h2>' +
            '<div id="' + cid + '" class="accordion-collapse collapse ' + showClass + '" aria-labelledby="' + hid + '" data-bs-parent="#sigAccordion">' +
              '<div class="accordion-body bg-white">' +
                '<div class="row g-4 align-items-center mb-4">' +
                  '<div class="col-12 col-lg-4">' +
                    '<h6 class="fw-bold text-primary mb-2">Research Areas</h6>' +
                    '<p class="text-muted small mb-0">' + s.areas + '</p>' +
                  '</div>' +
                  '<div class="col-12 col-lg-4 text-center">' +
                    '<img src="' + s.convener.img + '" alt="' + s.convener.name + '" class="img-thumbnail mb-2" style="width: 150px; height: 150px; object-fit: cover;">' +
                    '<div class="fw-bold small">' + s.convener.name + '</div>' +
                  '</div>' +
                  (s.banner ? '<div class="col-12 col-lg-4"><img src="' + s.banner + '" alt="' + s.title + '" class="img-fluid rounded shadow-sm"></div>' : '') +
                '</div>' +
                '<h6 class="fw-bold border-bottom border-primary pb-2 mb-3">Team Members</h6>' +
                '<div class="row g-3 align-items-start">' + membersHtml + '</div>' +
              '</div>' +
            '</div>' +
          '</div>'
        );
      }).join("");
    })();
  </script>
</body>

</html>
