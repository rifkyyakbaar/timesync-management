<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';
include_once dirname(__DIR__, 2) . '/models/UkmModel.php';
$ukms = getAllUkm($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Notifikasi - Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleadmin.css') ?>" />
</head>
<body>
    <div class="dashboard-admin">
        <!-- Header -->
        <div class="header">
            <div class="info">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin" />
                <div class="greeting">
                    <h1>Kelola Notifikasi</h1>
                    <p>Pengiriman dan pengelolaan notifikasi ke anggota dan pengurus</p>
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
            <h2>Form Tambah Notifikasi</h2>
            <form action="index.php?page=kelola_notifikasi_tambah" method="POST">
                <textarea name="isi_pesan" required placeholder="Tulis pesan notifikasi..."></textarea><br><br>

                <label for="ukm_id">Kirim ke:</label>
                <select name="ukm_id" id="ukm_id" required>
                    <option value="">-- Pilih UKM --</option>
                    <option value="semua">Semua UKM</option>
                    <?php foreach ($ukms as $ukm): ?>
                        <option value="<?= $ukm['ukm_id'] ?>"><?= htmlspecialchars($ukm['nama_ukm']) ?></option>
                    <?php endforeach; ?>
                </select><br><br>

                <button type="submit" class="tambah-btn">Kirim Notifikasi</button>
            </form>

            <!-- Tabel Notifikasi -->
            <h2>Daftar Notifikasi</h2>
            <table width="100%">
                <tr>
                    <th>No</th>
                    <th>Isi Pesan</th>
                    <th>Tanggal Kirim</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1; while ($row = $notifikasi->fetch_assoc()) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['isi_pesan']) ?></td>
                        <td><?= $row['tanggal_kirim'] ?></td>
                        <td>
                            <form action="index.php?page=kelola_notifikasi_edit" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['notifikasi_id'] ?>">
                                <input type="text" name="isi_pesan" value="<?= htmlspecialchars($row['isi_pesan']) ?>" required>
                                <button type="submit">Edit</button>
                            </form>
                            <a class="hapus-link" href="index.php?page=kelola_notifikasi_hapus&id=<?= $row['notifikasi_id'] ?>" onclick="return confirm('Hapus notifikasi ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <footer class="footer"></footer>
    </div>
</body>
</html>
