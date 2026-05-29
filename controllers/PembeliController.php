<?php
/**
 * =========================================================================
 * Berkas: controllers/PembeliController.php
 * Peran: Pengontrol autentikasi pembeli dan manajemen keranjang (MVC - Controller)
 * =========================================================================
 */

class PembeliController {
    private $db;
    private $pembeliModel;
    private $barangModel;

    /**
     * Inisialisasi koneksi database dan memuat model pembeli & barang
     */
    public function __construct($db) {
        $this->db = $db;
        
        require_once "models/PembeliModel.php";
        require_once "models/BarangModel.php";
        
        $this->pembeliModel = new PembeliModel($db);
        $this->barangModel = new BarangModel($db);
    }

    /**
     * Logika Login Pembeli
     */
    public function login() {
        // Jika pembeli sudah login, alihkan ke katalog produk utama
        if (isset($_SESSION['pembeli'])) {
            header("Location: index.php");
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userName = htmlspecialchars(trim($_POST['userName'] ?? ''));
            $password = trim($_POST['password'] ?? '');

            if (empty($userName) || empty($password)) {
                $error = "Username dan password wajib diisi!";
            } else {
                $pembeli = $this->pembeliModel->getByUserName($userName);
                
                // Memverifikasi kecocokan data
                if ($pembeli && password_verify($password, $pembeli['password'])) {
                    $_SESSION['pembeli'] = $pembeli['userName'];
                    $_SESSION['idPembeli'] = $pembeli['idPembeli'];
                    $_SESSION['namaPembeli'] = $pembeli['nama'];
                    
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Username atau Password Pembeli salah!";
                }
            }
        }

        require_once "views/pembeli/login.php";
    }

    /**
     * Logika Pendaftaran Akun Pembeli Baru
     */
    public function register() {
        if (isset($_SESSION['pembeli'])) {
            header("Location: index.php");
            exit;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userName = htmlspecialchars(trim($_POST['userName'] ?? ''));
            $password = trim($_POST['password'] ?? '');
            $nama = htmlspecialchars(trim($_POST['nama'] ?? ''));
            $noHp = htmlspecialchars(trim($_POST['noHp'] ?? ''));
            $alamat = htmlspecialchars(trim($_POST['alamat'] ?? ''));

            if (empty($userName) || empty($password) || empty($nama) || empty($noHp) || empty($alamat)) {
                $error = "Seluruh kolom form wajib diisi!";
            } else {
                // Validasi duplikasi username pembeli
                $existing = $this->pembeliModel->getByUserName($userName);
                if ($existing) {
                    $error = "Username '$userName' sudah terdaftar. Silakan pilih username lain.";
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    
                    if ($this->pembeliModel->create($userName, $hashedPassword, $nama, $noHp, $alamat)) {
                        $success = "Pendaftaran berhasil! Silakan login untuk berbelanja.";
                    } else {
                        $error = "Sistem gagal memproses pendaftaran. Silakan coba lagi.";
                    }
                }
            }
        }

        require_once "views/pembeli/register.php";
    }

    /**
     * Sesi Logout Pembeli
     */
    public function logout() {
        unset($_SESSION['pembeli']);
        unset($_SESSION['idPembeli']);
        unset($_SESSION['namaPembeli']);
        header("Location: index.php?page=login");
        exit;
    }

    /**
     * Menampilkan Halaman Keranjang Belanja Pembeli
     */
    public function keranjang() {
        $error = '';
        $success = '';

        // Mengambil notifikasi status keranjang jika ada dari session global
        if (isset($_SESSION['error_cart'])) {
            $error = $_SESSION['error_cart'];
            unset($_SESSION['error_cart']);
        }
        if (isset($_SESSION['success_cart'])) {
            $success = $_SESSION['success_cart'];
            unset($_SESSION['success_cart']);
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $cartItems = [];
        $totalHarga = 0;

        // Memuat item yang ada di keranjang session
        foreach ($_SESSION['cart'] as $idBarang => $jumlah) {
            $barang = $this->barangModel->getById($idBarang);
            if ($barang) {
                $barang['jumlah'] = $jumlah;
                $barang['subtotal'] = $barang['harga'] * $jumlah;
                $totalHarga += $barang['subtotal'];
                $cartItems[] = $barang;
            } else {
                // Otomatis hapus item jika barang sudah dihapus dari sistem oleh penjual
                unset($_SESSION['cart'][$idBarang]);
            }
        }

        $this->render("pembeli/keranjang", [
            'cartItems' => $cartItems,
            'totalHarga' => $totalHarga,
            'error' => $error,
            'success' => $success,
            'title' => 'Keranjang Belanja - Toko Kita'
        ]);
    }

    /**
     * Menambahkan Item ke Keranjang Belanja Sesi
     */
    public function addToCart() {
        $idBarang = intval($_GET['id'] ?? 0);
        $jumlah = intval($_POST['jumlah'] ?? 1);

        if ($idBarang > 0 && $jumlah > 0) {
            $barang = $this->barangModel->getById($idBarang);
            if ($barang) {
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                
                $stokTersedia = $barang['stok'];
                $jumlahDiKeranjang = $_SESSION['cart'][$idBarang] ?? 0;
                
                // Validasi agar kuantitas belanjaan tidak melebihi stok yang tersedia
                if ($jumlahDiKeranjang + $jumlah > $stokTersedia) {
                    $_SESSION['cart'][$idBarang] = $stokTersedia;
                    $_SESSION['error_cart'] = "Jumlah pesanan disesuaikan ke stok maksimal yang tersedia yaitu " . $stokTersedia . " unit.";
                } else {
                    $_SESSION['cart'][$idBarang] = $jumlahDiKeranjang + $jumlah;
                    $_SESSION['success_cart'] = "Produk '" . $barang['namaBarang'] . "' ditambahkan ke keranjang belanja!";
                }
            }
        }
        
        header("Location: index.php?page=cart");
        exit;
    }

    /**
     * Memperbarui Kuantitas Item di Keranjang Belanja
     */
    public function updateCart() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jumlah'])) {
            foreach ($_POST['jumlah'] as $idBarang => $jumlah) {
                $idBarang = intval($idBarang);
                $jumlah = intval($jumlah);
                
                if ($jumlah <= 0) {
                    unset($_SESSION['cart'][$idBarang]);
                } else {
                    $barang = $this->barangModel->getById($idBarang);
                    if ($barang) {
                        // Batasi kuantitas belanjaan sesuai dengan stok produk maksimal
                        if ($jumlah > $barang['stok']) {
                            $_SESSION['cart'][$idBarang] = $barang['stok'];
                            $_SESSION['error_cart'] = "Sebagian barang disesuaikan ke stok maksimal produk.";
                        } else {
                            $_SESSION['cart'][$idBarang] = $jumlah;
                        }
                    }
                }
            }
            $_SESSION['success_cart'] = "Keranjang belanja berhasil diperbarui!";
        }
        
        header("Location: index.php?page=cart");
        exit;
    }

    /**
     * Menghapus Item dari Keranjang Belanja Sesi
     */
    public function deleteFromCart() {
        $idBarang = intval($_GET['id'] ?? 0);
        if ($idBarang > 0 && isset($_SESSION['cart'][$idBarang])) {
            unset($_SESSION['cart'][$idBarang]);
            $_SESSION['success_cart'] = "Item berhasil dihapus dari keranjang.";
        }
        
        header("Location: index.php?page=cart");
        exit;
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
