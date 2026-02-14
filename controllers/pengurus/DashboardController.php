<?php

// Pastikan session sudah dimulai di awal, sebelum output apapun.
// Lebih baik lagi jika ini ada di file index.php atau file bootstrap utama aplikasi Anda.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../models/NotifikasiModel.php'; // Tambahkan baris ini

$notifikasiModel = new NotifikasiModel($conn);

// Ambil ukm_id dari session (pastikan ini sudah diset saat login)
$ukm_id = $_SESSION['ukm_id'] ?? null;

$notifikasi_dari_admin = $notifikasiModel->getDariAdmin();
$notifikasi_dari_pengurus = $notifikasiModel->getDariPengurusSendiri($ukm_id);


class DashboardController {
    public function index() {
        // Cek apakah user adalah pengurus. Jika tidak, redirect ke halaman login.
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pengurus') {
            header("Location: index.php?page=login");
            exit;
        }

        // --- PENTING: SERTAKAN FILE KONEKSI DATABASE DI SINI ---
        // Jalur ini mengasumsikan config.php berada dua direktori di atas dan masuk ke folder 'config'.
        // Contoh: dari 'controllers/pengurus/' naik ke 'TIMESYNC/', lalu masuk ke 'config/'.
        require_once __DIR__ . '/../../config/config.php';

        // --- PENTING: AKSES VARIABEL KONEKSI GLOBAL ---
        // Ini membuat variabel $conn dari config.php bisa diakses di dalam metode ini.
        global $conn;

        // Ambil nama pengurus dari session. Jika tidak ada, gunakan default 'Pengurus'.
        $nama_pengurus = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pengurus';

        // --- LOGIKA PENGAMBILAN DATA JADWAL KEGIATAN DARI DATABASE ---
        $jadwal_kegiatan = []; // Inisialisasi array kosong untuk menyimpan data jadwal.

        // Lakukan query hanya jika koneksi database berhasil dan objek $conn valid.
        if ($conn instanceof mysqli && !$conn->connect_error) {
            $query = "SELECT kegiatan_id, nama_kegiatan, tanggal_mulai FROM kegiatan ORDER BY tanggal_mulai ASC";
            $result = $conn->query($query);

            if ($result) {
                // Ambil setiap baris hasil query dan masukkan ke array $jadwal_kegiatan.
                while ($row = $result->fetch_assoc()) {
                    $jadwal_kegiatan[] = $row;
                }
                $result->free(); // Bebaskan memori yang digunakan oleh hasil query.
            } else {
                // Jika query gagal, catat error ke log server untuk debugging.
                error_log("Error fetching jadwal_kegiatan in DashboardController: " . $conn->error);
                // Opsional: Anda bisa juga mengatur pesan error yang akan ditampilkan di tampilan.
                // $pesan_error_db = "Gagal memuat jadwal kegiatan dari database.";
            }
        } else {
            // Jika koneksi database bermasalah, catat error.
            error_log("Database connection error in DashboardController or \$conn is null.");
            // Opsional: $pesan_error_db = "Koneksi database bermasalah.";
        }

        include_once 'models/NotifikasiModel.php';
        $notifModel = new NotifikasiModel($conn);

        // Ambil semua notifikasi untuk pengurus (global dan dari dia sendiri)
        $ukm_id = $_SESSION['ukm_id'];
        $notifikasi_list = $notifModel->getNotifikasiUntukPengurus($ukm_id);



        // --- SERTAKAN VIEW (TAMPILAN) DAN TERUSKAN DATA ---
        // Variabel $nama_pengurus dan $jadwal_kegiatan (dan $pesan_error_db jika ada)
        // akan secara otomatis tersedia di dalam 'dashboard.php' saat di-include.
        include __DIR__ . '/../../views/pengurus/dashboard.php';

        // Catatan: Penutupan koneksi $conn.
        // Sebaiknya koneksi ditutup di file utama (misalnya index.php) setelah semua controller selesai dieksekusi.
        // Atau biarkan PHP menutupnya secara otomatis di akhir skrip.
        // Menutupnya di sini bisa menyebabkan masalah jika ada bagian lain dari aplikasi yang masih memerlukan $conn.
    }


    
}