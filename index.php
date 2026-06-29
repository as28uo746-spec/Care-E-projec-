<?php
require_once __DIR__ . '/includes/db.php';
$PAGE_TITLE = 'Home';
include __DIR__ . '/includes/header.php';

$doctors = $pdo->query("SELECT d.*, s.name AS speciality, c.name AS city FROM doctors d
  LEFT JOIN specialities s ON s.id=d.speciality_id
  LEFT JOIN cities c ON c.id=d.city_id ORDER BY d.id DESC LIMIT 6")->fetchAll();
$news = $pdo->query("SELECT * FROM news ORDER BY id DESC LIMIT 3")->fetchAll();
$specs = $pdo->query("SELECT * FROM specialities ORDER BY name")->fetchAll();
?>
<section class="hero">
  <h1>Your Health, <span>Our Priority</span></h1>
  <p>Book online appointments with verified specialist doctors in your city. No more long queues, no more waiting rooms.</p>
  <div class="hero-actions">
    <a class="btn" href="doctors.php">Find a Doctor</a>
  </div>
</section>

<div class="container">
  <h2 class="section-title">Browse by Speciality <small>Choose the right specialist for your need</small></h2>
  <div class="grid grid-4">
    <?php foreach ($specs as $s): ?>
      <a class="card" style="text-align:center;text-decoration:none" href="doctors.php?speciality=<?= (int)$s['id'] ?>">
        <div style="font-size:30px">🩺</div>
        <h3 style="margin:8px 0 0;font-size:16px"><?= e($s['name']) ?></h3>
      </a>
    <?php endforeach; ?>
  </div>

  <h2 class="section-title" style="margin-top:48px">Latest Health News</h2>
  <div class="grid grid-3">
    <?php foreach ($news as $n): ?>
      <div class="card">
        <div class="speciality"><?= e($n['category']) ?></div>
        <h3 style="margin-top:8px"><?= e($n['title']) ?></h3>
        <p class="muted"><?= e(mb_substr($n['content'],0,140)) ?>…</p>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
