<?php
declare(strict_types=1);

function uhv_admin_models(): array
{
    $common=[
      'core_corevalue'=>['Core Values',[['name','Name','text'],['description','Description','textarea'],['icon','Icon','text'],['order','Sort Order','number']]],
      'core_valueexample'=>['Value Examples',[['core_value_id','Core Value ID','number'],['level','Level','text'],['text','Example','textarea']]],
      'core_newsupdate'=>['News Ticker',[['text','Text','text'],['icon_type','Icon Type','select',['update','event','voice','heart']],['link','Link','text'],['is_active','Active','checkbox'],['order','Sort Order','number']]],
      'core_contactmessage'=>['Contact Messages',[['name','Name','text'],['email','Email','text'],['subject','Subject','text'],['message','Message','textarea']]],
      'faculty_facultyprofile'=>['Faculty Profiles',[['name','Name','text'],['role','Role','text'],['philosophy','Values Philosophy','text'],['image','Image','image']]],
      'innovations_innovation'=>['Innovations',[['title','Title','text'],['slug','Slug','text'],['description','Description','textarea'],['short_description','Short Description','textarea'],['thumbnail','Thumbnail','image'],['innovation_type','Type','select',['app','website','tool','research']],['developed_by','Developed By','text'],['link','Project URL','text'],['is_featured','Featured','checkbox']]],
      'journals_journalentry'=>['Journal Entries',[['user_id','User ID','number'],['content','Entry','textarea'],['mood','Mood','select',['','happy','calm','thoughtful','grateful','challenged','confused']],['tags','Tags','text']]],
      'progress_userprogress'=>['User Progress',[['user_id','User ID','number'],['total_reflections','Reflections','number'],['total_logins','Logins','number'],['current_streak','Current Streak','number'],['longest_streak','Longest Streak','number'],['total_journal_entries','Journal Entries','number']]],
      'progress_loginstreak'=>['Login Streaks',[['user_id','User ID','number'],['date','Date','date'],['login_count','Login Count','number']]],
      'progress_reflectionstreak'=>['Reflection Streaks',[['user_id','User ID','number'],['date','Date','date'],['reflection_completed','Completed','checkbox']]],
      'quotes_quote'=>['Quotes',[['text','Quote','textarea'],['author','Author','text'],['category','Category','select',['integrity','responsibility','trust','respect','harmony','general']],['is_active','Active','checkbox']]],
      'reflections_reflectionscenario'=>['Reflection Scenarios',[['title','Title','text'],['scenario_text','Scenario','textarea'],['explanation','Explanation','textarea'],['related_value','Related Value','text'],['active_date','Active Date','date']]],
      'reflections_reflectionoption'=>['Reflection Options',[['scenario_id','Scenario ID','number'],['option_text','Option Text','textarea']]],
      'reflections_userresponse'=>['Reflection Responses',[['scenario_id','Scenario ID','number'],['selected_option_id','Selected Option ID','number'],['user_id','User ID (optional)','number']]],
      'resources_resource'=>['Resources',[['title','Title','text'],['description','Description','textarea'],['resource_type','Resource Type','select',['article','video','pdf','link']],['url','External URL','text'],['file','Uploaded File','file'],['category','Category','select',['integrity','responsibility','trust','respect','harmony','general']],['thumbnail','Thumbnail','image'],['is_featured','Featured','checkbox']]],
      'activities_activity'=>['Activities',[['title','Title','text'],['date','Date','date'],['value_practiced','Value Practiced','text'],['student_count','Student Count','number'],['description','Description','textarea'],['image','Cover Image','image']]],
      'activities_activityimage'=>['Activity Gallery Images',[['activity_id','Activity ID','number'],['image','Image','image'],['caption','Caption','text']]],
      'voices_studentvoice'=>['Student Voices',[['name_display','Display Name','text'],['content','Story','textarea'],['is_approved','Approved','checkbox'],['order','Sort Order','number'],['user_id','User ID (optional)','number']]],
      'voices_storymedia'=>['Student Voice Media',[['story_id','Story ID','number'],['file','Media File','file']]],
      'users_customuser'=>['User Accounts',[['username','Username','text'],['email','Email','text'],['first_name','First Name','text'],['last_name','Last Name','text'],['is_student','Student','checkbox'],['is_faculty','Faculty','checkbox'],['is_staff','Staff Admin','checkbox'],['is_active','Active','checkbox'],['password','Set New Password (leave blank to keep)','password']]],
    ];
    return $common;
}

