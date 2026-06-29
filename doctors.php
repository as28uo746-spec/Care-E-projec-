<?php
require_once __DIR__ . '/includes/db.php';
$PAGE_TITLE = 'Find a Doctor';
include __DIR__ . '/includes/header.php';

$cities = $pdo->query("SELECT * FROM cities ORDER BY name")->fetchAll();
$specs  = $pdo->query("SELECT * FROM specialities ORDER BY name")->fetchAll();

$cityId = isset($_GET['city']) ? (int)$_GET['city'] : 0;
$specId = isset($_GET['speciality']) ? (int)$_GET['speciality'] : 0;
$q = trim($_GET['q'] ?? '');

$sql = "SELECT d.*, s.name AS speciality, c.name AS city FROM doctors d
        LEFT JOIN specialities s ON s.id=d.speciality_id
        LEFT JOIN cities c ON c.id=d.city_id WHERE d.status='approved'";
$params = [];
if ($cityId) { $sql.=" AND d.city_id=?"; $params[]=$cityId; }
if ($specId) { $sql.=" AND d.speciality_id=?"; $params[]=$specId; }
if ($q !== '') { $sql.=" AND (d.name LIKE ? OR s.name LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; }
$sql.=" ORDER BY d.experience_years DESC";

$stmt = $pdo->prepare($sql); $stmt->execute($params);
$doctors = $stmt->fetchAll();
?>
<div class="container">
  <h2 class="section-title">Find a Doctor <small>Search by city, speciality or name</small></h2>
  <form class="search-bar" method="get">
    <select name="city">
      <option value="0">All Cities</option>
      <?php foreach($cities as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $cityId==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="speciality">
      <option value="0">All Specialities</option>
      <?php foreach($specs as $s): ?>
        <option value="<?= $s['id'] ?>" <?= $specId==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <!-- <input type="text" name="q" placeholder="Doctor name…" value="<?= e($q) ?>"> -->
    <button class="btn" type="submit">Search</button>
  </form>

  <div class="grid grid-3">
    <?php foreach ($doctors as $d): ?>
      <div class="card">
        <h3><?= e($d['name']) ?></h3>
        <div class="speciality"><?= e($d['speciality'] ?? 'General') ?></div>
        <p class="muted" style="margin:10px 0 4px"> <?= e($d['city'] ?? '—') ?> · <?= e($d['address']) ?></p>
        <p class="muted" style="margin:0 0 4px"> <?= e($d['qualification']) ?></p>
        <p class="muted" style="margin:0 0 4px"> <?= (int)$d['experience_years'] ?> yrs · Fee: Rs. <?= e($d['fee']) ?></p>
        <p style="margin:8px 0 14px"><?= e(mb_substr($d['bio'] ?? '',0,120)) ?></p>
        <a class="btn btn-sm" href="book.php?doctor=<?= (int)$d['id'] ?>">Book Appointment</a>
      </div>
    <?php endforeach; ?>
    <?php if (!$doctors): ?>
      <div class="alert alert-info">No doctors found matching your filters.</div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
