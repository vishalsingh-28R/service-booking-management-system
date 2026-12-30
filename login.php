<?php
require_once __DIR__ . '/includes/layout.php';
if (is_logged_in()) redirect(is_admin() ? 'admin/index.php' : 'customer-dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $match = null;
    foreach (Database::all('users') as $candidate) if (strtolower($candidate['email']) === $email) { $match = $candidate; break; }
    if ($match && password_verify($password, (string)$match['password'])) {
        session_regenerate_id(true); $_SESSION['user_id'] = (int)$match['id'];
        flash('success', 'Welcome back, ' . $match['name'] . '.');
        redirect(($match['role'] ?? '') === 'admin' ? 'admin/index.php' : 'customer-dashboard.php');
    }
    $error = 'The email address or password is incorrect.';
}
$creds = demo_credentials();
render_header('Sign in');
?>
<section class="auth-shell"><div class="container"><div class="auth-card"><div class="service-icon"><i class="fa-solid fa-right-to-bracket"></i></div><div class="eyebrow">WELCOME BACK</div><h1>Sign in to ServiceHub</h1><p class="text-secondary mb-4">Access your bookings and manage your service requests.</p>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" novalidate><?= csrf_field() ?><div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" name="email" id="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com"></div><div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" name="password" id="password" required placeholder="Enter your password"></div><button class="btn btn-primary w-100 py-3" type="submit">Sign in <i class="fa-solid fa-arrow-right ms-2"></i></button></form>
<div class="demo-box mt-4"><strong>Demo accounts for local testing</strong><br>Administrator: <?= e($creds['admin']) ?><br>Customer: <?= e($creds['customer']) ?></div><div class="text-center mt-4 small text-secondary">New to ServiceHub? <a href="<?= e(url('register.php')) ?>" class="text-link">Create an account</a></div></div></div></section>
<?php render_footer(); ?>
