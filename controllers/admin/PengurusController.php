<?php
class PengurusController {
    public function index() {
        include 'config/config.php';
        include 'models/PengurusModel.php';
        include 'models/UkmModel.php';

        $pengurusModel = new PengurusModel($conn);
        $ukms = getAllUkm($conn);
        $pengurus = [];

        foreach ($ukms as $ukm) {
            $pengurus[$ukm['ukm_id']] = $pengurusModel->getPengurusByUkm($ukm['ukm_id']);
        }

        include 'views/admin/kelola_pengurus.php';
    }

    public function simpan() {
        include 'config/config.php';
        include 'models/PengurusModel.php';

        $id = $_POST['pengurus_id'] ?? '';
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $jabatan = $_POST['jabatan'];
        $divisi = $_POST['divisi'];
        $periode = $_POST['periode'];
        $ukm_id = $_POST['ukm_id'];

        $model = new PengurusModel($conn);

        if ($id) {
            $model->update($id, $jabatan, $divisi, $periode);
            header("Location: index.php?page=kelola_pengurus");
        } else {
            $result = $model->tambah($nama, $jabatan, $divisi, $periode, $ukm_id, $email);
            $_SESSION['last_added_pengurus'] = $result;
            header("Location: index.php?page=kelola_pengurus");
        }
    }

    public function hapus() {
        include 'config/config.php';
        include 'models/PengurusModel.php';

        if (isset($_GET['id'])) {
            $model = new PengurusModel($conn);
            $model->hapus($_GET['id']);
        }

        header("Location: index.php?page=kelola_pengurus");
    }
}

