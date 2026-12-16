<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title>Administrative Staff | Computer Engineering Dept. | PCCOE Pune</title>
  <meta name="description"
    content="Meet the dedicated administrative and technical support staff of the Computer Engineering department at PCCOE Pune. Find profiles for our lab assistants and admin team.">
  <meta name="keywords"
    content="PCCOE admin staff, computer engineering admin staff Pune, PCCOE lab assistant, non-teaching staff PCCOE, Pimpri Chinchwad College of Engineering staff, technical support staff, computer lab in-charge, administrative team PCCOE, computer department contacts, PCCOE non-academic staff">
  <meta name="author" content="PCCOE Department of Computer Engineering">

  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Administrative Staff | Computer Engineering Dept. | PCCOE Pune">
  <meta property="og:description"
    content="Meet the dedicated administrative and technical support staff of the Computer Engineering department at PCCOE Pune. Find profiles for our lab assistants and admin team.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://computer.pccoepune.com/admin-staff-profile.html">
  <meta property="og:image"
    content="https://computer.pccoepune.com/assets/images/PCCoE-LOGO/pccoe-logo.webp">

  <!-- Favicon -->
  <link href="https://computer.pccoepune.com/assets/images/fav/favicon-32x32.png" rel="icon" sizes="32x32" type="image/png" />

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

  <!-- Core Design System Stylesheet -->
  
  <!-- Shared Design System & Component Styles (assets/css/style.css) -->
  <link rel="stylesheet" href="../assets/css/style.css?v=20261216-rwd">
</head>

