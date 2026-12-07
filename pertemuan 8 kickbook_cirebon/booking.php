<?php
require 'config/database.php'; require 'config/helpers.php';
expire_unpaid_bookings($pdo);
$id=(int)($_GET['field']??0);
$stmt=$pdo->prepare("SELECT * FROM fields WHERE id=? AND is_active=1"); $stmt->execute([$id]); $field=$stmt->fetch();
if(!$field){set_flash('Lapangan tidak ditemukan.','danger');redirect('index.php#lapangan');}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['customer_name']??''); $phone=trim($_POST['phone']??''); $email=trim($_POST['email']??'');
 $date=$_POST['booking_date']??''; $start=$_POST['start_time']??''; $duration=(int)($_POST['duration']??1);
 if($name===''||$phone===''||$date===''||$start==='')$errors[]='Lengkapi semua data wajib.';
 if(!preg_match('/^[0-9+ -]{9,18}$/',$phone))$errors[]='Nomor WhatsApp tidak valid.';
 if($duration<1||$duration>4)$errors[]='Durasi booking harus 1 sampai 4 jam.';
 if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||$date<date('Y-m-d'))$errors[]='Tanggal booking tidak valid atau sudah lewat.';
 if(!preg_match('/^\d{2}:\d{2}$/',$start))$errors[]='Jam mulai tidak valid.';
 if(!$errors){
  $startTime=strtotime($date.' '.$start); $endTime=$startTime+($duration*3600);
  if(date('H:i',$startTime)>='23:00' || date('H:i',$endTime)>'23:00')$errors[]='Pilih jam dalam rentang operasional 06.00–23.00.';
 }
 if(!$errors){
  $check=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE field_id=? AND booking_date=? AND status IN ('pending_payment','confirmed') AND (status='confirmed' OR dp_deadline > NOW()) AND start_time < ? AND ADDTIME(start_time, SEC_TO_TIME(duration*3600)) > ?");
  $check->execute([$id,$date,date('H:i:s',$endTime),$start]);
  if((int)$check->fetchColumn()>0)$errors[]='Jadwal tersebut sudah dipesan. Silakan pilih jam lain.';
 }
 if(!$errors){
  $code='KB'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
  $total=(int)$field['price_per_hour']*$duration; $dp=booking_dp($total);
  $pdo->beginTransaction();
  try {
   $insert=$pdo->prepare("INSERT INTO bookings (booking_code,field_id,customer_name,phone,email,booking_date,start_time,duration,total_price,dp_amount,booking_source,payment_status,status,dp_deadline) VALUES (?,?,?,?,?,?,?,?,?,?,'online','waiting_dp','pending_payment',DATE_ADD(NOW(),INTERVAL 30 MINUTE))");
   $insert->execute([$code,$id,$name,$phone,$email?:null,$date,$start,$duration,$total,$dp]);
   $pdo->commit();
  } catch(Throwable $e) { $pdo->rollBack(); throw $e; }
  redirect('booking-sukses.php?code='.urlencode($code));
 }
}
$pageTitle='Booking '.$field['name']; include 'partials/header.php';
?>
<div class="page-head"><div class="container"><div class="eyebrow">FORM PEMESANAN ONLINE</div><h1 class="fw-bold mb-1">Booking lapangan</h1><p class="muted mb-0">Amankan jadwal dengan membayar DP melalui transfer bank.</p></div></div>
<div class="container section-pad"><div class="row g-4 justify-content-center">
<div class="col-lg-7"><div class="panel-card p-4">
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" id="bookingForm">
<h5 class="fw-bold mb-3">Data pemesan</h5>
<div class="mb-3"><label class="form-label">Nama lengkap *</label><input class="form-control" name="customer_name" required value="<?= e($_POST['customer_name']??'') ?>"></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Nomor WhatsApp *</label><input class="form-control" name="phone" required placeholder="08xxxxxxxxxx" value="<?= e($_POST['phone']??'') ?>"></div><div class="col-md-6 mb-3"><label class="form-label">Email (opsional)</label><input type="email" class="form-control" name="email" value="<?= e($_POST['email']??'') ?>"></div></div>
<hr><h5 class="fw-bold mb-3">Jadwal bermain</h5>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Tanggal *</label><input type="date" min="<?= date('Y-m-d') ?>" class="form-control" name="booking_date" required value="<?= e($_POST['booking_date']??'') ?>"></div><div class="col-md-6 mb-3"><label class="form-label">Jam mulai *</label><select class="form-select" name="start_time" required><option value="">Pilih jam</option><?php for($h=6;$h<=21;$h++): foreach(['00','30'] as $m): $t=sprintf('%02d:%s',$h,$m); ?><option value="<?= $t ?>" <?= (($_POST['start_time']??'')===$t)?'selected':'' ?>><?= $t ?></option><?php endforeach; endfor; ?></select></div></div>
<div class="mb-3"><label class="form-label">Durasi</label><select class="form-select" name="duration" id="duration"><?php for($d=1;$d<=4;$d++): ?><option value="<?= $d ?>" <?= (($_POST['duration']??1)==$d)?'selected':'' ?>><?= $d ?> jam</option><?php endfor; ?></select></div>
<div class="alert alert-info small"><strong>Pembayaran online:</strong> DP 50% dibayar melalui transfer bank. Setelah booking dibuat, kamu punya waktu 30 menit untuk mengirim bukti transfer. Admin akan memverifikasi pembayaran.</div>
<div class="alert alert-warning small">Sisa 50% wajib dilunasi sebelum waktu bermain dimulai. DP yang sudah dibayar tidak dapat dikembalikan jika pelanggan membatalkan booking.</div>
<button class="btn btn-green btn-lg w-100">Buat Booking <i class="bi bi-arrow-right ms-2"></i></button>
</form></div></div>
<div class="col-lg-4"><div class="panel-card p-4"><div class="feature-icon mb-3"><i class="bi bi-dribbble"></i></div><div class="small muted"><?= e($field['area']) ?>, Cirebon</div><h4 class="fw-bold"><?= e($field['name']) ?></h4><p class="muted small"><?= e($field['description']) ?></p><hr><div class="d-flex justify-content-between"><span class="muted">Harga per jam</span><strong><?= rupiah($field['price_per_hour']) ?></strong></div><div class="d-flex justify-content-between mt-2"><span class="muted">Durasi</span><strong id="durationLabel">1 jam</strong></div><hr><div class="d-flex justify-content-between"><strong>Total</strong><strong class="price" id="totalPrice" data-price="<?= (int)$field['price_per_hour'] ?>"><?= rupiah($field['price_per_hour']) ?></strong></div><div class="d-flex justify-content-between mt-2"><span>DP 50%</span><strong id="dpPrice"><?= rupiah(booking_dp($field['price_per_hour'])) ?></strong></div><small class="muted d-block mt-3">Harga merupakan data contoh untuk demonstrasi project.</small></div></div>
</div></div>
<script>
const duration=document.getElementById('duration'), total=document.getElementById('totalPrice'), label=document.getElementById('durationLabel'), dp=document.getElementById('dpPrice');
function updateTotal(){let d=parseInt(duration.value||1),p=parseInt(total.dataset.price),v=p*d;total.textContent='Rp'+v.toLocaleString('id-ID');dp.textContent='Rp'+Math.ceil(v*.5).toLocaleString('id-ID');label.textContent=d+' jam';}
duration.addEventListener('change',updateTotal);updateTotal();
</script>
<?php include 'partials/footer.php'; ?>
