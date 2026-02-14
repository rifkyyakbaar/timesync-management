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
    <title>Daftar Kegiatan</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleAnggota.css')?>"/>
</head>
<body>
    <header>
        <div class="user-info">
            <img src="<?= base_url('assets/images/list.png') ?>" alt="Daftar Icon">
            <div>
                <strong>DAFTAR KEGIATAN</strong>
            </div>
        </div>
        <div class="icon-buttons">
            <a href="index.php?page=dashboard_anggota"><img src="<?= base_url('assets/images/back.png') ?>" alt="Kembali"></a>
            <a href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
                <img src="<?= base_url('assets/images/logout.png') ?>" alt="Logout">
            </a>
        </div>
    </header>

    <main class="daftar-kegiatan">
        <table>
            <thead>
                <tr>
                    <th>NAMA KEGIATAN</th>
                    <th>DEADLINE PENDAFTARAN</th>
                    <th>LINK PENDAFTARAN</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($kegiatanList->num_rows > 0): ?>
                    <?php while ($k = $kegiatanList->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($k['nama_kegiatan']) ?></td>
                            <td><?= date('d - m - Y', strtotime($k['deadline_pendaftaran'])) ?></td>
                            <td>
                                <?php if (!empty($k['link_pendaftaran'])): ?>
                                    <a href="<?= htmlspecialchars($k['link_pendaftaran']) ?>" target="_blank">
                                        <?= htmlspecialchars($k['link_pendaftaran']) ?>
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">Tidak ada kegiatan tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
    <footer>
    </footer>
</body>
</html>
