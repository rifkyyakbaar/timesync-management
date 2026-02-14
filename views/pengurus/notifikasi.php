<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once dirname(__DIR__, 2) . '/models/NotifikasiModel.php';

$notifikasiModel = new NotifikasiModel($conn); // instansiasi model
$notifikasiList = $notifikasiModel->getNotifikasiGlobal($conn); // Panggil sebagai method OOP



$notifikasiList = getNotifikasiGlobal($conn); // hanya ambil notifikasi global
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Pengurus</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/stylePengurus.css') ?>">
    <style>
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #f5f5f5;
        }

        .center {
            text-align: center;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 30px;
            background-color: #eee;
        }

        .header-bar a img {
            height: 24px;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="header-bar">
        <h2>Daftar Notifikasi Jadwal Global</h2>
        <div>
            <a href="index.php?page=dashboard_pengurus" title="Kembali">
                <img src="<?= base_url('assets/images/back.png') ?>" alt="Kembali">
            </a>
            <a href="index.php?page=logout" title="Logout" onclick="return confirm('Yakin ingin logout?')">
                <img src="<?= base_url('assets/images/logout.png') ?>" alt="Logout">
            </a>
        </div>
    </div>

    <?php if ($notifikasiList->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pesan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = $notifikasiList->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_kirim'])) ?></td>
                        <td><?= htmlspecialchars($row['isi_pesan']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="center">Belum ada notifikasi jadwal global.</p>
    <?php endif; ?>

</body>
</html>
