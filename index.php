<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
} elseif ($_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
} else {
    header("Location: client/index.php");
}
exit;
?>
