<?php
declare(strict_types=1);

function object_row(?array $row, array $imageFields = [], array $labels = []): ?object
{
    if (!$row) return null;
    $object=(object)$row;
    foreach($imageFields as $field=>$kind){
        $path=(string)($row[$field]??'');
        $object->{$field}=$path!==''?(object)['name'=>$path,'url'=>upload_url($path)]:null;
    }
    foreach($labels as $field=>$map)$object->{'get_'.$field.'_display'}=$map[$row[$field]??'']??($row[$field]??'');
    return $object;
}

function template_response(string $template,array $context=[],string $viewName='core:home'): void
{
    $context['view_name']=$viewName;
    $context['ticker_updates']=[];
    $context['daily_quote']=null;
    try{
        $context['ticker_updates']=array_map(fn($r)=>(object)$r,db_all('SELECT * FROM core_newsupdate WHERE is_active=1 ORDER BY `order`,created_at DESC LIMIT 8'));
        $context['daily_quote']=db_one('SELECT * FROM quotes_quote WHERE is_active=1 ORDER BY id DESC LIMIT 1');
        $context['visitor_count']=(int)(db_one('SELECT COALESCE(SUM(visit_count),0) n FROM core_sitevisitor')['n']??0);
    }catch(Throwable $e){error_log('UHV site context could not be loaded: '.$e->getMessage());$context['visitor_count']=0;}
    if(isset($context['daily_quote']))$context['daily_quote']=(object)$context['daily_quote'];
    if(!array_key_exists('daily_scenario',$context))$context['daily_scenario']=daily_scenario();
    echo render_template($template,$context);
}

function update_visitor_count(): void
{
    $ip=(string)($_SERVER['REMOTE_ADDR']??'');if($ip==='')return;
    try{db_exec('INSERT INTO core_sitevisitor (ip_address,last_visit,visit_count) VALUES (?,NOW(),1) ON DUPLICATE KEY UPDATE last_visit=NOW(),visit_count=visit_count+1',[$ip]);}catch(Throwable $e){error_log('Visitor counter update failed: '.$e->getMessage());}
}

function home_page(): void
{
    update_visitor_count();$featured=[];$faculties=[];$values=[];$scenario=null;
    try{$featured=array_map(fn($r)=>object_row($r,['thumbnail'=>'image'],['innovation_type'=>['app'=>'Mobile Application','website'=>'Website/Portal','tool'=>'Digital Tool','research'=>'Research Project']]),db_all('SELECT * FROM innovations_innovation WHERE is_featured=1 ORDER BY created_at DESC LIMIT 3'));$faculties=array_map(fn($r)=>object_row($r,['image'=>'image']),db_all('SELECT * FROM faculty_facultyprofile ORDER BY id'));$baseValues=db_all('SELECT * FROM core_corevalue ORDER BY `order`');foreach($baseValues as $value){$examples=db_all('SELECT level,text FROM core_valueexample WHERE core_value_id=?',[$value['id']]);$pairs=[];foreach($examples as $ex)$pairs[$ex['level']]=$ex['text'];$values[]=['name'=>$value['name'],'desc'=>$value['description'],'icon'=>$value['icon'],'examples'=>$pairs];}$scenario=daily_scenario();}catch(Throwable $e){error_log('Home data load failed: '.$e->getMessage());}
    if(!$values)$values=[['name'=>'Harmony in Self','desc'=>'Realizing the co-existence of the Self (I) and the Body, ensuring right understanding and feelings.','icon'=>'🧘','theme'=>'primary','examples'=>['Knowing'=>'Self-exploration.','Doing'=>'Right behavior.','Being'=>'Happiness.','Living'=>'Health.']],['name'=>'Harmony in Family','desc'=>'The basic unit of human interaction, where values like trust and respect are nurtured through right relationship.','icon'=>'🏡','theme'=>'accent','examples'=>['Trust'=>'Foundational value.','Respect'=>'Right evaluation.','Affection'=>'Kinship.','Gratitude'=>'Honoring efforts.']],['name'=>'Harmony in Society','desc'=>'Extending relationship from family to the entire society, aiming for an undivided human race.','icon'=>'🤝','theme'=>'violet','examples'=>['Trust'=>'Fearlessness.','Prosperity'=>'Right production.','Co-existence'=>'Universal system.','Work'=>'Service.']],['name'=>'Harmony in Nature','desc'=>'Living in harmony and co-existence with the animal, plant, and material worlds.','icon'=>'🌱','theme'=>'emerald','examples'=>['Restraint'=>'Cyclic usage.','Nurture'=>'Protection.','Balance'=>'Ecological health.','Unity'=>'Inseparable link.']]];
    template_response('core/home',['values'=>$values,'featured_innovations'=>$featured,'faculties'=>$faculties,'daily_scenario'=>$scenario]);
}

