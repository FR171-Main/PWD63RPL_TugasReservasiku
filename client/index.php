<?php
require "../config/auth.php";
wajib_login();
require "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = "RSV" . date("ymd") . strtoupper(substr(uniqid(), -6));
    $stmt = mysqli_prepare($koneksi, "INSERT INTO reservasi (user_id, kode_reservasi, nama_tamu, no_hp, tanggal, jam, jumlah_orang, keperluan, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isssssiss", $_SESSION['user_id'], $kode, $_POST['nama_tamu'], $_POST['no_hp'], $_POST['tanggal'], $_POST['jam'], $_POST['jumlah_orang'], $_POST['keperluan'], $_POST['catatan']);
    mysqli_stmt_execute($stmt);
    header("Location: index.php?sukses=1");
    exit;
}

$riwayat = mysqli_query($koneksi, "SELECT * FROM reservasi WHERE user_id = " . (int)$_SESSION['user_id'] . " ORDER BY id DESC");
$page_title = "Dashboard Client";
require "../includes/header.php";
require "../includes/navbar.php";
?>
<div class="container py-4">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Buat Reservasi Baru</h5>
                <?php if (isset($_GET['sukses'])): ?><div class="alert alert-success py-2">Reservasi berhasil dibuat!</div><?php endif; ?>
                <form method="POST">
                    <div class="mb-2"><label class="form-label small">Nama Tamu</label><input type="text" name="nama_tamu" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">No HP</label><input type="text" name="no_hp" class="form-control form-control-sm" required></div>
                    <div class="row mb-2">
                        <div class="col"><label class="form-label small">Tanggal</label><input type="date" name="tanggal" class="form-control form-control-sm" required></div>
                        <div class="col"><label class="form-label small">Jam</label><input type="time" name="jam" class="form-control form-control-sm" required></div>
                    </div>
                    <div class="mb-2"><label class="form-label small">Jumlah Orang</label><input type="number" name="jumlah_orang" min="1" value="1" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Keperluan</label><input type="text" name="keperluan" class="form-control form-control-sm" required></div>
                    <div class="mb-3"><label class="form-label small">Catatan</label><textarea name="catatan" class="form-control form-control-sm" rows="2"></textarea></div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Kirim Reservasi</button>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Riwayat Reservasi Anda</h5>
                <table class="table table-sm">
                    <thead><tr><th>Kode</th><th>Tamu</th><th>Jadwal</th><th>Keperluan</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                        <tr>
                            <td><?= e($r['kode_reservasi']) ?></td>
                            <td><?= e($r['nama_tamu']) ?></td>
                            <td><?= e($r['tanggal']) ?> <?= e(substr($r['jam'], 0, 5)) ?></td>
                            <td><?= e($r['keperluan']) ?></td>
                            <td><span class="badge bg-secondary"><?= e($r['status']) ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require "../includes/footer.php"; ?>
