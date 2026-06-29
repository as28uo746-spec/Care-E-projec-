<?php $cur=basename($_SERVER['PHP_SELF']); ?>
<aside class="side">
  <div class="title">Admin Panel</div>
  <a href="index.php" class="<?= $cur==='index.php'?'active':'' ?>">Dashboard</a>
  <a href="cities.php" class="<?= $cur==='cities.php'?'active':'' ?>">Cities</a>
  <a href="doctors.php" class="<?= $cur==='doctors.php'?'active':'' ?>">Doctors</a>
  <a href="patients.php" class="<?= $cur==='patients.php'?'active':'' ?>">Patients</a>
  <a href="news.php" class="<?= $cur==='news.php'?'active':'' ?>">News / Info</a>
</aside>
