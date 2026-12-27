<?php
require "../config/auth.php";
wajib_admin();
require "../config/koneksi.php";

$rekap = mysqli_query($koneksi, "SELECT status, COUNT(*) total FROM reservasi GROUP BY status");
$page_title = "Laporan Reservasi";
require "../includes/header.php";
require "../includes/navbar.php";
?>
<div class="layout">
    <?php require "../includes/sidebar_admin.php"; ?>
    <main class="content">
        <div class="card p-4">
            <div class="d-flex justify-content-between mb-3">
                <h3>Laporan Status Reservasi</h3>
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm">Cetak</button>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr><th>Status</th><th>Jumlah</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($rekap)): ?>
                    <tr><td><?= e($row['status']) ?></td><td><?= $row['total'] ?></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php require "../includes/footer.php"; ?>
