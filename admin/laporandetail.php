<?php
require "../config/auth.php";
wajib_admin();
require "../config/koneksi.php";

$q       = trim($_GET['q'] ?? '');
$status  = trim($_GET['status'] ?? '');
$dari    = trim($_GET['dari'] ?? '');
$sampai  = trim($_GET['sampai'] ?? '');

$where  = ["1=1"];
$params = [];
$types  = "";

if ($q !== '') {
    $where[]  = "(r.kode_reservasi LIKE ? OR r.nama_tamu LIKE ? OR u.nama LIKE ? OR r.keperluan LIKE ?)";
    $like     = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
    $types   .= "ssss";
}
if ($status !== '' && in_array($status, ['Menunggu', 'Dikonfirmasi', 'Ditolak', 'Selesai'])) {
    $where[]  = "r.status = ?";
    $params[] = $status;
    $types   .= "s";
}
if ($dari !== '') {
    $where[]  = "r.tanggal >= ?";
    $params[] = $dari;
    $types   .= "s";
}
if ($sampai !== '') {
    $where[]  = "r.tanggal <= ?";
    $params[] = $sampai;
    $types   .= "s";
}

$sql = "SELECT r.*, u.nama AS client_nama, u.email AS client_email
        FROM reservasi r
        JOIN users u ON r.user_id = u.id
        WHERE " . implode(" AND ", $where) . "
        ORDER BY r.tanggal DESC, r.jam DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan_detail_reservasi_' . date('Ymd_His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['No', 'Kode Reservasi', 'Client', 'Nama Tamu', 'No HP', 'Tanggal', 'Jam', 'Jumlah Orang', 'Keperluan', 'Catatan', 'Status']);
    foreach ($rows as $i => $r) {
        fputcsv($out, [
            $i + 1,
            $r['kode_reservasi'],
            $r['client_nama'],
            $r['nama_tamu'],
            $r['no_hp'],
            $r['tanggal'],
            substr($r['jam'], 0, 5),
            $r['jumlah_orang'],
            $r['keperluan'],
            $r['catatan'],
            $r['status']
        ]);
    }
    fclose($out);
    exit;
}

$page_title = "Laporan Detail Reservasi";
require "../includes/header.php";
?>
<style>
@media print {
    .no-print, .sidebar, .navbar { display: none !important; }
    .content { padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
<?php require "../includes/navbar.php"; ?>
<div class="layout">
    <?php require "../includes/sidebar_admin.php"; ?>
    <main class="content">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold mb-0">Laporan Detail Reservasi</h4>
                    <small class="text-muted">Total data ditemukan: <?= count($rows) ?> reservasi</small>
                </div>
                <div class="d-flex gap-2 no-print">
                    <a href="?<?= http_build_query(array_merge($_GET, ['export' => 'csv'])) ?>" class="btn btn-success btn-sm">Export Excel (CSV)</a>
                    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">Cetak</button>
                </div>
            </div>

            <form method="GET" class="row g-2 mb-4 no-print">
                <div class="col-md-3">
                    <input type="text" name="q" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Cari kode, tamu, client...">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        <?php foreach (['Menunggu', 'Dikonfirmasi', 'Ditolak', 'Selesai'] as $s): ?>
                        <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="dari" value="<?= e($dari) ?>" class="form-control form-control-sm" title="Dari Tanggal">
                </div>
                <div class="col-md-2">
                    <input type="date" name="sampai" value="<?= e($sampai) ?>" class="form-control form-control-sm" title="Sampai Tanggal">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    <a href="laporandetail.php" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Client</th>
                            <th>Nama Tamu</th>
                            <th>No HP</th>
                            <th>Tanggal & Jam</th>
                            <th>Orang</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-3">Tidak ada data reservasi.</td></tr>
                        <?php else: ?>
                        <?php foreach ($rows as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($r['kode_reservasi']) ?></td>
                            <td><?= e($r['client_nama']) ?></td>
                            <td><?= e($r['nama_tamu']) ?></td>
                            <td><?= e($r['no_hp']) ?></td>
                            <td><?= e($r['tanggal']) ?> <?= e(substr($r['jam'], 0, 5)) ?></td>
                            <td><?= e($r['jumlah_orang']) ?></td>
                            <td><?= e($r['keperluan']) ?></td>
                            <td><span class="badge bg-secondary"><?= e($r['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php require "../includes/footer.php"; ?>
