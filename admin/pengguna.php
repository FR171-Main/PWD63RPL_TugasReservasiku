<?php
require "../config/auth.php";
wajib_admin();
require "../config/koneksi.php";

if (isset($_POST['id'], $_POST['role'])) {
    $id = (int)$_POST['id'];
    $role = $_POST['role'];
    if (in_array($role, ['admin', 'client']) && $id !== (int)$_SESSION['user_id']) {
        $stmt = mysqli_prepare($koneksi, "UPDATE users SET role = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $role, $id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: pengguna.php");
    exit;
}

$users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");
$page_title = "Data Pengguna";
require "../includes/header.php";
require "../includes/navbar.php";
?>
<div class="layout">
    <?php require "../includes/sidebar_admin.php"; ?>
    <main class="content">
        <div class="card p-4">
            <h3>Data Pengguna</h3>
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Ubah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?= e($u['nama']) ?></td>
                        <td><?= e($u['username']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['role']) ?></td>
                        <td>
                            <?php if ($u['id'] == $_SESSION['user_id']): ?>
                            <span class="text-muted">Akun aktif</span>
                            <?php else: ?>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <select name="role" class="form-select form-select-sm">
                                    <option value="client" <?= $u['role'] == 'client' ? 'selected' : '' ?>>client</option>
                                    <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>admin</option>
                                </select>
                                <button class="btn btn-primary btn-sm">Simpan</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php require "../includes/footer.php"; ?>
