<?php
// File: C:\xampp\htdocs\TIMESYNC\views\pengurus\dashboard.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan path ke helper dan config benar
include_once dirname(__DIR__, 2) . '/config/helper.php';
include_once dirname(__DIR__, 2) . '/config/config.php';

// Ambil nama dari session, fallback ke 'Pengurus' jika tidak ada
$nama_pengurus = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pengurus';

// Ambil Data Jadwal Kegiatan dari Database
$jadwal_kegiatan = [];
$query = "SELECT kegiatan_id, nama_kegiatan, tanggal_mulai FROM kegiatan ORDER BY tanggal_mulai ASC";
$result = $conn->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $jadwal_kegiatan[] = $row;
    }
    $result->free();
} else {
    error_log("Error fetching jadwal_kegiatan for dashboard: " . $conn->error);
}

if (isset($conn) && $conn) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengurus - TIMESYNC</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/stylePengurus.css') ?>" />
</head>
<body>
    <div class="dashboard-pengurus">
        <div class="header">
            <div class="info">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Pengurus" />
                <div class="greeting">
                    <h1>SELAMAT DATANG</h1>
                    <p><?= htmlspecialchars($nama_pengurus) ?></p>
                </div>
            </div>
            <div class="icon-buttons">
    <a href="index.php?page=lihat_notifikasi_global">
        <img src="<?= base_url('assets/images/notification.png') ?>" width="40px" alt="Notifikasi">
    </a>
    <a href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
        <img src="<?= base_url('assets/images/logout.png') ?>" width="40px" alt="Logout">
    </a>
</div>

        </div>

        <div class="main-content">
            <div class="features-section">
                <div class="features">
                    <div class="feature-card">
                        <a href="<?= base_url('index.php?page=uploadJadwal') ?>">
                            <img src="<?= base_url('assets/images/upload.png') ?>" alt="Kelola Jadwal" />
                            <h3>Upload Jadwal Kegiatan</h3>
                        </a>
                    </div>
                    <div class="feature-card">
                        <a href="<?= base_url('index.php?page=kelola_kalender') ?>">
                            <img src="<?= base_url('assets/images/kalender.png') ?>" alt="Kelola Kalender" />
                            <h3>Kelola Kalender Kegiatan</h3>
                        </a>
                    </div>
                    <div class="feature-card">
                        <a href="<?= base_url('index.php?page=notifikasi_pengurus') ?>">
                            <img src="<?= base_url('assets/images/notifikasi.png') ?>" alt="Notifikasi" />
                            <h3>Kelola Notifikasi</h3>
                        </a>
                    </div>
                    <div class="feature-card">
                        <a href="<?= base_url('index.php?page=data_anggota') ?>">
                            <img src="<?= base_url('assets/images/members.png') ?>" alt="Data Anggota" />
                            <h3>Kelola Data Anggota</h3>
                        </a>
                    </div>
                </div>
            </div>

            <div class="calendar-section">
                <h2>Jadwal Kegiatan Mendatang</h2>
                <?php if (!empty($jadwal_kegiatan)): ?>
                <div class="calendar-table-container">
                    <table class="calendar-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal Mulai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($jadwal_kegiatan as $jadwal): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($jadwal['nama_kegiatan']) ?></td>
                                <td><?= date('d M Y', strtotime($jadwal['tanggal_mulai'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="no-schedule-message">Belum ada jadwal kegiatan yang diinputkan.</p>
                <?php endif; ?>

                
            </div>
        </div> <!-- kelolaKalender-page -->
        <footer class="footer">&copy; 2025 TIMESYNC</footer>
    </div> <!-- wrapper -->
</body>
</html>
