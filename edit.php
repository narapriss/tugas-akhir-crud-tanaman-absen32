<?php
include 'config/koneksi.php';
cek_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID tanaman tidak valid!", "danger");
    kembali();
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_tanaman WHERE id_tanaman = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    set_pesan("Data tanaman tidak ditemukan!", "danger");
    kembali();
}

$nama_tanaman = $data['nama_tanaman'];
$jenis = $data['jenis'];
$keterangan = $data['keterangan'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    cek_csrf();
    $nama_tanaman = trim($_POST['nama_tanaman'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($nama_tanaman == '' || $jenis == '') {
        $error = "Nama tanaman dan jenis wajib diisi!";
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE tb_tanaman SET nama_tanaman = ?, jenis = ?, keterangan = ? WHERE id_tanaman = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama_tanaman, $jenis, $keterangan, $id);
        if (mysqli_stmt_execute($stmt)) {
            set_pesan("Data tanaman berhasil diperbarui!");
            kembali("index.php");
        } else {
            $error = "Gagal memperbarui data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tanaman - BotaniSpace</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">🌱 BotaniSpace • Data Tanaman</a>
        <div class="user-menu">
            <img src="assets/img/profil.jpg" alt="Profil" class="nav-avatar">
            <span style="font-size: 0.88rem; font-weight: 600;">Rossa Ilmi • Absen 32</span>
            <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="card form-box">
        <div style="text-align: center; margin-bottom: 12px;">
            <span class="badge badge-obat">Mengedit data ID: TNM-<?= str_pad($id, 3, '0', STR_PAD_LEFT); ?></span>
        </div>
        <h2 style="color: #b07d3b; margin-bottom: 4px; font-weight: 800; text-align: center;">✏️ Edit Data Tanaman</h2>
        <p style="color: #74887d; font-size: 0.88rem; margin-bottom: 22px; text-align: center;">Perbarui informasi detail tanaman koleksi</p>

        <?php if ($error != '') { ?>
            <div class="alert alert-danger"><?= e($error); ?></div>
        <?php } ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
            <div class="form-group">
                <label class="form-label">Nama Tanaman</label>
                <input type="text" name="nama_tanaman" class="form-control" value="<?= e($nama_tanaman); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Tanaman</label>
                <select name="jenis" class="form-select" required>
                    <?php
                    $opsi = ['Tanaman Hias', 'Tanaman Obat', 'Tanaman Sayur', 'Tanaman Buah'];
                    foreach ($opsi as $o) {
                        $sel = ($jenis == $o) ? 'selected' : '';
                        echo "<option value='$o' $sel>$o</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"><?= e($keterangan); ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-warning">✓ Update Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <div class="form-footer">BotaniSpace • Rossa Ilmi Silvia • Absen 32</div>
    </div>
</div>
</body>
</html>
