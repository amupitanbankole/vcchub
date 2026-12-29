<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/bootstrap.php';

$appName = getenv('APP_NAME') ?: 'VCCHub';
$mode = getenv('CARD_ISSUER_MODE') ?: 'sandbox';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($appName) ?> — Virtual card control centre</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container py-2">
    <a class="navbar-brand d-flex align-items-center" href="#"><span class="brand-mark">V</span>VCCHub</a>
    <div class="d-flex align-items-center gap-2">
      <span class="badge demo-pill text-uppercase"><?= e($mode) ?> mode</span>
      <a class="btn btn-sm btn-outline-dark" href="login.php">Sign in</a>
      <a class="btn btn-sm btn-dark" href="register.php">Create account</a>
    </div>
  </div>
</nav>
<main class="container py-4 py-lg-5" id="overview">
  <section class="hero p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge rounded-pill text-bg-light mb-3">USD virtual card management</span>
        <h1 class="display-5 fw-bold mb-3">Your cards. Your controls.</h1>
        <p class="hero-muted fs-5 mb-4">A secure control centre for virtual cards, funding activity and spending visibility — built to connect to an approved issuing programme.</p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-teal btn-lg px-4" href="register.php">Get started</a>
          <a class="btn btn-outline-light btn-lg px-4" href="login.php">Sign in</a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card-preview p-4 shadow-lg">
          <div class="d-flex justify-content-between align-items-start">
            <div><div class="small hero-muted">VCCHub virtual card</div><div class="fw-semibold mt-1">USD PREPAID</div></div>
            <div class="card-chip"></div>
          </div>
          <div class="fs-4 fw-semibold my-4">•••• &nbsp; •••• &nbsp; •••• &nbsp; 4242</div>
          <div class="d-flex justify-content-between align-items-end">
            <div><div class="small hero-muted">CARDHOLDER</div><div class="fw-semibold">DEMO CUSTOMER</div></div>
            <div class="fw-bold fs-5">VCC</div>
          </div>
        </div>
        <p class="small hero-muted mt-2 mb-0">Illustrative card only — not a payment credential.</p>
      </div>
    </div>
  </section>

  <div class="alert alert-warning border-0 rounded-4">
    <strong>Sandbox demonstration.</strong> No real cards are issued, no USDT is accepted and no funds can be spent. Live functionality requires an approved issuer, settlement partner and compliance programme.
  </div>

  <section class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="stat-card p-3 p-lg-4 h-100"><div class="stat-label">Available balance</div><div class="stat-value">$0.00</div><div class="small-muted">Demo environment</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card p-3 p-lg-4 h-100"><div class="stat-label">Active cards</div><div class="stat-value">0</div><div class="small-muted">No issuer connected</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card p-3 p-lg-4 h-100"><div class="stat-label">Pending deposits</div><div class="stat-value">0</div><div class="small-muted">Deposits disabled</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card p-3 p-lg-4 h-100"><div class="stat-label">Transactions</div><div class="stat-value">0</div><div class="small-muted">No transactions yet</div></div></div>
  </section>

  <section class="row g-4" id="cards">
    <div class="col-lg-7">
      <div class="panel p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Card management</h2><span class="badge text-bg-secondary">Not connected</span></div>
        <div class="text-center py-5">
          <div class="display-6 mb-3">▣</div>
          <h3 class="h6 fw-bold">Your virtual cards will appear here</h3>
          <p class="small-muted mb-0">Card creation will be enabled after issuer approval and sandbox integration.</p>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="panel p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Funding wallet</h2>
        <div class="d-flex justify-content-between py-2 border-bottom"><span class="small-muted">Preferred asset</span><strong>USDT</strong></div>
        <div class="d-flex justify-content-between py-2 border-bottom"><span class="small-muted">Preferred network</span><strong>To be confirmed</strong></div>
        <div class="d-flex justify-content-between py-2"><span class="small-muted">Deposit status</span><span class="badge text-bg-secondary">Disabled</span></div>
        <p class="small-muted mb-0">No wallet address is generated in this demo.</p>
      </div>
      <div class="panel p-4">
        <h2 class="h5 fw-bold mb-3">Programme readiness</h2>
        <div class="d-flex justify-content-between mb-2"><span class="small-muted">Issuer agreement</span><span class="badge text-bg-warning">Pending</span></div>
        <div class="d-flex justify-content-between mb-2"><span class="small-muted">Settlement partner</span><span class="badge text-bg-warning">Pending</span></div>
        <div class="d-flex justify-content-between"><span class="small-muted">KYC programme</span><span class="badge text-bg-warning">Pending</span></div>
      </div>
    </div>
  </section>
  <footer class="text-center small-muted py-5">© <?= date('Y') ?> VCCHub. Demo interface — not a bank or card issuer.</footer>
</main>
</body>
</html>
