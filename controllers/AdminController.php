<?php
/**
 * =========================================================================
 * Berkas: controllers/AdminController.php
 * Peran: Pengontrol logika bisnis halaman Admin (MVC - Controller)
 * =========================================================================
 */

class AdminController {
    private $db;
    private $adminModel;
    private $kategoriModel;
    private $penjualModel;

    /**
     * Inisialisasi koneksi basis data dan memuat Model yang dibutuhkan
     */
    public function __construct($db) {
        $this->db = $db;
        
        // Memuat file model secara aman
        require_once "models/AdminModel.php";
        require_once "models/KategoriModel.php";
        require_once "models/PenjualModel.php";
        
        // Instansiasi model
        $this->adminModel = new AdminModel($db);
        $this->kategoriModel = new KategoriModel($db);
        $this->penjualModel = new PenjualModel($db);
    }

    /**
     * Menangani proses login administrator
     */
    public function login() {
        // Jika sudah login admin, alihkan ke dashboard admin
        if (isset($_SESSION['admin'])) {
            header("Location: index.php?page=admin-dashboard");
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitasi input form untuk mencegah XSS
            $nama = htmlspecialchars(trim($_POST['nama'] ?? ''));
            $password = trim($_POST['password'] ?? '');

            if (empty($nama) || empty($password)) {
                $error = "Nama dan password wajib diisi!";
            } else {
                // Mencari admin berdasarkan nama
                $admin = $this->adminModel->getByNama($nama);
                
                // Memverifikasi password menggunakan password_verify
                if ($admin && password_verify($password, $admin['password'])) {
                    // Menyimpan informasi penting admin dalam session
                    $_SESSION['admin'] = $admin['nama'];
                    $_SESSION['idAdmin'] = $admin['idAdmin'];
                    
                    header("Location: index.php?page=admin-dashboard");
                    exit;
                } else {
                    $error = "Username atau Password Admin salah!";
                }
            }
        }

        // Memanggil file view login khusus admin (tanpa header/footer standar pembeli)
        require_once "views/admin/login.php";
    }

    /**
     * Mengakhiri session admin (Logout)
     */
    public function logout() {
        unset($_SESSION['admin']);
        unset($_SESSION['idAdmin']);
        header("Location: index.php?page=admin-login");
        exit;
    }

    /**
     * Halaman Dashboard Admin - Mengelola Kategori Produk (CRUD)
     */
    public function dashboard() {
        // Melindungi halaman dari akses ilegal
        $this->checkSession();
        
        $error = '';
        $success = '';

        // 1. Logika Tambah Kategori (Create)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_kategori'])) {
            $namaKategori = htmlspecialchars(trim($_POST['namaKategori'] ?? ''));
            if (!empty($namaKategori)) {
                if ($this->kategoriModel->create($namaKategori)) {
                    $success = "Kategori '$namaKategori' berhasil ditambahkan!";
                } else {
                    $error = "Gagal menambah kategori. Nama mungkin sudah terdaftar.";
                }
            } else {
                $error = "Nama kategori wajib diisi!";
            }
        }

        // 2. Logika Edit Kategori (Update)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_kategori'])) {
            $id = intval($_POST['idKategori'] ?? 0);
            $namaKategori = htmlspecialchars(trim($_POST['namaKategori'] ?? ''));
            if ($id > 0 && !empty($namaKategori)) {
                if ($this->kategoriModel->update($id, $namaKategori)) {
                    $success = "Kategori berhasil diperbarui menjadi '$namaKategori'!";
                } else {
                    $error = "Gagal memperbarui kategori.";
                }
            } else {
                $error = "Nama kategori tidak boleh kosong.";
            }
        }

        // 3. Logika Hapus Kategori (Delete)
        if (isset($_GET['action']) && $_GET['action'] === 'delete-kategori') {
            $id = intval($_GET['id'] ?? 0);
            if ($id > 0) {
                if ($this->kategoriModel->delete($id)) {
                    $success = "Kategori berhasil dihapus!";
                } else {
                    $error = "Gagal menghapus kategori. Kategori ini mungkin masih digunakan oleh produk.";
                }
            }
        }

        // Mengambil seluruh kategori untuk ditampilkan di tabel
        $kategoriList = $this->kategoriModel->getAll();
        
        // Merender view kategori
        $this->render("admin/kategori", [
            'kategoriList' => $kategoriList,
            'error' => $error,
            'success' => $success,
            'title' => 'Admin - Kelola Kategori'
        ]);
    }

    /**
     * Mengelola dan memverifikasi pendaftaran akun Penjual
     */
    public function penjual() {
        $this->checkSession();
        $error = '';
        $success = '';

        // 1. Logika Verifikasi Status Penjual
        if (isset($_GET['action']) && ($_GET['action'] === 'verify-penjual' || $_GET['action'] === 'reject-penjual')) {
            $id = intval($_GET['id'] ?? 0);
            $status = ($_GET['action'] === 'verify-penjual') ? 'verified' : 'rejected';
            
            if ($id > 0) {
                if ($this->penjualModel->updateStatus($id, $status)) {
                    $success = "Status verifikasi penjual berhasil diubah menjadi '$status'!";
                } else {
                    $error = "Gagal mengubah status verifikasi penjual.";
                }
            }
        }

        // 2. Logika Hapus Akun Penjual
        if (isset($_GET['action']) && $_GET['action'] === 'delete-penjual') {
            $id = intval($_GET['id'] ?? 0);
            if ($id > 0) {
                if ($this->penjualModel->delete($id)) {
                    $success = "Akun penjual berhasil dihapus!";
                } else {
                    $error = "Gagal menghapus akun penjual.";
                }
            }
        }

        // Mengambil daftar semua penjual
        $penjualList = $this->penjualModel->getAll();
        
        $this->render("admin/penjual", [
            'penjualList' => $penjualList,
            'error' => $error,
            'success' => $success,
            'title' => 'Admin - Kelola Penjual'
        ]);
    }

    /**
     * Memastikan session admin sudah aktif sebelum mengakses menu
     */
    private function checkSession() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?page=admin-login");
            exit;
        }
    }

    /**
     * Helper untuk mempermudah perenderaan View dengan header dan footer otomatis
     */
    private function render($viewName, $data = []) {
        // Ekstrak array menjadi variabel lokal agar bisa langsung di-echo di view
        extract($data);
        require_once "views/layouts/header.php";
        require_once "views/" . $viewName . ".php";
        require_once "views/layouts/footer.php";
    }
}
?>
