<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class kelolaAnggotaController {
    public function index() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pengurus') {
            header("Location: index.php?page=login");
            exit;
        }

        if (!isset($_SESSION['ukm_id'])) {
            echo "Akses ditolak. UKM tidak terdeteksi.";
            exit;
        }

        include_once __DIR__ . '/../../config/config.php';
        global $conn;

        $ukm_id = $_SESSION['ukm_id'];

        $query = "SELECT u.nama, u.username, u.email 
                  FROM user u 
                  JOIN anggota_ukm a ON u.user_id = a.user_id 
                  WHERE a.status = 'aktif' AND a.ukm_id = ?";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $ukm_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $anggota_list = [];
        while ($row = $result->fetch_assoc()) {
            $anggota_list[] = $row;
        }

        $stmt->close();

        include __DIR__ . '/../../views/pengurus/kelolaAnggota.php';
    }

    public function simpan() {
        if (!isset($_SESSION['ukm_id'])) exit("Akses ditolak");
        include_once __DIR__ . '/../../config/config.php';
        global $conn;

        $mode = $_POST['mode'];
        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $ukm_id = $_SESSION['ukm_id'];

        if ($mode === 'tambah') {
            $password = $_POST['password'];
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $role = 'anggota';

            $stmt = $conn->prepare("INSERT INTO user (nama, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nama, $username, $hash, $role, $email);
            $stmt->execute();
            $user_id = $stmt->insert_id;

            $stmt = $conn->prepare("INSERT INTO anggota_ukm (user_id, ukm_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $user_id, $ukm_id);
            $stmt->execute();

        } elseif ($mode === 'edit') {
            $username_lama = $_POST['username_lama'];
            $stmt = $conn->prepare("UPDATE user SET nama=?, username=?, email=? WHERE username=?");
            $stmt->bind_param("ssss", $nama, $username, $email, $username_lama);
            $stmt->execute();
        }

        header("Location: index.php?page=data_anggota");
        exit;
    }

    public function hapus() {
        if (!isset($_GET['username'])) exit("Username tidak ditemukan");
        include_once __DIR__ . '/../../config/config.php';
        global $conn;

        $username = $_GET['username'];

        $stmt = $conn->prepare("SELECT user_id FROM user WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if (!$row = $result->fetch_assoc()) exit("User tidak ditemukan");

        $user_id = $row['user_id'];

        $conn->query("DELETE FROM anggota_ukm WHERE user_id = $user_id");

        $conn->query("DELETE FROM user WHERE user_id = $user_id");

        header("Location: index.php?page=data_anggota");
        exit;
    }
}
