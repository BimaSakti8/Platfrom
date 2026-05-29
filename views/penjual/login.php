<?php
/**
 * =========================================================================
 * Berkas: views/penjual/login.php
 * Peran: Halaman Login Penjual Toko (MVC - View)
 * =========================================================================
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Penjual - TokoKita</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body style="background-color: var(--bg-main); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;">

    <!-- Wrapper Form Login Penjual -->
    <div class="form-card" style="margin: 0; width: 100%;">
        <div style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" style="font-size: 28px; font-weight: 700; color: var(--secondary); text-decoration: none;">
                Toko<span>Kita</span>
            </a>
            <p style="font-size: 13px; color: var(--primary); font-weight: 600; margin-top: 5px; text-transform: uppercase; letter-spacing: 1px;">Sektor Mitra Penjual</p>
        </div>

        <h2 class="form-title">Dashboard Kemitraan</h2>
        <p class="form-subtitle">Masuk untuk mengelola produk & memantau hasil penjualan.</p>

        <!-- Notifikasi Error Login -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="padding: 12px 18px; margin-bottom: 20px;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Form Login Penjual -->
        <form action="index.php?page=seller-login" method="POST">
            
            <!-- Input Username -->
            <div class="form-group">
                <label for="userName" class="form-label">Username Penjual</label>
                <input type="text" id="userName" name="userName" class="form-input" 
                       placeholder="Masukkan username toko Anda" required autocomplete="username">
            </div>

            <!-- Input Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-input" 
                       placeholder="Masukkan password toko" required autocomplete="current-password">
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">
                🏪 Masuk ke Dashboard Toko
            </button>

            <!-- Footer Tautan Kemitraan -->
            <div class="form-footer">
                Ingin membuka toko baru? <a href="index.php?page=seller-register">Daftar Mitra Sekarang</a>
                <div style="margin-top: 25px; padding-top: 15px; border-top: 1px dashed var(--border); display: flex; justify-content: space-between;">
                    <a href="index.php?page=login" style="font-size: 12px; color: var(--text-muted);">👤 Masuk Pembeli</a>
                    <a href="index.php?page=admin-login" style="font-size: 12px; color: var(--text-muted);">👨‍💼 Masuk Admin</a>
                </div>
                <div style="margin-top: 15px;">
                    <a href="index.php" style="font-size: 13px; color: var(--text-main); font-weight: 500;">🏠 Kembali ke Beranda Katalog</a>
                </div>
            </div>

        </form>
    </div>

</body>
</html>
