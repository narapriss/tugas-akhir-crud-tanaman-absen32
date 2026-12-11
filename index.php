<?php
include 'config/koneksi.php';
cek_login();

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);

$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT * FROM tb_tanaman";
$param = [];

if ($cari !== '') {
    $sql .= " WHERE nama_tanaman LIKE ? OR jenis LIKE ? OR keterangan LIKE ?";
    $keyword = "%" . $cari . "%";
    $param = [$keyword, $keyword, $keyword];
}
$sql .= " ORDER BY id_tanaman DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($param)) {
    mysqli_stmt_bind_param($stmt, "sss", $param[0], $param[1], $param[2]);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$q_total = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tb_tanaman");
$total_tanaman = mysqli_fetch_assoc($q_total)['total'];

$q_jenis = mysqli_query($koneksi, "SELECT COUNT(DISTINCT jenis) AS total_jenis FROM tb_tanaman");
$total_jenis = mysqli_fetch_assoc($q_jenis)['total_jenis'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BotaniSpace</title>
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

<div class="container py-4">
    <div class="welcome-banner">
        <div class="welcome-text">
            <span class="welcome-pill">✨ Tugas Akhir XI RPL • Absen 32</span>
            <h1>Selamat Datang di Aplikasi Manajemen Data Tanaman! 🌿</h1>
            <p>Kelola seluruh koleksi data tanaman hias, tanaman obat, sayur, hingga buah dengan lebih rapi, cepat, dan terstruktur dalam satu halaman.</p>
        </div>
        <div class="profile-frame">
            <img src="assets/img/profil.jpg" alt="Foto Profil" class="profile-photo"><br>
            <div class="profile-caption">Rossa Ilmi Silvia</div>
        </div>
    </div>

    <div class="grid-2 mb-4">
        <div class="card card-stat">
            <div class="stat-icon">🪴</div>
            <div>
                <div class="stat-label">Total Koleksi Tanaman</div>
                <div class="stat-value"><?= $total_tanaman; ?> <span>Tanaman</span></div>
            </div>
        </div>
        <div class="card card-stat">
            <div class="stat-icon warm">🏷️</div>
            <div>
                <div class="stat-label">Variasi Jenis Tanaman</div>
                <div class="stat-value"><?= $total_jenis; ?> <span>Kategori</span></div>
            </div>
        </div>
    </div>

    <?php if ($pesan != '') { ?>
        <div class="alert alert-<?= e($jenis); ?>"><?= e($pesan); ?></div>
    <?php } ?>

    <div class="card mb-4">
        <div class="toolbar">
            <form method="GET" action="index.php" class="search-form">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama tanaman, jenis, atau keterangan..." value="<?= e($cari); ?>">
                <button type="submit" class="btn btn-soft">Cari</button>
                <?php if ($cari !== '') { ?>
                    <a href="index.php" class="btn btn-secondary">Reset</a>
                <?php } ?>
            </form>
            <a href="tambah.php" class="btn btn-sage">+ Tambah Tanaman Baru</a>
        </div>
    </div>

    <div class="card card-table">
        <div class="card-header">
            <h3>Daftar Koleksi Tanaman</h3>
            <span class="badge badge-hias">Database Aktif</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="text-center" width="60">No</th>
                        <th class="text-center" width="110">ID</th>
                        <th>Nama Tanaman</th>
                        <th class="text-center">Jenis</th>
                        <th>Keterangan</th>
                        <th class="text-center" width="170">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($data = mysqli_fetch_assoc($result)) {
                        $badge = "badge-id";
                        if ($data['jenis'] == 'Tanaman Hias') $badge = "badge-hias";
                        elseif ($data['jenis'] == 'Tanaman Obat') $badge = "badge-obat";
                        elseif ($data['jenis'] == 'Tanaman Sayur') $badge = "badge-sayur";
                        elseif ($data['jenis'] == 'Tanaman Buah') $badge = "badge-buah";
                ?>
                    <tr>
                        <td class="text-center" style="color: #74887d; font-weight: 600;"><?= $no++; ?></td>
                        <td class="text-center"><span class="badge badge-id">TNM-<?= str_pad($data['id_tanaman'], 3, '0', STR_PAD_LEFT); ?></span></td>
                        <td><strong><?= e($data['nama_tanaman']); ?></strong></td>
                        <td class="text-center"><span class="badge <?= $badge; ?>"><?= e($data['jenis']); ?></span></td>
                        <td style="color: #52665c;"><?= e($data['keterangan']); ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $data['id_tanaman']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form action="hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data tanaman ini?')">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
                                <input type="hidden" name="id" value="<?= $data['id_tanaman']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding:36px; color:#74887d;">Belum ada data tanaman yang sesuai pencarian.</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
