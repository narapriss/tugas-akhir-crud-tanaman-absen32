<?php
include 'config/koneksi.php';

if (isset($_SESSION['login'])) {
    kembali("index.php");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_user WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        kembali("index.php");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BotaniSpace</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrapper">
    <svg class="leaf-decor-top" viewBox="0 0 200 200" fill="none" xmlns="http://w3.org">
        <path d="M180 20C120 30 60 80 30 160M180 20C160 70 120 100 80 110M180 20C130 20 90 50 70 80M130 65C110 95 85 115 55 125M100 95C85 120 65 140 40 150" stroke="#2d5a43" stroke-width="4" stroke-linecap="round"/>
    </svg>
    <svg class="leaf-decor-bottom" viewBox="0 0 200 200" fill="none" xmlns="http://w3.org">
        <path d="M180 20C120 30 60 80 30 160M180 20C160 70 120 100 80 110M180 20C130 20 90 50 70 80M130 65C110 95 85 115 55 125M100 95C85 120 65 140 40 150" stroke="#2d5a43" stroke-width="4" stroke-linecap="round"/>
    </svg>

    <div class="card login-box">
        <img src="assets/img/profil.jpg" alt="Profil" class="login-avatar">
        
        <h2 style="color: #2d5a43; margin-bottom: 4px; font-weight: 800;">Halo, Selamat Datang! 🌱</h2>
        <p style="color: #74887d; font-size: 0.88rem; margin-bottom: 12px;">Silakan login untuk mengelola data tanaman</p>
        <div class="login-pill">✨ Tugas Akhir XI RPL • Absen 32</div>

        <?php if ($error != '') { ?>
            <div class="alert alert-danger" style="text-align: left;"><?= e($error); ?></div>
        <?php } ?>

        <form method="POST" style="text-align: left;">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-sage w-100" style="padding: 12px;">Masuk ke Dashboard →</button>
        </form>

        <div class="login-footer">BotaniSpace • Rossa Ilmi Silvia • Absen 32</div>
    </div>
</div>
</body>
</html>
