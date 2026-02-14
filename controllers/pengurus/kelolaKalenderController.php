<?php
// File: C:\xampp\htdocs\TIMESYNC\controllers\pengurus\KelolaKalenderController.php

// Pastikan session sudah dimulai (biasanya di index.php atau file bootstrap utama)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class KelolaKalenderController {
    public function index() {
        // Cek apakah user adalah pengurus. Jika tidak, redirect ke halaman login.
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pengurus') {
            header("Location: index.php?page=login");
            exit;
        }

        // --- PENTING: SERTAKAN FILE KONEKSI DATABASE ---
        // Jalur ini mengasumsikan config.php berada dua direktori di atas dan masuk ke folder 'config'.
        require_once __DIR__ . '/../../config/config.php';

        // --- PENTING: AKSES VARIABEL KONEKSI GLOBAL ---
        global $conn;

        // --- Ambil Semua Data Kegiatan dari Database ---
        $daftar_kegiatan = []; // Inisialisasi array kosong

        // Periksa koneksi sebelum melakukan query
        if ($conn instanceof mysqli && !$conn->connect_error) {
            // Query untuk mengambil semua detail kegiatan yang relevan untuk kalender
            // Anda mungkin ingin mengambil lebih banyak kolom di sini dibandingkan dashboard
            $query = "SELECT kegiatan_id, nama_kegiatan, tanggal_mulai, tanggal_selesai, deskripsi, lokasi FROM kegiatan ORDER BY tanggal_mulai ASC";
            $result = $conn->query($query);

            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $daftar_kegiatan[] = $row;
                }
                $result->free(); // Bebaskan hasil query
            } else {
                error_log("Error fetching kegiatan for kelolaKalender: " . $conn->error);
                // Opsional: set pesan error untuk ditampilkan di view
                // $pesan_error_db = "Gagal memuat data kegiatan dari database.";
            }
        } else {
            error_log("Database connection error in kelolaKalenderController.");
            // Opsional: $pesan_error_db = "Koneksi database bermasalah.";
        }

        // --- Sertakan View Kelola Kalender ---
        // Variabel $daftar_kegiatan akan tersedia di 'kelolaKalender.php'.
        include __DIR__ . '/../../views/pengurus/kelolaKalender.php';

        // Catatan: Penutupan koneksi $conn sebaiknya dilakukan di index.php di akhir eksekusi.
    }
}