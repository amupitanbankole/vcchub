<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/Services/Mailer.php';
require_once dirname(__DIR__) . '/app/Auth/Auth.php';
require_once __DIR__ . '/auth-layout.php';
use VCCHub\Auth\Auth;
$error = null; $sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(csrf_token(), (string)($_POST['csrf_token'] ?? ''))) $error = 'Your session expired. Refresh the page and try again.';
    else { try { Auth::requestPasswordReset(db(), (string)($_POST['email'] ?? '')); $sent = true; } catch (Throwable $e) { $error = 'Unable to process the request right now.'; } }
}
auth_page_start('Reset your password');
auth_flash($error);
if ($sent) auth_flash('If an active account exists for that email, password reset instructions have been sent.', 'success');
?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label" for="email">Account email</label><input class="form-control" id="email" type="email" name="email" required></div><button class="btn btn-teal w-100" type="submit">Send reset link</button></form><p class="small mt-3 mb-0"><a href="login.php">Back to sign in</a></p><?php auth_page_end();