function daily_scenario(): ?object
{
    try{$today=date('Y-m-d');$row=db_one('SELECT * FROM reflections_reflectionscenario WHERE active_date=? LIMIT 1',[$today]);if(!$row){$rows=db_all('SELECT * FROM reflections_reflectionscenario ORDER BY id');if(!$rows)return null;$day=(int)date('z')+1;$row=$rows[$day%count($rows)];}$scenario=(object)$row;$scenario->options=array_map(fn($r)=>(object)$r,db_all('SELECT * FROM reflections_reflectionoption WHERE scenario_id=? ORDER BY id',[$row['id']]));return $scenario;}catch(Throwable $e){return null;}
}

function core_page(string $route): void
{
    if($route==='/uhv-cell/'){
        $objectives=['Develop and implement programs such as SIP, UHV-I, UHV-II, and Minor Degree in UHV as per institute policy.','Coordinate co-curricular programs like Faculty Mentor Program and Student Buddy Program.','Guide extracurricular activities aligned with human values.','Conduct training and orientation of faculty and staff in UHV and HVBE.','Organize value-based outreach programs for the community.','Regularly track, evaluate, and share progress with stakeholders.'];
        $members=[['sr'=>1,'role'=>'Chairperson','name'=>'Dr Govind N. Kulkarni','dept'=>'Director, PCCOE','image'=>'team/chairperson.png'],['sr'=>2,'role'=>'Convener','name'=>'Dr. Mrs. K. Rajeswari','dept'=>'Dean – Academics, PCCOE','image'=>'team/k_rajeswari.jpg'],['sr'=>3,'role'=>'Coordinator','name'=>'Ms Manjusha Devkule','dept'=>'Institute UHV Coordinator','image'=>'team/manjusha_devkule.png'],['sr'=>4,'role'=>'Faculty Representative','name'=>'Dr Mahesh Kolte','dept'=>'Professor - E&TC, Dean Library and Learning Resource Development','image'=>'team/mahesh_kolte.png'],['sr'=>'','role'=>'Faculty Representative','name'=>'Dr Sandeep Patil','dept'=>'Asst. Professor - AS&H','image'=>'team/sandeep_patil.png'],['sr'=>'','role'=>'Faculty Representative','name'=>'Mrs. Rakhi Pagar','dept'=>'Asst. Professor - IT','image'=>'team/rakhi_pagar.png'],['sr'=>'','role'=>'Faculty Representative','name'=>'Dr Mrs. Shraddha Ovale','dept'=>'Asst. Professor - Computer Engineering','image'=>'team/shraddha_ovale.png'],['sr'=>'','role'=>'Faculty Representative','name'=>'Dr. Varsha Pandagare','dept'=>'Asst. Professor - Computer Engineering (Reg.)','image'=>'team/varsha_pandagare.png'],['sr'=>'','role'=>'Faculty Representative','name'=>'Dr. Jayesh Chordiya','dept'=>'Asst. Professor - Mechanical Engineering','image'=>'team/jayesh_chordiya.png'],['sr'=>'','role'=>'Faculty Representative','name'=>'Ms. Vaishnavi Pujari','dept'=>'Asst. Professor - Computer Science and Engineering (AIML)','image'=>'team/vaishnavi_pujari.png'],['sr'=>'','role'=>'Faculty Representative','name'=>'Ms Pratima Kalokhe','dept'=>'Asst. Professor - Civil Engineering','image'=>'team/pratima_kalokhe.png'],['sr'=>5,'role'=>'Staff Representative','name'=>'Mr. Sanjeev Upendra Aboti','dept'=>'Registrar - Office','image'=>'team/sanjeev_aboti.png'],['sr'=>'','role'=>'Staff Representative','name'=>'Mr. Ganesh Borade','dept'=>'Campus Incharge']];
        foreach($members as &$member)$member['image']=$member['image']??'';unset($member);
        template_response('core/uhv_cell',['objectives'=>$objectives,'members'=>$members],'core:uhv_cell');return;
    }
    if($route==='/contact-us/'){
        $values=['name'=>(string)($_POST['name']??''),'email'=>(string)($_POST['email']??''),'subject'=>(string)($_POST['subject']??''),'message'=>(string)($_POST['message']??'')];$errors=[];
        if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();foreach(['name','email','subject','message'] as $field)if(trim($values[$field])==='')$errors[$field][]='This field is required.';if($values['email']!==''&&!filter_var($values['email'],FILTER_VALIDATE_EMAIL))$errors['email'][]='Enter a valid email address.';if(!$errors){try{db_exec('INSERT INTO core_contactmessage (name,email,subject,message,created_at) VALUES (?,?,?,?,NOW())',[$values['name'],$values['email'],$values['subject'],$values['message']]);$to=getenv('CONTACT_RECIPIENT_EMAIL')?:'';$body=$values['message']."\n\nFrom: ".$values['name'].' <'.$values['email'].'>';if($to!=='')send_configured_email($to,'[UHV Website] New Contact: '.$values['subject'],$body);flash('Thank you for reaching out! Your message has been sent successfully. 🌟');template_response('core/contact_success',[],'core:contact');return;}catch(Throwable $e){error_log('Contact form save failed: '.$e->getMessage());$errors['message'][]='We could not save your message. Please try again.';}}}
        $form=form_object($values,$errors);template_response('core/contact',['form'=>$form],'core:contact');return;
    }
    http_response_code(404);template_response('core/contact_success',[],'core:home');
}

