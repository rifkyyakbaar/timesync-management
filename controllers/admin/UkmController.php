<?php
class UkmController {
    public function index() {
        include 'config/config.php';
        include 'models/UkmModel.php';
        $ukms = getAllUkm($conn);
        include 'views/admin/kelola_ukm.php';
    }

    public function simpan() {
        include 'config/config.php';
        include 'models/UkmModel.php';

        $id = $_POST['ukm_id'] ?? null;
        $nama = $_POST['nama_ukm'];
        $tentang = $_POST['tentang'];
        $visi = $_POST['visi'];
        $misi = $_POST['misi'];

        $logoPath = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'assets/images/';
            $fileName = time() . '_' . basename($_FILES['logo']['name']);
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
                $logoPath = $fileName; // Simpan hanya nama file, bukan path penuh
            }
        }

        if ($id) {
            updateUkm($conn, $id, $nama, $tentang, $visi, $misi, $logoPath);
        } else {
            tambahUkm($conn, $nama, $tentang, $visi, $misi, $logoPath); // <- ini sudah benar
        }

        header("Location: index.php?page=kelola_ukm");
    }


    public function hapus() {
        include 'config/config.php';
        include 'models/UkmModel.php';

        if (isset($_GET['id'])) {
            hapusUkm($conn, $_GET['id']);
        }

        header("Location: index.php?page=kelola_ukm");
    }
}
