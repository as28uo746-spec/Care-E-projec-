<?php $cur=basename($_SERVER['PHP_SELF']); ?>
<aside class="side">
  <div class="title">Doctor</div>
  <a href="index.php" class="<?= $cur==='index.php'?'active':'' ?>">Dashboard</a>
  <a href="profile.php" class="<?= $cur==='profile.php'?'active':'' ?>">My Profile</a>
  <a href="availability.php" class="<?= $cur==='availability.php'?'active':'' ?>">Availability</a>
  <a href="appointments.php" class="<?= $cur==='appointments.php'?'active':'' ?>">Appointments</a>
</aside>
