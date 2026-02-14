<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'models/UkmModel.php';
include_once 'models/KegiatanModel.php';
include_once 'models/KalenderModel.php';

class dashboardController{
    public function index()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'anggota') {
            header("Location: index.php?page=login");
            exit;
        }

        global $conn;

        $user_id = $_SESSION['user_id'];
        $user = $this->getUserById($conn, $user_id);
        $ukm = $this->getUkmByUserId($conn, $user_id);

        $jadwal_kegiatan = getJadwalGambarByUkmId($conn, $ukm['ukm_id']);
        $kalender_kegiatan = getKalenderKegiatanByUkmId($conn, $ukm['ukm_id']);

        include 'views/anggota/dashboard.php';
    }

    private function getUkmByUserId($conn, $user_id)
    {
        $stmt = $conn->prepare("SELECT ukm.* FROM anggota_ukm
                                JOIN ukm ON anggota_ukm.ukm_id = ukm.ukm_id
                                WHERE anggota_ukm.user_id = ? AND anggota_ukm.status = 'aktif'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    private function getUserById($conn, $user_id)
    {
        $stmt = $conn->prepare("SELECT nama FROM user WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

}
