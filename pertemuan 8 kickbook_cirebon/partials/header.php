<?php
$pageTitle = $pageTitle ?? 'KickBook Cirebon';
$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | KickBook Cirebon</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= isset($isAdminPage) && $isAdminPage ? '../assets/style.css' : 'assets/style.css' ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
 <div class="container">
<a class="navbar-brand fw-bold"
   href="<?= (isset($isAdminPage) && $isAdminPage) ? 'dashboard.php' : 'index.php' ?>">
    <span class="brand-mark">K</span>
    KickBook <span class="brand-light">Cirebon</span>
</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="mainNav">
   <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
    <?php if (!isset($isAdminPage) || !$isAdminPage): ?>
      <li class="nav-item"><a class="nav-link" href="index.php#lapangan">Lapangan</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php#cara-booking">Cara Booking</a></li>
      <li class="nav-item"><a class="nav-link" href="cek-booking.php">Cek Booking</a></li>
      <li class="nav-item"><a class="btn btn-green btn-sm px-3 ms-lg-2" href="index.php#lapangan">Booking Sekarang</a></li>
    <?php else: ?>
      <li class="nav-item"><a class="nav-link" href="../index.php">Lihat Website</a>
      <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="lapangan.php">Lapangan</a></li>
      <li class="nav-item"><a class="nav-link" href="pesanan.php">Pesanan</a></li>
      <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="logout.php">Keluar</a></li>
    <?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<?php if ($flash): ?>
<div class="container mt-3"><div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert"><?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
<?php endif; ?>
