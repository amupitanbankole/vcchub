<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/Services/Mailer.php';
require_once dirname(__DIR__) . '/app/Auth/Auth.php';
require_once __DIR__ . '/auth-layout.php';
use VCCHub\Auth\Auth;
$error = null; $success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(csrf_token(), (string)($_POST['csrf_token'] ?? ''))) $error = 'Your session expired. Refresh the page and try again.';
    else {
        try { Auth::register(db(), (string)($_POST['full_name'] ?? ''), (string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? '')); $success = true; }
        catch (Throwable $e) { $error = $e instanceof PDOException ? 'Registration is temporarily unavailable.' : $e->getMessage(); }
    }
}
auth_page_start('Create your account');
if ($success) { auth_flash('Account created. Check your email for a verification link. In local development, check storage/logs/mail.log.', 'success'); }
else {
auth_flash($error);
?><form method="post" novalidate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label" for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" maxlength="160" autocomplete="name" required></div><div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" type="email" name="email" maxlength="190" autocomplete="email" required></div><div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" minlength="12" maxlength="200" autocomplete="new-password" required><div class="form-text">Use at least 12 characters.</div></div><button class="btn btn-teal w-100" type="submit">Create account</button></form><p class="small-muted mt-3 mb-0">Already registered? <a href="login.php">Sign in</a></p><?php } auth_page_end();
