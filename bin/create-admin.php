<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/Auth/Auth.php';

function prompt(string $label): string
{
    fwrite(STDOUT, $label);
    return trim((string)fgets(STDIN));
}

echo "VCCHub administrator setup\n";
$email = strtolower(prompt('Admin email: '));
$name = prompt('Admin full name: ');
$password = prompt('Admin password (12+ characters): ');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '' || strlen($password) < 12) {
    fwrite(STDERR, "Invalid input. No administrator created.\n");
    exit(1);
}

$pdo = db();
$check = $pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
$check->execute([$email]);
if ($check->fetch()) {
    fwrite(STDERR, "That email already exists.\n");
    exit(1);
}

$publicId = \\VCCHub\\Auth\\Auth::publicId();
$insert = $pdo->prepare("INSERT INTO users (public_id,email,password_hash,full_name,role,status,email_verified_at) VALUES (?,?,?,?,'admin','active',UTC_TIMESTAMP())");
$insert->execute([$publicId, $email, password_hash($password, PASSWORD_DEFAULT), $name]);
echo "Administrator account created. Keep the credentials secure.\n";
