<?php $cur=basename($_SERVER['PHP_SELF']); ?>
<aside class="side">
  <div class="title">My Account</div>
  <a href="index.php" class="<?= $cur==='index.php'?'active':'' ?>">Dashboard</a>
  <a href="profile.php" class="<?= $cur==='profile.php'?'active':'' ?>">My Profile</a>
  <a href="appointments.php" class="<?= $cur==='appointments.php'?'active':'' ?>">My Appointments</a>
  <a href="../doctors.php">Find Doctor</a>
</aside>