function login_page(): void
{
    $errors=[];$values=['username'=>(string)($_POST['username']??'')];
    if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$user=db_one('SELECT * FROM users_customuser WHERE username=? AND is_active=1 LIMIT 1',[$values['username']]);if($user&&verify_django_password((string)($_POST['password']??''),(string)$user['password'])){if(str_starts_with((string)$user['password'],'pbkdf2_'))db_exec('UPDATE users_customuser SET password=? WHERE id=?',[password_hash((string)$_POST['password'],PASSWORD_DEFAULT),$user['id']]);login_user($user);$next=safe_return_path((string)($_SESSION['next']??'/'));redirect_to($next);}else{$errors['username'][]='Please enter a correct username and password.';}}
    $form=form_object($values,$errors);template_response('users/login',['form'=>$form],'users:login');
}

function signup_page(): void
{
    $values=['username'=>(string)($_POST['username']??''),'email'=>(string)($_POST['email']??''),'password1'=>'','password2'=>''];$errors=[];
    if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$pw=(string)($_POST['password1']??'');$pw2=(string)($_POST['password2']??'');if(strlen($values['username'])<3)$errors['username'][]='Use at least 3 characters.';if(!filter_var($values['email'],FILTER_VALIDATE_EMAIL))$errors['email'][]='Enter a valid email address.';if(strlen($pw)<8)$errors['password1'][]='Use at least 8 characters.';if($pw!==$pw2)$errors['password2'][]='The passwords do not match.';if(db_one('SELECT id FROM users_customuser WHERE username=? LIMIT 1',[$values['username']]))$errors['username'][]='That username is already taken.';if(!$errors){db_exec('INSERT INTO users_customuser (password,username,email,is_staff,is_superuser,is_active,date_joined,is_student,is_faculty,first_name,last_name) VALUES (?,?,?,0,0,1,NOW(),1,0,\'\',\'\')',[password_hash($pw,PASSWORD_DEFAULT),$values['username'],$values['email']]);$user=db_one('SELECT * FROM users_customuser WHERE username=?',[$values['username']]);login_user($user);redirect_to('/');}}
    $form=form_object($values,$errors,['password1'=>'At least 8 characters.']);template_response('users/signup',['form'=>$form],'users:signup');
}

