<?php
/**
 * =========================================================================
 * Berkas: controllers/BarangController.php
 * Peran: Pengontrol katalog produk dan manajemen CRUD barang penjual (MVC - Controller)
 * =========================================================================
 */

class BarangController {
    private $db;
    private $barangModel;
    private $kategoriModel;

    /**
     * Memuat Model Barang & Kategori dan menginstansiasikannya
     */
    public function __construct($db) {
        $this->db = $db;
        
        require_once "models/BarangModel.php";
        require_once "models/KategoriModel.php";
        
        $this->barangModel = new BarangModel($db);
        $this->kategoriModel = new KategoriModel($db);
    }

    /**
     * Halaman Utama Pembeli - Menampilkan katalog produk, kategori, & kolom pencarian
     */
    public function index() {
        $search = isset($_GET['search']) ? htmlspecialchars(trim($_GET['search'])) : null;
        $idKategori = isset($_GET['category']) ? intval($_GET['category']) : null;

        // Mengambil produk yang difilter dan semua kategori
        $barangList = $this->barangModel->getAll($search, $idKategori);
        $kategoriList = $this->kategoriModel->getAll();

        $this->render("barang/list", [
            'barangList' => $barangList,
            'kategoriList' => $kategoriList,
            'search' => $search,
            'idKategori' => $idKategori,
            'title' => 'Katalog Produk E-Commerce'
        ]);
    }

    /**
     * Halaman Detail Produk
     */
    public function detail() {
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            header("Location: index.php");
            exit;
        }

        $barang = $this->barangModel->getById($id);
        
        // Jika produk tidak ditemukan di sistem, alihkan ke katalog
        if (!$barang) {
            header("Location: index.php");
            exit;
        }

