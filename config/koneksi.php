<?php
$host = "localhost";
$user = "pwd_user";
$pass = "password123";
$db   = "db_pwd_reservasi";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
?>
