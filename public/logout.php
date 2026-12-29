<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_once dirname(__DIR__) . '/app/Auth/Auth.php';
use VCCHub\Auth\Auth;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), (string)($_POST['csrf_token'] ?? ''))) {
    http_response_code(405);
    exit('Invalid request.');
}
Auth::logout();
header('Location: login.php');
exit;
