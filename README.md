# PCCOE Department of Computer Engineering Portal

An institutional web portal for the **Department of Computer Engineering**, Pimpri Chinchwad College of Engineering (PCCOE), Pune (An Autonomous Institute Permanently Affiliated to SPPU, Approved by AICTE, Accredited with 'A++' Grade by NAAC, NBA Accredited).

---

## 🌟 Overview & Highlights

This project revitalizes and modernizes the Computer Engineering Department website while strictly adhering to the official PCCOE emblem brand identity, high readability standards, and responsive accessibility.

### Key Features
- **Authentic Brand Identity**: Curated institutional color palette based directly on the PCCOE crest (Cerulean Cyan `#1eafe7`, Deep Ocean Navy `#035a91` / `#073860`, Warm Amber Gold `#f59e0b`, and Crisp White `#ffffff`).
- **Institutional Header**: Clean top accreditation strip (NBA, NAAC A++, Autonomous status), official PCCOE & PCET bilingual logos, dynamic department title banner, and desktop + mobile navigation drawers.
- **Hero Slider & Live Announcements**: Responsive banner carousel showcasing department achievements, research milestones, accompanied by a dynamic live notices ticker.
- **Academic Highlights & Metrics**: Modern metric cards displaying intake, accredited status, research publications, and placement stats.
- **Programs & Faculty**: Clear overview of B.Tech & M.Tech Computer Engineering programs, faculty leadership profiles, and department vision/mission.
- **Student Achievements & Research**: Showcases student project innovations, patents, MoUs, and hackathon wins.
- **Authentic Compact Footer**: Faithful 4-column compact footer (~180px height) matching the original site specifications:
  - Column 1: Live visitor counter widget and direct contact info (address, official email, phone).
  - Column 2: Quick links (`Home`, `About PCCOE`, `About PCET`, `Contact us`).
  - Column 3: Regulatory links (`Important Links`, `SPPU`, `AICTE`, `NBA Documents`).
  - Column 4: Location pin title with compact Google Maps embed.
  - Slim dark copyright bar (`#092138`) with PCCOE and Digital Marketing Team credits.

---

## 📁 Project Structure

```
PCCOE-Computer-Dept/
├── index.html                           # Main portal homepage
├── base.html                            # Master canonical layout template (Header & Footer)
├── about.html                           # About Department & PEOs/POs/PSOs with collapsible accordions
├── hod-desk.html                        # HOD Desk & Dr. Sonali D. Patil address
├── bos.html                             # Board of Studies (BOS) with search & 11 MoM PDF cards
├── dab.html                             # Department Advisory Board (DAB) with dynamic search
├── co-teaching.html                     # Industry-led teaching sessions and yearly reports
├── infrastructure.html                  # Laboratories, research spaces, and library resources
├── m-tech-Coordinators-desk.html        # M.Tech Coordinator profile and program practices
├── m-tech-faculty.html                 # M.Tech faculty profiles and administrative staff
├── m-tech-academic.html                # M.Tech academics, facilities, and toppers
├── m-tech-research-dev.html            # M.Tech research, projects, and facilities
├── m-tech-industry.html                # M.Tech industry interaction and internships
├── iii-coordinator.html                # Industry–Institute Interaction Cell coordinator and activities
├── placements.html                     # Placement outcomes, salary packages, and testimonials
├── top-placement.html                  # Top placement highlights for the 2026 batch
├── internships.html                    # Internship highlights, achievements, and batch reports
├── mou.html                            # Industry partnerships and Memoranda of Understanding
├── industrial.html                     # Industrial visits and industry exposure
├── alumni.html                          # Alumni profiles, interactions, and testimonials
├── sdw-coordinators-desk.html           # Student Development & Welfare coordinator desk
├── sdw-chapters.html                    # Student chapters, officers, activities, and awards
├── sdw-higher-studies.html              # Graduate higher studies destinations
├── sdw-student-activities.html         # Co-curricular activities and chapter event records
├── sdw-extra-curricular-activities.html# Extra-curricular activities by academic year
├── sdw-isr-nss-cell.html               # NSS and ISR coordinators and initiatives
├── sdw-student-welfare.html            # Scholarships and student support programmes
├── sdw-magazines.html                  # Department and student chapter magazines
├── m-tech-activitie.html               # M.Tech events, workshops, and expert sessions
├── m-tech-alumini.html                 # M.Tech alumni profiles and testimonials
├── Computer-phd.html                   # Ph.D. research centre and supervisors
├── Phd-scholar-detail.html             # Registered and completed Ph.D. scholars
├── research-area-sigs.html             # Research areas, SIGs, and coordinator
├── publication.html                    # Research publications
├── intellectual-property-rights.html   # Patents and intellectual property
├── research-funding.html               # Externally funded research projects
├── consultancy-sponsored-projects.html # Industry consultancy and sponsored work
├── syllabus.html                       # B.Tech and M.Tech curriculum documents
├── timetable-examinations.html         # Current and archived examination schedules
├── timetable.html                      # Computer Engineering class timetables
├── academic-calender.html              # B.Tech and M.Tech academic calendars
├── stud-sat-index.html                 # Student satisfaction results
├── faculty.html                         # Faculty Directory with filterable grid, table view & bio modals
├── elements.html                        # Live UI Elements & Design System Showcase
├── partials/
│   ├── site-header.html              # Shared contact strip, brand header, and navigation
│   ├── site-footer.html              # Shared footer, search dialog, and back-to-top
│   └── video-card.html               # Shared PCCOE Virtual Tour sidebar video card
├── assets/
│   ├── css/
│   │   └── style.css                    # Modular design system, transitions & responsive tokens
│   ├── js/
│   │   └── main.js                      # Slider, transitions, search filters, and handlers
│   └── images/                          # Badges, faculty photos, slides, logos
├── SITE_ELEMENTS_PAGEWISE_DIRECTORY.md  # Comprehensive page-wise elements & classes directory
├── DEVELOPER_HANDOVER_GUIDE.md          # Architectural handover guide
├── README.md                            # Project documentation
└── .gitignore                           # Git ignore rules
```

