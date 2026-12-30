<?php $flashMessage = flash_get(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= clean($pageTitle ?? 'Swad Nepal') ?> | SWAD NEPAL</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav<?= basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php' ? ' site-nav-home' : '' ?>">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('index.php') ?>"><span class="brand-nepali">स्वाद</span><span class="brand-divider">/</span><span class="brand-english">NEPAL</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="siteNavigation">
      <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <a class="nav-link<?= basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php' ? ' active' : '' ?>" href="<?= base_url('index.php') ?>">Home</a>
        <a class="nav-link" href="<?= base_url('listings.php') ?>">Explore</a>
        <a class="nav-link" href="<?= base_url('about.php') ?>">About</a>
        <a class="nav-link" href="<?= base_url('contact.php') ?>">Contact</a>
        <?php if (is_logged_in()): ?>
          <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a class="nav-link" href="<?= base_url('admin/dashboard.php') ?>">Admin dashboard</a>
          <?php endif; ?>
          <span class="nav-link">Hi, <?= clean($_SESSION['name'] ?? 'Food lover') ?></span>
          <a class="btn btn-sm btn-outline-light" href="<?= base_url('logout.php') ?>">Log out</a>
        <?php else: ?>
          <a class="nav-link" href="<?= base_url('login.php') ?>">Log in</a>
          <a class="btn btn-sm btn-brand nav-join" href="<?= base_url('register.php') ?>">Join Swad</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<?php if ($flashMessage): ?>
  <div class="container mt-3">
    <div class="alert alert-<?= $flashMessage['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
      <?= clean($flashMessage['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
<?php endif; ?>
