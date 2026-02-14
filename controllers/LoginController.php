<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once dirname(__DIR__) . '/models/UserModel.php';
include_once dirname(__DIR__) . '/models/PengurusModel.php';
include_once dirname(__DIR__) . '/config/config.php';


class LoginController {
    public function index() {
        include_once 'config/helper.php';
        include 'views/public/login.php';
    }

    public function login() {
        include_once 'config/helper.php';
         global $conn;
        $model = new UserModel();

        // Proses login
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $model->getUserByUsername($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama'];

            if ($user['role'] === 'pengurus') {
            include_once dirname(__DIR__) . '/models/PengurusModel.php';
            include_once dirname(__DIR__) . '/config/config.php';

            $pengurusModel = new PengurusModel($conn);
            $pengurus = $pengurusModel->getByUserId($user['user_id']);

            if ($pengurus && isset($pengurus['ukm_id'])) {
                $_SESSION['ukm_id'] = $pengurus['ukm_id'];
            } else {
                $_SESSION['ukm_id'] = null;
            }
        }

            // Redirect berdasarkan role
            switch ($user['role']) {
                case 'admin':
                    header("Location: index.php?page=dashboard_admin");
                    exit;
                case 'pengurus':
                    header("Location: index.php?page=dashboard_pengurus");
                    exit;
                case 'anggota':
                    header("Location: index.php?page=dashboard_anggota");
                    exit;
                default:
                    $error = "Peran pengguna tidak dikenal.";
                    include 'views/public/login.php';
                    return;
            }
        } else {
            $error = "Login gagal. Periksa username atau password Anda.";
            include 'views/public/login.php';
        }
    }
    public function logout() {
        if (session_status() == PHP_SESSION_NONE) session_start();
        session_destroy();
        header("Location: index.php"); // Arahkan ke halaman awal (home)
        exit;
    }

}