function journal_page(string $path): void
{
    $user=require_login();
    if($path==='/journals/'&&$_SERVER['REQUEST_METHOD']==='GET'){$entries=array_map(fn($r)=>journal_object($r),db_all('SELECT * FROM journals_journalentry WHERE user_id=? ORDER BY created_at DESC',[$user['id']]));template_response('journals/list',['entries'=>$entries],'journals:list');return;}
    if($path==='/journals/create/'){$values=['content'=>(string)($_POST['content']??''),'mood'=>(string)($_POST['mood']??''),'tags'=>(string)($_POST['tags']??'')];$errors=[];if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();if(trim($values['content'])==='')$errors['content'][]='Write a journal entry before saving.';if(!$errors){db_exec('INSERT INTO journals_journalentry (content,created_at,updated_at,user_id,mood,tags) VALUES (?,NOW(),NOW(),?,?,?)',[$values['content'],$user['id'],$values['mood']?:null,$values['tags']]);db_exec('INSERT INTO progress_userprogress (user_id,created_at,updated_at) VALUES (?,NOW(),NOW()) ON DUPLICATE KEY UPDATE updated_at=NOW()',[$user['id']]);db_exec('UPDATE progress_userprogress SET total_journal_entries=(SELECT COUNT(*) FROM journals_journalentry WHERE user_id=?), updated_at=NOW() WHERE user_id=?',[$user['id'],$user['id']]);redirect_to('/journals/');}}$form=form_object($values,$errors);template_response('journals/create',['form'=>$form],'journals:create');return;}
    if(preg_match('~^/journals/(\d+)/$~',$path,$m)){$entry=db_one('SELECT * FROM journals_journalentry WHERE id=? AND user_id=?',[(int)$m[1],$user['id']]);if(!$entry){http_response_code(404);echo 'Journal entry not found.';return;}template_response('journals/detail',['entry'=>journal_object($entry)],'journals:detail');return;}
    http_response_code(404);echo 'Not found.';
}

function journal_object(array $row): object
{
    $moods=['happy'=>'😊 Happy','calm'=>'😌 Calm','thoughtful'=>'🤔 Thoughtful','grateful'=>'🙏 Grateful','challenged'=>'💪 Challenged','confused'=>'😕 Confused'];$obj=(object)$row;$obj->get_mood_display=$moods[$row['mood']??'']??'';$obj->get_tags_list=array_values(array_filter(array_map('trim',explode(',',(string)($row['tags']??'')))));return $obj;
}

function activity_page(string $path): void
{
    if($path==='/activities/'){$rows=db_all('SELECT * FROM activities_activity ORDER BY date DESC');$activities=[];foreach($rows as $r){$obj=object_row($r,['image'=>'image']);$obj->images=array_map(fn($i)=>object_row($i,['image'=>'image']),db_all('SELECT * FROM activities_activityimage WHERE activity_id=? ORDER BY id',[$r['id']]));$activities[]=$obj;}template_response('activities/list',['activities'=>$activities],'activities:list');return;}
    if(preg_match('~^/activities/(\d+)/$~',$path,$m)){$r=db_one('SELECT * FROM activities_activity WHERE id=?',[(int)$m[1]]);if(!$r){http_response_code(404);echo 'Activity not found.';return;}$activity=object_row($r,['image'=>'image']);$activity->images=array_map(fn($i)=>object_row($i,['image'=>'image']),db_all('SELECT * FROM activities_activityimage WHERE activity_id=? ORDER BY id',[$r['id']]));template_response('activities/detail',['activity'=>$activity],'activities:detail');return;}
    http_response_code(404);echo 'Not found.';
}

function resource_page(string $path): void
{
    if($path==='/resources/'){$category=(string)($_GET['category']??'all');$params=[];$sql='SELECT * FROM resources_resource';if($category!=='all'){$sql.=' WHERE category=?';$params[]=$category;}$sql.=' ORDER BY is_featured DESC,created_at DESC';$resources=array_map(fn($r)=>resource_object($r),db_all($sql,$params));$categories=[['all','All Resources'],['integrity','Integrity'],['responsibility','Responsibility'],['trust','Trust'],['respect','Respect'],['harmony','Harmony'],['general','General']];template_response('resources/list',['resources'=>$resources,'categories'=>$categories,'current_category'=>$category],'resources:list');return;}
    if(preg_match('~^/resources/(\d+)/$~',$path,$m)){$r=db_one('SELECT * FROM resources_resource WHERE id=?',[(int)$m[1]]);if(!$r){http_response_code(404);echo 'Resource not found.';return;}db_exec('UPDATE resources_resource SET views_count=views_count+1 WHERE id=?',[$r['id']]);$r['views_count']=(int)$r['views_count']+1;template_response('resources/detail',['resource'=>resource_object($r)],'resources:detail');return;}
    http_response_code(404);echo 'Not found.';
}

