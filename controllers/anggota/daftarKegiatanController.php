<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'models/KegiatanModel.php';

class daftarKegiatanController
{
    public function index()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'anggota') {
            header("Location: index.php?page=login");
            exit;
        }

        global $conn;

        $user_id = $_SESSION['user_id'];

        $stmt = $conn->prepare("SELECT ukm_id FROM anggota_ukm WHERE user_id = ? AND status = 'aktif'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $ukm = $result->fetch_assoc();

        $kegiatanList = getKegiatanByUkmId($conn, $ukm['ukm_id']);

        include 'views/anggota/daftarKegiatan.php';
    }
}
