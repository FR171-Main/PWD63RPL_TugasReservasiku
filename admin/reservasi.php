<?php
require "../config/auth.php";
wajib_admin();
require "../config/koneksi.php";

if (isset($_POST['id'], $_POST['status'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    $allowed = ['Menunggu', 'Dikonfirmasi', 'Ditolak', 'Selesai'];
    if (in_array($status, $allowed)) {
        $stmt = mysqli_prepare($koneksi, "UPDATE reservasi SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: reservasi.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT r.*, u.nama client FROM reservasi r JOIN users u ON r.user_id = u.id ORDER BY r.id DESC");
$page_title = "Data Reservasi";
require "../includes/header.php";
require "../includes/navbar.php";
?>
<div class="layout">
    <?php require "../includes/sidebar_admin.php"; ?>
    <main class="content">
        <div class="card p-4">
            <h3>Semua Reservasi</h3>
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Kode</th><th>Client</th><th>Tamu</th><th>Jadwal</th><th>Keperluan</th><th>Status</th><th>Ubah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= e($r['kode_reservasi']) ?></td>
                        <td><?= e($r['client']) ?></td>
                        <td><?= e($r['nama_tamu']) ?><br><small><?= e($r['no_hp']) ?></small></td>
                        <td><?= e($r['tanggal']) ?> <?= e(substr($r['jam'], 0, 5)) ?></td>
                        <td><?= e($r['keperluan']) ?> (<?= e($r['jumlah_orang']) ?> org)</td>
                        <td><?= e($r['status']) ?></td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <select name="status" class="form-select form-select-sm">
                                    <?php foreach (['Menunggu','Dikonfirmasi','Ditolak','Selesai'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $r['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-primary btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php require "../includes/footer.php"; ?>
