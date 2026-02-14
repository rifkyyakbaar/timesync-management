<?php
require_once 'config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'anggota') {
    http_response_code(403);
    exit('Akses ditolak');
}

$user_id = $_SESSION['user_id'];
$pass = $_POST['password_baru'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

if (strlen($pass) < 6) {
    exit('Password minimal 6 karakter');
}

if ($pass !== $konfirmasi) {
    exit('Konfirmasi password tidak cocok');
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE user SET password_hash = ? WHERE user_id = ?");
$stmt->bind_param("si", $hash, $user_id);
$stmt->execute();

echo 'Password berhasil diperbarui.';
