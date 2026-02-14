<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleadmin.css') ?>" />
</head>
<body>
    <div class="dashboard-admin">
        <!-- Header -->
        <div class="header">
            <div class="info">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin" />
                <div class="greeting">
                    <h1>Kelola Data Admin</h1>
                    <p>Manajemen akun admin TimeSync</p>
                </div>
            </div>
            <div class="header-actions">
                <a class="icon-btn" href="index.php?page=dashboard_admin">
                    <img src="<?= base_url('assets/images/back.png') ?>" width="40px" alt="Kembali">
                </a>
                <a class="icon-btn" href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
                    <img src="<?= base_url('assets/images/logout.png') ?>" width="40px" alt="Logout">
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="action-buttons">
                <button class="tambah-btn" onclick="toggleModal()">+ Tambah Admin</button>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Admin</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $i => $admin): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($admin['nama']) ?></td>
                            <td><?= htmlspecialchars($admin['username']) ?></td>
                            <td><?= htmlspecialchars($admin['email']) ?></td>
                            <td>
                                <a href="<?= base_url('index.php?page=hapus_admin&id=' . $admin['admin_id']) ?>" onclick="return confirm('Yakin ingin menghapus admin ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Modal Tambah Admin -->
        <div class="modal" id="adminModal">
            <div class="modal-content">
                <span class="close" onclick="toggleModal()">&times;</span>
                <h3>Tambah Admin Baru</h3>
                <form method="POST" action="<?= base_url('index.php?page=tambah_admin') ?>">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Simpan</button>
                </form>
            </div>
        </div>

        <footer class="footer"></footer>
    </div>
    <script src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>
