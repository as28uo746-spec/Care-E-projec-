<?php
require_once __DIR__.'/../includes/auth.php';
require_role('doctor');
$PAGE_TITLE='Appointments';
$u=current_user();
$doc=$pdo->prepare("SELECT id FROM doctors WHERE user_id=?"); $doc->execute([$u['id']]); $doc=$doc->fetch();
if(!$doc){ include __DIR__.'/../includes/header.php'; echo '<div class="container"><div class="alert alert-info">No profile.</div></div>'; include __DIR__.'/../includes/footer.php'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['status']) && !empty($_POST['id'])){
    $pdo->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?")
        ->execute([$_POST['status'],(int)$_POST['id'],$doc['id']]);
    redirect('appointments.php');
}
$rows=$pdo->prepare("SELECT a.*,p.name AS pname,p.phone AS pphone FROM appointments a JOIN patients p ON p.id=a.patient_id
    WHERE a.doctor_id=? ORDER BY a.appointment_date DESC,a.appointment_time DESC");
$rows->execute([$doc['id']]); $rows=$rows->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">Appointments</h2>
  <div class="table-wrap">
  <table class="data">
    <tr><th>Date</th><th>Time</th><th>Patient</th><th>Phone</th><th>Reason</th><th>Status</th><th></th></tr>
    <?php foreach($rows as $r): ?>
      <tr><td><?= e($r['appointment_date']) ?></td><td><?= e($r['appointment_time']) ?></td>
        <td><?= e($r['pname']) ?></td><td><?= e($r['pphone']) ?></td><td><?= e($r['reason']) ?></td>
        <td><span class="badge <?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td>
        <td><form method="post" style="display:flex;gap:6px">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <select name="status"><?php foreach(['Pending','Confirmed','Cancelled','Completed'] as $s): ?>
            <option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
          <button class="btn btn-sm">Update</button>
        </form></td></tr>
    <?php endforeach; ?>
    <?php if(!$rows): ?><tr><td colspan="7" class="muted" style="text-align:center">No appointments yet.</td></tr><?php endif; ?>
  </table>
  </div>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>

