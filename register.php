<?php
require_once __DIR__.'/includes/auth.php';
$PAGE_TITLE='Register';
$err=''; $ok='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??'');
    $password=$_POST['password']??'';
    $name=trim($_POST['name']??'');
    $address=trim($_POST['address']??'');
    $phone=trim($_POST['phone']??'');
    $email=trim($_POST['email']??'');
    $gender=$_POST['gender']??'Male';
    $dob=$_POST['dob']??null;

    if(!$username||!$password||!$name||!$address||!$phone||!$email){
    } else {
        try {
            $pdo->beginTransaction();
            $exists=$pdo->prepare("SELECT 1 FROM users WHERE username=?");
            $exists->execute([$username]);
            if ($exists->fetch()) throw new Exception('Username already taken.');
            $hash=password_hash($password,PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users(username,password,role) VALUES(?,?,'patient')")->execute([$username,$hash]);
            $uid=$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO patients(user_id,name,address,phone,email,gender,dob) VALUES(?,?,?,?,?,?,?)")
                ->execute([$uid,$name,$address,$phone,$email,$gender,$dob?:null]);
            $pdo->commit();
            $ok='Account created! You can now login.';
        } catch(Exception $ex){ $pdo->rollBack(); $err=$ex->getMessage(); }
    }
}
include __DIR__.'/includes/header.php';
?>
<div class="container">
  <form class="form wide" method="post" id="signupForm">
    <h2>Create Account</h2>
    <?php if($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
    <?php if($ok): ?><div class="alert alert-success"><?= e($ok) ?> <a href="login.php">Login now</a></div><?php endif; ?>
    <div class="form-row">
      <div class="field"><label>Username *</label><input name="username"  ></div>
      <div class="field"><label>Password *</label><input type="password" name="password"  ></div>
    </div>
    <div class="field"><label>Full Name *</label><input name="name"  ></div>
    <div class="form-row">
      <div class="field"><label>Phone *</label><input name="phone" id="phonenumber"  ></div>
      <div class="field"><label>Email *</label><input type="email" name="email"  ></div>
    </div>
    <div class="field"><label>Address *</label><input name="address"  ></div>
    <div class="form-row">
      <div class="field"><label>Gender</label>
        <select name="gender"><option>Male</option><option>Female</option><option>Other</option></select>
      </div>
      <div class="field"><label>Date of Birth</label><input type="date" name="dob" required></div>
    </div>
    <button class="btn" type="submit" style="width:100%">Register</button>
    <p>Want to Register as <a href="<?= $BASE ?>/doctor_register.php">Doctor?</a></p>
     
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
