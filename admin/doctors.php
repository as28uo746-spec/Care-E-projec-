<?php
require_once __DIR__.'/../includes/auth.php';
require_role('admin');
$PAGE_TITLE='Manage Doctors';

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!empty($_POST['add'])){
        try{
            $pdo->beginTransaction();
            $hash=password_hash($_POST['password'],PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users(username,password,role) VALUES(?,?,'doctor')")
                ->execute([$_POST['username'],$hash]);
            $uid=$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO doctors(user_id,name,speciality_id,city_id,address,phone,email,qualification,experience_years,fee,bio,status)
                VALUES(?,?,?,?,?,?,?,?,?,?,?,'approved')")->execute([
                $uid,$_POST['name'],$_POST['speciality_id']?:null,$_POST['city_id']?:null,
                $_POST['address'],$_POST['phone'],$_POST['email'],$_POST['qualification'],
                (int)$_POST['experience_years'],(float)$_POST['fee'],$_POST['bio']
            ]);
            $pdo->commit();
        }catch(Exception $e){ $pdo->rollBack(); $ERR=$e->getMessage(); }
    } elseif(!empty($_POST['del'])){
        $pdo->prepare("DELETE FROM doctors WHERE id=?")->execute([(int)$_POST['del']]);
    } elseif(!empty($_POST['approve'])){
        $pdo->prepare("UPDATE doctors SET status='approved' WHERE id=?")->execute([(int)$_POST['approve']]);
    } elseif(!empty($_POST['reject'])){
        $pdo->prepare("DELETE FROM doctors WHERE id=? AND status='pending'")->execute([(int)$_POST['reject']]);
    } elseif(!empty($_POST['edit'])){
        $pdo->prepare("UPDATE doctors SET name=?, speciality_id=?, city_id=?, address=?, phone=?, email=?, qualification=?, experience_years=?, fee=?, bio=? WHERE id=?")
            ->execute([
                $_POST['e_name'], $_POST['e_speciality_id']?:null, $_POST['e_city_id']?:null,
                $_POST['e_address'], $_POST['e_phone'], $_POST['e_email'], $_POST['e_qualification'],
                (int)$_POST['e_experience_years'], (float)$_POST['e_fee'], $_POST['e_bio'],
                (int)$_POST['edit']
            ]);
    }
    if(empty($ERR)) redirect('doctors.php');
}
$cities=$pdo->query("SELECT * FROM cities ORDER BY name")->fetchAll();
$specs=$pdo->query("SELECT * FROM specialities ORDER BY name")->fetchAll();
$docs=$pdo->query("SELECT d.*,s.name AS sp,c.name AS ct,u.username,r.certificate_path FROM doctors d
  LEFT JOIN specialities s ON s.id=d.speciality_id
  LEFT JOIN cities c ON c.id=d.city_id
  LEFT JOIN users u ON u.id=d.user_id
  LEFT JOIN doctors_reg r ON r.user_id=d.user_id ORDER BY d.id DESC")->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="dash">
<?php include __DIR__.'/_sidebar.php'; ?>
<div>
  <h2 class="section-title">Doctors</h2>
  <?php if(!empty($ERR)): ?><div class="alert alert-error"><?= e($ERR) ?></div><?php endif; ?>
  <details class="card" style="margin-bottom:18px"><summary style="cursor:pointer;font-weight:600;color:var(--primary-dark)">+ Add New Doctor</summary>
    <form method="post" style="margin-top:14px">
      <div class="form-row">
        <div class="field"><label>Login Username *</label><input name="username" required></div>
        <div class="field"><label>Login Password *</label><input name="password" required></div>
      </div>
      <div class="field"><label>Doctor Name *</label><input name="name" required></div>
      <div class="form-row">
        <div class="field"><label>Speciality</label><select name="speciality_id"><option value="">—</option>
          <?php foreach($specs as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?>
        </select></div>
        <div class="field"><label>City</label><select name="city_id"><option value="">—</option>
          <?php foreach($cities as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
        </select></div>
      </div>
      <div class="field"><label>Address *</label><input name="address" required></div>
      <div class="form-row">
        <div class="field"><label>Phone *</label><input name="phone" required></div>
        <div class="field"><label>Email *</label><input type="email" name="email" required></div>
      </div>
      <div class="field"><label>Qualification</label><input name="qualification"></div>
      <div class="form-row">
        <div class="field"><label>Experience (years)</label><input type="number" name="experience_years" value="0"></div>
        <div class="field"><label>Fee (Rs.)</label><input type="number" step="0.01" name="fee" value="0"></div>
      </div>
      <div class="field"><label>Bio</label><textarea name="bio" rows="3"></textarea></div>
      <button class="btn" type="submit" name="add" value="1">Add Doctor</button>
    </form>
  </details>
  <div class="table-wrap">
  <table class="data">
    <tr><th>ID</th><th>Name</th><th>Login</th><th>Speciality</th><th>City</th><th>Phone</th><th>Status</th><th>Certificate</th><th></th></tr>
    <?php foreach($docs as $d): ?>
      <tr style="<?= $d['status']==='pending' ? 'background:#fff8e1' : '' ?>">
        <td><?= $d['id'] ?></td><td><?= e($d['name']) ?></td><td><?= e($d['username']) ?></td>
        <td><?= e($d['sp']) ?></td><td><?= e($d['ct']) ?></td><td><?= e($d['phone']) ?></td>
        <td><?= $d['status']==='approved' ? '<span style="color:green">Approved</span>' : '<span style="color:#b8860b">Pending</span>' ?></td>
        <td><?= $d['certificate_path'] ? '<a href="../'.e($d['certificate_path']).'" target="_blank">View</a>' : '—' ?></td>
        <td style="white-space:nowrap">
          <?php if($d['status']==='pending'): ?>
            <form method="post" style="display:inline"><button class="btn btn-sm" name="approve" value="<?= $d['id'] ?>">Approve</button></form>
            <form method="post" style="display:inline" onsubmit="return confirm('Reject and delete this application?')"><button class="btn btn-sm btn-danger" name="reject" value="<?= $d['id'] ?>">Reject</button></form>
          <?php else: ?>
            <button type="button" class="btn btn-sm" onclick="document.getElementById('edit-<?= $d['id'] ?>').style.display='flex'">Edit</button>
            <form method="post" style="display:inline" onsubmit="return confirm('Delete this doctor?')"><button class="btn btn-sm btn-danger" name="del" value="<?= $d['id'] ?>">Delete</button></form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  </div>

  <?php foreach($docs as $d): if($d['status']!=='approved') continue; ?>
    <div class="modal-overlay" id="edit-<?= $d['id'] ?>" style="display:none">
      <div class="modal-box">
        <h3>Edit Dr. <?= e($d['name']) ?></h3>
        <form method="post">
          <div class="field"><label>Doctor Name *</label><input name="e_name" value="<?= e($d['name']) ?>" required></div>
          <div class="field"><label>Phone *</label><input name="e_phone" value="<?= e($d['phone']) ?>" required></div>
          <div class="field"><label>Email *</label><input type="email" name="e_email" value="<?= e($d['email']) ?>" required></div>
          <div class="field"><label>Address *</label><input name="e_address" value="<?= e($d['address']) ?>" required></div>
          <div class="field"><label>Speciality</label><select name="e_speciality_id"><option value="">—</option>
            <?php foreach($specs as $s): ?><option value="<?= $s['id'] ?>" <?= $d['speciality_id']==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
          </select></div>
          <div class="field"><label>City</label><select name="e_city_id"><option value="">—</option>
            <?php foreach($cities as $c): ?><option value="<?= $c['id'] ?>" <?= $d['city_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
          </select></div>
          <div class="field"><label>Qualification</label><input name="e_qualification" value="<?= e($d['qualification']) ?>"></div>
          <div class="field"><label>Experience (years)</label><input type="number" name="e_experience_years" value="<?= (int)$d['experience_years'] ?>"></div>
          <div class="field"><label>Fee (Rs.)</label><input type="number" step="0.01" name="e_fee" value="<?= e($d['fee']) ?>"></div>
          <div class="field"><label>Bio</label><textarea name="e_bio" rows="3"><?= e($d['bio']) ?></textarea></div>
          <div style="display:flex;gap:10px">
            <button class="btn" type="submit" name="edit" value="<?= $d['id'] ?>">Save Changes</button>
            <button class="btn btn-outline" type="button" onclick="document.getElementById('edit-<?= $d['id'] ?>').style.display='none'">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  <?php endforeach; ?>

</div></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
