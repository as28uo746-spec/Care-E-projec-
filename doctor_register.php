<?php
require_once __DIR__.'/includes/auth.php';
$PAGE_TITLE='Doctor Registration';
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
    $speciality_id = $_POST['speciality_id'];
$city_id = $_POST['city_id'];

   if(
    !$username ||
    !$password ||
    !$name ||
    !$address ||
    !$phone ||
    !$email ||
    !$speciality_id ||
    !$city_id
){
        $err='All marked fields are  .';
    } elseif (empty($_FILES['certificate']['name'])){
        $err='Certificate upload is  .';
    } else {
        try {
            $pdo->beginTransaction();

            $exists=$pdo->prepare("SELECT 1 FROM users WHERE username=?");
            $exists->execute([$username]);
            if ($exists->fetch()) throw new Exception('Username already taken.');

            // ---- File upload validation ----
            $file = $_FILES['certificate'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Error uploading certificate.');
            }

            $allowedExt = ['pdf','jpg','jpeg','png'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt)) {
                throw new Exception('Certificate must be PDF, JPG or PNG.');
            }

            $maxSize = 5 * 1024 * 1024; // 5MB
            if ($file['size'] > $maxSize) {
                throw new Exception('Certificate file must be under 5MB.');
            }

            // Extra check: agar image hai to actually image honi chahiye (PDF ke liye skip)
            if (in_array($ext, ['jpg','jpeg','png'])) {
                $imgInfo = @getimagesize($file['tmp_name']);
                if ($imgInfo === false) throw new Exception('Invalid image file.');
            }

            $destDir = __DIR__ . '/uploads/certificates/';
            if (!is_dir($destDir)) mkdir($destDir, 0755, true);

            $newFileName = uniqid('cert_', true) . '.' . $ext;
            $destPath = $destDir . $newFileName;

            if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                throw new Exception('Failed to save certificate file.');
            }

            $relativePath = 'uploads/certificates/' . $newFileName;

            // ---- DB inserts ----
            $hash=password_hash($password,PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users(username,password,role) VALUES(?,?,'doctor')")
                ->execute([$username,$hash]);
            $uid=$pdo->lastInsertId();

            $pdo->prepare("INSERT INTO doctors(
user_id,
name,
speciality_id,
city_id,
address,
phone,
email,
qualification,
experience_years,
fee,
bio
)
VALUES(?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([
$uid,
$name,
$speciality_id,
$city_id,
$address,
$phone,
$email,
'',
0,
0,
''
]);
// Selected speciality ka naam nikalna
$getSpec = $pdo->prepare("SELECT name FROM specialities WHERE id=?");
$getSpec->execute([$speciality_id]);
$specName = $getSpec->fetchColumn();

$pdo->prepare("
INSERT INTO doctors_reg
(
user_id,
name,
address,
phone,
email,
gender,
dob,
specialization,
certificate_path,
status
)
VALUES
(
?,?,?,?,?,?,?,?,?,'pending'
)
")->execute([
    $uid,
    $name,
    $address,
    $phone,
    $email,
    $gender,
    $dob,
    $specName,
    $relativePath
]);

            $pdo->commit();
            $ok='Application submitted! Your account will be activated after certificate verification.';

        } catch(Exception $ex){
            $pdo->rollBack();
            // agar DB fail hua lekin file upload ho gayi thi to file delete kar do (orphan file na rahe)
            if (isset($destPath) && file_exists($destPath)) {
                @unlink($destPath);
            }
            $err=$ex->getMessage();
        }
    }
}
$specs = $pdo->query("SELECT * FROM specialities ORDER BY name")->fetchAll();
$cities = $pdo->query("SELECT * FROM cities ORDER BY name")->fetchAll();
include __DIR__.'/includes/header.php';
?>
<div class="container">
  <form class="form wide" method="post" id="doctorRegisterForm" enctype="multipart/form-data">
    <h2>Doctor Registration</h2>
    <?php if($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
    <?php if($ok): ?><div class="alert alert-success"><?= e($ok) ?> <a href="login.php">Login now</a></div><?php endif; ?>

    <div class="form-row">
      <div class="field"><label>Username *</label><input name="username"  ></div>
      <div class="field"><label>Password *</label><input type="password" name="password"  ></div>
    </div>
    <div class="field"><label>Full Name *</label><input name="name"  ></div>
    <div class="form-row">
      <div class="field"><label>Phone *</label><input name="phone" id="phonenumber"  > </div>
      <div class="field"><label>Email *</label><input type="email" name="email"  ></div>
    </div>
    <div class="field"><label>Address *</label><input name="address"  ></div>
    <div class="field">

        <label>Speciality *</label>
        
        <select name="speciality_id" class="form-select"  > 
            <option value="">Select Speciality</option>
            
            <?php foreach($specs as $s){ ?>
            
            <option value="<?= $s['id'] ?>">
                <?= e($s['name']) ?>
            </option>
            
            <?php } ?>
            
        </select>
    </div>
    <div class="field">
<label>City *</label>

<select name="city_id" class="form-select"  >
    <option value="">Select City</option>

    <?php foreach($cities as $c){ ?>

        <option value="<?= $c['id'] ?>">
            <?= e($c['name']) ?>
        </option>

    <?php } ?>
</select>
    </div>
    <div class="form-row">
      <div class="field"><label>Gender</label>
        <select name="gender"><option>Male</option><option>Female</option><option>Other</option></select>
      </div>
      <div class="field"><label>Date of Birth</label><input type="date" name="dob"></div>
    </div>
    <div class="field">
      <label>Upload Certificate (PDF/JPG/PNG, max 5MB) *</label>
      <input type="file" name="certificate" accept=".pdf,.jpg,.jpeg,.png" class="form-control"  >
    </div>
    <button class="btn" type="submit" style="width:100%">Submit Application</button>
    <p>Want to Register as <a href="register.php">Patient?</a></p>
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>