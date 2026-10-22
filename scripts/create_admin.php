<?php
require_once __DIR__ . '/../app/bootstrap.php';
$name = trim(env_value('ADMIN_NAME', 'Portal Administrator'));
$email = strtolower(trim(env_value('ADMIN_EMAIL', '')));
$password = env_value('ADMIN_PASSWORD', '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { fwrite(STDERR, "Set a valid ADMIN_EMAIL in .env\n"); exit(1); }
if (strlen($password) < 12) { fwrite(STDERR, "Set ADMIN_PASSWORD to at least 12 characters in .env\n"); exit(1); }
try {
    $stmt = db()->prepare("INSERT INTO users (full_name,email,password_hash,role) VALUES (?,?,?,'admin')");
    $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
    echo "Administrator created: {$email}\n";
} catch (PDOException $e) {
    if ($e->getCode() === '23000') { fwrite(STDERR, "That email already exists. Use a different ADMIN_EMAIL or promote the existing account manually.\n"); exit(1); }
    throw $e;
}
