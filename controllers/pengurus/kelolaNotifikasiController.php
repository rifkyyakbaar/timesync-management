<?php
// File: controllers/pengurus/kelolaNotifikasiController.php

if (session_status() === PHP_SESSION_NONE) session_start();

class kelolaNotifikasiController {

    public function index() {
        include_once dirname(__DIR__, 2) . '/config/config.php';
        include_once dirname(__DIR__, 2) . '/models/NotifikasiModel.php';

        global $conn;

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $ukm_id = $this->getUkmIdByPengurus($user_id, $conn);

        $notifikasiModel = new NotifikasiModel($conn);
        $notifikasi = $notifikasiModel->getByUkmId($ukm_id);

        include dirname(__DIR__, 2) . '/views/pengurus/kelolaNotifikasi.php';
    }

    public function kirim() {
        include_once dirname(__DIR__, 2) . '/config/config.php';
        include_once dirname(__DIR__, 2) . '/models/NotifikasiModel.php';

        global $conn;

        if (!isset($_SESSION['user_id']) || !isset($_POST['isi_pesan'])) {
            header('Location: index.php?page=notifikasi_pengurus&error=unauthorized');
            exit;
        }

        $isi_pesan = trim($_POST['isi_pesan']);
        if (empty($isi_pesan)) {
            header('Location: index.php?page=notifikasi_pengurus&error=empty_message');
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $ukm_id = $this->getUkmIdByPengurus($user_id, $conn);

        $model = new NotifikasiModel($conn);
        $model->tambah($isi_pesan, $ukm_id);

        header('Location: index.php?page=notifikasi_pengurus');
        exit;
    }

public function hapus() {
    include_once dirname(__DIR__, 2) . '/config/config.php';
    include_once dirname(__DIR__, 2) . '/models/NotifikasiModel.php';

    global $conn;

    if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
        header('Location: index.php?page=notifikasi_pengurus&error=unauthorized');
        exit;
    }

    $id = intval($_GET['id']);
    $model = new NotifikasiModel($conn);
    $model->hapus($id);

    header('Location: index.php?page=notifikasi_pengurus');
    exit;
}



    private function getUkmIdByPengurus($user_id, $conn) {
        $ukm_id = null;
        $stmt = $conn->prepare("SELECT ukm_id FROM pengurus_ukm WHERE user_id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->bind_result($ukm_id);
            $stmt->fetch();
            $stmt->close();
        }
        return $ukm_id;
    }
}
