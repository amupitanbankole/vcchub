<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/Auth/Auth.php';
require_once __DIR__ . '/auth-layout.php';
use VCCHub\Auth\Auth;
$verified = false;
try { $verified = Auth::verifyEmail(db(), (string)($_GET['token'] ?? '')); } catch (Throwable $e) { $verified = false; }
auth_page_start('Email verification');
if ($verified) { auth_flash('Your email is verified. Your account is now active. You can sign in.', 'success'); ?><a class="btn btn-teal w-100" href="login.php">Sign in</a><?php }
else { auth_flash('This verification link is invalid, expired or already used.'); ?><a class="btn btn-outline-dark w-100" href="register.php">Return to registration</a><?php }
auth_page_end();
