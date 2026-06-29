<?php
require_once __DIR__.'/../includes/auth.php';
require_role('admin');
$PAGE_TITLE='News & Info';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!empty($_POST['add'])){
        $pdo->prepare("INSERT INTO news(title,category,content) VALUES(?,?,?)")
            ->execute([$_POST['title'],$_POST['category'],$_POST['content']]);
    } elseif(!empty($_POST['del'])){
        $pdo->prepare("DELETE FROM news WHERE id=?")->execute([(int)$_POST['del']]);
    }
    redirect('news.php');
}
$rows=$pdo->query("SELECT * FROM news ORDER BY id DESC")->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">News & Health Info</h2>
  <details class="card" style="margin-bottom:18px"><summary style="cursor:pointer;font-weight:600;color:var(--primary-dark)">+ Add Article</summary>
    <form method="post" style="margin-top:14px">
      <div class="field"><label>Title</label><input name="title" required></div>
      <div class="field"><label>Category</label><select name="category">
        <?php foreach(['Disease','Prevention','Cure','News','Invention'] as $c): ?><option><?= $c ?></option><?php endforeach; ?>
      </select></div>
      <div class="field"><label>Content</label><textarea name="content" rows="5" required></textarea></div>
      <button class="btn" name="add" value="1">Publish</button>
    </form>
  </details>
  <div class="table-wrap">
  <table class="data">
    <tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th></th></tr>
    <?php foreach($rows as $r): ?>
      <tr><td><?= $r['id'] ?></td><td><?= e($r['title']) ?></td><td><?= e($r['category']) ?></td><td><?= e($r['created_at']) ?></td>
        <td><form method="post" onsubmit="return confirm('Delete?')"><button class="btn btn-sm btn-danger" name="del" value="<?= $r['id'] ?>">Delete</button></form></td></tr>
    <?php endforeach; ?>
  </table>
  </div>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>

