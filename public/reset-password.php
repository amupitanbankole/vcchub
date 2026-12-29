<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/Auth/Auth.php';
require_once __DIR__ . '/auth-layout.php';
use VCCHub\Auth\Auth;
$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$error = null; $success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(csrf_token(), (string)($_POST['csrf_token'] ?? ''))) $error = 'Your session expired. Refresh the page and try again.';
    elseif ((string)($_POST['password'] ?? '') !== (string)($_POST['password_confirmation'] ?? '')) $error = 'The passwords do not match.';
    else { try { $success = Auth::resetPassword(db(), $token, (string)($_POST['password'] ?? '')); if (!$success) $error = 'The reset link is invalid, expired or already used. Passwords must contain at least 12 characters.'; } catch (Throwable $e) { $error = 'Unable to reset the password right now.'; } }
}
auth_page_start('Choose a new password');
auth_flash($error);
if ($success) { auth_flash('Your password has been changed. You can now sign in.', 'success'); ?><a class="btn btn-teal w-100" href="login.php">Sign in</a><?php }
else { ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="token" value="<?= e($token) ?>"><div class="mb-3"><label class="form-label" for="password">New password</label><input class="form-control" id="password" type="password" name="password" minlength="12" maxlength="200" required></div><div class="mb-3"><label class="form-label" for="password_confirmation">Confirm password</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="12" maxlength="200" required></div><button class="btn btn-teal w-100" type="submit">Update password</button></form><?php }
auth_page_end();
