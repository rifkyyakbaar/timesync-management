<?php
class HapusKegiatanController {
    public function hapus() {
        include_once 'config/config.php';
        global $conn; // Tambahkan ini supaya $conn dikenali

        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo "ID tidak ditemukan!";
            return;
        }

        $query = "DELETE FROM kegiatan WHERE kegiatan_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            header("Location: index.php?page=kelola_kalender");
        } else {
            echo "Gagal menghapus kegiatan.";
        }
    }
}

