<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pengurus') {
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
    <title>Kelola Data Anggota</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleKelolaAnggota.css')?>"/>
</head>
<body>
    <header>
        <div class="user-info">
            <img src="<?= base_url('assets/images/user.png')?>" alt="User Icon">
            <div>
                <p>SELAMAT DATANG</p>
                <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
            </div>
        </div>
        <div class="icon-buttons">
            <a href="index.php?page=dashboard_pengurus"><img src="<?= base_url('assets/images/back.png') ?>" alt="Kembali"></a>
            <a href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
                <img src="<?= base_url('assets/images/logout.png') ?>" alt="Logout">
            </a>
        </div>
    </header>

    <main class="daftar-kegiatan">
        <div id="anggota-modal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h3 id="modal-title">Tambah/Edit Anggota</h3>
                <form id="anggota-form" method="post" action="index.php?page=simpan_anggota">
                    <input type="hidden" name="mode" id="form-mode" value="tambah">
                    <input type="hidden" name="username_lama" id="username-lama">
            
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" required>
            
                    <label>Username</label>
                    <input type="text" name="username" id="username" required>
            
                    <label>Email</label>
                    <input type="email" name="email" id="email" required>

                    <div id="password-group">
                        <label>Password</label>
                        <input type="password" name="password" id="password">
                    </div>
            
                    <button type="submit">Simpan</button>
                </form>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>NO.</th>
                    <th>NAMA ANGGOTA</th>
                    <th>USERNAME</th>
                    <th>EMAIL</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($anggota_list as $index => $anggota): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($anggota['nama']) ?></td>
                    <td><?= htmlspecialchars($anggota['username']) ?></td>
                    <td><?= htmlspecialchars($anggota['email']) ?></td>
                    <td>
                        <button class="edit-btn" data-anggota='<?= json_encode($anggota) ?>'>Edit</button>
                        <button class="hapus-btn" data-username="<?= htmlspecialchars($anggota['username']) ?>">Hapus</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <button id="tambah-btn">+ Tambah Anggota</button>
    </main>
    <footer>
    </footer>
    <script src="<?= base_url('assets/js/kelola_anggota.js') ?>"></script>
</body>
</html>
