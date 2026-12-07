<?php
require 'config/database.php'; require 'config/helpers.php';
expire_unpaid_bookings($pdo);
$booking=null;$searched=false;$message='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['upload_proof'])){
 $code=trim($_POST['code']??'');
 $q=$pdo->prepare("SELECT * FROM bookings WHERE booking_code=?");$q->execute([$code]);$b=$q->fetch();
 if(!$b){$message='Kode booking tidak ditemukan.';}
 elseif($b['status']!=='pending_payment' || $b['payment_status']!=='waiting_dp'){$message='Booking ini tidak sedang menunggu bukti DP.';}
 elseif(!$b['dp_deadline'] || strtotime($b['dp_deadline'])<time()){$message='Batas pembayaran telah berakhir. Booking sudah/kini akan dibatalkan.';expire_unpaid_bookings($pdo);}
 elseif(empty($_FILES['proof']['tmp_name']) || $_FILES['proof']['error']!==UPLOAD_ERR_OK){$message='Pilih file bukti transfer yang valid.';}
 else {
  $tmp=$_FILES['proof']['tmp_name'];$size=(int)$_FILES['proof']['size'];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
  $allowed=['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf'];
  if(!isset($allowed[$mime])||$size>3*1024*1024){$message='Format bukti harus JPG, PNG, atau PDF dengan ukuran maksimal 3 MB.';}
  else {
   $dir=__DIR__.'/uploads/proofs';if(!is_dir($dir))mkdir($dir,0755,true);
   $filename='proof_'.bin2hex(random_bytes(12)).'.'.$allowed[$mime];
   if(move_uploaded_file($tmp,$dir.'/'.$filename)){
    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO payment_transactions (booking_id,payment_type,method,amount,payment_status,proof_path) VALUES (?,'dp','transfer',?,'pending',?)")->execute([$b['id'],$b['dp_amount'],$filename]);
    $pdo->prepare("UPDATE bookings SET payment_status='dp_pending_verification' WHERE id=?")->execute([$b['id']]);
    $pdo->commit();$message='Bukti transfer berhasil dikirim. Menunggu verifikasi admin.';
   } else $message='File gagal diunggah. Coba kembali.';
  }
 }
}
if(isset($_GET['code'])||isset($_POST['code'])){$code=trim($_GET['code']??$_POST['code']);$searched=true;$stmt=$pdo->prepare("SELECT b.*,f.name field_name,f.area FROM bookings b JOIN fields f ON f.id=b.field_id WHERE b.booking_code=?");$stmt->execute([$code]);$booking=$stmt->fetch();}
$pageTitle='Cek Booking';include 'partials/header.php';
?>
<div class="page-head"><div class="container"><div class="eyebrow">STATUS PESANAN</div><h1 class="fw-bold">Cek booking kamu</h1><p class="muted mb-0">Masukkan kode booking untuk melihat detail pesanan dan mengirim bukti DP.</p></div></div>
<div class="container section-pad"><div class="row justify-content-center"><div class="col-lg-7"><div class="panel-card p-4">
<?php if($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>
<form method="get"><label class="form-label fw-semibold">Kode booking</label><div class="input-group"><input class="form-control" name="code" required placeholder="Contoh: KB261109ABC123" value="<?= e($_GET['code']??$_POST['code']??'') ?>"><button class="btn btn-green px-4">Cari</button></div></form>
<?php if($searched): ?><hr><?php if($booking): ?>
<h5 class="fw-bold"><?= e($booking['field_name']) ?></h5><p class="muted"><?= e($booking['area']) ?>, Cirebon</p>
<?php foreach(['booking_code'=>'Kode booking','customer_name'=>'Pemesan','booking_date'=>'Tanggal','start_time'=>'Jam mulai','duration'=>'Durasi','total_price'=>'Total','dp_amount'=>'DP 50%','paid_amount'=>'Sudah dibayar'] as $key=>$label): ?>
<div class="d-flex justify-content-between py-2 border-bottom"><span><?= $label ?></span><strong><?= in_array($key,['total_price','dp_amount','paid_amount'])?rupiah($booking[$key]):e($booking[$key]) ?></strong></div>
<?php endforeach; ?>
<div class="d-flex justify-content-between py-3"><span>Status</span><strong><?= e(strtoupper($booking['status'])) ?> · <?= e(strtoupper($booking['payment_status'])) ?></strong></div>
<?php if($booking['status']==='pending_payment' && $booking['payment_status']==='waiting_dp'): ?>
<div class="alert alert-warning small">Transfer DP sebesar <strong><?= rupiah($booking['dp_amount']) ?></strong> dalam 30 menit sejak booking dibuat. Sisa pelunasan dibayar sebelum waktu bermain.</div>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="code" value="<?= e($booking['booking_code']) ?>"><input type="hidden" name="upload_proof" value="1"><label class="form-label">Upload bukti transfer (JPG/PNG/PDF, maks. 3 MB)</label><input type="file" class="form-control mb-3" name="proof" accept=".jpg,.jpeg,.png,.pdf" required><button class="btn btn-green">Kirim Bukti Transfer</button></form>
<?php elseif($booking['payment_status']==='dp_pending_verification'): ?><div class="alert alert-info">Bukti transfer sudah dikirim dan sedang menunggu verifikasi admin.</div>
<?php elseif($booking['payment_status']==='expired'): ?><div class="alert alert-danger">Batas pembayaran DP habis. Booking dibatalkan otomatis.</div>
<?php elseif($booking['payment_status']==='forfeited'): ?><div class="alert alert-warning">Booking dibatalkan. DP yang telah dibayar hangus sesuai ketentuan.</div><?php endif; ?>
<?php else: ?><div class="alert alert-warning mb-0">Kode booking tidak ditemukan. Periksa kembali kode yang dimasukkan.</div><?php endif; ?><?php endif; ?>
</div></div></div></div>
<?php include 'partials/footer.php'; ?>