---

## 🚀 Getting Started

The site remains build-free. Shared header, footer, and video card markup live in `partials/`, while `assets/js/site-components.js` loads `[data-pccoe-header]`, `[data-pccoe-footer]`, `[data-pccoe-video]`, and section navigation `[data-pccoe-sidebar]` on each page and marks the active link automatically. Edit those partials or `assets/css/style.css` to update the global shell once.

### Reusable UI Conventions (see `elements.html`)
- **Portrait Profile Card**: `.faculty-card.profile-card` (`.profile-photo-wrap`, `.profile-photo`, `.faculty-card-name`, `.faculty-card-desig`)
- **PDF Download Card**: `.pdf-card` (`.pdf-card-left`, `.pdf-icon`, `.pdf-info`, `.pdf-title`, `.pdf-meta`, `.pdf-download-btn`)
- **Image Sliders**: Bootstrap 5 `.carousel.slide` (`data-bs-ride="carousel"`) across internal pages; `.hero-slider` on `index.html`
- **Directory JS Helpers**: `window.PCCOE_UI.bindAccordion(...)` and `window.PCCOE_UI.bindSearchFilter(...)` in `assets/js/main.js`

Serve the folder with any standard static file server:

### Python 3
```bash
python -m http.server 3000
```
Then navigate to [http://localhost:3000](http://localhost:3000) in your browser.

### Node.js (via serve or npx)
```bash
npx serve .
```

---

## 🛠️ Tech Stack
- **Framework**: Bootstrap 5.3.3 (CDN - Grid System, Responsive Layouts, Cards, Tables, Form Controls)
- **HTML5**: Semantic tags, ARIA attributes, SEO meta tags.
- **CSS3**: Custom design tokens (CSS Variables), Flexbox, CSS Grid, media queries for all viewports.
- **Vanilla JavaScript**: Lightweight, dependency-free interactive logic (slider, ticker, modal dialogs, mobile drawer, smooth scroll).
- **Font Awesome 6**: Vector icons for crisp UI elements.

---

## 📝 License & Credits
- **Institution**: Pimpri Chinchwad College of Engineering (PCCOE), Pune.
- **Trust**: Pimpri Chinchwad Education Trust (PCET).
- **Developed by**: Digital Marketing Team, PCET.
