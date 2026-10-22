<?php
$root = dirname(__DIR__);
$required = [
    'app/bootstrap.php','app/layout.php','public/index.php','public/register.php',
    'public/login.php','public/logout.php','public/dashboard.php','public/application.php',
    'public/admin.php','database/schema.sql','scripts/create_admin.php'
];
$errors = [];
foreach ($required as $file) {
    if (!is_file($root . '/' . $file)) $errors[] = "Missing required file: {$file}";
}
$schema = file_get_contents($root . '/database/schema.sql');
foreach (['users','applications','application_status_history','password_hash','FOREIGN KEY'] as $needle) {
    if (stripos($schema, $needle) === false) $errors[] = "Schema missing expected item: {$needle}";
}
$bootstrap = file_get_contents($root . '/app/bootstrap.php');
foreach (['hash_equals','PDO::ATTR_EMULATE_PREPARES','httponly','samesite'] as $needle) {
    if (stripos($bootstrap, $needle) === false) $errors[] = "Bootstrap missing security control: {$needle}";
}
if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}
echo "Static project checks passed. Database-backed functional tests still need to be run locally." . PHP_EOL;
