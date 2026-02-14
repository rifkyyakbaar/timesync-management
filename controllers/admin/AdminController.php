<?php
class AdminController {
    // Tampilkan halaman kelola admin
    public function index() {
        include 'config/config.php';
        include 'models/AdminModel.php';

        $adminModel = new AdminModel($conn);
        $admins = $adminModel->getAllAdmin();

        include 'views/admin/kelola_admin.php';
    }

    // Proses tambah admin baru
    public function tambah() {
        include 'config/config.php';
        include 'models/AdminModel.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama     = trim($_POST['nama']);
            $username = trim($_POST['username']);
            $email    = trim($_POST['email']);
            $password = $_POST['password'];

            if (!empty($nama) && !empty($username) && !empty($email) && !empty($password)) {
                $adminModel = new AdminModel($conn);
                $adminModel->addAdmin($nama, $username, $email, $password);
            }
        }

        header("Location: index.php?page=kelola_admin");
        exit;
    }

    // Hapus admin berdasarkan admin_id
    public function hapus() {
        include 'config/config.php';
        include 'models/AdminModel.php';

        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            $admin_id = (int)$_GET['id'];

            $adminModel = new AdminModel($conn);
            $adminModel->deleteAdmin($admin_id);
        }

        header("Location: index.php?page=kelola_admin");
        exit;
    }
}