<body>

  <!-- ==========================================================================
       1. TOP UTILITY STRIP (Contacts, Socials, Direct Admissions & Accessibility)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-header.php'; ?>


  <!-- ==========================================================================
       4. PAGE HEADER BANNER (Breadcrumb & Title)
       ========================================================================== -->
  
  <!-- Page Header Banner: Breadcrumbs, Page Title & Subtitle (styled in assets/css/style.css) -->
  <section class="page-header-banner" aria-label="Page Title & Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="./"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>People</span>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="current-page">Admin Staff Profile</span>
      </nav>
      <h1 class="page-title">Administrative &amp; Technical Staff</h1>
      <p class="page-subtitle">
        Meet the dedicated administrative, technical, and laboratory support team powering daily operations and computing labs in the Department of Computer Engineering at PCCOE Pune.
      </p>
    </div>
  </section>

  <!-- ==========================================================================
       5. MAIN CONTENT WITH SIDEBAR (Bootstrap 5 Grid System)
       ========================================================================== -->
  
  <!-- Main Page Content Container (Bootstrap 5 Grid) -->
  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <!-- Left Sidebar: People Navigation & PCCOE Virtual Tour Video (col-lg-3 col-md-4) -->
      <aside class="col-12 col-lg-3 col-md-4" aria-label="People Directory Navigation">
        <div>

          <?php $sidebarSection = 'people'; require __DIR__ . '/partials/sidebar.php'; ?>

          <!-- PCCOE Virtual Tour Video Card -->
          <?php require __DIR__ . '/partials/video-card.php'; ?>

        </div>
      </aside>

      <!-- Right Main Content Area (col-lg-9 col-md-8) -->
      <div class="col-12 col-lg-9 col-md-8">

        <!-- Section Header Card -->
        <div class="content-block-card mb-4">
          <div class="block-header">
            <h2 class="block-header-title">
              <i class="fa-solid fa-id-badge"></i> Admin Staff Profile
            </h2>
            <span class="block-badge">19 Staff Members</span>
          </div>
          <div class="block-body">
            <!-- Search Input -->
            <div class="input-group mb-3">
              <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-magnifying-glass"></i>
              </span>
              <input type="text" class="form-control border-start-0" id="myinput"
                placeholder="Search Admin Staff by Name, Designation, or Qualification..." autocomplete="off">
              <button class="btn btn-outline-secondary" type="button" id="clearAdminSearch" style="display:none;"
                aria-label="Clear search">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>

            <!-- Filter Pills & Controls -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
              <div class="d-flex flex-wrap gap-2" id="adminCategoryPills">
                <button type="button" class="btn btn-sm btn-primary active" data-role="all">All (19)</button>
                <button type="button" class="btn btn-sm btn-outline-primary" data-role="admin">Admin &amp; Technical (2)</button>
                <button type="button" class="btn btn-sm btn-outline-primary" data-role="lab">Lab Assistant (13)</button>
                <button type="button" class="btn btn-sm btn-outline-primary" data-role="support">Support Staff (4)</button>
              </div>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="expandAllAdminBtn">
                  <i class="fa-solid fa-angles-down me-1"></i> Expand All
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="collapseAllAdminBtn">
                  <i class="fa-solid fa-angles-up me-1"></i> Collapse All
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Count Indicator -->
        <div class="text-muted small fw-semibold mb-3" id="adminCountLabel">
          Showing <span class="text-primary fw-bold">19</span> of 19 Staff Members
        </div>

        <!-- Not Found Empty State -->
        <div class="alert alert-warning text-center py-4" id="para" style="display:none;" role="status">
          <i class="fa-solid fa-user-slash fs-3 mb-2 d-block"></i>
          <strong>No matching staff member found.</strong>
          <div class="mt-2">
            <button type="button" class="btn btn-sm btn-outline-dark" id="resetAdminFilterBtn">Reset Search</button>
          </div>
        </div>

        <!-- Admin Staff Accordion Container -->
        <div class="faculty-accordion-container" id="accordionExample"></div>

      </div>
    </div>
  </main>

  <!-- ==========================================================================
       6. MASTER FOOTER (Bootstrap 5 Grid)
       ========================================================================== -->
  
  <?php require __DIR__ . '/partials/site-footer.php'; ?>


  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <!-- JavaScript -->
  
  <script src="../assets/js/main.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const adminStaffList = [
        {
          id: 1,
          name: "Mr. Sampat M. Jadhav",
          designation: "Sr. Clerk",
          category: "admin",
          qualification: "BA",
          experience: "18 Years",
          email: "sampat.jadhav@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mr.Sampat%20Jadhav.jpg"
        },
        {
          id: 2,
          name: "Mrs. Mangal Nawale",
          designation: "Technical Assistant",
          category: "admin",
          qualification: "Diploma in Industrial Electronics",
          experience: "25 Years",
          email: "mangal.nawale@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mangal%20Nawale.jpg"
        },
        {
          id: 3,
          name: "Mrs. Swapnali Wagh",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "Diploma in Computer Technology",
          experience: "18 Years",
          email: "swapnali.wagh@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/swapnali.jpg"
        },
        {
          id: 4,
          name: "Mrs. Manisha Kokane",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "Diploma in Computer Technology",
          experience: "16 Years",
          email: "manisha.kokane@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mrs.%20Manisha%20Kokane.jpg"
        },
        {
          id: 5,
          name: "Mr. Rajendra Chaudhari",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "B.Sc. Electronics",
          experience: "14.5 Years in PCCOE, Other - 3 Years",
          email: "rajendra.chaudhari@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mr.%20Rajendra%20Chaudhari%20(1).png"
        },
        {
          id: 6,
          name: "Mrs. Snehal Pohokar",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "Diploma in Computer Engineering",
          experience: "PCCOE - 12 Years, Other - 4 Years",
          email: "snehal.pohokar@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mrs.%20Snehal%20Pohokar.jpg"
        },
        {
          id: 7,
          name: "Mr. Sagar Joshi",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "M.Sc Computer Science",
          experience: "PCCOE - 4 Years, Other - 3 Years",
          email: "sagar.joshi@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/SagarJ.jpg"
        },
        {
          id: 8,
          name: "Mr. Prathamesh A. Waikar",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "B.Voc Software Development",
          experience: "3 Years",
          email: "prathamesh.waikar@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Prathamesh%20Waikar.jpg"
        },
        {
          id: 9,
          name: "Mr. Minesh S. Suryawanshi",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "BBA(CA)",
          experience: "3 Years",
          email: "minesh.suryawanshi@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mr.Minesh%20Suryawanshi.png"
        },
        {
          id: 10,
          name: "Mrs. Pooja Kute",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "Diploma in Computer Engineering",
          experience: "3 Years",
          email: "pooja.kute@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Ms.Pooja%20Kute.jpg"
        },
        {
          id: 11,
          name: "Mr. Sachin Gadade",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "BBA(CA)",
          experience: "2.5 Years",
          email: "sachin.gadade@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Sachin%20Gadade.jpg"
        },
        {
          id: 12,
          name: "Ms. Rajkamal Thete",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "B.E in Civil Engineering",
          experience: "2.5 Years",
          email: "rajkamal.thete@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/rajkamal_thete.jpg"
        },
        {
          id: 13,
          name: "Mrs. Pratiksha Hinge",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "Diploma in Mechanical Engineering, Bachelor in Arts",
          experience: "2.5 Years",
          email: "pratiksha.khengare@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mrs.Pratiksha%20Hinge.jpg"
        },
        {
          id: 14,
          name: "Mr. Gunwant Bendale",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "Diploma in Mechanical Engg.",
          experience: "11.5 Years",
          email: "gunwant.bendale@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mr.Gunwant%20bendale.jpg"
        },
        {
          id: 15,
          name: "Ms. Apurva Divekar",
          designation: "Lab Assistant",
          category: "lab",
          qualification: "B.Sc Computer Science",
          experience: "3 Months",
          email: "apurva.divekar@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Ms.Apurva%20Divekar.jpg"
        },
        {
          id: 16,
          name: "Mr. Sagar H. Tamore",
          designation: "Peon",
          category: "support",
          qualification: "Diploma (Computer Engineering).",
          experience: "19 Years",
          email: "sagar.tamore@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Sagar%20Tamore.jpg"
        },
        {
          id: 17,
          name: "Mr. Devendra Kurwar",
          designation: "Peon",
          category: "support",
          qualification: "HSC",
          experience: "17 Years",
          email: "devendra.kurwar@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mr.Devendra%20Kurwar.JPG"
        },
        {
          id: 18,
          name: "Mr. Ajit Landge",
          designation: "Peon",
          category: "support",
          qualification: "BA",
          experience: "13 Years",
          email: "ajit.landge@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/Mr.Ajit%20Landge.jpg"
        },
        {
          id: 19,
          name: "Mr. Shivdatta Kalbhor",
          designation: "Peon",
          category: "support",
          qualification: "B.Com",
          experience: "3 Years",
          email: "shivdatta.kalbhor@pccoepune.org",
          image: "https://computer.pccoepune.com/assets/images/admin-staff/shivdatta-kalbhor.jpg"
        }
      ];

      const accordionContainer = document.getElementById('accordionExample');
      const searchInput = document.getElementById('myinput');
      const clearBtn = document.getElementById('clearAdminSearch');
      const notFoundEl = document.getElementById('para');
      const countLabel = document.getElementById('adminCountLabel');
      const categoryPills = document.querySelectorAll('#adminCategoryPills button');
      const expandAllBtn = document.getElementById('expandAllAdminBtn');
      const collapseAllBtn = document.getElementById('collapseAllAdminBtn');
      const resetFilterBtn = document.getElementById('resetAdminFilterBtn');

      let activeRole = 'all';
      let searchText = '';

      function renderStaffList(list) {
        accordionContainer.innerHTML = '';
        if (list.length === 0) {
          notFoundEl.style.display = 'block';
          countLabel.innerHTML = 'Showing <span class="text-primary fw-bold">0</span> of 19 Staff Members';
          return;
        }
        notFoundEl.style.display = 'none';
        countLabel.innerHTML = `Showing <span class="text-primary fw-bold">${list.length}</span> of ${adminStaffList.length} Staff Members`;

        list.forEach((staff, idx) => {
          const item = document.createElement('div');
          item.className = 'faculty-accordion-item' + (idx === 0 && searchText === '' ? ' open' : '');
          const badgeClass = staff.category === 'admin' ? 'leadership' : (staff.category === 'support' ? 'ta' : '');
          item.innerHTML = `
            <button class="faculty-accordion-header" type="button" aria-expanded="${idx === 0 && searchText === '' ? 'true' : 'false'}" aria-controls="collapseAdmin${staff.id}">
              <div class="faculty-header-left">
                <img src="${staff.image}" alt="${staff.name}" class="faculty-thumb-img" loading="lazy">
                <div class="faculty-header-title">
                  <span>${staff.name}</span>
                  <span class="faculty-header-badge ${badgeClass}">${staff.designation}</span>
                </div>
              </div>
              <i class="fa-solid fa-chevron-down faculty-header-chevron"></i>
            </button>
            <div class="faculty-accordion-body" id="collapseAdmin${staff.id}">
              <div class="faculty-profile-split">
                <article class="faculty-card profile-card">
                  <div class="profile-photo-wrap">
                    <img src="${staff.image}" alt="${staff.name}" class="profile-photo" loading="lazy">
                  </div>
                  <h3 class="faculty-card-name">${staff.name}</h3>
                  <p class="faculty-card-desig">${staff.designation}</p>
                </article>
                <div class="table-responsive">
                  <table class="faculty-detail-table">
                    <tbody>
                      <tr>
                        <th scope="row">Designation</th>
                        <td>${staff.designation}</td>
                      </tr>
                      <tr>
                        <th scope="row">Qualification</th>
                        <td>${staff.qualification}</td>
                      </tr>
                      <tr>
                        <th scope="row">Experience</th>
                        <td>${staff.experience}</td>
                      </tr>
                      <tr>
                        <th scope="row">Email ID</th>
                        <td><a href="mailto:${staff.email}">${staff.email}</a></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          `;

          const btn = item.querySelector('.faculty-accordion-header');
          btn.addEventListener('click', () => {
            const isOpen = item.classList.toggle('open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
          });

          accordionContainer.appendChild(item);
        });
      }

      function applyFilters() {
        const filtered = adminStaffList.filter(staff => {
          const matchesRole = activeRole === 'all' || staff.category === activeRole;
          const matchesText =
            searchText === '' ||
            staff.name.toLowerCase().includes(searchText) ||
            staff.designation.toLowerCase().includes(searchText) ||
            staff.qualification.toLowerCase().includes(searchText) ||
            staff.email.toLowerCase().includes(searchText);
          return matchesRole && matchesText;
        });
        renderStaffList(filtered);
      }

      searchInput.addEventListener('input', (e) => {
        searchText = e.target.value.toLowerCase().trim();
        clearBtn.style.display = searchText ? 'inline-block' : 'none';
        applyFilters();
      });

      clearBtn.addEventListener('click', () => {
        searchInput.value = '';
        searchText = '';
        clearBtn.style.display = 'none';
        searchInput.focus();
        applyFilters();
      });

      categoryPills.forEach(pill => {
        pill.addEventListener('click', () => {
          categoryPills.forEach(p => {
            p.classList.remove('active', 'btn-primary');
            p.classList.add('btn-outline-primary');
          });
          pill.classList.add('active', 'btn-primary');
          pill.classList.remove('btn-outline-primary');
          activeRole = pill.dataset.role;
          applyFilters();
        });
      });

      if (expandAllBtn) {
        expandAllBtn.addEventListener('click', () => {
          document.querySelectorAll('#accordionExample .faculty-accordion-item').forEach(item => {
            item.classList.add('open');
            const btn = item.querySelector('.faculty-accordion-header');
            if (btn) btn.setAttribute('aria-expanded', 'true');
          });
        });
      }

      if (collapseAllBtn) {
        collapseAllBtn.addEventListener('click', () => {
          document.querySelectorAll('#accordionExample .faculty-accordion-item').forEach(item => {
            item.classList.remove('open');
            const btn = item.querySelector('.faculty-accordion-header');
            if (btn) btn.setAttribute('aria-expanded', 'false');
          });
        });
      }

      if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', () => {
          searchInput.value = '';
          searchText = '';
          clearBtn.style.display = 'none';
          activeRole = 'all';
          categoryPills.forEach((p, i) => {
            p.classList.toggle('active', i === 0);
            p.classList.toggle('btn-primary', i === 0);
            p.classList.toggle('btn-outline-primary', i !== 0);
          });
          applyFilters();
        });
      }

      applyFilters();
    });
  </script>
</body>

</html>
