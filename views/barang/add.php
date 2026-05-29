<?php
/**
 * =========================================================================
 * Berkas: views/barang/add.php
 * Peran: Form Tambah Produk Dagangan Penjual (MVC - View)
 * =========================================================================
 */
?>

<!-- Tombol Kembali ke Dashboard -->
<div style="margin-bottom: 20px;">
    <a href="index.php?page=seller-dashboard" class="btn btn-secondary btn-sm">⬅️ Kembali ke Dashboard</a>
</div>

<!-- Card Form Tambah Barang -->
<div class="form-card" style="max-width: 650px; margin: 20px auto;">
    <h2 class="form-title">Tambah Produk Baru</h2>
    <p class="form-subtitle">Unggah barang dagangan premium Anda ke katalog sistem.</p>

    <!-- Notifikasi Kesalahan Validasi -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Form Upload Produk (Wajib menggunakan enctype="multipart/form-data" untuk upload berkas) -->
    <form action="index.php?page=seller-barang-add" method="POST" enctype="multipart/form-data">
        
        <!-- Input Nama Barang -->
        <div class="form-group">
            <label for="namaBarang" class="form-label">Nama Produk</label>
            <input type="text" id="namaBarang" name="namaBarang" class="form-input" 
                   placeholder="Contoh: Sepatu Sneaker Casual Pria" required>
        </div>

        <!-- Pilihan Kategori Produk -->
        <div class="form-group">
            <label for="idKategori" class="form-label">Kategori</label>
            <select id="idKategori" name="idKategori" class="form-input" required>
                <option value="">-- Pilih Kategori Produk --</option>
                <?php foreach ($kategoriList as $kat): ?>
                    <option value="<?php echo $kat['idKategori']; ?>">
                        <?php echo htmlspecialchars($kat['namaKategori']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Group Flexbox untuk Harga & Stok -->
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <!-- Input Harga -->
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="harga" class="form-label">Harga (Rupiah)</label>
                <input type="number" id="harga" name="harga" class="form-input" 
                       placeholder="Contoh: 150000" min="100" required>
            </div>

            <!-- Input Stok -->
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="stok" class="form-label">Jumlah Stok</label>
                <input type="number" id="stok" name="stok" class="form-input" 
                       placeholder="Contoh: 25" min="0" required>
            </div>
        </div>

        <!-- Input Deskripsi Produk -->
        <div class="form-group">
            <label for="deskripsi" class="form-label">Deskripsi Lengkap Produk</label>
            <textarea id="deskripsi" name="deskripsi" class="form-input" 
                      placeholder="Jelaskan spesifikasi, ukuran, warna, dan keunggulan produk Anda secara terperinci..." required></textarea>
        </div>

        <!-- Unggah Foto Produk -->
        <div class="form-group">
            <label for="foto" class="form-label">Foto Produk (JPG, JPEG, PNG, atau GIF)</label>
            <input type="file" id="foto" name="foto" class="form-input" accept="image/*" required>
            <p style="font-size: 11px; color: var(--text-muted); margin-top: 5px;">*Direkomendasikan rasio 1:1 persegi dengan ukuran file maks 2MB.</p>
        </div>

        <!-- Tombol Aksi Tambah / Batal -->
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">💾 Simpan Produk</button>
            <a href="index.php?page=seller-dashboard" class="btn btn-secondary" style="flex: 1; text-align: center;">Batal</a>
        </div>

    </form>
</div>
