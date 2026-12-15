<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only\n"); }
$sql = file_get_contents(APP_ROOT . '/database/schema.mysql.sql');
if ($sql === false) throw new RuntimeException('Schema file could not be read.');
$statements = preg_split('/;\s*(?:\R|$)/', $sql) ?: [];
foreach ($statements as $statement) {
    $statement = trim(preg_replace('/^\s*--.*$/m', '', $statement) ?? '');
    if ($statement !== '') db()->exec($statement);
}
echo "UHV MySQL schema installed.\n";
