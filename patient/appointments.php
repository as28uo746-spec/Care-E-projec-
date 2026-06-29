<?php
require_once __DIR__.'/../includes/auth.php';
require_role('patient');
$PAGE_TITLE='My Appointments';
$u=current_user();
$p=$pdo->prepare("SELECT id FROM patients WHERE user_id=?"); $p->execute([$u['id']]); $p=$p->fetch();

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['cancel'])){
    $pdo->prepare("UPDATE appointments SET status='Cancelled' WHERE id=? AND patient_id=?")
        ->execute([(int)$_POST['cancel'],$p['id']]);
    redirect('appointments.php');
}
$rows=$pdo->prepare("SELECT a.*,d.name AS dname,s.name AS sp FROM appointments a
    JOIN doctors d ON d.id=a.doctor_id
    LEFT JOIN specialities s ON s.id=d.speciality_id
    WHERE a.patient_id=? ORDER BY a.appointment_date DESC,a.appointment_time DESC");
$rows->execute([$p['id']]); $rows=$rows->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">My Appointments</h2>
  <div class="table-wrap">
  <table class="data">
    <tr><th>Date</th><th>Time</th><th>Doctor</th><th>Speciality</th><th>Status</th><th></th></tr>
    <?php foreach($rows as $r): ?>
      <tr><td><?= e($r['appointment_date']) ?></td><td><?= e($r['appointment_time']) ?></td>
        <td><?= e($r['dname']) ?></td><td><?= e($r['sp']) ?></td>
        <td><span class="badge <?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td>
        <td><?php if($r['status']==='Pending' || $r['status']==='Confirmed'): ?>
          <form method="post" onsubmit="return confirm('Cancel appointment?')">
            <button class="btn btn-sm btn-danger" name="cancel" value="<?= $r['id'] ?>">Cancel</button>
          </form>
        <?php endif; ?></td></tr>
    <?php endforeach; ?>
    <?php if(!$rows): ?><tr><td colspan="6" class="muted" style="text-align:center">No appointments. <a href="../doctors.php">Find a doctor</a></td></tr><?php endif; ?>
  </table>
  </div>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
