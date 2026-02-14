<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class DashboardController {
    public function index() {
        // Cek apakah user adalah admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?page=login");
            exit;
        }

        // Tampilkan halaman dashboard admin
        include 'views/admin/dashboard.php';
    }
}
