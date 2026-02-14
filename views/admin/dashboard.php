<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';

$admin = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - TIMESYNC</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleadmin.css') ?>" />
</head>
<body>
    <div class="dashboard-admin">
        <!-- Header -->
        <div class="header">
            <div class="info">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin" />
                <div class="greeting">
                    <h1>Selamat Datang, <?= htmlspecialchars($admin) ?></h1>
                    <p>Dashboard Pengelolaan Sistem TimeSync</p>
                </div>
            </div>
            <a href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
                <img src="<?= base_url('assets/images/logout.png') ?>" width="40px" alt="Logout">
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="features">
                <div class="feature-card">
                    <a href="index.php?page=kelola_notifikasi">
                        <img src="https://cdn-icons-png.flaticon.com/512/1827/1827392.png" alt="Kelola Notifikasi" />
                        <h3>Kelola Notifikasi</h3>
                    </a>
                </div>
                <div class="feature-card">
                    <a href="index.php?page=kelola_pengurus">
                        <img src="https://cdn-icons-png.flaticon.com/512/2920/2920069.png" alt="Kelola Pengurus" />
                        <h3>Kelola Pengurus</h3>
                    </a>
                </div>
                <div class="feature-card">
                    <a href="index.php?page=kelola_ukm">
                        <img src="https://cdn-icons-png.flaticon.com/512/189/189683.png" alt="Kelola UKM" />
                        <h3>Kelola UKM</h3>
                    </a>
                </div>
                <div class="feature-card">
                    <a href="index.php?page=kelola_admin">
                        <img src="https://cdn-icons-png.flaticon.com/512/1077/1077063.png" alt="Kelola Admin" />
                        <h3>Kelola Admin</h3>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
        </footer>
    </div>
</body>
</html>
