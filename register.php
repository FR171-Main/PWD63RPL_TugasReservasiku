<?php
require "config/koneksi.php";
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, email, password) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $email, $password);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php?registered=1");
        exit;
    } else {
        $msg = "Username sudah digunakan atau terjadi kesalahan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - ReservasiKu</title>
    <link rel="stylesheet" href="/aplikasi_reservasi_m01/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 400px; border-radius: 12px;">
        <h4 class="fw-bold">Buat Akun</h4>
        <p class="text-muted small">Registrasi pelanggan ReservasiKu</p>
        <?php if ($msg): ?><div class="alert alert-danger py-2"><?= $msg ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>
        <div class="text-center mt-3 small">Sudah punya akun? <a href="login.php">Login</a></div>
    </div>
</body>
</html>
