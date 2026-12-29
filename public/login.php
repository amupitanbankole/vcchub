<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/Services/Mailer.php';
require_once dirname(__DIR__) . '/app/Auth/Auth.php';
require_once __DIR__ . '/auth-layout.php';
use VCCHub\Auth\Auth;
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(csrf_token(), (string)($_POST['csrf_token'] ?? ''))) $error = 'Your session expired. Refresh the page and try again.';
    else {
        try { Auth::login(db(), (string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? '')); header('Location: dashboard.php'); exit; }
        catch (Throwable $e) { $error = $e instanceof PDOException ? 'Sign-in is temporarily unavailable.' : $e->getMessage(); }
    }
}
auth_page_start('Sign in');
auth_flash($error);
?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" type="email" name="email" autocomplete="username" required></div><div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required></div><button class="btn btn-teal w-100" type="submit">Sign in</button></form><div class="d-flex justify-content-between small mt-3"><a href="forgot-password.php">Forgot password?</a><a href="register.php">Create account</a></div><?php auth_page_end();
