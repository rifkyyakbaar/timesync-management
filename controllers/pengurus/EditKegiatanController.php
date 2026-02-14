<?php
class EditKegiatanController {
    public function index() {
        include 'config/config.php';
        $kegiatan_id = $_GET['id'] ?? null;

        if (!$kegiatan_id) {
            echo "ID kegiatan tidak ditemukan!";
            return;
        }

        $query = "SELECT * FROM kegiatan WHERE kegiatan_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $kegiatan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        include 'views/pengurus/edit_kegiatan.php';
    }

    public function simpan() {
        include 'config/config.php';

        $id       = $_POST['id'];
        $nama     = $_POST['nama_kegiatan'];
        $tanggal  = $_POST['tanggal'];
        $deskripsi = $_POST['deskripsi'];
        $link     = $_POST['link_pendaftaran'];

        $query = "UPDATE kegiatan SET nama_kegiatan=?, tanggal_mulai=?, deskripsi=?, link_pendaftaran=? WHERE kegiatan_id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssssi', $nama, $tanggal, $deskripsi, $link, $id);

        if ($stmt->execute()) {
            header("Location: index.php?page=kelola_kalender");
            exit;
        } else {
            echo "Gagal mengupdate data: " . $conn->error;
        }
    }
}
