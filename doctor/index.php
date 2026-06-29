<?php
require_once __DIR__.'/../includes/auth.php';
require_role('doctor');
$PAGE_TITLE='Doctor Dashboard';
$u=current_user();
$doc=$pdo->prepare("SELECT * FROM doctors WHERE user_id=?"); $doc->execute([$u['id']]); $doc=$doc->fetch();
$cnt=0;
if($doc){ $s=$pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=?"); $s->execute([$doc['id']]); $cnt=$s->fetchColumn(); }
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">Welcome Dr. <?= e($doc['name'] ?? $u['username']) ?></h2>
  <?php if(!$doc): ?><div class="alert alert-info">Your doctor profile is not set up. Please contact admin.</div>
  <?php else: ?>
    <div class="grid grid-3">
      <div class="card"><h3><?= $cnt ?></h3><div class="muted">Total Appointments</div></div>
      <div class="card"><h3><?= e($doc['experience_years']) ?> yrs</h3><div class="muted">Experience</div></div>
      <div class="card"><h3>Rs. <?= e($doc['fee']) ?></h3><div class="muted">Consultation Fee</div></div>
    </div>
  <?php endif; ?>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
