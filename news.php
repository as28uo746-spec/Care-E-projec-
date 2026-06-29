<?php
require_once __DIR__.'/includes/db.php';
$PAGE_TITLE='Health Info & News';
include __DIR__.'/includes/header.php';
$cat = $_GET['cat'] ?? '';
$sql = "SELECT * FROM news";
$params=[];
if ($cat){ $sql.=" WHERE category=?"; $params[]=$cat; }
$sql.=" ORDER BY id DESC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $items=$stmt->fetchAll();
?>
<div class="container">
  <h2 class="section-title">Health Info & News <small>Diseases, prevention, cures and the latest medical updates</small></h2>
  <div style="margin-bottom:18px;display:flex;gap:8px;flex-wrap:wrap">
    <?php foreach(['','Disease','Prevention','Cure','News','Invention'] as $c): ?>
      <a class="btn btn-sm <?= $cat===$c?'':'btn-outline' ?>" href="?cat=<?= urlencode($c) ?>"><?= $c?:'All' ?></a>
    <?php endforeach; ?>
  </div>
  <div class="grid grid-3">
    <?php foreach($items as $n): ?>
      <div class="card">
        <div class="speciality"><?= e($n['category']) ?></div>
        <h3 style="margin-top:8px"><?= e($n['title']) ?></h3>
        <p><?= nl2br(e($n['content'])) ?></p>
        <p class="muted" style="font-size:12px">Posted: <?= e($n['created_at']) ?></p>
      </div>
    <?php endforeach; ?>
    <?php if(!$items): ?><div class="alert alert-info">No articles yet.</div><?php endif; ?>
  </div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
