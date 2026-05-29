<?php
/**
 * =========================================================================
 * Berkas: controllers/PenjualController.php
 * Peran: Pengontrol pendaftaran, login, dan aktivitas sesi Penjual (MVC - Controller)
 * =========================================================================
 */

class PenjualController {
    private $db;
    private $penjualModel;
    private $transaksiModel;

    /**
     * Inisialisasi koneksi basis data dan memuat Model Penjual & Transaksi
     */
    public function __construct($db) {
        $this->db = $db;
        
        require_once "models/PenjualModel.php";
        require_once "models/TransaksiModel.php";
        
        $this->penjualModel = new PenjualModel($db);
        $this->transaksiModel = new TransaksiModel($db);
    }

    /**
     * Logika Login Penjual
     */
    public function login() {
        // Jika sesi penjual aktif, arahkan langsung ke dashboard penjual
        if (isset($_SESSION['penjual'])) {
            header("Location: index.php?page=seller-dashboard");
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userName = htmlspecialchars(trim($_POST['userName'] ?? ''));
            $password = trim($_POST['password'] ?? '');

            if (empty($userName) || empty($password)) {
                $error = "Username dan password wajib diisi!";
            } else {
                $penjual = $this->penjualModel->getByUserName($userName);
                
                // Cek eksistensi dan kecocokan hash password
                if ($penjual && password_verify($password, $penjual['password'])) {
                    // Simpan data di session
                    $_SESSION['penjual'] = $penjual['userName'];
                    $_SESSION['idPenjual'] = $penjual['idPenjual'];
                    $_SESSION['statusVerifikasi'] = $penjual['statusVerifikasi'];
                    
                    header("Location: index.php?page=seller-dashboard");
                    exit;
                } else {
                    $error = "Username atau Password Penjual salah!";
                }
            }
        }

        // Tampilan khusus login penjual
        require_once "views/penjual/login.php";
    }

    /**
     * Logika Registrasi Penjual Baru
     */
    public function register() {
        if (isset($_SESSION['penjual'])) {
            header("Location: index.php?page=seller-dashboard");
            exit;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userName = htmlspecialchars(trim($_POST['userName'] ?? ''));
            $password = trim($_POST['password'] ?? '');
            $noHp = htmlspecialchars(trim($_POST['noHp'] ?? ''));
            $alamat = htmlspecialchars(trim($_POST['alamat'] ?? ''));

            if (empty($userName) || empty($password) || empty($noHp) || empty($alamat)) {
                $error = "Seluruh form wajib diisi!";
            } else {
                // Periksa apakah username sudah dipakai orang lain
                $existing = $this->penjualModel->getByUserName($userName);
                if ($existing) {
                    $error = "Username '$userName' sudah terdaftar. Silakan pilih username lain.";
                } else {
                    // Mengenkripsi password menggunakan algoritma bcrypt standar industri PHP
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    
                    if ($this->penjualModel->create($userName, $hashedPassword, $noHp, $alamat)) {
                        $success = "Pendaftaran berhasil! Silakan login untuk melihat dashboard Anda.";
                    } else {
                        $error = "Sistem gagal memproses pendaftaran. Silakan coba lagi.";
                    }
                }
            }
        }

        require_once "views/penjual/register.php";
    }

    /**
     * Mengakhiri sesi penjual
     */
    public function logout() {
        unset($_SESSION['penjual']);
        unset($_SESSION['idPenjual']);
        unset($_SESSION['statusVerifikasi']);
        header("Location: index.php?page=seller-login");
        exit;
    }

    /**
     * Memastikan penjual telah masuk sebelum mengakses menu
     */
    private function checkSession() {
        if (!isset($_SESSION['penjual'])) {
            header("Location: index.php?page=seller-login");
            exit;
        }
        
        // Memperbarui status verifikasi secara realtime dari database ke session
        $penjual = $this->penjualModel->getById($_SESSION['idPenjual']);
        if ($penjual) {
            $_SESSION['statusVerifikasi'] = $penjual['statusVerifikasi'];
        }
    }

    /**
     * Helper merender view MVC
     */
    private function render($viewName, $data = []) {
        extract($data);
        require_once "views/layouts/header.php";
        require_once "views/" . $viewName . ".php";
        require_once "views/layouts/footer.php";
    }
}
?>
