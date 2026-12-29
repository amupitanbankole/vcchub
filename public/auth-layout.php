<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';
$appName = getenv('APP_NAME') ?: 'VCCHub';
function auth_page_start(string $title): void {
    global $appName;
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> · <?= e($appName) ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/app.css" rel="stylesheet"></head><body class="bg-light"><nav class="navbar bg-white border-bottom"><div class="container"><a class="navbar-brand d-flex align-items-center" href="index.php"><span class="brand-mark">V</span>VCCHub</a><a class="btn btn-sm btn-outline-dark" href="index.php">Home</a></div></nav><main class="container py-5"><div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="panel p-4 p-lg-5"><h1 class="h3 fw-bold mb-4"><?= e($title) ?></h1><?php
}
function auth_page_end(): void {
    ?></div><p class="text-center small-muted mt-4">© <?= date('Y') ?> VCCHub · Secure account access</p></div></div></main></body></html><?php
}
function auth_flash(?string $message, string $type = 'danger'): void {
    if ($message !== null && $message !== '') echo '<div class="alert alert-' . e($type) . '" role="alert">' . e($message) . '</div>';
}
