<?php
require 'config/database.php'; require 'config/helpers.php';
$code=trim($_GET['code']??''); $stmt=$pdo->prepare("SELECT b.*,f.name field_name,f.area FROM bookings b JOIN fields f ON f.id=b.field_id WHERE b.booking_code=?");$stmt->execute([$code]);$booking=$stmt->fetch();
if(!$booking){set_flash('Data booking tidak ditemukan.','danger');redirect('index.php');}
$pageTitle='Booking berhasil';include 'partials/header.php';
?>
<div class="container section-pad"><div class="row justify-content-center"><div class="col-lg-7"><div class="panel-card p-4 p-md-5 text-center">
<div class="feature-icon mx-auto mb-3" style="width:64px;height:64px;font-size:2rem"><i class="bi bi-check-lg"></i></div><div class="eyebrow">BOOKING DIBUAT</div><h1 class="fw-bold">Selesaikan pembayaran DP</h1><p class="muted">Simpan kode booking dan kirim bukti transfer sebelum batas 30 menit.</p>
<div class="bg-light rounded-3 p-3 my-4"><div class="small muted">KODE BOOKING</div><div class="fs-3 fw-bold" id="bookingCode"><?= e($booking['booking_code']) ?></div><button class="btn btn-sm btn-outline-secondary mt-2" onclick="navigator.clipboard.writeText(document.getElementById('bookingCode').textContent)">Salin kode</button></div>
<div class="text-start"><div class="d-flex justify-content-between py-2 border-bottom"><span>Lapangan</span><strong><?= e($booking['field_name']) ?></strong></div><div class="d-flex justify-content-between py-2 border-bottom"><span>Tanggal</span><strong><?= date('d-m-Y',strtotime($booking['booking_date'])) ?></strong></div><div class="d-flex justify-content-between py-2 border-bottom"><span>Jam</span><strong><?= e(substr($booking['start_time'],0,5)) ?> · <?= (int)$booking['duration'] ?> jam</strong></div><div class="d-flex justify-content-between py-2 border-bottom"><span>Total</span><strong><?= rupiah($booking['total_price']) ?></strong></div><div class="d-flex justify-content-between py-2"><span>DP 50%</span><strong class="price"><?= rupiah($booking['dp_amount']) ?></strong></div></div>
<div class="alert alert-warning text-start small mt-3 mb-4">Transfer DP maksimal 30 menit. Jika belum terverifikasi sampai batas waktu, booking otomatis dibatalkan dan slot dibuka kembali. Sisa 50% dilunasi sebelum bermain. DP tidak dapat dikembalikan jika pelanggan membatalkan setelah DP terverifikasi.</div>
<a href="cek-booking.php?code=<?= e(urlencode($booking['booking_code'])) ?>" class="btn btn-green">Cek Booking & Upload Bukti</a> <a href="index.php" class="btn btn-outline-dark">Beranda</a>
</div></div></div></div>
<?php include 'partials/footer.php'; ?>
