<?php
require '../config/database.php';
require '../config/helpers.php';
require_admin();

// Simpan perubahan data lapangan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['add_field'])) {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $area = trim($_POST['area'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (int)($_POST['price_per_hour'] ?? 0);

    if ($id > 0 && $name !== '' && $area !== '' && $price > 0) {
        $stmt = $pdo->prepare(
            "UPDATE fields SET name = ?, area = ?, description = ?, price_per_hour = ? WHERE id = ?"
        );
        $stmt->execute([$name, $area, $desc, $price, $id]);
        set_flash('Data lapangan berhasil diperbarui.');
    } else {
        set_flash('Data tidak valid. Periksa kembali nama, area, dan harga.', 'danger');
    }
    redirect('lapangan.php');
}

// Aktifkan / nonaktifkan lapangan
if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE fields SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
    $stmt->execute([(int)$_GET['toggle']]);
    set_flash('Status lapangan diperbarui.');
    redirect('lapangan.php');
}

// Ambil data lapangan yang akan diedit
$editField = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM fields WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editField = $stmt->fetch();
    if (!$editField) {
        set_flash('Data lapangan tidak ditemukan.', 'danger');
        redirect('lapangan.php');
    }
}

// Tambah lapangan baru
if (isset($_POST['add_field'])) {
    $name = trim($_POST['name'] ?? '');
    $area = trim($_POST['area'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (int)($_POST['price_per_hour'] ?? 0);

    if ($name !== '' && $area !== '' && $price > 0) {
        $stmt = $pdo->prepare("INSERT INTO fields (name, area, description, price_per_hour, is_active) VALUES (?, ?, ?, ?, 1)");
        $stmt->execute([$name, $area, $desc, $price]);
        set_flash('Lapangan berhasil ditambahkan.');
    } else {
        set_flash('Lengkapi data lapangan dengan benar.', 'danger');
    }
    redirect('lapangan.php');
}

$rows = $pdo->query("SELECT * FROM fields ORDER BY id DESC")->fetchAll();
$pageTitle = 'Kelola Lapangan';
$isAdminPage = true;
include '../partials/header.php';
?>
<div class="container section-pad">
    <div class="d-flex justify-content-between mb-4">
        <div>
            <div class="eyebrow">DATA MASTER</div>
            <h1 class="fw-bold">Kelola lapangan</h1>
        </div>
        <a href="dashboard.php" class="btn btn-outline-dark align-self-center">Dashboard</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="panel-card p-4">
                <?php if ($editField): ?>
                    <h5 class="fw-bold">Edit lapangan</h5>
                    <form method="post" action="lapangan.php">
                        <input type="hidden" name="id" value="<?= (int)$editField['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label">Nama lapangan</label>
                            <input class="form-control" name="name" required value="<?= e($editField['name']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Area / kecamatan</label>
                            <input class="form-control" name="area" required value="<?= e($editField['area']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="description" rows="3"><?= e($editField['description']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga per jam (Rp)</label>
                            <input type="number" class="form-control" name="price_per_hour" min="1" required value="<?= (int)$editField['price_per_hour'] ?>">
                        </div>
                        <button class="btn btn-green w-100">Simpan perubahan</button>
                        <a href="lapangan.php" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                    </form>
                <?php else: ?>
                    <h5 class="fw-bold">Tambah lapangan</h5>
                    <form method="post" action="lapangan.php">
                        <input type="hidden" name="add_field" value="1">
                        <div class="mb-3">
                            <label class="form-label">Nama lapangan</label>
                            <input class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Area / kecamatan</label>
                            <input class="form-control" name="area" required placeholder="Contoh: Kesambi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga per jam (Rp)</label>
                            <input type="number" class="form-control" name="price_per_hour" min="1" required>
                        </div>
                        <button class="btn btn-green w-100">Simpan lapangan</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="panel-card p-3">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Area</th>
                                <th>Harga/jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $f): ?>
                            <tr>
                                <td class="fw-bold"><?= e($f['name']) ?></td>
                                <td><?= e($f['area']) ?></td>
                                <td><?= rupiah($f['price_per_hour']) ?></td>
                                <td><?= $f['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-primary mb-1" href="lapangan.php?edit=<?= (int)$f['id'] ?>">Edit</a>
                                    <a class="btn btn-sm btn-outline-dark mb-1" href="lapangan.php?toggle=<?= (int)$f['id'] ?>" onclick="return confirm('Yakin ingin mengubah status lapangan ini?')"><?= $f['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="5" class="text-center muted">Belum ada data lapangan.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../partials/footer.php'; ?>
