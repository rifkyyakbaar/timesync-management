<?php
class NotifikasiModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $sql = "SELECT * FROM notifikasi ORDER BY tanggal_kirim DESC";
        return $this->conn->query($sql);
    }

    public function tambah($isi_pesan, $ukm_id = null) {
        $stmt = $this->conn->prepare("INSERT INTO notifikasi (isi_pesan, ukm_id) VALUES (?, ?)");
        if ($ukm_id === null) {
            $ukm_id = null;
        }
        $stmt->bind_param("si", $isi_pesan, $ukm_id);
        return $stmt->execute();
    }

    public function update($id, $isi_pesan) {
        $stmt = $this->conn->prepare("UPDATE notifikasi SET isi_pesan=? WHERE notifikasi_id=?");
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }
        $stmt->bind_param("si", $isi_pesan, $id);
        return $stmt->execute();
    }


    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM notifikasi WHERE notifikasi_id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM notifikasi WHERE notifikasi_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getByUkmId($ukm_id) {
        $stmt = $this->conn->prepare("SELECT * FROM notifikasi WHERE ukm_id = ? ORDER BY tanggal_kirim DESC");
        $stmt->bind_param("i", $ukm_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Ambil notifikasi dari admin (ukm_id = NULL)
public function getDariAdmin() {
    $stmt = $this->conn->prepare("SELECT * FROM notifikasi WHERE ukm_id IS NULL ORDER BY tanggal_kirim DESC");
    $stmt->execute();
    return $stmt->get_result();
}

// Ambil notifikasi yang dikirim oleh pengurus sendiri (berdasarkan ukm_id)
public function getDariPengurusSendiri($ukm_id) {
    $stmt = $this->conn->prepare("SELECT * FROM notifikasi WHERE ukm_id = ? ORDER BY tanggal_kirim DESC");
    $stmt->bind_param("i", $ukm_id);
    $stmt->execute();
    return $stmt->get_result();
}

public function getNotifikasiUntukPengurus($ukm_id) {
    $stmt = $this->conn->prepare("
        SELECT * FROM notifikasi 
        WHERE ukm_id IS NULL OR ukm_id = ?
        ORDER BY tanggal_kirim DESC
    ");
    $stmt->bind_param("i", $ukm_id);
    $stmt->execute();
    return $stmt->get_result();
}

function getAllNotifikasi($conn) {
    $ukm_id = $_SESSION['ukm_id'] ?? null;

    $stmt = $conn->prepare("SELECT * FROM notifikasi WHERE ukm_id IS NULL OR ukm_id = ? ORDER BY tanggal_kirim DESC");
    $stmt->bind_param("i", $ukm_id);
    $stmt->execute();
    return $stmt->get_result();
}


function getNotifikasiGlobal($conn) {
    $query = "SELECT * FROM notifikasi WHERE tipe = 'global' ORDER BY dibuat_pada DESC";
    $result = mysqli_query($conn, $query);

    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    return $data;
}
}