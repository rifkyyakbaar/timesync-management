<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'anggota') {
    header("Location: index.php?page=login");
    exit;
}
?>

<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleAnggota.css')?>">
</head>
<body>
    <header>
        <div class="user-info">
            <img src="<?= base_url('assets/images/notification.png')?>" alt="Notifikasi Icon">
            <div>
                <strong>NOTIFIKASI</strong>
            </div>
        </div>
        <div class="icon-buttons">
            <a href="index.php?page=dashboard_anggota"><img src="<?= base_url('assets/images/back.png') ?>" alt="Kembali"></a>
            <a href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
                <img src="<?= base_url('assets/images/logout.png') ?>" alt="Logout">
            </a>
        </div>
    </header>

    <main>
        <div class="notifikasi-page">
            <?php if ($notifikasiList->num_rows > 0): ?>
                <?php while ($row = $notifikasiList->fetch_assoc()): ?>
                    <div class="notif-item">
                        <p class="notif-date"><?= date('d - m - Y', strtotime($row['tanggal_kirim'])) ?></p>
                        <div class="notif-message"><?= htmlspecialchars($row['isi_pesan']) ?></div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center;">Belum ada notifikasi.</p>
            <?php endif; ?>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>
