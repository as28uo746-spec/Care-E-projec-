<?php
require_once __DIR__.'/includes/auth.php';
$PAGE_TITLE='Login';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $u=trim($_POST['username']??''); $p=$_POST['password']??'';
    if (login_user($u,$p)){
        $role=$_SESSION['user']['role'];
        if ($role==='admin') redirect('admin/index.php');
        if ($role==='doctor') redirect('doctor/index.php');
        redirect('patient/index.php');
    } else $err='Invalid username or password.';
}
include __DIR__.'/includes/header.php';
?>
<div class="container">
  <form class="form"id="loginForm" method="post">
    <h2>Login to CARE</h2>
    <?php if($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
    <div class="field"><label>Username</label><input name="username"  ></div>
    <div class="field"><label>Password</label><input type="password" name="password"  ></div>
    <button class="btn" type="submit" style="width:100%">Login</button>
    <!-- <p class="muted" style="margin-top:14px;text-align:center">No account? <a href="register.php">Register as Patient</a></p>
    <p class="muted" style="font-size:12px;text-align:center;margin-top:14px">
      Demo: admin/admin123 · dr.sharma/doctor123 · patient1/patient123
    </p> -->
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
