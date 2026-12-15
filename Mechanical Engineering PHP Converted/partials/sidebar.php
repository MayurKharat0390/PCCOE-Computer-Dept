<?php
$currentPage = strtolower(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$section = html_entity_decode(strtolower(trim($sidebarSection ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
$groups = [
 'about us'=>['About Us',[['hod-desk.php','HOD Desk'],['vision-mission.php','Vision &amp; Mission'],['program-outcome.php','Program Outcomes'],['bos.php','Board of Studies']]],
 'people'=>['People',[['faculty.php','Faculty Directory'],['staff.php','Staff'],['staff-satisfaction-survey.php','Staff Satisfaction Index']]],
 'academics'=>['Academics',[['ug.php','UG (B.Tech Mechanical)'],['me-design.php','M.Tech Design Engineering'],['me-computational.php','M.Tech Computational Mechanics'],['phd.php','Ph.D. Research Center'],['syllabus-ug.php','Undergraduate Syllabus'],['syllabus-pg.php','Postgraduate Syllabus']]],
 'research'=>['Research',[['research-team.php','Research Team'],['sig.php','Special Interest Groups'],['publication.php','Publications'],['ipr.php','Intellectual Property Rights'],['research-funding.php','Research Funding'],['consultancy.php','Consultancy'],['entrepreneurship.php','Entrepreneurship'],['book-publication.php','Book Publication'],['baby-conference.php','Baby Conference'],['young-researcher-conference.php','Young Researcher Conference']]],
];
if (isset($groups[$section])): [$heading,$items]=$groups[$section]; ?>
<div class="card shadow-sm border-0 mb-4 overflow-hidden"><h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0"><b><?= $heading ?></b></h6><div class="list-group list-group-flush">
<?php foreach($items as [$href,$label]): $active=strtolower($href)===$currentPage; ?><a href="<?= htmlspecialchars($href,ENT_QUOTES,'UTF-8') ?>" class="list-group-item list-group-item-action<?= $active?' active':'' ?>"<?= $active?' aria-current="page"':'' ?>><i class="fa-solid fa-angle-right me-2"></i><?= $label ?></a>
<?php endforeach; ?></div></div>
<?php endif; ?>