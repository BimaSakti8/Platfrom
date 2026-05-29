<?php
/**
 * =========================================================================
 * Berkas: controllers/TransaksiController.php
 * Peran: Pengontrol transaksi penjualan, checkout, dan laporan riwayat (MVC - Controller)
 * =========================================================================
 */

class TransaksiController {
    private $db;
    private $transaksiModel;
    private $barangModel;
    private $pembeliModel;

    /**
     * Memuat model yang berkaitan dengan modul transaksi
     */
    public function __construct($db) {
        $this->db = $db;
        
        require_once "models/TransaksiModel.php";
        require_once "models/BarangModel.php";
        require_once "models/PembeliModel.php";
        
        $this->transaksiModel = new TransaksiModel($db);
        $this->barangModel = new BarangModel($db);
        $this->pembeliModel = new PembeliModel($db);
    }

    /**
     * Menangani proses Checkout Belanjaan Pembeli
     */
    public function checkout() {
        // Proteksi jika belum login pembeli
        if (!isset($_SESSION['pembeli'])) {
            header("Location: index.php?page=login");
            exit;
        }

        // Cek jika keranjang kosong
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header("Location: index.php?page=cart");
            exit;
        }

        $error = '';
        $idPembeli = $_SESSION['idPembeli'];
        $pembeli = $this->pembeliModel->getById($idPembeli);

        // Kumpulkan item dari keranjang dan hitung total harga
        $cartItems = [];
        $totalHarga = 0;
        
        foreach ($_SESSION['cart'] as $idBarang => $jumlah) {
            $barang = $this->barangModel->getById($idBarang);
            if ($barang) {
                // Cek ketersediaan stok kembali sebelum checkout
                if ($barang['stok'] < $jumlah) {
                    $error = "Stok untuk produk '" . $barang['namaBarang'] . "' tidak mencukupi (Tersedia: " . $barang['stok'] . "). Silakan sesuaikan jumlah keranjang Anda.";
                    break;
                }
                $barang['jumlah'] = $jumlah;
                $barang['subtotal'] = $barang['harga'] * $jumlah;
                $totalHarga += $barang['subtotal'];
                $cartItems[] = $barang;
            }
        }

        // Memproses checkout saat form disubmit
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
            $metodePembayaran = htmlspecialchars($_POST['metodePembayaran'] ?? '');
            
            if ($metodePembayaran !== 'Transfer' && $metodePembayaran !== 'COD') {
                $error = "Metode pembayaran tidak valid!";
            } else {
                // Menerapkan Database Transaction untuk menjamin integritas data (ACID)
                try {
                    $this->db->beginTransaction();

                    // 1. Memasukkan transaksi utama
                    $idTransaksi = $this->transaksiModel->create($idPembeli, $metodePembayaran, $totalHarga);
                    
                    if ($idTransaksi) {
                        // 2. Memasukkan detail item transaksi & mengurangi stok barang secara aman
                        foreach ($cartItems as $item) {
                            $this->transaksiModel->createDetail($idTransaksi, $item['idBarang'], $item['jumlah'], $item['harga'], $item['subtotal']);
                            $this->barangModel->updateStok($item['idBarang'], $item['jumlah']);
                        }

                        // Commit transaksi jika seluruh proses berhasil tanpa kesalahan
                        $this->db->commit();
                        
                        // Membersihkan isi keranjang belanja
                        unset($_SESSION['cart']);
                        
                        $_SESSION['success_transaksi'] = "Checkout sukses! Pesanan Anda telah diterima dan sedang diproses.";
                        header("Location: index.php?page=riwayat-beli");
                        exit;
                    } else {
                        throw new Exception("Gagal membuat catatan utama transaksi.");
                    }
                } catch (Exception $e) {
                    // Batalkan semua perubahan jika terjadi kegagalan di tengah jalan
                    $this->db->rollBack();
                    $error = "Sistem gagal memproses checkout: " . $e->getMessage();
                }
            }
        }

        $this->render("pembeli/checkout", [
            'pembeli' => $pembeli,
            'cartItems' => $cartItems,
            'totalHarga' => $totalHarga,
            'error' => $error,
            'title' => 'Checkout Pesanan'
        ]);
    }

    /**
     * Halaman Riwayat Transaksi Belanja Pembeli
     */
    public function riwayatPembeli() {
        if (!isset($_SESSION['pembeli'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $success = '';
        if (isset($_SESSION['success_transaksi'])) {
            $success = $_SESSION['success_transaksi'];
            unset($_SESSION['success_transaksi']);
        }

        $idPembeli = $_SESSION['idPembeli'];
        $riwayat = $this->transaksiModel->getByPembeli($idPembeli);

        // Ambil rincian produk untuk setiap transaksi
        foreach ($riwayat as $key => $tr) {
            $riwayat[$key]['details'] = $this->transaksiModel->getTransactionDetails($tr['idTransaksi']);
        }

        $this->render("pembeli/riwayat", [
            'riwayat' => $riwayat,
            'success' => $success,
            'title' => 'Riwayat Pembelian'
        ]);
    }

    /**
     * Halaman Laporan Riwayat Penjualan Toko (oleh Penjual)
     */
    public function riwayatPenjual() {
        if (!isset($_SESSION['penjual'])) {
            header("Location: index.php?page=seller-login");
            exit;
        }

        $idPenjual = $_SESSION['idPenjual'];
        $riwayat = $this->transaksiModel->getByPenjual($idPenjual);

        $this->render("penjual/riwayat", [
            'riwayat' => $riwayat,
            'title' => 'Riwayat Penjualan Toko'
        ]);
    }

    /**
     * Panel Monitoring Seluruh Transaksi Aplikasi (oleh Admin)
     */
    public function semuaTransaksi() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?page=admin-login");
            exit;
        }

        $error = '';
        $success = '';

        // Mengubah status transaksi (Selesai / Dibatalkan)
        if (isset($_GET['action']) && ($_GET['action'] === 'update-status-selesai' || $_GET['action'] === 'update-status-batal')) {
            $id = intval($_GET['id'] ?? 0);
            $status = ($_GET['action'] === 'update-status-selesai') ? 'Selesai' : 'Dibatalkan';
            
            if ($id > 0) {
                if ($this->transaksiModel->updateStatus($id, $status)) {
                    $success = "Status transaksi #$id berhasil diperbarui menjadi '$status'!";
                } else {
                    $error = "Gagal memperbarui status transaksi.";
                }
            }
        }

        // Ambil data transaksi global
        $riwayat = $this->transaksiModel->getAll();
        
        foreach ($riwayat as $key => $tr) {
            $riwayat[$key]['details'] = $this->transaksiModel->getTransactionDetails($tr['idTransaksi']);
        }

        $this->render("admin/transaksi", [
            'riwayat' => $riwayat,
            'error' => $error,
            'success' => $success,
            'title' => 'Admin - Laporan Transaksi Global'
        ]);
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
