<?php
require_once __DIR__.'/../includes/auth.php';
require_role('doctor');
$PAGE_TITLE='My Availability';
$u=current_user();
$doc=$pdo->prepare("SELECT id FROM doctors WHERE user_id=?"); $doc->execute([$u['id']]); $doc=$doc->fetch();
if(!$doc){ include __DIR__.'/../includes/header.php'; echo '<div class="container"><div class="alert alert-info">No profile assigned.</div></div>'; include __DIR__.'/../includes/footer.php'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!empty($_POST['add'])){
        $pdo->prepare("INSERT INTO availability(doctor_id,available_date,start_time,end_time) VALUES(?,?,?,?)")
            ->execute([$doc['id'],$_POST['available_date'],$_POST['start_time'],$_POST['end_time']]);
    } elseif(!empty($_POST['del'])){
        $pdo->prepare("DELETE FROM availability WHERE id=? AND doctor_id=?")->execute([(int)$_POST['del'],$doc['id']]);
    }
    redirect('availability.php');
}
$slots=$pdo->prepare("SELECT * FROM availability WHERE doctor_id=? ORDER BY available_date,start_time");
$slots->execute([$doc['id']]); $slots=$slots->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">Manage Availability <small>Publish slots for day/week/month</small></h2>
  <form method="post" class="search-bar">
    <input type="date" name="available_date" required min="<?= date('Y-m-d') ?>">
    <input type="time" name="start_time" required>
    <input type="time" name="end_time" required>
    <button class="btn" name="add" value="1">Add Slot</button>
  </form>
  <div class="table-wrap">
  <table class="data">
    <tr><th>Date</th><th>From</th><th>To</th><th></th></tr>
    <?php foreach($slots as $s): ?>
      <tr><td><?= e($s['available_date']) ?></td><td><?= e($s['start_time']) ?></td><td><?= e($s['end_time']) ?></td>
        <td><form method="post"><button class="btn btn-sm btn-danger" name="del" value="<?= $s['id'] ?>">Delete</button></form></td></tr>
    <?php endforeach; ?>
    <?php if(!$slots): ?><tr><td colspan="4" class="muted" style="text-align:center">No slots yet.</td></tr><?php endif; ?>
  </table>
  </div>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>

