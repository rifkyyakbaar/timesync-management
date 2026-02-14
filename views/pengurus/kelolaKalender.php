<?php
// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan path benar ke config & helper
include_once dirname(__DIR__, 2) . '/config/config.php'; // koneksi database
include_once dirname(__DIR__, 2) . '/config/helper.php'; // fungsi base_url()

// Ambil nama pengurus dari session
$nama_pengurus = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pengurus';

// Ambil data kegiatan
$jadwal_kegiatan = [];
$query = "SELECT kegiatan_id, nama_kegiatan, tanggal_mulai, tanggal_selesai FROM kegiatan ORDER BY tanggal_mulai ASC";
$result = $conn->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $jadwal_kegiatan[] = $row;
    }
    $result->free();
} else {
    error_log("Error saat mengambil data kegiatan: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kalender Kegiatan - TIMESYNC</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/stylePengurus.css') ?>" />
</head>
<body>
    <body>
    <div class="wrapper">
        <div class="kelolaKalender-page">
        <div class="header">
            <div class="info">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Pengurus" />
                <div class="greeting">
                    <h1>SELAMAT DATANG</h1>
                    <p><?= htmlspecialchars($nama_pengurus) ?></p>
                </div>
            </div>
            <div class="header-actions">
                <a href="<?= base_url('index.php?page=dashboard_pengurus') ?>" title="Kembali ke Dashboard">
                    <img class="action-btn" src="<?= base_url('assets/images/back.png') ?>" alt="Kembali" style="width: 47px; height: auto;" />
                </a>
                <a href="index.php" title="Logout ke halaman awal">
                    <img src="<?= base_url('assets/images/logout.png') ?>" width="40px" alt="Logout">
                </a>
            </div>
        </div>

        <div class="main-content-kalender">
            <div class="kalender-header-section">
                <h2 style="text-align: center;">KELOLA KALENDER KEGIATAN</h2>
                <div class="calendar-icon-box"></div>

                <?php if (!empty($jadwal_kegiatan)): ?>
                    <div class="calendar-table-container">
                        <table class="calendar-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Tanggal Mulai</th>
                                    <!-- Tanggal Selesai dihapus -->
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($jadwal_kegiatan as $jadwal): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($jadwal['nama_kegiatan']) ?></td>
                                    <td><?= date('d - m - Y', strtotime($jadwal['tanggal_mulai'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('index.php?page=edit_kegiatan&id=' . $jadwal['kegiatan_id']) ?>" class="btn-edit btn-action">Edit</a>
                                        <a href="<?= base_url('index.php?page=hapus_kegiatan&id=' . $jadwal['kegiatan_id']) ?>" class="btn-delete btn-action" onclick="return confirm('Yakin ingin menghapus kegiatan ini?');">Hapus</a>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>

                        </table>
                    </div>
                <?php else: ?>
                    <p class="no-schedule-message">Belum ada kegiatan yang terdaftar dalam kalender.</p>
                <?php endif; ?>

                <div class="pagination">
                    <a href="#" class="page-link">&lt;&lt;</a>
                    <a href="#" class="page-link">1</a>
                    <a href="#" class="page-link">2</a>
                    <a href="#" class="page-link">3</a>
                    <a href="#" class="page-link">&gt;&gt;</a>
                </div>

            </div>
        </div> <!-- kelolaKalender-page -->
        <footer class="footer">&copy; 2025 TIMESYNC</footer>
    </div> <!-- wrapper -->
</body>
</html>

<?php
// Tutup koneksi
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}


?>