function resource_object(array $r): object
{
    $types=['article'=>'Article','video'=>'Video','pdf'=>'PDF Document','link'=>'External Link'];$cats=['integrity'=>'Integrity','responsibility'=>'Responsibility','trust'=>'Trust','respect'=>'Respect','harmony'=>'Harmony','general'=>'General'];$o=object_row($r,['thumbnail'=>'image'],['resource_type'=>$types,'category'=>$cats]);$o->file=!empty($r['file'])?(object)['name'=>$r['file'],'url'=>upload_url($r['file'])]:null;return $o;
}

function innovation_page(string $path): void
{
    if($path==='/innovations/'){$rows=db_all('SELECT * FROM innovations_innovation ORDER BY is_featured DESC,created_at DESC');$list=array_map(fn($r)=>innovation_object($r),$rows);template_response('innovations/list',['innovations'=>$list],'innovations:list');return;}
    if(preg_match('~^/innovations/([^/]+)/$~',$path,$m)){$r=db_one('SELECT * FROM innovations_innovation WHERE slug=?',[$m[1]]);if(!$r){http_response_code(404);echo 'Innovation not found.';return;}template_response('innovations/detail',['innovation'=>innovation_object($r)],'innovations:detail');return;}
    http_response_code(404);echo 'Not found.';
}

function innovation_object(array $r): object
{
    return object_row($r,['thumbnail'=>'image'],['innovation_type'=>['app'=>'Mobile Application','website'=>'Website/Portal','tool'=>'Digital Tool','research'=>'Research Project']]);
}

function faculty_page(): void
{
    $members=array_map(fn($r)=>object_row($r,['image'=>'image']),db_all('SELECT * FROM faculty_facultyprofile ORDER BY id'));template_response('faculty/list',['faculty_members'=>$members],'faculty:list');
}

function reflection_page(string $path): void
{
    if($path==='/reflections/daily/'){$scenario=daily_scenario();if(isset($_GET['debug']))template_response('reflections/debug',['scenario'=>$scenario],'reflections:daily_reflection');else template_response('reflections/daily_card',['scenario'=>$scenario],'reflections:daily_reflection');return;}
    if(preg_match('~^/reflections/submit/(\d+)/$~',$path,$m)&&$_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$scenarioRow=db_one('SELECT * FROM reflections_reflectionscenario WHERE id=?',[(int)$m[1]]);$option=db_one('SELECT * FROM reflections_reflectionoption WHERE id=? AND scenario_id=?',[(int)($_POST['option']??0),(int)$m[1]]);if(!$scenarioRow||!$option){http_response_code(400);echo 'That reflection option is invalid.';return;}$user=current_user();if($user){$already=db_one('SELECT id FROM reflections_userresponse WHERE user_id=? AND DATE(created_at)=CURDATE() LIMIT 1',[$user['id']]);if($already){template_response('reflections/already_completed',['scenario'=>(object)$scenarioRow,'message'=>"You've already reflected today!"],'reflections:daily_reflection');return;}}db_exec('INSERT INTO reflections_userresponse (created_at,scenario_id,selected_option_id,user_id) VALUES (NOW(),?,?,?)',[$scenarioRow['id'],$option['id'],$user['id']??null]);if($user){$today=date('Y-m-d');db_exec('INSERT INTO progress_reflectionstreak (date,reflection_completed,user_id) VALUES (?,1,?) ON DUPLICATE KEY UPDATE reflection_completed=1',[$today,$user['id']]);db_exec('INSERT INTO progress_userprogress (user_id,total_reflections,last_reflection_date,created_at,updated_at) VALUES (?,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE total_reflections=total_reflections+1,last_reflection_date=VALUES(last_reflection_date),updated_at=NOW()',[$user['id'],$today]);}$scenario=(object)$scenarioRow;$scenario->options=[];template_response('reflections/feedback',['scenario'=>$scenario,'selected_option'=>(object)$option],'reflections:daily_reflection');return;}
    http_response_code(404);echo 'Not found.';
}

