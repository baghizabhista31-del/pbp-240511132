<?php
require 'config/database.php'; require 'config/helpers.php';
$pageTitle='Booking Lapangan Mini Soccer';
$stmt=$pdo->query("SELECT * FROM fields WHERE is_active=1 ORDER BY id DESC");
$fields=$stmt->fetchAll();
include 'partials/header.php';
?>
<header class="hero">
 <div class="container"><div class="row align-items-center">
  <div class="col-lg-7">
   <div class="eyebrow text-lime mb-3" style="color:#b8f34a">PLAY MORE · BOOK EASIER</div>
   <h1>Waktunya main.<br><span>Lapangan sudah siap.</span></h1>
   <p class="mt-4">Temukan dan booking lapangan mini soccer di wilayah Cirebon dengan proses yang praktis, cepat, dan transparan.</p>
   <div class="d-flex flex-wrap gap-3 mt-4"><a href="#lapangan" class="btn btn-green btn-lg px-4">Cari Lapangan <i class="bi bi-arrow-right ms-2"></i></a><a href="cek-booking.php" class="btn btn-outline-light btn-lg">Cek Pesanan</a></div>
   <div class="d-flex gap-4 mt-5 small text-light"><span><i class="bi bi-check-circle-fill me-2" style="color:#b8f34a"></i>Pilihan lapangan</span><span><i class="bi bi-check-circle-fill me-2" style="color:#b8f34a"></i>Pilih jadwal</span></div>
  </div>
  <div class="col-lg-5"><div class="hero-ball"><i class="bi bi-dribbble"></i></div></div>
 </div></div>
</header>
<section class="section-pad" id="lapangan">
 <div class="container">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3"><div><div class="eyebrow">PILIH TEMPAT BERMAIN</div><h2 class="section-title mb-0">Lapangan pilihan di Cirebon</h2><p class="muted mt-2 mb-0">Pilih lokasi dan jadwal yang sesuai. Booking online menggunakan DP 50% melalui transfer.</p></div><span class="badge text-bg-light border px-3 py-2"><?= count($fields) ?> lapangan tersedia</span></div>
  <div class="row g-4">
   <?php foreach($fields as $field): ?>
   <div class="col-md-6 col-lg-4"><div class="field-card h-100">
    <div class="field-visual"><i class="bi bi-dribbble"></i><span class="position-absolute bottom-0 end-0 m-3 badge bg-light text-dark">Mini Soccer</span></div>
    <div class="card-body d-flex flex-column"><div class="small muted mb-2"><i class="bi bi-geo-alt me-1"></i><?= e($field['area']) ?>, Cirebon</div><h5 class="fw-bold"><?= e($field['name']) ?></h5><p class="muted small flex-grow-1"><?= e($field['description']) ?></p><div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2"><div><div class="price"><?= rupiah($field['price_per_hour']) ?></div><small class="muted">per jam</small></div><a class="btn btn-green" href="booking.php?field=<?= (int)$field['id'] ?>">Booking <i class="bi bi-arrow-right"></i></a></div></div>
   </div></div>
   <?php endforeach; ?>
   <?php if(!$fields): ?><div class="col-12"><div class="alert alert-info">Belum ada data lapangan. Admin dapat menambahkan lapangan melalui dashboard.</div></div><?php endif; ?>
  </div>
 </div>
</section>
<section class="section-pad bg-white" id="cara-booking"><div class="container">
 <div class="text-center mb-5"><div class="eyebrow">MUDAH DAN PRAKTIS</div><h2 class="section-title">Cara booking lapangan</h2><p class="muted">Hanya beberapa langkah untuk mengamankan jadwal bermain.</p></div>
 <div class="row g-4">
 <?php $steps=[['bi-search','Pilih lapangan','Cari lapangan dan tentukan lokasi yang cocok.'],['bi-calendar-check','Tentukan jadwal','Pilih tanggal serta jam yang masih tersedia.'],['bi-person-lines-fill','Isi data pemesan','Masukkan nama, nomor WhatsApp, dan metode pembayaran.'],['bi-qr-code','Bayar DP','Transfer DP 50% dan unggah bukti untuk diverifikasi admin.']]; foreach($steps as $i=>$s): ?>
 <div class="col-md-6 col-lg-3"><div class="h-100 p-3"><div class="steps-num mb-3"><?= $i+1 ?></div><div class="feature-icon mb-3"><i class="bi <?= $s[0] ?>"></i></div><h5 class="fw-bold"><?= $s[1] ?></h5><p class="muted small"><?= $s[2] ?></p></div></div>
 <?php endforeach; ?>
 </div></div></section>
<section class="section-pad"><div class="container"><div class="panel-card p-4 p-lg-5 d-lg-flex align-items-center justify-content-between"><div><div class="eyebrow">SUDAH PUNYA KODE BOOKING?</div><h2 class="section-title">Cek status pesananmu.</h2><p class="muted mb-lg-0">Lihat detail dan status konfirmasi booking dengan kode pesanan.</p></div><a href="cek-booking.php" class="btn btn-dark btn-lg mt-3 mt-lg-0">Cek Booking <i class="bi bi-arrow-right ms-2"></i></a></div></div></section>
<?php include 'partials/footer.php'; ?>
