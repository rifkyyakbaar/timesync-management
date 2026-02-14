<?php
class NotifikasiController {
    public function index() {
        include 'config/config.php';
        include 'models/NotifikasiModel.php';
        $model = new NotifikasiModel($conn);
        $notifikasi = $model->getAll();
        include 'views/admin/kelola_notifikasi.php';
    }

    public function tambah() {
        include 'config/config.php';
        include 'models/NotifikasiModel.php';
        include 'models/UkmModel.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new NotifikasiModel($conn);
            $isi = $_POST['isi_pesan'];
            $ukm_id = $_POST['ukm_id'];

            if ($ukm_id === 'semua') {
                $ukms = getAllUkm($conn);
                foreach ($ukms as $ukm) {
                    $model->tambah($isi, $ukm['ukm_id']);
                }
            } else {
                $model->tambah($isi, intval($ukm_id));
            }
        }

        header("Location: index.php?page=kelola_notifikasi");
    }

    public function edit() {
        include 'config/config.php';
        include 'models/NotifikasiModel.php';
        $model = new NotifikasiModel($conn);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $isi_pesan = $_POST['isi_pesan'] ?? '';

            if ($id && $isi_pesan) {
                $success = $model->update($id, $isi_pesan);
                if (!$success) {
                    die("Gagal update notifikasi.");
                }
            }
        }

        header("Location: index.php?page=kelola_notifikasi");
    }


    public function hapus() {
        include 'config/config.php';
        include 'models/NotifikasiModel.php';
        $model = new NotifikasiModel($conn);

        if (isset($_GET['id'])) {
            $model->delete($_GET['id']);
        }
        header("Location: index.php?page=kelola_notifikasi");
    }
}
