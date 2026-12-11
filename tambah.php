<?php
include 'config/koneksi.php';
cek_login();

$nama_tanaman = '';
$jenis = '';
$keterangan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    cek_csrf();
    $nama_tanaman = trim($_POST['nama_tanaman'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($nama_tanaman == '' || $jenis == '') {
        $error = "Nama tanaman dan jenis wajib diisi!";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_tanaman (nama_tanaman, jenis, keterangan) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama_tanaman, $jenis, $keterangan);
        if (mysqli_stmt_execute($stmt)) {
            set_pesan("Data tanaman berhasil ditambahkan!");
            kembali("index.php");
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tanaman - BotaniSpace</title>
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
        <h2 style="color: #2d5a43; margin-bottom: 4px; font-weight: 800;">🌱 Tambah Data Tanaman Baru</h2>
        <p style="color: #74887d; font-size: 0.88rem; margin-bottom: 22px;">Masukkan data koleksi tanaman dengan lengkap</p>

        <?php if ($error != '') { ?>
            <div class="alert alert-danger"><?= e($error); ?></div>
        <?php } ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
            <div class="form-group">
                <label class="form-label">Nama Tanaman</label>
                <input type="text" name="nama_tanaman" class="form-control" placeholder="Contoh: Monstera Deliciosa" value="<?= e($nama_tanaman); ?>" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Tanaman</label>
                <select name="jenis" class="form-select" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Tanaman Hias" <?= $jenis == 'Tanaman Hias' ? 'selected' : ''; ?>>Tanaman Hias</option>
                    <option value="Tanaman Obat" <?= $jenis == 'Tanaman Obat' ? 'selected' : ''; ?>>Tanaman Obat</option>
                    <option value="Tanaman Sayur" <?= $jenis == 'Tanaman Sayur' ? 'selected' : ''; ?>>Tanaman Sayur</option>
                    <option value="Tanaman Buah" <?= $jenis == 'Tanaman Buah' ? 'selected' : ''; ?>>Tanaman Buah</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Deskripsi singkat tanaman, cara perawatan, atau manfaat..."><?= e($keterangan); ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-sage">💾 Simpan Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <div class="form-footer">BotaniSpace • Rossa Ilmi Silvia • Absen 32</div>
    </div>
</div>
</body>
</html>
