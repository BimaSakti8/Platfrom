<?php
/**
 * =========================================================================
 * Berkas: views/admin/login.php
 * Peran: Halaman Login Administrator Sistem (MVC - View)
 * =========================================================================
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - TokoKita</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body style="background-color: var(--secondary); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;">

    <!-- Wrapper Form Login Admin -->
    <div class="form-card" style="margin: 0; width: 100%; border: none; box-shadow: var(--shadow-lg);">
        <div style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" style="font-size: 28px; font-weight: 700; color: var(--secondary); text-decoration: none;">
                Toko<span>Kita</span>
            </a>
            <p style="font-size: 13px; color: var(--danger); font-weight: 600; margin-top: 5px; text-transform: uppercase; letter-spacing: 1px;">Sektor Administrator</p>
        </div>

        <h2 class="form-title">Administrator System</h2>
        <p class="form-subtitle">Autentikasi tingkat tinggi untuk mengelola ekosistem website.</p>

        <!-- Notifikasi Error Login -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="padding: 12px 18px; margin-bottom: 20px;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Form Login Admin -->
        <form action="index.php?page=admin-login" method="POST">
            
            <!-- Input Nama Admin -->
            <div class="form-group">
                <label for="nama" class="form-label">Username Admin</label>
                <input type="text" id="nama" name="nama" class="form-input" 
                       placeholder="Masukkan nama administrator" required autocomplete="username">
            </div>

            <!-- Input Password Admin -->
            <div class="form-group">
                <label for="password" class="form-label">Password Sistem</label>
                <input type="password" id="password" name="password" class="form-input" 
                       placeholder="Masukkan password admin" required autocomplete="current-password">
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn btn-danger" style="width: 100%; padding: 12px; margin-top: 10px;">
                🔑 Masuk Sektor Administrasi
            </button>

            <!-- Tautan Kembali -->
            <div class="form-footer">
                <div style="margin-top: 25px; padding-top: 15px; border-top: 1px dashed var(--border); display: flex; justify-content: space-between;">
                    <a href="index.php?page=login" style="font-size: 12px; color: var(--text-muted);">👤 Masuk Pembeli</a>
                    <a href="index.php?page=seller-login" style="font-size: 12px; color: var(--text-muted);">🏪 Masuk Penjual</a>
                </div>
                <div style="margin-top: 15px;">
                    <a href="index.php" style="font-size: 13px; color: var(--text-main); font-weight: 500;">🏠 Kembali ke Beranda Katalog</a>
                </div>
            </div>

        </form>
    </div>

</body>
</html>
