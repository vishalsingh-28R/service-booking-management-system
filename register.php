<?php
require_once __DIR__ . '/includes/layout.php';
if (is_logged_in()) redirect('index.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = preg_replace('/\D+/', '', (string)($_POST['phone'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (text_length($name) < 2) $errors[] = 'Enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($phone) < 10 || strlen($phone) > 15) $errors[] = 'Enter a valid contact number.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
    foreach (Database::all('users') as $existing) if (strtolower($existing['email']) === $email) $errors[] = 'An account with this email address already exists.';
    if (!$errors) {
        Database::insert('users', ['name'=>$name,'email'=>$email,'phone'=>$phone,'password'=>password_hash($password,PASSWORD_DEFAULT),'role'=>'customer','created_at'=>date('Y-m-d H:i:s')]);
        flash('success','Your account has been created. Please sign in.'); redirect('login.php');
    }
}
render_header('Create account');
?>
<section class="auth-shell"><div class="container"><div class="auth-card"><div class="service-icon"><i class="fa-solid fa-user-plus"></i></div><div class="eyebrow">JOIN SERVICEHUB</div><h1>Create your account</h1><p class="text-secondary mb-4">Register once to request services and follow your bookings.</p>
<?php foreach ($errors as $error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endforeach; ?>
<form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" required value="<?= e($_POST['name'] ?? '') ?>" placeholder="Vishal Singh"></div><div class="mb-3"><label class="form-label">Email address</label><input class="form-control" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com"></div><div class="mb-3"><label class="form-label">Mobile number</label><input class="form-control" name="phone" inputmode="numeric" required value="<?= e($_POST['phone'] ?? '') ?>" placeholder="10-digit mobile number"></div><div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="8" required placeholder="At least 8 characters"></div><button class="btn btn-primary w-100 py-3">Create account</button></form><div class="text-center mt-4 small text-secondary">Already registered? <a class="text-link" href="<?= e(url('login.php')) ?>">Sign in</a></div></div></div></section>
<?php render_footer(); ?>
