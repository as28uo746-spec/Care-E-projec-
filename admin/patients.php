<?php
require_once __DIR__.'/../includes/auth.php';
require_role('admin');
$PAGE_TITLE='Patients';
if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['del'])){
    $pdo->prepare("DELETE FROM patients WHERE id=?")->execute([(int)$_POST['del']]);
    redirect('patients.php');
}
$rows=$pdo->query("SELECT p.*,u.username FROM patients p JOIN users u ON u.id=p.user_id ORDER BY p.id DESC")->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">Patients</h2>
  <div class="table-wrap">
  <table class="data">
    <tr><th>ID</th><th>Name</th><th>Login</th><th>Phone</th><th>Email</th><th>Gender</th><th></th></tr>
    <?php foreach($rows as $r): ?>
      <tr><td><?= $r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['username']) ?></td>
        <td><?= e($r['phone']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['gender']) ?></td>
        <td><form method="post" onsubmit="return confirm('Delete?')"><button class="btn btn-sm btn-danger" name="del" value="<?= $r['id'] ?>">Delete</button></form></td></tr>
    <?php endforeach; ?>
  </table>
  </div>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>

