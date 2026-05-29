<?php
/**
 * =========================================================================
 * Berkas: views/barang/edit.php
 * Peran: Form Edit/Perbarui Produk Dagangan Penjual (MVC - View)
 * =========================================================================
 */
?>

<!-- Tombol Kembali ke Dashboard -->
<div style="margin-bottom: 20px;">
    <a href="index.php?page=seller-dashboard" class="btn btn-secondary btn-sm">⬅️ Kembali ke Dashboard</a>
</div>

<!-- Card Form Edit Barang -->
<div class="form-card" style="max-width: 650px; margin: 20px auto;">
    <h2 class="form-title">Edit Data Produk</h2>
    <p class="form-subtitle">Perbarui informasi detail barang dagangan Anda secara presisi.</p>

    <!-- Notifikasi Kesalahan Validasi -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Form Upload Produk -->
    <form action="index.php?page=seller-barang-edit&id=<?php echo $barang['idBarang']; ?>" method="POST" enctype="multipart/form-data">
        
        <!-- Input Nama Barang -->
        <div class="form-group">
            <label for="namaBarang" class="form-label">Nama Produk</label>
            <input type="text" id="namaBarang" name="namaBarang" class="form-input" 
                   value="<?php echo htmlspecialchars($barang['namaBarang']); ?>" required>
        </div>

        <!-- Pilihan Kategori Produk -->
        <div class="form-group">
            <label for="idKategori" class="form-label">Kategori</label>
            <select id="idKategori" name="idKategori" class="form-input" required>
                <?php foreach ($kategoriList as $kat): ?>
                    <option value="<?php echo $kat['idKategori']; ?>" 
                            <?php echo ($barang['idKategori'] == $kat['idKategori']) ? 'selected' : ''; ?>>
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
                       value="<?php echo intval($barang['harga']); ?>" min="100" required>
            </div>

            <!-- Input Stok -->
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="stok" class="form-label">Jumlah Stok</label>
                <input type="number" id="stok" name="stok" class="form-input" 
                       value="<?php echo $barang['stok']; ?>" min="0" required>
            </div>
        </div>

        <!-- Input Deskripsi Produk -->
        <div class="form-group">
            <label for="deskripsi" class="form-label">Deskripsi Lengkap Produk</label>
            <textarea id="deskripsi" name="deskripsi" class="form-input" style="min-height: 120px;" 
                      required><?php echo htmlspecialchars($barang['deskripsi']); ?></textarea>
        </div>

        <!-- Box Gambar Lama & Box Input Gambar Baru -->
        <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; background-color: var(--secondary-light); padding: 15px; border-radius: var(--radius-md); border: 1px solid var(--border);">
            <div>
                <p class="form-label" style="font-size: 11px;">Foto Saat Ini:</p>
                <img src="public/uploads/<?php echo $barang['foto']; ?>" 
                     onerror="this.onerror=null; this.src='https://placehold.co/80x80/e2e8f0/475569?text=Product';" 
                     style="width: 80px; height: 80px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);">
            </div>
            <div style="flex: 1;">
                <label for="foto" class="form-label" style="font-size: 11px;">Ganti Foto (Opsional)</label>
                <input type="file" id="foto" name="foto" class="form-input" accept="image/*">
                <p style="font-size: 10px; color: var(--text-muted); margin-top: 5px;">*Biarkan kosong jika tidak ingin mengubah foto produk.</p>
            </div>
        </div>

        <!-- Tombol Aksi Tambah / Batal -->
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">💾 Simpan Perubahan</button>
            <a href="index.php?page=seller-dashboard" class="btn btn-secondary" style="flex: 1; text-align: center;">Batal</a>
        </div>

    </form>
</div>
