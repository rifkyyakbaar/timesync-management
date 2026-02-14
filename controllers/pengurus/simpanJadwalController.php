<?php

// Pastikan session dimulai. Idealnya, ini ada di file bootstrap utama (misal: index.php).
// Jika belum ada, letakkan di sini sebagai fallback.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class simpanJadwalController {
    public function simpan() {
        // --- PENTING: SERTAKAN FILE KONEKSI DATABASE ---
        // Ini memuat $conn yang dibuat di config.php
        include_once dirname(__DIR__, 2) . '/config/config.php';

        // --- PENTING: AKSES VARIABEL KONEKSI GLOBAL ---
        // Baris ini membuat variabel $conn dari config.php bisa diakses di dalam metode ini.
        global $conn; // <<< Ini adalah baris fix utama untuk error "prepare() on null"

        // Tambahkan pengecekan role 'pengurus' di sini juga untuk keamanan, jika belum ada di tempat lain.
        // if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pengurus') {
        //     $_SESSION['error_message'] = "Anda tidak memiliki akses untuk tindakan ini.";
        //     header("Location: index.php?page=login"); // Redirect ke halaman login atau error
        //     exit;
        // }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ambil data dari POST request, gunakan operator null coalescing (??) untuk keamanan
            $nama_kegiatan = $_POST['nama_kegiatan'] ?? '';
            $tanggal = $_POST['tanggal'] ?? ''; // Asumsi ini adalah tanggal_mulai
            $deskripsi = $_POST['deskripsi'] ?? '';
            $link = $_POST['link'] ?? '';

            // Inisialisasi $gambar_name dengan null
            $gambar_name = null;

            // Logika Upload Gambar
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'public/uploads/'; // Pastikan path ini benar dari root TIMESYNC
                
                // Pastikan direktori upload ada.
                // Disarankan menggunakan path absolut atau yang relatif dari script utama (index.php)
                // Jika script ini dipanggil dari index.php, maka 'public/uploads/' mungkin relatif terhadap index.php.
                // Jika tidak, Anda mungkin perlu: $_SERVER['DOCUMENT_ROOT'] . '/TIMESYNC/public/uploads/'
                if (!is_dir($upload_dir)) {
                    if (!mkdir($upload_dir, 0777, true)) {
                        error_log("Failed to create upload directory: " . $upload_dir);
                        $_SESSION['error_message'] = "Gagal membuat folder upload gambar.";
                        header("Location: index.php?page=uploadJadwal"); // Redirect ke halaman form
                        exit;
                    }
                }

                $gambar_tmp_name = $_FILES['gambar']['tmp_name'];
                $original_file_name = basename($_FILES['gambar']['name']);
                $gambar_name = time() . '_' . uniqid() . '_' . $original_file_name; // Tambah uniqid untuk keunikan lebih
                $target_file = $upload_dir . $gambar_name;

                if (!move_uploaded_file($gambar_tmp_name, $target_file)) {
                    error_log("Failed to move uploaded file to: " . $target_file);
                    $_SESSION['error_message'] = "Gagal mengunggah gambar.";
                    header("Location: index.php?page=uploadJadwal");
                    exit;
                }
            } else if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                // Tangani error upload lainnya (ukuran file terlalu besar, dll.)
                $_SESSION['error_message'] = "Terjadi kesalahan saat mengunggah gambar. Error code: " . $_FILES['gambar']['error'];
                error_log("File upload error: " . $_FILES['gambar']['error']);
                header("Location: index.php?page=uploadJadwal");
                exit;
            }

            // Ambil ukm_id dari session
            $ukm_id = $_SESSION['ukm_id'] ?? null;
            if (!$ukm_id) {
                $_SESSION['error_message'] = "Gagal menyimpan data: UKM ID tidak ditemukan di session. Silakan login kembali.";
                header("Location: index.php?page=login"); // Redirect ke login jika ukm_id tidak ada
                exit;
            }

            // --- PENTING: Validasi koneksi sebelum menggunakan prepare() ---
            if (!($conn instanceof mysqli) || $conn->connect_error) {
                $_SESSION['error_message'] = "Koneksi database bermasalah. Tidak dapat menyimpan data.";
                error_log("Database connection error in simpanJadwalController: " . ($conn ? $conn->connect_error : 'conn is null'));
                header("Location: index.php?page=uploadJadwal");
                exit;
            }

            // Query INSERT dengan prepared statement untuk keamanan
            $query = "INSERT INTO kegiatan (ukm_id, nama_kegiatan, tanggal_mulai, deskripsi, link_pendaftaran, gambar)
                      VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($query);

            if ($stmt === false) {
                // Tangani jika prepare() gagal (misal: query SQL salah)
                $_SESSION['error_message'] = "Gagal menyiapkan query SQL: " . $conn->error;
                error_log("Error preparing statement in simpanJadwalController: " . $conn->error);
                header("Location: index.php?page=uploadJadwal");
                exit;
            }

            // Bind parameter
            // 'i' untuk integer (ukm_id), 'sssss' untuk string lainnya
            $stmt->bind_param("isssss", $ukm_id, $nama_kegiatan, $tanggal, $deskripsi, $link, $gambar_name);

            // Eksekusi statement
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Jadwal kegiatan berhasil disimpan!";
                header("Location: index.php?page=dashboard_pengurus"); // Redirect sukses
                exit;
            } else {
                // Jika execute gagal
                $_SESSION['error_message'] = "Gagal menyimpan data ke database: " . $stmt->error;
                error_log("Error executing statement in simpanJadwalController: " . $stmt->error);
                header("Location: index.php?page=uploadJadwal"); // Redirect kembali dengan error
                exit;
            }

            // Tutup statement
            $stmt->close();
            // Tutup koneksi database (opsional, bisa di index.php di akhir)
            // $conn->close(); // Hanya tutup di sini jika tidak ada lagi kode yang menggunakan $conn setelah ini.
                             // Biasanya lebih baik di-handle di level aplikasi tertinggi (index.php).

        } else {
            // Jika request bukan POST
            $_SESSION['error_message'] = "Metode permintaan tidak valid.";
            header("Location: index.php?page=uploadJadwal"); // Redirect kembali ke form
            exit;
        }
    }
}