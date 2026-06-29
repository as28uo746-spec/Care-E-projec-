<?php
require_once __DIR__ . '/db.php';
$BASE = defined('BASE_URL') ? BASE_URL : '/E-project 2026/Care/Website';
$u = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($PAGE_TITLE) ? e($PAGE_TITLE).' — CARE' : 'CARE — Online Medical Appointments' ?></title>
<link rel="icon" type="image/jpeg" href="<?= $BASE ?>/assets/Logo-sm.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="<?= $BASE ?>/assets/style.css">
</head>
<body>
<header>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand" href="<?= $BASE ?>/index.php">
      <img src="<?= $BASE ?>/assets/logo.jpeg" 
           alt="CARE Logo" 
           height="45">
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

      <span class="navbar-toggler-icon"></span>

    </button>


    <!-- Links -->
    <div class="collapse navbar-collapse" id="mainNavbar">

      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

        <li class="nav-item">
          <a class="nav-link" href="<?= $BASE ?>/index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?= $BASE ?>/doctors.php">Find Doctor</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?= $BASE ?>/news.php">Health Info</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?= $BASE ?>/about.php">About</a>
        </li>


        <?php if ($u): ?>

          <?php if ($u['role']==='admin'): ?>

            <li class="nav-item">
              <a class="nav-link" href="<?= $BASE ?>/admin/index.php">
                Admin
              </a>
            </li>

          <?php elseif ($u['role']==='doctor'): ?>

            <li class="nav-item">
              <a class="nav-link" href="<?= $BASE ?>/doctor/index.php">
                Dashboard
              </a>
            </li>

          <?php else: ?>

            <li class="nav-item">
              <a class="nav-link" href="<?= $BASE ?>/patient/index.php">
                My Account
              </a>
            </li>

          <?php endif; ?>


          <li class="nav-item">
            <a class="btn btn-primary ms-lg-2 mt-2 mt-lg-0"
               href="<?= $BASE ?>/logout.php">
              Logout
            </a>
          </li>


        <?php else: ?>


          <li class="nav-item">
            <a class="nav-link" href="<?= $BASE ?>/login.php">
              Login
            </a>
          </li>


          <li class="nav-item">
            <a class="btn btn-primary ms-lg-2 mt-2 mt-lg-0"
               href="<?= $BASE ?>/register.php">
              Register
            </a>
          </li>


        <?php endif; ?>


      </ul>

    </div>

  </div>
</nav>
</header>
<main>
