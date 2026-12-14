<?php
$title = isset($title) ? $title : 'Bus Management System';
$assetPrefix = isset($assetPrefix) ? $assetPrefix : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= $assetPrefix ?>assets/css/style.css?v=2">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center" href="<?= $assetPrefix ?>index.php">
      <span class="brand-mark">B</span>
      <span>BusFlow</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

        <?php if (is_admin()): ?>

          <li class="nav-item">
            <span class="nav-user">
              Admin: <?= e(isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Administrator') ?>
            </span>
          </li>

          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>admin/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>admin/routes.php">Routes</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>admin/buses.php">Buses</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>admin/bookings.php">Bookings</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>admin/users.php">Users</a></li>

          <li class="nav-item ms-lg-2">
            <a class="btn btn-primary btn-sm" href="<?= $assetPrefix ?>admin/logout.php">Logout</a>
          </li>

        <?php elseif (is_user()): ?>

          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>user/search.php">Search Bus</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>user/my_bookings.php">My Bookings</a></li>

          <li class="nav-item ms-lg-3">
            <div class="profile-box">

              <div class="profile-avatar">
                <?= strtoupper(substr(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'U', 0, 1)) ?>
              </div>

              <div class="profile-text">
                <strong><?= e(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User') ?></strong>
                <span>Passenger</span>
              </div>

              <a class="btn btn-outline-primary btn-sm profile-logout" href="<?= $assetPrefix ?>user/logout.php">Sign out</a>

            </div>
          </li>

        <?php else: ?>

          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>user/search.php">Search Bus</a></li>

          <li class="nav-item ms-lg-2">
            <a class="btn btn-primary btn-sm" href="<?= $assetPrefix ?>user/login.php">Login</a>
          </li>

        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<main class="py-4">
