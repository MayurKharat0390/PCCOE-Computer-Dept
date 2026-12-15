<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only\n"); }
if (!in_array('--confirm', $argv, true)) {
    fwrite(STDERR, "This imports existing Django UHV data into the configured MySQL database. Review .env, install the schema, then rerun with --confirm.\n");
    exit(2);
}
$sourcePath = getenv('DJANGO_SQLITE_PATH') ?: '';
if ($sourcePath === '' || !is_file($sourcePath)) throw new RuntimeException('Set DJANGO_SQLITE_PATH to the existing Django db.sqlite3 file.');
$sqlite = new PDO('sqlite:' . str_replace('\\', '/', $sourcePath), null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$sqlite->exec('PRAGMA query_only=ON');
$tables = [
    'users_customuser',
    'core_corevalue','core_valueexample','core_newsupdate','core_contactmessage','core_sitevisitor',
    'faculty_facultyprofile','innovations_innovation','journals_journalentry',
    'progress_userprogress','progress_loginstreak','progress_reflectionstreak','quotes_quote',
    'reflections_reflectionscenario','reflections_reflectionoption','reflections_userresponse',
    'resources_resource','activities_activity','activities_activityimage','voices_studentvoice','voices_storymedia',
];
$mysql=db();$mysql->beginTransaction();$totals=[];
try {
    foreach($tables as $table){
        $exists=$sqlite->query("SELECT 1 FROM sqlite_master WHERE type='table' AND name=".$sqlite->quote($table))->fetchColumn();
        if(!$exists){$totals[$table]=0;continue;}
        $columns=$sqlite->query('PRAGMA table_info(`'.$table.'`)')->fetchAll();
        $names=array_map(fn($c)=>(string)$c['name'],$columns);
        $quoted=implode(',',array_map(fn($c)=>'`'.$c.'`',$names));
        $marks=implode(',',array_fill(0,count($names),'?'));
        $updates=implode(',',array_map(fn($c)=>'`'.$c.'`=VALUES(`'.$c.'`) ',array_values(array_filter($names,fn($c)=>$c!=='id'))));
        $sql='INSERT INTO `'.$table.'` ('.$quoted.') VALUES ('.$marks.') ON DUPLICATE KEY UPDATE '.$updates;
        $insert=$mysql->prepare($sql);$select=$sqlite->query('SELECT '.$quoted.' FROM `'.$table.'`');$count=0;
        while($row=$select->fetch()){$insert->execute(array_values($row));$count++;}
        $totals[$table]=$count;
    }
    $mysql->commit();
} catch(Throwable $e) { if($mysql->inTransaction())$mysql->rollBack();throw $e; }
echo "Imported row counts (no record values printed):\n";
foreach($totals as $table=>$count)echo str_pad($table,38).$count."\n";
echo "Import completed. Existing MySQL rows with matching primary keys were updated.\n";