function profile_page(): void
{
    $user=require_login();$progress=db_one('SELECT * FROM progress_userprogress WHERE user_id=?',[$user['id']]);if(!$progress)$progress=['total_reflections'=>0,'total_logins'=>0,'current_streak'=>0,'longest_streak'=>0,'total_journal_entries'=>0];$recentJ=array_map('journal_object',db_all('SELECT * FROM journals_journalentry WHERE user_id=? ORDER BY created_at DESC LIMIT 5',[$user['id']]));$recentR=db_all('SELECT r.*,s.title scenario_title,o.option_text FROM reflections_userresponse r LEFT JOIN reflections_reflectionscenario s ON s.id=r.scenario_id LEFT JOIN reflections_reflectionoption o ON o.id=r.selected_option_id WHERE r.user_id=? ORDER BY r.created_at DESC LIMIT 5',[$user['id']]);$ref=[];foreach($recentR as $r){$obj=(object)$r;$obj->scenario=(object)['title'=>$r['scenario_title']];$obj->selected_option=(object)['option_text'=>$r['option_text']];$ref[]=$obj;}template_response('users/profile',['progress'=>(object)$progress,'recent_journals'=>$recentJ,'recent_reflections'=>$ref],'users:profile');
}

function progress_page(): void
{
    $user=require_login();$progress=db_one('SELECT * FROM progress_userprogress WHERE user_id=?',[$user['id']]);if(!$progress)$progress=['total_reflections'=>0,'total_logins'=>0,'current_streak'=>0,'longest_streak'=>0,'total_journal_entries'=>0];$progress['total_reflections']=(int)(db_one('SELECT COUNT(*) n FROM reflections_userresponse WHERE user_id=?',[$user['id']])['n']??0);$progress['total_journal_entries']=(int)(db_one('SELECT COUNT(*) n FROM journals_journalentry WHERE user_id=?',[$user['id']])['n']??0);db_exec('INSERT INTO progress_userprogress (user_id,total_reflections,total_journal_entries,created_at,updated_at) VALUES (?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE total_reflections=VALUES(total_reflections),total_journal_entries=VALUES(total_journal_entries),updated_at=NOW()',[$user['id'],$progress['total_reflections'],$progress['total_journal_entries']]);$recent=db_all('SELECT * FROM progress_loginstreak WHERE user_id=? AND date>=DATE_SUB(CURDATE(),INTERVAL 30 DAY) ORDER BY date',[$user['id']]);template_response('progress/dashboard',['progress'=>(object)$progress,'recent_logins'=>array_map(fn($r)=>(object)$r,$recent)],'progress:dashboard');
}

function voice_page(): void
{
    $errors=[];$values=['name_display'=>(string)($_POST['name_display']??''),'content'=>(string)($_POST['content']??'')];
    if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();if(trim($values['name_display'])==='')$errors['name_display'][]='Please enter a display name.';if(mb_strlen(trim($values['content']))<10)$errors['content'][]='Please share a little more about your experience.';if(!$errors){$user=current_user();db_exec('INSERT INTO voices_studentvoice (name_display,content,is_approved,created_at,user_id,`order`) VALUES (?,?,0,NOW(),?,100)',[$values['name_display'],$values['content'],$user['id']??null]);$storyId=(int)db()->lastInsertId();foreach($_FILES['media']['tmp_name']??[] as $i=>$tmp){$file=['name'=>$_FILES['media']['name'][$i]??'','tmp_name'=>$tmp,'size'=>$_FILES['media']['size'][$i]??0,'error'=>$_FILES['media']['error'][$i]??UPLOAD_ERR_NO_FILE];$stored=upload_file($file,'story_media',['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp','video/mp4'=>'mp4','video/webm'=>'webm','video/quicktime'=>'mov']);if($stored)db_exec('INSERT INTO voices_storymedia (file,uploaded_at,story_id) VALUES (?,NOW(),?)',[$stored,$storyId]);}flash('Thank you for sharing your story. It will appear after review.');redirect_to('/voices/');}}
    $voices=[];foreach(db_all('SELECT * FROM voices_studentvoice WHERE is_approved=1 ORDER BY `order`,created_at DESC') as $r){$o=(object)$r;$o->media=array_map(function($m){$f=(object)['name'=>$m['file'],'url'=>upload_url($m['file'])];return (object)['file'=>$f,'is_image'=>(bool)preg_match('/\.(jpg|jpeg|png|gif|webp)$/i',$m['file'])];},db_all('SELECT * FROM voices_storymedia WHERE story_id=? ORDER BY id',[$r['id']]));$voices[]=$o;}$form=form_object($values,$errors);template_response('voices/list',['voices'=>$voices,'form'=>$form],'voices:list');
}

function admin_route(string $path): void
{
    require_once __DIR__ . '/admin.php';
    uhv_admin_route($path);
}
