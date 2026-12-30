<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

function render_header(string $title, string $active = ''): void {
    $user = current_user();
    $notice = take_flash();
    ?><!doctype html>
    <html lang="en"><head>
      <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= e($title) ?> | <?= e(APP_NAME) ?></title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
      <link href="<?= e(url('assets/css/style.css')) ?>" rel="stylesheet">
    </head><body>
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar"><div class="container">
      <a class="navbar-brand fw-bold" href="<?= e(url('index.php')) ?>"><span class="brand-mark"><i class="fa-solid fa-house-chimney"></i></span> ServiceHub</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link <?= $active==='home'?'active':'' ?>" href="<?= e(url('index.php')) ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $active==='services'?'active':'' ?>" href="<?= e(url('services.php')) ?>">Services</a></li>
        <?php if ($user && $user['role']==='customer'): ?>
          <li class="nav-item"><a class="nav-link <?= $active==='dashboard'?'active':'' ?>" href="<?= e(url('customer-dashboard.php')) ?>">My Dashboard</a></li>
          <li class="nav-item"><a class="nav-link <?= $active==='bookings'?'active':'' ?>" href="<?= e(url('my-bookings.php')) ?>">My Bookings</a></li>
        <?php endif; ?>
        <?php if ($user && $user['role']==='admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/index.php')) ?>">Admin Panel</a></li>
        <?php endif; ?>
        <?php if ($user): ?>
          <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= e($user['name']) ?></a><ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?= e(url('profile.php')) ?>">My Profile</a></li>
            <li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="<?= e(url('logout.php')) ?>">Sign out</a></li>
          </ul></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('login.php')) ?>">Sign in</a></li>
          <li class="nav-item"><a class="btn btn-brand btn-sm px-3" href="<?= e(url('register.php')) ?>">Create Account</a></li>
        <?php endif; ?>
      </ul></div></div></nav>
    <main class="app-main">
    <?php if ($notice): ?><div class="container pt-3"><div class="alert alert-<?= e($notice['type']) ?> alert-dismissible fade show" role="alert"><?= e($notice['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div><?php endif; ?>
    <?php
}

function render_footer(): void { ?>
    </main><footer class="app-footer"><div class="container d-flex flex-column flex-md-row justify-content-between gap-2"><span>© <?= date('Y') ?> ServiceHub · Service Booking and Management System</span><span>Local project demonstration · Gurdaspur, Punjab</span></div></footer>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(url('assets/js/app.js')) ?>"></script></body></html>
<?php }

function render_admin_heading(string $title, string $subtitle = ''): void { ?>
  <div class="admin-heading"><div><div class="eyebrow">ADMINISTRATION</div><h1><?= e($title) ?></h1><?php if ($subtitle): ?><p><?= e($subtitle) ?></p><?php endif; ?></div><div class="admin-avatar"><i class="fa-solid fa-user-shield"></i></div></div>
<?php }
