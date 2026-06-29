<?php
require_once __DIR__.'/../includes/auth.php';
require_role('admin');
$PAGE_TITLE='Admin Dashboard';
include __DIR__.'/../includes/header.php';

$stats = [
    'doctors'  => $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn(),
    'patients' => $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn(),
    'cities'   => $pdo->query("SELECT COUNT(*) FROM cities")->fetchColumn(),
    'appts'    => $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn(),
];
?>
<div class="container">
  <div class="dash">
    <?php include __DIR__.'/_sidebar.php'; ?>
    <div>
      <h2 class="section-title">Hi <?= e($p['name'] ?? $u['username']) ?> 👋</h2> 
      <div class="grid grid-4">
        <div class="card"><h3><?= $stats['doctors'] ?></h3><div class="muted">Doctors</div></div>
        <div class="card"><h3><?= $stats['patients'] ?></h3><div class="muted">Patients</div></div>
        <div class="card"><h3><?= $stats['cities'] ?></h3><div class="muted">Cities</div></div>
        <div class="card"><h3><?= $stats['appts'] ?></h3><div class="muted">Appointments</div></div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
