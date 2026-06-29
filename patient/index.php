<?php
require_once __DIR__.'/../includes/auth.php';
require_role('patient');
$PAGE_TITLE='My Account';
$u=current_user();
$p=$pdo->prepare("SELECT * FROM patients WHERE user_id=?"); $p->execute([$u['id']]); $p=$p->fetch();
$cnt=$pdo->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id=?"); $cnt->execute([$p['id'] ?? 0]); $cnt=$cnt->fetchColumn();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">Hi <?= e($p['name'] ?? $u['username']) ?> 👋</h2>
  <div class="grid grid-3">
    <div class="card"><h3><?= $cnt ?></h3><div class="muted">Total Appointments</div></div>
    <a class="card" href="../doctors.php" style="text-decoration:none"><h3>Find</h3><div class="muted">Search Doctors</div></a>
    <a class="card" href="appointments.php" style="text-decoration:none"><h3>View</h3><div class="muted">My Appointments</div></a>
  </div>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
