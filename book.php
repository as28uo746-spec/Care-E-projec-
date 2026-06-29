<?php
require_once __DIR__.'/includes/auth.php';
$PAGE_TITLE='Book Appointment';
$doctorId=(int)($_GET['doctor']??0);
$stmt=$pdo->prepare("SELECT d.*, s.name AS speciality, c.name AS city FROM doctors d
  LEFT JOIN specialities s ON s.id=d.speciality_id
  LEFT JOIN cities c ON c.id=d.city_id WHERE d.id=? AND d.status='approved'");
$stmt->execute([$doctorId]);
$doc=$stmt->fetch();

$err=''; $ok='';
if (!$doc){ include __DIR__.'/includes/header.php'; echo '<div class="container"><div class="alert alert-error">Doctor not found.</div></div>'; include __DIR__.'/includes/footer.php'; exit; }

$u=current_user();

// Get available slots
$slots=$pdo->prepare("SELECT * FROM availability WHERE doctor_id=? AND available_date>=CURDATE() ORDER BY available_date,start_time");
$slots->execute([$doctorId]); $slotsList=$slots->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST'){
    if(!$u || $u['role']!=='patient'){ $err='Please login as a patient to book.'; }
    else {
        $date=$_POST['appointment_date']??''; $time=$_POST['appointment_time']??''; $reason=trim($_POST['reason']??'');
        if(!$date||!$time){ $err='Pick a date and time.'; }
        else {
            $p=$pdo->prepare("SELECT id FROM patients WHERE user_id=?");
            $p->execute([$u['id']]); $pat=$p->fetch();
            if(!$pat){ $err='Patient profile missing.'; }
            else {
                $pdo->prepare("INSERT INTO appointments(doctor_id,patient_id,appointment_date,appointment_time,reason) VALUES(?,?,?,?,?)")
                    ->execute([$doctorId,$pat['id'],$date,$time,$reason]);
                $ok='Appointment booked! Status: Pending. The doctor will confirm soon.';
            }
        }
    }
}
include __DIR__.'/includes/header.php';
?>
<div class="container">
  <h2 class="section-title">Book Appointment</h2>
  <div class="grid" style="grid-template-columns:1fr 1.2fr;gap:24px">
    <div class="card">
      <h3><?= e($doc['name']) ?></h3>
      <div class="speciality"><?= e($doc['speciality']) ?></div>
      <p class="muted" style="margin-top:10px">📍 <?= e($doc['city']) ?> — <?= e($doc['address']) ?></p>
      <p class="muted">🎓 <?= e($doc['qualification']) ?></p>
      <p class="muted">💼 <?= (int)$doc['experience_years'] ?> yrs · Fee: Rs. <?= e($doc['fee']) ?></p>
      <p><?= e($doc['bio']) ?></p>
      <h4 style="margin-top:18px;color:var(--primary-dark)">Available Slots</h4>
      <?php if(!$slotsList): ?><p class="muted">No slots published yet. You can still request an appointment below.</p>
      <?php else: ?>
        <ul>
        <?php foreach($slotsList as $s): ?>
          <li><?= e($s['available_date']) ?> · <?= e(substr($s['start_time'],0,5)) ?>–<?= e(substr($s['end_time'],0,5)) ?></li>
        <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
    <form class="form" method="post" style="margin:0;max-width:none">
      <h2>Request Appointment</h2>
      <?php if($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
      <?php if($ok): ?><div class="alert alert-success"><?= e($ok) ?> <a href="patient/appointments.php">View my appointments</a></div><?php endif; ?>
      <?php if(!$u): ?>
        <div class="alert alert-info">Please <a href="login.php">login</a> or <a href="register.php">register</a> as a patient to book.</div>
      <?php endif; ?>
      <div class="form-row">
        <div class="field"><label>Date *</label><input type="date" name="appointment_date" required min="<?= date('Y-m-d') ?>"></div>
        <div class="field"><label>Time *</label><input type="time" name="appointment_time" required></div>
      </div>
      <div class="field"><label>Reason / Symptoms</label><textarea name="reason" rows="4"></textarea></div>
      <button class="btn" type="submit" style="width:100%" <?= (!$u || $u['role']!=='patient')?'disabled':'' ?>>Book Appointment</button>
    </form>
  </div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
