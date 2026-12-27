<?php $current = basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar">
    <div class="text-uppercase text-muted small fw-bold mb-3">Menu Admin</div>
    <a href="dashboard.php" class="<?= $current == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="reservasi.php" class="<?= $current == 'reservasi.php' ? 'active' : '' ?>">Data Reservasi</a>
    <a href="pengguna.php" class="<?= $current == 'pengguna.php' ? 'active' : '' ?>">Data Pengguna</a>
    <a href="laporan.php" class="<?= $current == 'laporan.php' ? 'active' : '' ?>">Laporan</a>
    <a href="laporandetail.php" class="<?= $current == 'laporandetail.php' ? 'active' : '' ?>">Laporan Detail</a>
    <a href="../logout.php" class="text-danger mt-3">Logout</a>
</aside>
