<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">ReservasiKu</span>
    <div class="d-flex align-items-center gap-3 text-white">
        <span>Halo, <?= e($_SESSION['nama'] ?? 'User') ?></span>
        <a href="/aplikasi_reservasi_m01/logout.php" class="btn btn-warning btn-sm fw-semibold">Logout</a>
    </div>
</nav>