        $this->render("barang/detail", [
            'barang' => $barang,
            'title' => $barang['namaBarang'] . ' - Detail Produk'
        ]);
    }

    /**
     * Dashboard Utama Penjual - Menampilkan tabel barang dagangan milik sendiri
     */
    public function sellerDashboard() {
        $this->checkSellerSession();
        $idPenjual = $_SESSION['idPenjual'];

        // Mendapatkan produk khusus milik penjual aktif saja
        $barangList = $this->barangModel->getByPenjual($idPenjual);
        
        $this->render("barang/seller_list", [
            'barangList' => $barangList,
            'title' => 'Dashboard Penjual - Toko Kita'
        ]);
    }

    /**
     * Menambahkan Barang Dagangan Baru (oleh Penjual)
     */
    public function add() {
        $this->checkSellerSession();
        
        // Membatasi akses jika akun penjual belum diverifikasi oleh admin
        if ($_SESSION['statusVerifikasi'] !== 'verified') {
            header("Location: index.php?page=seller-dashboard");
            exit;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $namaBarang = htmlspecialchars(trim($_POST['namaBarang'] ?? ''));
            $idKategori = intval($_POST['idKategori'] ?? 0);
            $harga = floatval($_POST['harga'] ?? 0);
            $stok = intval($_POST['stok'] ?? 0);
            $deskripsi = htmlspecialchars(trim($_POST['deskripsi'] ?? ''));
            
            // Nama berkas gambar awal (menggunakan default jika tidak unggah)
            $fotoName = 'placeholder.png';

            if (empty($namaBarang) || $idKategori <= 0 || $harga <= 0 || $stok < 0 || empty($deskripsi)) {
                $error = "Seluruh form wajib diisi dengan benar!";
            } else {
                // Logika pemrosesan unggah berkas foto produk
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['foto']['tmp_name'];
                    $fileName = $_FILES['foto']['name'];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

                    // Validasi kecocokan ekstensi file gambar
                    if (in_array($fileExtension, $allowedExtensions)) {
                        // Membuat nama acak unik untuk berkas foto agar tidak terjadi bentrok nama file
                        $fotoName = time() . '_' . uniqid() . '.' . $fileExtension;
                        $uploadFileDir = 'public/uploads/';
                        
                        // Membuat folder upload jika belum tersedia
                        if (!is_dir($uploadFileDir)) {
                            mkdir($uploadFileDir, 0755, true);
                        }
                        
                        $dest_path = $uploadFileDir . $fotoName;
                        if (!move_uploaded_file($fileTmpPath, $dest_path)) {
                            $fotoName = 'placeholder.png';
                        }
                    } else {
                        $error = "Ekstensi gambar tidak didukung! Gunakan format JPG, JPEG, PNG, atau GIF.";
                    }
                }

                // Menyimpan data produk ke basis data jika tidak ada error validasi
                if (empty($error)) {
                    if ($this->barangModel->create($_SESSION['idPenjual'], $idKategori, $namaBarang, $harga, $stok, $deskripsi, $fotoName)) {
                        header("Location: index.php?page=seller-dashboard");
                        exit;
                    } else {
                        $error = "Basis data gagal menyimpan produk.";
                    }
                }
            }
        }

        $kategoriList = $this->kategoriModel->getAll();
        
        $this->render("barang/add", [
            'kategoriList' => $kategoriList,
            'error' => $error,
            'success' => $success,
            'title' => 'Tambah Produk Baru'
        ]);
    }

    /**
     * Memperbarui Data Barang Dagangan (oleh Penjual)
     */
    public function edit() {
        $this->checkSellerSession();
        
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            header("Location: index.php?page=seller-dashboard");
            exit;
        }

        $barang = $this->barangModel->getById($id);
        
        // Memastikan barang ada dan merupakan kepunyaan penjual aktif
        if (!$barang || $barang['idPenjual'] != $_SESSION['idPenjual']) {
            header("Location: index.php?page=seller-dashboard");
            exit;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $namaBarang = htmlspecialchars(trim($_POST['namaBarang'] ?? ''));
            $idKategori = intval($_POST['idKategori'] ?? 0);
            $harga = floatval($_POST['harga'] ?? 0);
            $stok = intval($_POST['stok'] ?? 0);
            $deskripsi = htmlspecialchars(trim($_POST['deskripsi'] ?? ''));
            $fotoName = $barang['foto']; // Secara default mempertahankan foto lama

            if (empty($namaBarang) || $idKategori <= 0 || $harga <= 0 || $stok < 0 || empty($deskripsi)) {
                $error = "Seluruh form wajib diisi dengan benar!";
            } else {
                // Memproses jika penjual mengunggah foto baru
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['foto']['tmp_name'];
                    $fileName = $_FILES['foto']['name'];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

                    if (in_array($fileExtension, $allowedExtensions)) {
                        $fotoName = time() . '_' . uniqid() . '.' . $fileExtension;
                        $uploadFileDir = 'public/uploads/';
                        
                        if (!is_dir($uploadFileDir)) {
                            mkdir($uploadFileDir, 0755, true);
                        }
                        
                        $dest_path = $uploadFileDir . $fotoName;
                        if (move_uploaded_file($fileTmpPath, $dest_path)) {
                            // Hapus berkas gambar lama dari server jika ada (bukan berkas default)
                            if ($barang['foto'] !== 'placeholder.png' && file_exists('public/uploads/' . $barang['foto'])) {
                                unlink('public/uploads/' . $barang['foto']);
                            }
                        } else {
                            $fotoName = $barang['foto'];
                        }
                    } else {
                        $error = "Ekstensi gambar tidak didukung!";
                    }
                }

                if (empty($error)) {
                    if ($this->barangModel->update($id, $idKategori, $namaBarang, $harga, $stok, $deskripsi, $fotoName)) {
                        header("Location: index.php?page=seller-dashboard");
                        exit;
                    } else {
                        $error = "Gagal memperbarui data barang di basis data.";
                    }
                }
            }
        }

        $kategoriList = $this->kategoriModel->getAll();
        
        $this->render("barang/edit", [
            'barang' => $barang,
            'kategoriList' => $kategoriList,
            'error' => $error,
            'success' => $success,
            'title' => 'Edit Produk: ' . $barang['namaBarang']
        ]);
    }

    /**
     * Menghapus Barang Dagangan (oleh Penjual)
     */
    public function delete() {
        $this->checkSellerSession();
        $id = intval($_GET['id'] ?? 0);

        if ($id > 0) {
            $barang = $this->barangModel->getById($id);
            // Validasi hak kepemilikan sebelum penghapusan
            if ($barang && $barang['idPenjual'] == $_SESSION['idPenjual']) {
                // Menghapus file gambar fisik dari server
                if ($barang['foto'] !== 'placeholder.png' && file_exists('public/uploads/' . $barang['foto'])) {
                    unlink('public/uploads/' . $barang['foto']);
                }
                
                $this->barangModel->delete($id);
            }
        }
        
        header("Location: index.php?page=seller-dashboard");
        exit;
    }

    /**
     * Memeriksa keberadaan sesi aktif Penjual
     */
    private function checkSellerSession() {
        if (!isset($_SESSION['penjual'])) {
            header("Location: index.php?page=seller-login");
            exit;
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
