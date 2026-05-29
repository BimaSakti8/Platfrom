<?php
/**
 * =========================================================================
 * Berkas: views/layouts/header.php
 * Peran: Header HTML5 standar global dengan menu navigasi dinamis berbasis peran (role)
 * =========================================================================
 */

// Memastikan session aktif untuk menentukan status login aktor
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghitung jumlah item unik di keranjang untuk lencana (badge) menu navigasi
$cartBadge = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartBadge = array_sum($_SESSION['cart']);
}

// Menentukan link aktif pada menu navigasi
$currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Toko Kita - E-Commerce MVC'; ?></title>
    
    <!-- Link CSS Terpusat -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

    <!-- Navigasi Utama -->
    <nav class="navbar">
        <div class="container nav-container">
            <!-- Brand / Logo -->
            <a href="index.php" class="logo">
                Toko<span>Kita</span>
            </a>

            <!-- Navigasi Dinamis Berdasarkan Hak Akses Session -->
            <ul class="nav-links">
                <?php if (isset($_SESSION['admin'])): ?>
                    <!-- MENU AKSES: ADMINISTRATOR -->
                    <li><span class="user-session-info">👨‍💼 Admin: <?php echo htmlspecialchars($_SESSION['admin']); ?></span></li>
                    <li><a href="index.php?page=admin-dashboard" class="<?php echo ($currentPage === 'admin-dashboard' || $currentPage === 'admin-kategori') ? 'active' : ''; ?>">Kelola Kategori</a></li>
                    <li><a href="index.php?page=admin-penjual" class="<?php echo ($currentPage === 'admin-penjual') ? 'active' : ''; ?>">Kelola Penjual</a></li>
                    <li><a href="index.php?page=admin-transaksi" class="<?php echo ($currentPage === 'admin-transaksi') ? 'active' : ''; ?>">Semua Transaksi</a></li>
                    <li><a href="index.php?page=admin-logout" class="btn btn-sm btn-danger">Keluar</a></li>

                <?php elseif (isset($_SESSION['penjual'])): ?>
                    <!-- MENU AKSES: PENJUAL -->
                    <li>
                        <span class="user-session-info">
                            🏪 Toko: <?php echo htmlspecialchars($_SESSION['penjual']); ?> 
                            (<?php echo ($_SESSION['statusVerifikasi'] === 'verified') ? '✔️ Terverifikasi' : '⏳ Pending'; ?>)
                        </span>
                    </li>
                    <li><a href="index.php?page=seller-dashboard" class="<?php echo ($currentPage === 'seller-dashboard') ? 'active' : ''; ?>">Produk Saya</a></li>
                    <li><a href="index.php?page=seller-riwayat" class="<?php echo ($currentPage === 'seller-riwayat') ? 'active' : ''; ?>">Riwayat Penjualan</a></li>
                    <li><a href="index.php?page=seller-logout" class="btn btn-sm btn-danger">Keluar</a></li>

                <?php else: ?>
                    <!-- MENU AKSES: PEMBELI ATAU TAMU (GUEST) -->
                    <li><a href="index.php" class="<?php echo ($currentPage === 'home' || $currentPage === 'detail') ? 'active' : ''; ?>">Katalog</a></li>
                    <li>
                        <a href="index.php?page=cart" class="<?php echo ($currentPage === 'cart') ? 'active' : ''; ?>">
                            Keranjang 🛒
                            <?php if ($cartBadge > 0): ?>
                                <span class="nav-badge"><?php echo $cartBadge; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <?php if (isset($_SESSION['pembeli'])): ?>
                        <!-- JIKA PEMBELI SUDAH LOGIN -->
                        <li><span class="user-session-info">👤 Halo, <?php echo htmlspecialchars($_SESSION['namaPembeli']); ?></span></li>
                        <li><a href="index.php?page=riwayat-beli" class="<?php echo ($currentPage === 'riwayat-beli') ? 'active' : ''; ?>">Belanjaan Saya</a></li>
                        <li><a href="index.php?page=logout" class="btn btn-sm btn-danger">Keluar</a></li>
                    <?php else: ?>
                        <!-- JIKA BELUM LOGIN (TAMU) -->
                        <li><a href="index.php?page=login" class="<?php echo ($currentPage === 'login') ? 'active' : ''; ?>">Masuk Pembeli</a></li>
                        <li><a href="index.php?page=register" class="<?php echo ($currentPage === 'register') ? 'active' : ''; ?>">Daftar</a></li>
                        <li><a href="index.php?page=seller-login" class="btn btn-sm btn-secondary">Toko Saya</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Pembungkus Utama Konten Halaman -->
    <main class="main-content">
        <div class="container">
