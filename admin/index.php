<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: sidebar-menu/1_dashboard/dashboard.php");
    exit;
}

require '../db/db.php';

if (!$db) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Tidak dapat terhubung ke database Voting OSIS.');
}

$result = mysqli_query($db, "SELECT COUNT(*) AS total FROM tb_admin");

if ($result === false) {
    error_log('Failed to count admin accounts: ' . mysqli_error($db));
    http_response_code(500);
    exit('Tidak dapat memeriksa akun admin. Pastikan database Voting OSIS sudah terpasang.');
}

$adminCount = (int) mysqli_fetch_assoc($result)['total'];
$destination = $adminCount === 0 ? 'auth/register.php' : 'auth/login.php';

header("Location: $destination");
exit;
