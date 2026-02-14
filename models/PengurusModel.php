<?php
// Fungsi procedural lama (dipakai di halaman detail UKM, anggota, dll)
function getPengurusByUkmId($conn, $ukm_id) {
    $sql = "
        SELECT u.nama AS nama_pengurus, s.jabatan, s.divisi, s.periode
        FROM pengurus_ukm p
        JOIN struktur_kepengurusan s ON p.pengurus_id = s.pengurus_id
        JOIN user u ON p.user_id = u.user_id
        WHERE p.ukm_id = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ukm_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pengurus = [];

    while ($row = $result->fetch_assoc()) {
        $pengurus[] = $row;
    }

    return $pengurus;
}

// Class OOP baru (dipakai di admin)
class PengurusModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getPengurusByUkm($ukm_id) {
        $sql = "
            SELECT p.pengurus_id, u.nama, u.username, u.email, 
                s.jabatan, s.divisi, p.periode_kepengurusan,
                p.created_at, p.plaintext_password
            FROM pengurus_ukm p
            JOIN user u ON p.user_id = u.user_id
            JOIN struktur_kepengurusan s ON s.pengurus_id = p.pengurus_id
            WHERE p.ukm_id = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $ukm_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function tambah($nama, $jabatan, $divisi, $periode, $ukm_id, $email) {
        // 1. Cek apakah user sudah ada
        $stmt = $this->conn->prepare("SELECT user_id FROM user WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            // Jika user sudah ada
            $user_id = $row['user_id'];
            $plain_username = null;
            $plain_password = null;
        } else {
            // Jika user belum ada, buat akun baru
            $nama_slug = strtolower(preg_replace('/[^a-z0-9]/', '', str_replace(' ', '.', $nama)));
            $random_suffix = rand(100, 999);
            $username = $nama_slug . $random_suffix;
            $plain_password = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
            $password_hash = password_hash($plain_password, PASSWORD_BCRYPT);
            $role = 'pengurus';

            $stmt = $this->conn->prepare("INSERT INTO user (nama, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nama, $username, $password_hash, $role, $email);
            $stmt->execute();
            $user_id = $stmt->insert_id;

            $plain_username = $username;
        }

        // 2. Simpan ke tabel pengurus_ukm dan simpan plaintext_password
        $stmt = $this->conn->prepare("INSERT INTO pengurus_ukm (user_id, ukm_id, periode_kepengurusan, plaintext_password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $user_id, $ukm_id, $periode, $plain_password);
        $stmt->execute();
        $pengurus_id = $stmt->insert_id;

        // 3. Simpan ke struktur kepengurusan
        $stmt = $this->conn->prepare("INSERT INTO struktur_kepengurusan (pengurus_id, jabatan, divisi, periode) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $pengurus_id, $jabatan, $divisi, $periode);
        $stmt->execute();

        return [
            'username' => $plain_username,
            'password' => $plain_password,
            'nama'     => $nama,
            'email'    => $email
        ];
    }

    public function update($pengurus_id, $jabatan, $divisi, $periode) {
        $stmt = $this->conn->prepare("UPDATE struktur_kepengurusan SET jabatan=?, divisi=?, periode=? WHERE pengurus_id=?");
        $stmt->bind_param("sssi", $jabatan, $divisi, $periode, $pengurus_id);
        $stmt->execute();
    }

    public function hapus($pengurus_id) {
        // Ambil user_id dulu
        $stmt = $this->conn->prepare("SELECT user_id FROM pengurus_ukm WHERE pengurus_id=?");
        $stmt->bind_param("i", $pengurus_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_id = $result->fetch_assoc()['user_id'];

        // Hapus dari struktur kepengurusan
        $stmt = $this->conn->prepare("DELETE FROM struktur_kepengurusan WHERE pengurus_id=?");
        $stmt->bind_param("i", $pengurus_id);
        $stmt->execute();

        // Hapus dari pengurus_ukm
        $stmt = $this->conn->prepare("DELETE FROM pengurus_ukm WHERE pengurus_id=?");
        $stmt->bind_param("i", $pengurus_id);
        $stmt->execute();

        // Hapus user jika tidak digunakan di tempat lain
        $stmt = $this->conn->prepare("DELETE FROM user WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    }

public function getUkmIdByUserId($user_id) {
    $stmt = $this->conn->prepare("SELECT ukm_id FROM pengurus_ukm WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row ? $row['ukm_id'] : null;
}

public function getByUserId($user_id) {
    $stmt = $this->conn->prepare("SELECT * FROM pengurus_ukm WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}





}
