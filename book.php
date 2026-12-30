<?php
require_once __DIR__ . '/includes/layout.php';
require_login();
if (is_admin()) { flash('info','Customer accounts are used to create service bookings.'); redirect('admin/index.php'); }
$providerId = (int)($_GET['provider_id'] ?? $_POST['provider_id'] ?? 0);
$provider = provider_by_id($providerId);
if (!$provider || (int)$provider['is_active'] !== 1) { flash('danger','The selected service professional is not available.'); redirect('services.php'); }
$category = category_by_id((int)$provider['category_id']);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $date = (string)($_POST['scheduled_date'] ?? ''); $time = (string)($_POST['scheduled_time'] ?? '');
    $address = trim((string)($_POST['address'] ?? '')); $description = trim((string)($_POST['description'] ?? ''));
    $validDate = DateTime::createFromFormat('Y-m-d', $date);
    if (!$validDate || $validDate->format('Y-m-d') !== $date || $date < date('Y-m-d')) $errors[] = 'Choose a valid date that is not in the past.';
    if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) $errors[] = 'Choose a valid appointment time.';
    if (text_length($address) < 8) $errors[] = 'Enter the complete service address.';
    if (text_length($description) < 8) $errors[] = 'Describe the work required in at least 8 characters.';
    if (!$errors) {
        Database::insert('bookings',['user_id'=>(int)current_user()['id'],'provider_id'=>$providerId,'category_id'=>(int)$provider['category_id'],'scheduled_date'=>$date,'scheduled_time'=>$time,'address'=>$address,'description'=>$description,'status'=>'Pending','created_at'=>date('Y-m-d H:i:s')]);
        flash('success','Your service request has been submitted. The administrator can review its status.'); redirect('my-bookings.php');
    }
}
render_header('Request a service');
?>
<section class="page-header"><div class="container"><div class="eyebrow">NEW SERVICE REQUEST</div><h1>Book a professional</h1><p>Review the selected professional and enter your preferred appointment details.</p></div></section>
<div class="content-wrap"><div class="container"><div class="row g-4"><div class="col-lg-4"><div class="panel-card"><div class="provider-avatar mb-3"><?= e(strtoupper(substr($provider['name'],0,1))) ?></div><div class="eyebrow">SELECTED PROFESSIONAL</div><h2 class="h4 mt-1"><?= e($provider['name']) ?></h2><p class="text-secondary"><?= e($category['name'] ?? 'Home service') ?></p><p class="small-muted"><?= e($provider['bio']) ?></p><hr><div class="provider-meta"><div><i class="fa-solid fa-briefcase me-2"></i><?= (int)$provider['experience_years'] ?> years of experience</div><div><i class="fa-solid fa-location-dot me-2"></i><?= e($provider['service_area']) ?></div><div><i class="fa-solid fa-phone me-2"></i><?= e($provider['phone']) ?></div></div><div class="alert alert-light border mt-3 mb-0 small">Service charges are confirmed after the work requirement is reviewed. No online payment is taken in this demo.</div></div></div><div class="col-lg-8"><div class="panel-card"><h2 class="h4 mb-1">Appointment details</h2><p class="small-muted mb-4">Fields marked with * are required.</p><?php foreach($errors as $error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endforeach; ?><form method="post"><?= csrf_field() ?><input type="hidden" name="provider_id" value="<?= $providerId ?>"><div class="row g-3"><div class="col-md-6"><label class="form-label">Preferred date *</label><input class="form-control" type="date" name="scheduled_date" data-no-past required value="<?= e($_POST['scheduled_date'] ?? '') ?>"></div><div class="col-md-6"><label class="form-label">Preferred time *</label><select class="form-select" name="scheduled_time" required><option value="">Select a time</option><?php foreach(['09:00','10:00','11:00','12:00','14:00','15:00','16:00','17:00'] as $timeOption): ?><option value="<?= $timeOption ?>" <?= ($_POST['scheduled_time']??'')===$timeOption?'selected':'' ?>><?= date('g:i A',strtotime($timeOption)) ?></option><?php endforeach; ?></select></div><div class="col-12"><label class="form-label">Service address *</label><textarea class="form-control" name="address" rows="2" required placeholder="House number,street,area and city"><?= e($_POST['address'] ?? '') ?></textarea></div><div class="col-12"><label class="form-label">Describe the issue or work required *</label><textarea class="form-control" name="description" rows="4" required placeholder="Add details that will help the professional understand the request"><?= e($_POST['description'] ?? '') ?></textarea></div><div class="col-12 d-flex flex-wrap gap-2"><button class="btn btn-primary px-4" type="submit">Submit booking request</button><a class="btn btn-outline-secondary" href="<?= e(url('services.php')) ?>">Cancel</a></div></div></form></div></div></div></div></div>
<?php render_footer(); ?>
