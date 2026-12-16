<?php
$currentPage = strtolower(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$section = html_entity_decode(strtolower(trim($sidebarSection ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
if ($section === 'placement and internships') $section = 'placement & internships';
$groups = [
 'about us'=>['About Us',[['about-department.php','About Department'],['hod-desk.php','HOD Desk'],['bos.php','Board of Studies']]],
 'people'=>['People',[['faculty.php','Faculty Profile'],['admin-staff.php','Admin Staff Profile']]],
 'academics'=>['Academics',[['academic-coordinator.php','Academic Coordinator'],['academic-result.php','Academic Results'],['co-teaching-programs-with-industry.php','Co-teaching with Industry'],['syllabus.php','Syllabus'],['academic-calender.php','Academic Calendar'],['student-satisfaction-index.php','Student Satisfaction Index'],['staff-satisfaction-index.php','Staff Satisfaction Index']]],
 'research'=>['Research',[['research-coordinator.php','Research Coordinator'],['research-publication.php','Research Publications'],['patents-copyright.php','Patents &amp; Copyrights'],['sponsored-project.php','Sponsored Projects'],['specialized-labs.php','Specialized Labs'],['research-activities.php','Research Activities'],['funds-received.php','Funds Received'],['products-developed.php','Products Developed']]],
 'student corner'=>['Student Corner',[['student-development-welfare.php','Student Development &amp; Welfare'],['student-association.php','Association'],['student-chapter.php','Student Chapter'],['student-activities.php','Student Activities'],['student-achievements.php','Student Achievements'],['student-satisfaction-index.php','Student Satisfaction Index']]],
 'fdw'=>['Faculty Development &amp; Welfare',[['fdw-coordinator-desk.php','Coordinator Desk'],['fdp-organised.php','FDP Organised']]],
 'placement & internships'=>['Placement &amp; Internships',[['iii-coordinator.php','III Coordinator'],['placement.php','Placement'],['internship.php','Internship']]],
];
if (isset($groups[$section])): [$heading,$items]=$groups[$section]; ?>
<div class="card department-sidebar-card mb-4 overflow-hidden"><h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0"><b><?= $heading ?></b></h6><div class="list-group list-group-flush">
<?php foreach($items as [$href,$label]): $active=strtolower($href)===$currentPage; ?><a href="<?= htmlspecialchars($href,ENT_QUOTES,'UTF-8') ?>" class="list-group-item list-group-item-action<?= $active?' active':'' ?>"<?= $active?' aria-current="page"':'' ?>><i class="fa-solid fa-angle-right me-2"></i><?= $label ?></a>
<?php endforeach; ?></div></div>
<?php endif; ?>
