<?php
$currentPage = strtolower(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$aliases = ['m-tech-coordinators-desk.php'=>'m-tech-about.php','m-tech-faculty.php'=>'m-tech-about.php','m-tech-academic.php'=>'m-tech-about.php','m-tech-research-dev.php'=>'m-tech-about.php','m-tech-industry.php'=>'m-tech-about.php','m-tech-activitie.php'=>'m-tech-about.php','m-tech-alumini.php'=>'m-tech-about.php','computer-phd.php'=>'phd-Coordinators-desk.php','phd-scholar-detail.php'=>'phd-Coordinators-desk.php'];
$activePage = $currentPage;
$groups = [
 'people'=>['People',[['faculty.php','Faculty Profile'],['professor-of-practice.php','Professor of Practice'],['admin-staff-profile.php','Admin Staff Profile'],['staff-sat-index.php','Staff Satisfaction Index']]],
 'academics'=>['Academics',[['academic-coordinators-desk.php','Academic Coordinator Desk'],['B-tech-comp.php','B.Tech Computer Engineering'],['m-tech-about.php','M.Tech Computer Engineering'],['phd-Coordinators-desk.php','Ph.D.'],['co-teaching.php','Co-Teaching'],['infrastructure.php','Infrastructure']]],
 'research'=>['Research',[['research-area-sigs.php','Research Areas &amp; SIGs'],['publication.php','Publication'],['intellectual-property-rights.php','Intellectual Property Rights'],['research-funding.php','Research Funding'],['consultancy-sponsored-projects.php','Consultancy/Sponsored Projects']]],
 'student'=>['Student Corner',[['syllabus.php','Syllabus'],['timetable-examinations.php','Examination Timetables'],['timetable.php','Timetable'],['academic-calender.php','Academic Calendar'],['stud-sat-index.php','Student Satisfaction Index']]],
 'industry'=>['Industry Interaction',[['iii-coordinator.php','III Coordinator'],['placements.php','Placements'],['top-placement.php','Top Placements'],['internships.php','Internships'],['mou.php','Industry Association'],['industrial.php','Industrial Visits'],['alumni.php','Alumni']]],
 'fdw'=>['Faculty Development &amp; Welfare',[['fdw-coordinators-desk.php','Coordinator Desk'],['fdp-attended.php','FDPs Attended'],['fdp-organized.php','FDPs Organized'],['staff-sat-index.php','Staff Satisfaction Index']]],
 'achievements'=>['Achievements',[['faculty-awards.php','Faculty Achievements'],['sdw-awards.php','Student Awards'],['sdw-student-achievements.php','Student Achievements']]],
 'sdw'=>['Student Development &amp; Welfare',[['sdw-coordinators-desk.php','Coordinator Desk'],['sdw-chapters.php','Professional Student Chapters'],['sdw-higher-studies.php','Higher Studies'],['sdw-student-activities.php','Co-Curricular Activities'],['sdw-extra-curricular-activities.php','Extra-Curricular Activities'],['sdw-isr-nss-cell.php','NSS-ISR Cell'],['sdw-student-welfare.php','Student Welfare'],['sdw-magazines.php','Magazines']]],
 'about'=>['About Us',[['about.php','About Department'],['hod-desk.php','HOD Desk'],['bos.php','Board of Studies'],['dab.php','Department Advisory Board']]],
 'mtech'=>['M.Tech Computer Engineering',[['m-tech-Coordinators-desk.php','Coordinator Desk'],['m-tech-about.php','About M.Tech Computer'],['m-tech-faculty.php','Faculty &amp; Staff'],['m-tech-academic.php','Academics'],['m-tech-research-dev.php','Research And Development'],['m-tech-industry.php','Industry Institute Interaction'],['m-tech-activitie.php','Activities'],['m-tech-alumini.php','Alumni']]],
];
$section = strtolower(trim($sidebarSection ?? ''));
if (isset($groups[$section])):
 [$heading,$items]=$groups[$section]; ?>
<div class="card shadow-sm border-0 mb-4 overflow-hidden"><h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2"><i class="fa-solid fa-compass"></i> <b><?= $heading ?></b></h6><div class="list-group list-group-flush">
<?php foreach($items as [$href,$label]): $active=strtolower($href)===$activePage; ?><a href="<?= htmlspecialchars($href,ENT_QUOTES,'UTF-8') ?>" class="list-group-item list-group-item-action<?= $active?' active':'' ?>"<?= $active?' aria-current="page"':'' ?>><i class="fa-solid fa-angle-right me-2"></i><?= $label ?></a>
<?php endforeach; ?></div></div>
<?php endif; ?>