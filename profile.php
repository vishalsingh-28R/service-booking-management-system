<?php
require_once __DIR__ . '/includes/layout.php';
require_login();
$user = current_user(); $errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf(); $name=trim((string)($_POST['name']??''));$phone=preg_replace('/\D+/','',(string)($_POST['phone']??''));
  if(text_length($name)<2)$errors[]='Enter your full name.';
  if(strlen($phone)<10||strlen($phone)>15)$errors[]='Enter a valid contact number.';
  if(!$errors){Database::update('users',(int)$user['id'],['name'=>$name,'phone'=>$phone]);flash('success','Your profile has been updated.');redirect('profile.php');}
}
$user=current_user();render_header('My profile');
?>
<section class="page-header"><div class="container"><div class="eyebrow">ACCOUNT SETTINGS</div><h1>My profile</h1><p>Manage the contact details linked to your ServiceHub account.</p></div></section>
<div class="content-wrap"><div class="container"><div class="row g-4"><div class="col-lg-4"><div class="profile-banner"><div class="profile-avatar mb-3"><?= e(strtoupper(substr($user['name'],0,1))) ?></div><h2 class="h4 mb-1"><?= e($user['name']) ?></h2><div class="text-white-50 small"><?= e(ucfirst($user['role'])) ?> account</div><hr class="border-light opacity-25"><div class="small"><i class="fa-solid fa-envelope me-2"></i><?= e($user['email']) ?></div><div class="small mt-2"><i class="fa-solid fa-phone me-2"></i><?= e($user['phone']) ?></div></div></div><div class="col-lg-8"><div class="panel-card"><h2 class="h5 mb-3">Edit account details</h2><?php foreach($errors as $error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endforeach; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" required value="<?= e($_POST['name']??$user['name']) ?>"></div><div class="mb-3"><label class="form-label">Email address</label><input class="form-control" readonly value="<?= e($user['email']) ?>"><div class="form-text">Email address is used as the sign-in ID and cannot be changed in this version.</div></div><div class="mb-4"><label class="form-label">Mobile number</label><input class="form-control" name="phone" required value="<?= e($_POST['phone']??$user['phone']) ?>"></div><button class="btn btn-primary">Save profile</button></form></div></div></div></div></div>
<?php render_footer(); ?>
