<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan path ke helper.php benar relatif dari lokasi file ini
include_once dirname(__DIR__, 2) . '/config/helper.php';

// Ambil nama dari session, atau fallback ke 'Pengurus'
$nama_pengurus = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pengurus';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Edit Jadwal - TIMESYNC</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/stylePengurus.css') ?>" />
</head>
<body>
    <div class="uploadJadwal">
        <header class="header"> 
            <div class="info">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Pengurus" />
                <div class="greeting">
                    <h1>EDIT JADWAL</h1>
                    <p><?= htmlspecialchars($nama_pengurus) ?></p>
                </div>
            </div>
            <div class="header-actions">
                <a href="<?= base_url('index.php?page=dashboard_pengurus') ?>" title="Kembali ke Dashboard">
                    <img class="action-btn" src="<?= base_url('assets/images/back.png') ?>" alt="Kembali" style="width: 47px; height: auto;" />
                </a>
                <a href="index.php" title="Logout ke halaman awal">
                    <img class="logout-btn" src="<?= base_url('assets/images/logout.png') ?>" alt="Logout" />
                </a>
            </div>
        </header>

        <main class="main-content"> 
            <div class="form-section">
                <h2>EDIT JADWAL KEGIATAN</h2>
                <form method="post" action="index.php?page=simpan_edit_kegiatan" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $data['kegiatan_id'] ?>">

                    <label for="nama_kegiatan">Nama Kegiatan:</label>
                    <textarea name="nama_kegiatan" id="nama_kegiatan" rows="4" cols="50" required><?= htmlspecialchars($data['nama_kegiatan']) ?></textarea>

                    <label for="tanggal">Tanggal Mulai:</label>
                    <input type="date" name="tanggal" id="tanggal" value="<?= $data['tanggal_mulai'] ?>" required>

                    <!-- Tanggal Selesai telah dihapus -->

                    <label for="deskripsi">Deskripsi:</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" cols="50" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>

                    <label for="link">Link Pendaftaran:</label>
                    <textarea name="link" id="link" rows="4" cols="50" required><?= htmlspecialchars($data['link']) ?></textarea>

                    <!-- Gambar tidak diedit di sini, karena umumnya tidak perlu diubah -->
                    <!-- Jika ingin bisa ubah gambar, tambahkan input dan handling di controller -->

                    <button type="submit">Simpan Perubahan</button>
                </form>
            </div>
        </main>

        <footer class="footer"></footer>
    </div>
</body>
</html>
