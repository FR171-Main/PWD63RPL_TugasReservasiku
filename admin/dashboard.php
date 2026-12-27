<?php
require "../config/auth.php";
wajib_admin();
require "../config/koneksi.php";

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) total FROM reservasi"))['total'];
$menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) total FROM reservasi WHERE status='Menunggu'"))['total'];
$client = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) total FROM users WHERE role='client'"))['total'];

$page_title = "Dashboard Admin";
require "../includes/header.php";
require "../includes/navbar.php";
?>
<div class="layout">
    <?php require "../includes/sidebar_admin.php"; ?>
    <main class="content">
        <h3>Dashboard Admin</h3>
        <div class="row g-3 mt-1">
            <div class="col-md-4"><div class="card p-3">Total Reservasi<div class="stat"><?= $total ?></div></div></div>
            <div class="col-md-4"><div class="card p-3">Menunggu<div class="stat"><?= $menunggu ?></div></div></div>
            <div class="col-md-4"><div class="card p-3">Client<div class="stat"><?= $client ?></div></div></div>
        </div>
    </main>
</div>
<?php require "../includes/footer.php"; ?>
