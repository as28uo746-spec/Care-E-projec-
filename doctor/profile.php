<?php
require_once __DIR__.'/../includes/auth.php';
require_role('doctor');
$PAGE_TITLE='My Profile';
$u=current_user();
$doc=$pdo->prepare("SELECT * FROM doctors WHERE user_id=?"); $doc->execute([$u['id']]); $doc=$doc->fetch();
$cities=$pdo->query("SELECT * FROM cities ORDER BY name")->fetchAll();
$specs=$pdo->query("SELECT * FROM specialities ORDER BY name")->fetchAll();
$ok='';
if($_SERVER['REQUEST_METHOD']==='POST' && $doc){
    $pdo->prepare("UPDATE doctors SET name=?,speciality_id=?,city_id=?,address=?,phone=?,email=?,qualification=?,experience_years=?,fee=?,bio=? WHERE id=?")
        ->execute([
            $_POST['name'],$_POST['speciality_id']?:null,$_POST['city_id']?:null,
            $_POST['address'],$_POST['phone'],$_POST['email'],$_POST['qualification'],
            (int)$_POST['experience_years'],(float)$_POST['fee'],$_POST['bio'],$doc['id']
        ]);
    $ok='Profile saved.';
    $doc=$pdo->prepare("SELECT * FROM doctors WHERE user_id=?"); $doc->execute([$u['id']]); $doc=$doc->fetch();
}
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">My Profile</h2>
  <?php if($ok): ?><div class="alert alert-success"><?= e($ok) ?></div><?php endif; ?>
  <?php if(!$doc): ?><div class="alert alert-info">No profile assigned. Contact admin.</div>
  <?php else: ?>
    <form method="post" class="form wide" style="margin:0;max-width:none">
      <div class="field"><label>Name</label><input name="name" required value="<?= e($doc['name']) ?>"></div>
      <div class="form-row">
        <div class="field"><label>Speciality</label><select name="speciality_id">
          <?php foreach($specs as $s): ?><option value="<?= $s['id'] ?>" <?= $doc['speciality_id']==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
        </select></div>
        <div class="field"><label>City</label><select name="city_id">
          <?php foreach($cities as $c): ?><option value="<?= $c['id'] ?>" <?= $doc['city_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
        </select></div>
      </div>
      <div class="field"><label>Address</label><input name="address" required value="<?= e($doc['address']) ?>"></div>
      <div class="form-row">
        <div class="field"><label>Phone</label><input name="phone" required value="<?= e($doc['phone']) ?>"></div>
        <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($doc['email']) ?>"></div>
      </div>
      <div class="field"><label>Qualification</label><input name="qualification" value="<?= e($doc['qualification']) ?>"></div>
      <div class="form-row">
        <div class="field"><label>Experience (years)</label><input type="number" name="experience_years" value="<?= e($doc['experience_years']) ?>"></div>
        <div class="field"><label>Fee (Rs.)</label><input type="number" step="0.01" name="fee" value="<?= e($doc['fee']) ?>"></div>
      </div>
      <div class="field"><label>Bio</label><textarea name="bio" rows="4"><?= e($doc['bio']) ?></textarea></div>
      <button class="btn">Save Profile</button>
    </form>
  <?php endif; ?>
</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
