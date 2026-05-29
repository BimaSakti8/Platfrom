<?php
/**
 * =========================================================================
 * Berkas: views/penjual/register.php
 * Peran: Halaman Pendaftaran Mitra Penjual Baru (MVC - View)
 * =========================================================================
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Penjual Baru - TokoKita</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body style="background-color: var(--bg-main); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 40px 20px;">

    <!-- Wrapper Form Registrasi Penjual -->
    <div class="form-card" style="margin: 0; width: 100%; max-width: 550px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" style="font-size: 28px; font-weight: 700; color: var(--secondary); text-decoration: none;">
                Toko<span>Kita</span>
            </a>
            <p style="font-size: 13px; color: var(--primary); font-weight: 600; margin-top: 5px; text-transform: uppercase; letter-spacing: 1px;">Kemitraan Toko Baru</p>
        </div>

        <h2 class="form-title">Daftar Akun Mitra Penjual</h2>
        <p class="form-subtitle">Buat toko Anda dan mulailah menjual produk Anda kepada jutaan pembeli.</p>

        <!-- Notifikasi Status Registrasi -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="padding: 12px 18px; margin-bottom: 20px;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success" style="padding: 12px 18px; margin-bottom: 20px;">
                🎉 <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <!-- Form Register Penjual -->
        <form action="index.php?page=seller-register" method="POST">
            
            <!-- Group Flexbox untuk Username & No Hp -->
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <!-- Input Username -->
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="userName" class="form-label">Username Toko / Penjual</label>
                    <input type="text" id="userName" name="userName" class="form-input" 
                           placeholder="Pilih nama unik toko" required autocomplete="username">
                </div>

                <!-- Input No Hp -->
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="noHp" class="form-label">Nomor Kontak WhatsApp / HP</label>
                    <input type="tel" id="noHp" name="noHp" class="form-input" 
                           placeholder="Contoh: 08123456789" required>
                </div>
            </div>

            <!-- Input Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password Toko</label>
                <input type="password" id="password" name="password" class="form-input" 
                       placeholder="Pilih password minimal 6 karakter" required autocomplete="new-password">
            </div>

            <!-- Input Alamat Toko -->
            <div class="form-group">
                <label for="alamat" class="form-label">Alamat Lengkap Fisik Toko</label>
                <textarea id="alamat" name="alamat" class="form-input" style="min-height: 80px;" 
                          placeholder="Tulis alamat toko Anda secara detail (Nama jalan, nomor ruko/toko, kota, kode pos)" required></textarea>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">
                🏪 Daftarkan Toko Mitra Saya
            </button>

            <!-- Footer Tautan -->
            <div class="form-footer">
                Sudah memiliki akun toko mitra? <a href="index.php?page=seller-login">Masuk Dashboard</a>
                <div style="margin-top: 20px; padding-top: 15px; border-top: 1px dashed var(--border);">
                    <a href="index.php" style="font-size: 13px; color: var(--text-main); font-weight: 500;">🏠 Kembali ke Beranda Katalog</a>
                </div>
            </div>

        </form>
    </div>

</body>
</html>
