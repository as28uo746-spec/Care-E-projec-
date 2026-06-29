<?php
require_once __DIR__.'/../includes/auth.php';
require_role('admin');
$PAGE_TITLE='Manage Cities';

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!empty($_POST['add'])){
        $pdo->prepare("INSERT IGNORE INTO cities(name) VALUES(?)")->execute([trim($_POST['name'])]);
    } elseif(!empty($_POST['del'])){
        $pdo->prepare("DELETE FROM cities WHERE id=?")->execute([(int)$_POST['del']]);
    }
    redirect('cities.php');
}
$cities=$pdo->query("SELECT * FROM cities ORDER BY name")->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">Cities</h2>
  <form method="post" class="search-bar">
    <input name="name" required placeholder="New city name…">
    <button class="btn" type="submit" name="add" value="1">Add City</button>
  </form>
  <div class="table-wrap">
  <table class="data">
    <tr><th>ID</th><th>Name</th><th></th></tr>
    <?php foreach($cities as $c): ?>
      <tr><td><?= $c['id'] ?></td><td><?= e($c['name']) ?></td>
        <td><form method="post" onsubmit="return confirm('Delete?')"><button class="btn btn-sm btn-danger" name="del" value="<?= $c['id'] ?>">Delete</button></form></td>
      </tr>
    <?php endforeach; ?>
  </table>
  </div>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>

