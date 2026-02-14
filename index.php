<?php
session_start();
include 'config/config.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'home':
        include 'models/UkmModel.php';
        $ukm_list = getAllUkm($conn);
        include 'views/public/home.php';
        break;

    case 'detail_ukm':
        include 'models/UkmModel.php';
        include 'models/PengurusModel.php';

        $ukm = isset($_GET['id']) ? getUkmById($conn, $_GET['id']) : null;
        $pengurus = $ukm ? getPengurusByUkmId($conn, $ukm['ukm_id']) : [];

        include 'views/public/detail_ukm.php';
        break;

    case 'login':
        include 'controllers/LoginController.php';
        $controller = new LoginController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->index();
        }
        break;

    case 'logout':
        include 'controllers/LoginController.php';
        $controller = new LoginController();
        $controller->logout();
        break;


    // Admin
    case 'dashboard_admin':
        include 'controllers/admin/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
    
    case 'kelola_admin':
        include 'controllers/admin/AdminController.php';
        $controller = new AdminController();
        $controller->index();
        exit;

    case 'tambah_admin':
        include 'controllers/admin/AdminController.php';
        $controller = new AdminController();
        $controller->tambah();
        exit;

    case 'hapus_admin':
        include 'controllers/admin/AdminController.php';
        $controller = new AdminController();
        $controller->hapus();
        exit;

    case 'kelola_notifikasi':
        include 'controllers/admin/NotifikasiController.php';
        $controller = new NotifikasiController();
        $controller->index();
        break;

    case 'kelola_notifikasi_tambah':
        include 'controllers/admin/NotifikasiController.php';
        $controller = new NotifikasiController();
        $controller->tambah();
        break;

    case 'kelola_notifikasi_edit':
        include 'controllers/admin/NotifikasiController.php';
        $controller = new NotifikasiController();
        $controller->edit();
        break;

    case 'kelola_notifikasi_hapus':
        include 'controllers/admin/NotifikasiController.php';
        $controller = new NotifikasiController();
        $controller->hapus();
        break;

    case 'kelola_pengurus':
        include 'controllers/admin/PengurusController.php';
        $controller = new PengurusController();
        $controller->index();
        break;

    case 'simpan_pengurus':
        include 'controllers/admin/PengurusController.php';
        $controller = new PengurusController();
        $controller->simpan();
        break;
    
    case 'generate_pengurus_pdf':
        include 'controllers/pdf/generate_pengurus_pdf.php';
        break;

    case 'hapus_pengurus':
        include 'controllers/admin/PengurusController.php';
        $controller = new PengurusController();
        $controller->hapus();
        break;
    
    case 'kelola_ukm':
        include 'controllers/admin/UkmController.php';
        $controller = new UkmController();
        $controller->index();
        break;

    case 'simpan_ukm':
        include 'controllers/admin/UkmController.php';
        $controller = new UkmController();
        $controller->simpan();
        break;

    case 'hapus_ukm':
        include 'controllers/admin/UkmController.php';
        $controller = new UkmController();
        $controller->hapus();
        break;

    // Pengurus
    case 'dashboard_pengurus':
        include 'controllers/pengurus/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'uploadJadwal':
        include 'controllers/pengurus/uploadJadwalController.php';
        $controller = new uploadJadwalController();
        $controller->index();
         break; 

    case 'simpanJadwal':
        include 'controllers/pengurus/simpanJadwalController.php';
        $controller = new simpanJadwalController();
        $controller->simpan();
        break;
    
    case 'kelola_kalender':
        include 'controllers/pengurus/KelolaKalenderController.php';
        $controller = new KelolaKalenderController();
        $controller->index();
         break;

    case 'edit_kegiatan':
        include 'controllers/pengurus/EditKegiatanController.php';
        $controller = new EditKegiatanController();
        $controller->index();
        break;

    case 'simpan_edit_kegiatan':
        include 'controllers/pengurus/EditKegiatanController.php';
        $controller = new EditKegiatanController();
        $controller->simpan();
        break;

    case 'hapus_kegiatan':
        include 'controllers/pengurus/HapusKegiatanController.php';
        $controller = new HapusKegiatanController();
        $controller->hapus(); // untuk menghapus kegiatan
        break;
        
    case 'notifikasi_pengurus':
    include 'controllers/pengurus/kelolaNotifikasiController.php'; // <-- Tambahkan ini
    $controller = new kelolaNotifikasiController();
    
    if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus') {
        $controller->hapus();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->kirim();
    } else {
        $controller->index();
    }
    break;


    case 'notifikasi_kirim_pengurus':
        include 'controllers/pengurus/kelolaNotifikasiController.php';
        $controller = new kelolaNotifikasiController();
        $controller->kirim();
        break;

    case 'lihat_notifikasi_global':
    include 'models/NotifikasiModel.php';
    $model = new NotifikasiModel($conn);
    $ukm_id = $_SESSION['ukm_id'] ?? null;
    $notifikasiList = $model->getNotifikasiUntukPengurus($ukm_id);
    include 'views/pengurus/notifikasi.php';
    break;



    case 'data_anggota':
        include 'controllers/pengurus/kelolaAnggotaController.php';
        $controller = new kelolaAnggotaController();
        $controller->index();
        break;

    case 'simpan_anggota':
        include 'controllers/pengurus/KelolaAnggotaController.php';
        $controller = new KelolaAnggotaController();
        $controller->simpan();
        break;

    case 'hapus_anggota':
        include 'controllers/pengurus/KelolaAnggotaController.php';
        $controller = new KelolaAnggotaController();
        $controller->hapus();
        break;
   
    // Anggota
    case 'dashboard_anggota':
        include 'controllers/anggota/dashboardController.php';
        $controller = new dashboardController();
        $controller->index();
        break;

    case 'notifikasi':
        include 'controllers/anggota/notifikasiController.php';
        $controller = new notifikasiController();
        $controller->index();
        break;

    case 'daftar_kegiatan':
        include 'controllers/anggota/daftarKegiatanController.php';
        $controller = new daftarKegiatanController();
        $controller->index();
        break;

    case 'ubah_password_ajax':
        include 'controllers/anggota/ubahPasswordController.php';
        break;
    
    default:
        echo "Halaman tidak ditemukan";
        break;
}
