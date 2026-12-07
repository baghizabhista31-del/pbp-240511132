<?php
require '../config/database.php'; require '../config/helpers.php';
if(is_admin())redirect('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $username=trim($_POST['username']??'');$password=$_POST['password']??'';
 $stmt=$pdo->prepare("SELECT * FROM admins WHERE username=?");$stmt->execute([$username]);$admin=$stmt->fetch();
 if($admin && password_verify($password,$admin['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=$admin['id'];$_SESSION['admin_name']=$admin['name'];redirect('dashboard.php');}
 $error='Username atau password salah.';
}
$pageTitle='Login Admin';$isAdminPage=true;include '../partials/header.php';
?>
<div class="container section-pad"><div class="row justify-content-center"><div class="col-md-6 col-lg-4"><div class="panel-card p-4"><div class="eyebrow">AREA ADMIN</div><h2 class="fw-bold">Masuk dashboard</h2><p class="muted">Kelola lapangan dan pemesanan KickBook.</p><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div><div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div><button class="btn btn-green w-100">Login</button></form><div class="small muted mt-3">Demo awal: admin / password</div></div></div></div></div>
<?php include '../partials/footer.php'; ?>
