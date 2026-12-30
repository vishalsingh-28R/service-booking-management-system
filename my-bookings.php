<?php
require_once __DIR__ . '/includes/layout.php';
require_login();
if (is_admin()) redirect('admin/bookings.php');
$bookings = booking_rows_for_user((int)current_user()['id']);
usort($bookings, static fn($a,$b) => strcmp((string)$b['created_at'],(string)$a['created_at']));
render_header('My bookings','bookings');
?>
<section class="page-header"><div class="container"><div class="eyebrow">CUSTOMER ACCOUNT</div><h1>My bookings</h1><p>Review your service requests,appointment details and current status.</p></div></section>
<div class="content-wrap"><div class="container"><div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><div class="fw-bold"><?= count($bookings) ?> booking record<?= count($bookings)!==1?'s':'' ?></div><a class="btn btn-primary btn-sm" href="<?= e(url('services.php')) ?>"><i class="fa-solid fa-plus me-1"></i> New booking</a></div><div class="panel-card p-0 overflow-hidden"><div class="table-responsive"><table class="table data-table mb-0"><thead><tr><th>Booking ID</th><th>Service / Professional</th><th>Appointment</th><th>Address</th><th>Status</th></tr></thead><tbody><?php foreach($bookings as $booking): $p=booking_provider($booking);$c=booking_category($booking); ?><tr><td class="fw-bold">#SB<?= str_pad((string)$booking['id'],4,'0',STR_PAD_LEFT) ?></td><td><strong><?= e($c['name']??'Service') ?></strong><div class="small-muted"><?= e($p['name']??'Professional') ?></div></td><td><?= e(format_date($booking['scheduled_date'])) ?><div class="small-muted"><?= e(date('g:i A',strtotime($booking['scheduled_time']))) ?></div></td><td><?= e($booking['address']) ?></td><td><span class="badge text-bg-<?= e(status_class($booking['status'])) ?>"><?= e($booking['status']) ?></span></td></tr><?php endforeach; ?><?php if(!$bookings): ?><tr><td colspan="5"><div class="empty-state"><i class="fa-solid fa-calendar-check"></i><h3 class="h5">No bookings yet</h3><p>Browse the service directory to request your first appointment.</p><a class="btn btn-primary btn-sm" href="<?= e(url('services.php')) ?>">Browse services</a></div></td></tr><?php endif; ?></tbody></table></div></div></div></div>
<?php render_footer(); ?>
