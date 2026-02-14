<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';
include_once dirname(__DIR__, 2) . '/config/helper.php';
// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nama_pengurus = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pengurus';

// Koneksi database
$conn = koneksi();

// Ambil data notifikasi
$query = "SELECT * FROM notifikasi ORDER BY tanggal_kirim DESC";
$notifikasi = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Notifikasi - Pengurus</title>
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
            <a href="<?= base_url('index.php?page=dashboard_pengurus') ?>" title="Kembali ke Dashboard">
                 <img class="action-btn" src="<?= base_url('assets/images/back.png') ?>" alt="Kembali" style="width: 47px; height: auto;" />
            </a>
            <a href="index.php" title="Logout ke halaman awal">
                <img src="<?= base_url('assets/images/logout.png') ?>" width="40px" alt="Logout">
            </a>
        </div>

            <div class="main-content">
        <h2 style="text-align: center;">FORM TAMBAH NOTIFIKASI</h2>
    
    <div class="form-container">
        <form action="index.php?page=notifikasi_kirim_pengurus" method="POST">
            <textarea name="isi_pesan" required placeholder="Tulis pesan notifikasi..."></textarea><br><br>
            <button type="submit" class="tambah-btn">Kirim Notifikasi</button>
        </form>
    </div>
</div>

            <h2>Riwayat Notifikasi</h2>
            <table border="1" cellpadding="8" cellspacing="0" style="width: 100%;">
                <tr>
                    <th>No</th>
                    <th>Isi Pesan</th>
                    <th>Tanggal Kirim</th>
                </tr>
                <?php
                $no = 1;
                if ($notifikasi && $notifikasi->num_rows > 0) :
                    while ($row = $notifikasi->fetch_assoc()) :
                ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['isi_pesan']) ?></td>
                            <td><?= date('d M Y, H:i', strtotime($row['tanggal_kirim'])) ?></td>
                        </tr>
                <?php
                    endwhile;
                else :
                ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">Belum ada notifikasi.</td>
                    </tr>
                <?php endif; ?>
            </table>
          </div>
        </div> <!-- kelolaKalender-page -->
        <footer class="footer">&copy; 2025 TIMESYNC</footer>
    </div> <!-- wrapper -->
</body>
</html>
