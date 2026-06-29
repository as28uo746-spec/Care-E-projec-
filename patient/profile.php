<?php
require_once __DIR__.'/../includes/auth.php';
require_role('patient');
$PAGE_TITLE='My Profile';
$u=current_user();
$p=$pdo->prepare("SELECT * FROM patients WHERE user_id=?"); $p->execute([$u['id']]); $p=$p->fetch();
$ok='';
if($_SERVER['REQUEST_METHOD']==='POST' && $p){
    $pdo->prepare("UPDATE patients SET name=?,address=?,phone=?,email=?,gender=?,dob=? WHERE id=?")
        ->execute([$_POST['name'],$_POST['address'],$_POST['phone'],$_POST['email'],$_POST['gender'],$_POST['dob']?:null,$p['id']]);
    $ok='Profile saved.';
    $p=$pdo->prepare("SELECT * FROM patients WHERE user_id=?"); $p->execute([$u['id']]); $p=$p->fetch();
}
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">My Profile</h2>
  <?php if($ok): ?><div class="alert alert-success"><?= e($ok) ?></div><?php endif; ?>
  <form method="post" class="form wide" style="margin:0;max-width:none">
    <div class="field"><label>Name</label><input name="name" required value="<?= e($p['name']) ?>"></div>
    <div class="form-row">
      <div class="field"><label>Phone</label><input name="phone" required value="<?= e($p['phone']) ?>"></div>
      <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($p['email']) ?>"></div>
    </div>
    <div class="field"><label>Address</label><input name="address" required value="<?= e($p['address']) ?>"></div>
    <div class="form-row">
      <div class="field"><label>Gender</label><select name="gender">
        <?php foreach(['Male','Female','Other'] as $g): ?><option <?= $p['gender']===$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?>
      </select></div>
      <div class="field"><label>DOB</label><input type="date" name="dob" value="<?= e($p['dob']) ?>"></div>
    </div>
    <button class="btn">Save</button>
  </form>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