function uhv_admin_route(string $path): void
{
    $user=require_staff();$models=uhv_admin_models();
    $model=(string)($_GET['model']??$_POST['model']??'');
    if(!isset($models[$model])){
        $totals=[];foreach($models as $table=>[$label])$totals[$table]=[(int)(db_one("SELECT COUNT(*) n FROM `{$table}`")['n']??0),$label];
        echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>UHV Admin</title><style>body{font:16px system-ui;background:#f4f7fb;color:#17324d;margin:0}.wrap{max-width:1100px;margin:40px auto;padding:24px}header{display:flex;justify-content:space-between;align-items:center}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px}.card{background:white;padding:20px;border-radius:14px;box-shadow:0 5px 18px #1231;color:inherit;text-decoration:none}.card:hover{transform:translateY(-2px)}small{color:#557}</style></head><body><main class="wrap"><header><div><h1>UHV Content Administration</h1><p>Signed in as '.e($user['username']).'</p></div><a href="/users/logout/">Log out</a></header><div class="grid">';foreach($totals as $table=>[$count,$label])echo '<a class="card" href="?model='.e($table).'"><strong>'.e($label).'</strong><p>'.(int)$count.' records</p></a>';echo '</div></main></body></html>';return;
    }
    [$label,$fields]=$models[$model];$fieldNames=array_column($fields,0);$id=(int)($_GET['id']??$_POST['id']??0);$record=$id?db_one("SELECT * FROM `{$model}` WHERE id=?",[$id]):null;
    if($id&&!$record){http_response_code(404);echo 'Record not found.';return;}
    if($_SERVER['REQUEST_METHOD']==='POST'){
        csrf_check();$action=(string)($_POST['admin_action']??'save');
        if($action==='delete'&&$id){uhv_admin_delete($model,$id);flash('Record deleted.');redirect_to('/admin/?model='.rawurlencode($model));}
        $values=[];
        foreach($fields as [$field,$fieldLabel,$type]){
            if($type==='checkbox'){$values[$field]=isset($_POST[$field])?1:0;continue;}
            if(in_array($type,['image','file'],true)){$old=(string)($record[$field]??'');$mimeExts=$type==='image'?['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp']:['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp','video/mp4'=>'mp4','video/webm'=>'webm'];$stored=isset($_FILES[$field])?upload_file($_FILES[$field],uhv_admin_upload_dir($model,$field),$mimeExts):null;$values[$field]=$stored??$old;continue;}
            if($field==='password')continue;
            $value=trim((string)($_POST[$field]??''));if($type==='number')$value=$value===''?0:(int)$value;if($field==='user_id'&&$value==='')$value=null;$values[$field]=$value;
        }
        if($model==='users_customuser'&&!empty($_POST['password']))$values['password']=password_hash((string)$_POST['password'],PASSWORD_DEFAULT);
        if(!$id){$nowFields=[];if(in_array($model,['core_newsupdate','core_contactmessage','innovations_innovation','journals_journalentry','progress_userprogress','quotes_quote','reflections_userresponse','resources_resource','voices_studentvoice'],true))$nowFields[]='created_at';if(in_array($model,['innovations_innovation','journals_journalentry','resources_resource'],true))$nowFields[]='updated_at';if($model==='progress_userprogress')$nowFields[]='updated_at';if($model==='users_customuser')$nowFields[]='date_joined';if($model==='voices_storymedia')$nowFields[]='uploaded_at';foreach($nowFields as $n)$values[$n]=date('Y-m-d H:i:s');}
        try{
            if($id){$sets=[];$params=[];foreach($values as $key=>$value){$sets[]='`'.$key.'`=?';$params[]=$value;}if(in_array($model,['innovations_innovation','journals_journalentry','resources_resource'],true))$sets[]='updated_at=NOW()';$params[]=$id;db_exec("UPDATE `{$model}` SET ".implode(',',$sets).' WHERE id=?',$params);}
            else{$cols=array_keys($values);$marks=array_fill(0,count($cols),'?');db_exec("INSERT INTO `{$model}` (`".implode('`,`',$cols)."`) VALUES (".implode(',',$marks).')',array_values($values));}
            flash('Changes saved.');redirect_to('/admin/?model='.rawurlencode($model));
        }catch(Throwable $e){error_log('Admin save failed: '.$e->getMessage());$record=array_merge($record??[],$values);$error='Could not save this record. Check required fields and unique values.';}
    }
    if(isset($_GET['edit'])&&$id)$record=db_one("SELECT * FROM `{$model}` WHERE id=?",[$id]);
    echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>'.e($label).' | UHV Admin</title><style>body{font:15px system-ui;background:#f4f7fb;color:#17324d;margin:0}.wrap{max-width:1180px;margin:35px auto;padding:22px}.panel{background:#fff;border-radius:14px;padding:22px;box-shadow:0 6px 22px #1231;margin:18px 0}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}label{display:block;font-weight:650;margin-bottom:7px}input,textarea,select{width:100%;box-sizing:border-box;padding:10px;border:1px solid #b9c8d5;border-radius:8px}textarea{min-height:110px}input[type=checkbox]{width:auto}button,.button{border:0;border-radius:8px;padding:10px 16px;background:#0879a7;color:white;cursor:pointer;text-decoration:none}table{border-collapse:collapse;width:100%;background:#fff}th,td{border-bottom:1px solid #e1e9ef;padding:9px;text-align:left;vertical-align:top}td.long{max-width:330px;overflow:hidden;text-overflow:ellipsis}nav{display:flex;gap:14px;align-items:center;flex-wrap:wrap}.danger{background:#a12d37}.muted{color:#678;font-size:13px}</style></head><body><main class="wrap"><nav><a href="/admin/">← Admin home</a><h1>'.e($label).'</h1><a class="button" href="?model='.e($model).'&amp;edit=1">Add record</a></nav>';
    if(!empty($error))echo '<p role="alert">'.e($error).'</p>';
    if(isset($_GET['edit'])||($id&&$_SERVER['REQUEST_METHOD']==='POST')){
        echo '<form class="panel" method="post" enctype="multipart/form-data"><input type="hidden" name="csrfmiddlewaretoken" value="'.e(csrf_token()).'"><input type="hidden" name="model" value="'.e($model).'"><input type="hidden" name="id" value="'.(int)$id.'"><div class="grid">';
        foreach($fields as $spec){[$field,$fieldLabel,$type]=$spec;$options=$spec[3]??[];if($field==='password'&&!$id)continue;$value=$record[$field]??'';$required=($field==='username'||$field==='title'||$field==='name'||$field==='content')?' required':'';echo '<div><label for="f_'.e($field).'">'.e($fieldLabel).'</label>';
          if($type==='textarea')echo '<textarea id="f_'.e($field).'" name="'.e($field).'"'.$required.'>'.e($value).'</textarea>';
          elseif($type==='checkbox')echo '<input type="checkbox" id="f_'.e($field).'" name="'.e($field).'" value="1"'.(!empty($value)?' checked':'').'>';
          elseif($type==='select'){echo '<select id="f_'.e($field).'" name="'.e($field).'">';foreach($options as $opt)echo '<option value="'.e($opt).'"'.((string)$value===(string)$opt?' selected':'').'>'.e($opt?:'—').'</option>';echo '</select>';}
          elseif(in_array($type,['image','file'],true))echo '<input type="file" id="f_'.e($field).'" name="'.e($field).'"'.($type==='image'?' accept="image/*"':' accept="image/*,video/*,application/pdf"').'><div class="muted">Current file: '.e((string)$value).'</div>';
          else echo '<input type="'.e($type).'" id="f_'.e($field).'" name="'.e($field).'" value="'.e((string)$value).'"'.$required.'>';
          echo '</div>';}
        if($model==='users_customuser'&&!$id)echo '<div><label for="new_password">Initial password</label><input type="password" id="new_password" name="password" required minlength="8"></div>';
        echo '</div><p><button type="submit" name="admin_action" value="save">Save</button></p></form>';
    }
    $rows=db_all("SELECT * FROM `{$model}` ORDER BY id DESC LIMIT 200");echo '<section class="panel"><table><thead><tr><th>ID</th><th>Record</th><th>Actions</th></tr></thead><tbody>';
    foreach($rows as $row){$summary=[];foreach(array_slice($fieldNames,0,3) as $col){$v=(string)($row[$col]??'');if($v!=='')$summary[]=$col.': '.mb_strimwidth($v,0,95,'…');}$summaryText=implode(' · ',$summary);echo '<tr><td>'.(int)$row['id'].'</td><td class="long">'.e($summaryText).'</td><td><a href="?model='.e($model).'&amp;edit=1&amp;id='.(int)$row['id'].'">Edit</a> <form method="post" style="display:inline" onsubmit="return confirm(\'Delete this record?\')"><input type="hidden" name="csrfmiddlewaretoken" value="'.e(csrf_token()).'"><input type="hidden" name="model" value="'.e($model).'"><input type="hidden" name="id" value="'.(int)$row['id'].'"><button class="danger" name="admin_action" value="delete">Delete</button></form></td></tr>';}
    echo '</tbody></table></section></main></body></html>';
}

function uhv_admin_upload_dir(string $model,string $field): string
{
    return match($model){'faculty_facultyprofile'=>'faculty','activities_activity'=>'activities','activities_activityimage'=>'activities/gallery','innovations_innovation'=>'innovations/thumbnails','resources_resource'=>$field==='thumbnail'?'resource_thumbnails':'resources','voices_storymedia'=>'story_media',default=>'admin_uploads'};
}

function uhv_admin_delete(string $model,int $id): void
{
    if($model==='activities_activity')db_exec('DELETE FROM activities_activityimage WHERE activity_id=?',[$id]);
    if($model==='reflections_reflectionscenario'){db_exec('DELETE FROM reflections_reflectionoption WHERE scenario_id=?',[$id]);db_exec('DELETE FROM reflections_userresponse WHERE scenario_id=?',[$id]);}
    if($model==='voices_studentvoice')db_exec('DELETE FROM voices_storymedia WHERE story_id=?',[$id]);
    if($model==='users_customuser'){
        foreach(['journals_journalentry','progress_loginstreak','progress_reflectionstreak','reflections_userresponse','voices_studentvoice'] as $table)db_exec("DELETE FROM `{$table}` WHERE user_id=?",[$id]);
        db_exec('DELETE FROM progress_userprogress WHERE user_id=?',[$id]);
    }
    db_exec("DELETE FROM `{$model}` WHERE id=?",[$id]);
}
