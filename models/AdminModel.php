<?php
class AdminModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Mendapatkan jumlah UKM
    public function getJumlahUKM() {
        $query = "SELECT COUNT(*) AS total FROM ukm";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc()['total'] : 0;
    }

    // Mendapatkan jumlah pengurus
    public function getJumlahPengurus() {
        $query = "SELECT COUNT(*) AS total FROM pengurus_ukm";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc()['total'] : 0;
    }

    // Mendapatkan jumlah kegiatan
    public function getJumlahKegiatan() {
        $query = "SELECT COUNT(*) AS total FROM kegiatan";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc()['total'] : 0;
    }

    // Menampilkan semua admin (join ke tabel user)
    public function getAllAdmin() {
        $sql = "SELECT a.admin_id, u.nama, u.username, u.email
                FROM admin a
                JOIN user u ON a.user_id = u.user_id";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Menambahkan admin baru
    public function addAdmin($nama, $username, $email, $password) {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        // Tambah ke tabel user
        $stmt1 = $this->conn->prepare("INSERT INTO user (nama, username, email, password_hash, role) VALUES (?, ?, ?, ?, 'admin')");
        if (!$stmt1) return false;

        $stmt1->bind_param("ssss", $nama, $username, $email, $password_hash);
        if (!$stmt1->execute()) return false;

        $user_id = $this->conn->insert_id;

        // Tambah ke tabel admin
        $stmt2 = $this->conn->prepare("INSERT INTO admin (user_id) VALUES (?)");
        if (!$stmt2) return false;

        $stmt2->bind_param("i", $user_id);
        return $stmt2->execute();
    }

    // Menghapus admin berdasarkan ID
    public function deleteAdmin($admin_id) {
        $stmt = $this->conn->prepare("DELETE FROM admin WHERE admin_id = ?");
        if (!$stmt) return false;

        $stmt->bind_param("i", $admin_id);
        return $stmt->execute();
    }
}
