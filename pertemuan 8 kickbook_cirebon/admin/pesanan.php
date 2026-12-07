<?php
require '../config/database.php';require '../config/helpers.php';require_admin();
expire_unpaid_bookings($pdo);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='offline_create'){
  $field=(int)($_POST['field_id']??0);$name=trim($_POST['customer_name']??'');$phone=trim($_POST['phone']??'');
  $date=$_POST['booking_date']??'';$start=$_POST['start_time']??'';$duration=(int)($_POST['duration']??1);
  $q=$pdo->prepare("SELECT * FROM fields WHERE id=? AND is_active=1");$q->execute([$field]);$f=$q->fetch();
  if(!$f||$name===''||$phone===''||!preg_match('/^[0-9+ -]{9,18}$/',$phone)||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||!preg_match('/^\d{2}:\d{2}$/',$start)||$duration<1||$duration>4||$date<date('Y-m-d')){
   set_flash('Data booking offline tidak valid.','danger');
  } else {
   $startTs=strtotime("$date $start");$endTs=$startTs+$duration*3600;
   $check=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE field_id=? AND booking_date=? AND status IN ('pending_payment','confirmed') AND (status='confirmed' OR dp_deadline>NOW()) AND start_time < ? AND ADDTIME(start_time,SEC_TO_TIME(duration*3600)) > ?");
   $check->execute([$field,$date,date('H:i:s',$endTs),$start]);
   if((int)$check->fetchColumn()>0)set_flash('Jadwal sudah terisi.','danger');
   else {
    $total=(int)$f['price_per_hour']*$duration;$dp=booking_dp($total);$code='KB'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
    $pdo->beginTransaction();
    $ins=$pdo->prepare("INSERT INTO bookings (booking_code,field_id,customer_name,phone,booking_date,start_time,duration,total_price,dp_amount,paid_amount,booking_source,payment_status,status,dp_deadline) VALUES (?,?,?,?,?,?,?,?,?,?,'offline','dp_paid','confirmed',NULL)");
    $ins->execute([$code,$field,$name,$phone,$date,$start,$duration,$total,$dp,$dp]);
    $bid=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO payment_transactions (booking_id,payment_type,method,amount,payment_status,reference_note,verified_by,verified_at) VALUES (?,'dp','cash',?,'verified','DP tunai saat booking offline',?,NOW())")->execute([$bid,$dp,$_SESSION['admin_id']]);
    $pdo->commit();set_flash("Booking offline berhasil dibuat. Kode: $code");
   }
  }
 } elseif(in_array($action,['verify_dp','reject_dp'],true)){
  $tx=(int)($_POST['transaction_id']??0);
  $q=$pdo->prepare("SELECT t.*,b.id bid,b.dp_deadline,b.status bstatus FROM payment_transactions t JOIN bookings b ON b.id=t.booking_id WHERE t.id=? AND t.payment_type='dp' AND t.payment_status='pending'");$q->execute([$tx]);$t=$q->fetch();
  if($t){
   if($action==='verify_dp' && $t['bstatus']==='pending_payment' && (!$t['dp_deadline']||strtotime($t['dp_deadline'])>=time())){
    $pdo->beginTransaction();
    $pdo->prepare("UPDATE payment_transactions SET payment_status='verified',verified_by=?,verified_at=NOW() WHERE id=?")->execute([$_SESSION['admin_id'],$tx]);
    $pdo->prepare("UPDATE bookings SET paid_amount=dp_amount,payment_status='dp_paid',status='confirmed' WHERE id=?")->execute([$t['bid']]);
    $pdo->commit();set_flash('DP berhasil diverifikasi. Booking dikonfirmasi.');
   } else {
    $pdo->prepare("UPDATE payment_transactions SET payment_status='rejected',verified_by=?,verified_at=NOW() WHERE id=?")->execute([$_SESSION['admin_id'],$tx]);
    $pdo->prepare("UPDATE bookings SET payment_status='waiting_dp' WHERE id=? AND status='pending_payment'")->execute([$t['bid']]);
    set_flash('Bukti DP ditolak. Pelanggan perlu mengirim bukti yang benar.','warning');
   }
  } else set_flash('Transaksi tidak ditemukan atau sudah diproses.','danger');
 } elseif($action==='balance'){
  $bid=(int)($_POST['booking_id']??0);$method=$_POST['method']??'';$amount=(int)($_POST['amount']??0);
  $q=$pdo->prepare("SELECT * FROM bookings WHERE id=? AND status='confirmed'");$q->execute([$bid]);$b=$q->fetch();
  if($b && in_array($method,['cash','transfer'],true) && $amount>0 && $amount<=($b['total_price']-$b['paid_amount'])){
   $pdo->beginTransaction();
   $pdo->prepare("INSERT INTO payment_transactions (booking_id,payment_type,method,amount,payment_status,reference_note,verified_by,verified_at) VALUES (?,'balance',?,?,'verified','Pelunasan dicatat admin',?,NOW())")->execute([$bid,$method,$amount,$_SESSION['admin_id']]);
   $newPaid=$b['paid_amount']+$amount;$newStatus=$newPaid >= $b['total_price']?'paid':'dp_paid';
   $pdo->prepare("UPDATE bookings SET paid_amount=?,payment_status=? WHERE id=?")->execute([$newPaid,$newStatus,$bid]);
   $pdo->commit();set_flash('Pembayaran berhasil dicatat.');
  } else set_flash('Data pelunasan tidak valid.','danger');
 } elseif($action==='cancel'){
  $bid=(int)($_POST['booking_id']??0);$q=$pdo->prepare("SELECT * FROM bookings WHERE id=?");$q->execute([$bid]);$b=$q->fetch();
  if($b && $b['status']!=='cancelled'){
   $pdo->beginTransaction();
   $paymentStatus=$b['paid_amount']>0?'forfeited':'expired';
   if($b['paid_amount']>0)$pdo->prepare("INSERT INTO payment_transactions (booking_id,payment_type,method,amount,payment_status,reference_note,verified_by,verified_at) VALUES (?,'dp','cash',?,'forfeited','DP hangus karena booking dibatalkan',?,NOW())")->execute([$bid,$b['dp_amount'],$_SESSION['admin_id']]);
   $pdo->prepare("UPDATE bookings SET status='cancelled',payment_status=?,cancellation_note='Dibatalkan oleh admin; DP yang telah dibayar hangus' WHERE id=?")->execute([$paymentStatus,$bid]);
   $pdo->commit();set_flash('Booking dibatalkan.');
  }
 }
 redirect('pesanan.php');
}
$fields=$pdo->query("SELECT * FROM fields WHERE is_active=1 ORDER BY name")->fetchAll();
$rows=$pdo->query("SELECT b.*,f.name field_name FROM bookings b JOIN fields f ON f.id=b.field_id ORDER BY b.created_at DESC")->fetchAll();
$proofs=$pdo->query("SELECT t.*,b.booking_code,b.customer_name FROM payment_transactions t JOIN bookings b ON b.id=t.booking_id WHERE t.payment_type='dp' AND t.payment_status='pending' ORDER BY t.created_at")->fetchAll();
$pageTitle='Kelola Pesanan';$isAdminPage=true;include '../partials/header.php';
?>
<div class="container section-pad">
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow">ADMINISTRASI</div><h1 class="fw-bold">Data pesanan & pembayaran</h1><p class="muted mb-0">Kelola booking online, booking tunai di tempat, verifikasi DP, dan pelunasan.</p></div><a href="dashboard.php" class="btn btn-outline-dark">Dashboard</a></div>
<div class="panel-card p-4 mb-4"><h5 class="fw-bold">Buat booking offline (datang langsung)</h5><p class="small muted">Admin menginput pemesanan di lokasi. DP dicatat sebagai pembayaran tunai dan tidak memakai batas 30 menit.</p>
<form method="post" class="row g-2"><input type="hidden" name="action" value="offline_create">
<div class="col-md-3"><label class="form-label">Lapangan</label><select class="form-select" name="field_id" required><?php foreach($fields as $f): ?><option value="<?= (int)$f['id'] ?>"><?= e($f['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">Nama pelanggan</label><input class="form-control" name="customer_name" required></div>
<div class="col-md-2"><label class="form-label">No. WhatsApp</label><input class="form-control" name="phone" required></div>
<div class="col-md-2"><label class="form-label">Tanggal</label><input type="date" min="<?= date('Y-m-d') ?>" class="form-control" name="booking_date" required></div>
<div class="col-md-1"><label class="form-label">Jam</label><input type="time" step="1800" class="form-control" name="start_time" required></div>
<div class="col-md-1"><label class="form-label">Durasi</label><select class="form-select" name="duration"><?php for($d=1;$d<=4;$d++): ?><option value="<?= $d ?>"><?= $d ?>j</option><?php endfor; ?></select></div>
<div class="col-12"><button class="btn btn-green">Simpan Booking Offline + DP Tunai 50%</button></div></form></div>
<?php if($proofs): ?><div class="panel-card p-4 mb-4"><h5 class="fw-bold">Bukti transfer menunggu verifikasi</h5><?php foreach($proofs as $p): ?><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-3"><div><strong><?= e($p['booking_code']) ?></strong> · <?= e($p['customer_name']) ?><div class="small muted"><?= rupiah($p['amount']) ?> · <?= e($p['created_at']) ?> · <a target="_blank" href="../uploads/proofs/<?= e($p['proof_path']) ?>">Lihat bukti</a></div></div><div class="d-flex gap-2"><form method="post"><input type="hidden" name="action" value="verify_dp"><input type="hidden" name="transaction_id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-success">Verifikasi</button></form><form method="post"><input type="hidden" name="action" value="reject_dp"><input type="hidden" name="transaction_id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Tolak</button></form></div></div><?php endforeach; ?></div><?php endif; ?>
<div class="panel-card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kode / Pelanggan</th><th>Lapangan & jadwal</th><th>Sumber</th><th>Total</th><th>DP</th><th>Terbayar</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $b): ?><tr><td><strong><?= e($b['booking_code']) ?></strong><div class="small muted"><?= e($b['customer_name']) ?> · <?= e($b['phone']) ?></div></td><td><?= e($b['field_name']) ?><div class="small muted"><?= date('d/m/Y',strtotime($b['booking_date'])) ?> · <?= e(substr($b['start_time'],0,5)) ?> · <?= (int)$b['duration'] ?> jam</div></td><td><?= $b['booking_source']==='offline'?'Offline / tunai':'Online / transfer' ?></td><td><?= rupiah($b['total_price']) ?></td><td><?= rupiah($b['dp_amount']) ?></td><td><?= rupiah($b['paid_amount']) ?><div class="small muted">Sisa <?= rupiah($b['total_price']-$b['paid_amount']) ?></div></td><td><?= e($b['status']) ?><div class="small muted"><?= e($b['payment_status']) ?></div></td><td>
<?php if($b['status']==='confirmed' && $b['paid_amount']<$b['total_price']): ?><form method="post" class="d-flex gap-1 mb-2"><input type="hidden" name="action" value="balance"><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><input type="hidden" name="amount" value="<?= (int)($b['total_price']-$b['paid_amount']) ?>"><select class="form-select form-select-sm" name="method"><option value="cash">Tunai</option><option value="transfer">Transfer</option></select><button class="btn btn-sm btn-dark">Catat lunas</button></form><?php endif; ?>
<?php if($b['status']!=='cancelled' && $b['status']!=='completed'): ?><form method="post" onsubmit="return confirm('Batalkan booking ini? DP yang sudah dibayar akan hangus.')"><input type="hidden" name="action" value="cancel"><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><button class="btn btn-sm btn-outline-danger">Batalkan</button></form><?php endif; ?>
</td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="8" class="text-center muted">Belum ada data.</td></tr><?php endif; ?></tbody></table></div></div></div>
<?php include '../partials/footer.php'; ?>
