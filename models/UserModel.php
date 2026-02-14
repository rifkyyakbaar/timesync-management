<?php
class UserModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "timesync");
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function getUserByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getAllUsers() {
        $result = $this->conn->query("SELECT user_id, password_hash FROM user");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function updatePasswordHash($user_id, $hash) {
        $stmt = $this->conn->prepare("UPDATE user SET password_hash = ? WHERE user_id = ?");
        $stmt->bind_param("si", $hash, $user_id);
        $stmt->execute();
        $stmt->close();
    }
}
