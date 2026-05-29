<?php
/**
 * =========================================================================
 * Berkas: index.php
 * Peran: Front Controller & Router Utama Aplikasi (Front Controller MVC)
 * =========================================================================
 */

// 1. Memulai session global di seluruh berkas aplikasi untuk pelacakan login & keranjang
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Memuat berkas konfigurasi basis data PDO
require_once "config/database.php";

// 3. Instansiasi koneksi ke basis data MySQL
$database = new Database();
$db = $database->getConnection();

// 4. Deteksi Parameter Halaman Utama (?page=...)
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// 5. Sistem Perutean Front-Controller (Routing Engine)
switch ($page) {

    // ==========================================
    // RUTE: KATALOG & DETAIL BARANG (PEMBELI)
    // ==========================================
    case 'home':
        require_once "controllers/BarangController.php";
        $controller = new BarangController($db);
        $controller->index();
        break;

    case 'detail':
        require_once "controllers/BarangController.php";
        $controller = new BarangController($db);
        $controller->detail();
        break;

    // ==========================================
    // RUTE: AUTENTIKASI PEMBELI (CUSTOMER)
    // ==========================================
    case 'login':
        require_once "controllers/PembeliController.php";
        $controller = new PembeliController($db);
        $controller->login();
        break;

    case 'register':
        require_once "controllers/PembeliController.php";
        $controller = new PembeliController($db);
        $controller->register();
        break;

    case 'logout':
        require_once "controllers/PembeliController.php";
        $controller = new PembeliController($db);
        $controller->logout();
        break;

    // ==========================================
    // RUTE: KERANJANG BELANJA (CART)
    // ==========================================
    case 'cart':
        require_once "controllers/PembeliController.php";
        $controller = new PembeliController($db);
        $controller->keranjang();
        break;

    case 'cart-add':
        require_once "controllers/PembeliController.php";
        $controller = new PembeliController($db);
        $controller->addToCart();
        break;

    case 'cart-update':
        require_once "controllers/PembeliController.php";
        $controller = new PembeliController($db);
        $controller->updateCart();
        break;

    case 'cart-delete':
        require_once "controllers/PembeliController.php";
        $controller = new PembeliController($db);
        $controller->deleteFromCart();
        break;

    // ==========================================
    // RUTE: TRANSAKSI & CHECKOUT PEMBELI
    // ==========================================
    case 'checkout':
        require_once "controllers/TransaksiController.php";
        $controller = new TransaksiController($db);
        $controller->checkout();
        break;

    case 'riwayat-beli':
        require_once "controllers/TransaksiController.php";
        $controller = new TransaksiController($db);
        $controller->riwayatPembeli();
        break;

    // ==========================================
    // RUTE: MITRA PENJUAL (SELLER PANEL)
    // ==========================================
    case 'seller-login':
        require_once "controllers/PenjualController.php";
        $controller = new PenjualController($db);
        $controller->login();
        break;

    case 'seller-register':
        require_once "controllers/PenjualController.php";
        $controller = new PenjualController($db);
        $controller->register();
        break;

    case 'seller-logout':
        require_once "controllers/PenjualController.php";
        $controller = new PenjualController($db);
        $controller->logout();
        break;

    case 'seller-dashboard':
        require_once "controllers/BarangController.php";
        $controller = new BarangController($db);
        $controller->sellerDashboard();
        break;

    case 'seller-barang-add':
        require_once "controllers/BarangController.php";
        $controller = new BarangController($db);
        $controller->add();
        break;

    case 'seller-barang-edit':
        require_once "controllers/BarangController.php";
        $controller = new BarangController($db);
        $controller->edit();
        break;

    case 'seller-barang-delete':
        require_once "controllers/BarangController.php";
        $controller = new BarangController($db);
        $controller->delete();
        break;

    case 'seller-riwayat':
        require_once "controllers/TransaksiController.php";
        $controller = new TransaksiController($db);
        $controller->riwayatPenjual();
        break;

    // ==========================================
    // RUTE: ADMINISTRATOR (ADMIN PANEL)
    // ==========================================
    case 'admin-login':
        require_once "controllers/AdminController.php";
        $controller = new AdminController($db);
        $controller->login();
        break;

    case 'admin-logout':
        require_once "controllers/AdminController.php";
        $controller = new AdminController($db);
        $controller->logout();
        break;

    case 'admin-dashboard':
    case 'admin-kategori':
        require_once "controllers/AdminController.php";
        $controller = new AdminController($db);
        $controller->dashboard();
        break;

    case 'admin-penjual':
        require_once "controllers/AdminController.php";
        $controller = new AdminController($db);
        $controller->penjual();
        break;

    case 'admin-transaksi':
        require_once "controllers/TransaksiController.php";
        $controller = new TransaksiController($db);
        $controller->semuaTransaksi();
        break;

    // ==========================================
    // FALLBACK: REDIRECT KE BERANDA KATALOG (404 SAFETY)
    // ==========================================
    default:
        header("Location: index.php");
        exit;
        break;
}
?>
