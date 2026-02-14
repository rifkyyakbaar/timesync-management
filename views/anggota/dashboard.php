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
    <title>Halaman UKM</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleAnggota.css')?>"/>
</head>
<body>
    <header>
        <div class="user-info">
            <img src="<?= base_url('assets/images/user.png')?>" alt="User Icon">
            <div>
                <p>SELAMAT DATANG</p>
                <strong><?= htmlspecialchars($user['nama']) ?></strong>
            </div>
        </div>
        <div class="icon-buttons">
            <img src="<?= base_url('assets/images/padlock.png') ?>" alt="Ganti Password" title="Ganti Password" onclick="openPasswordModal()">
            <img src="<?= base_url('assets/images/notification.png')?>" alt="Notifikasi" onclick="location.href='index.php?page=notifikasi'">
            <a href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
                <img src="<?= base_url('assets/images/logout.png') ?>" alt="Logout">
            </a>
        </div>
    </header>

    <main>
        <section class="ukm-header">
            <img src="<?= base_url('assets/images/' . $ukm['logo_url']) ?>" alt="Logo UKM">
            <div class="ukm-text">
                <h2><?= htmlspecialchars($ukm['nama_ukm']) ?></h2>
            </div>
        </section>

        <section class="jadwal">
            <h3>JADWAL KEGIATAN</h3>
            <div class="jadwal-image">
                <?php foreach ($jadwal_kegiatan as $jadwal): ?>
                    <img src="<?= base_url('assets/images/' . htmlspecialchars($jadwal['image_url'])) ?>" alt="<?= htmlspecialchars($jadwal['keterangan']) ?>" class="clickable-image">
                <?php endforeach; ?>
            </div>
            <div id="imageModal" class="modal">
                <span class="close-button">&times;</span>
                <img class="modal-content" id="img01">
                <div id="caption"></div>
            </div>
            <div class="buttons">
                <button onclick="location.href='index.php?page=daftar_kegiatan'">PENDAFTARAN KEGIATAN</button>
            </div>
        </section>

        <section class="kalender">
            <h3>KALENDER KEGIATAN UKM</h3>
            <table>
                <thead>
                    <tr>
                        <th>NAMA KEGIATAN</th>
                        <th>TANGGAL PELAKSANAAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kalender_kegiatan as $k): ?>
                        <tr>
                            <td><?= htmlspecialchars($k['nama_kegiatan']) ?></td>
                            <td><?= date('d - m - Y', strtotime($k['tanggal_mulai'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
    <footer>
    </footer>
    <script src="<?= base_url('assets/js/anggota.js')?>"></script>
    <div id="passwordModal" class="ganti">
        <div class="ganti-content">
            <span class="close" onclick="closePasswordModal()">&times;</span>
            <h3>Ganti Password</h3>
            <form id="passwordForm">
                <input type="password" name="password_baru" placeholder="Password baru" required style="width: 100%; padding: 8px; margin-top: 10px;">
                <input type="password" name="konfirmasi" placeholder="Konfirmasi password" required style="width: 100%; padding: 8px; margin-top: 10px;">
                <button type="submit" style="margin-top: 15px; width: 100%;">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>
