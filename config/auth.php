<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function wajib_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /aplikasi_reservasi_m01/login.php");
        exit;
    }
}

function wajib_admin() {
    wajib_login();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: /aplikasi_reservasi_m01/client/index.php");
        exit;
    }
}
?>
