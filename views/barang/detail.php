<?php
/**
 * =========================================================================
 * Berkas: views/barang/detail.php
 * Peran: Tampilan informasi rinci spesifik produk (MVC - View)
 * =========================================================================
 */
?>

<!-- Tombol Kembali ke Katalog -->
<div style="margin-bottom: 20px;">
    <a href="index.php" class="btn btn-secondary btn-sm">⬅️ Kembali ke Katalog</a>
</div>

<!-- Layout Detail Barang -->
<div class="detail-container">
    <!-- Sisi Kiri: Foto Produk -->
    <div class="detail-img-side">
        <div class="detail-img-box">
            <img src="public/uploads/<?php echo $barang['foto']; ?>" 
                 onerror="this.onerror=null; this.src='https://placehold.co/500x500/e2e8f0/475569?text=<?php echo urlencode($barang['namaBarang']); ?>';" 
                 alt="<?php echo htmlspecialchars($barang['namaBarang']); ?>">
        </div>
    </div>

    <!-- Sisi Kanan: Rincian Data Produk -->
    <div class="detail-info-side">
        <span class="product-cat" style="font-size: 13px; margin-bottom: 10px;"><?php echo htmlspecialchars($barang['namaKategori']); ?></span>
        <h1 class="detail-title"><?php echo htmlspecialchars($barang['namaBarang']); ?></h1>
        
        <!-- Informasi Metadata Toko & Penjual -->
        <div class="detail-meta">
            <div class="detail-meta-item">Penjual: <span>🏪 <?php echo htmlspecialchars($barang['namaPenjual']); ?></span></div>
            <div class="detail-meta-item">Stok Tersedia: <span>📦 <?php echo $barang['stok']; ?> pcs</span></div>
        </div>

        <div class="detail-price">Rp <?php echo number_format($barang['harga'], 0, ',', '.'); ?></div>

        <h3 class="detail-desc-title">Deskripsi Produk</h3>
        <div class="detail-desc">
            <?php echo nl2br(htmlspecialchars($barang['deskripsi'])); ?>
        </div>

        <!-- Box Aksi Belanja (Tambah ke Keranjang) -->
        <div class="detail-action-box">
            <?php if ($barang['stok'] > 0): ?>
                <form action="index.php?page=cart-add&id=<?php echo $barang['idBarang']; ?>" method="POST">
                    <div class="quantity-control">
                        <label for="jumlah" class="form-label" style="margin-bottom: 0;">Jumlah:</label>
                        <input type="number" id="jumlah" name="jumlah" value="1" min="1" 
                               max="<?php echo $barang['stok']; ?>" class="form-input" style="width: 80px; padding: 8px;">
                        <span style="font-size: 13px; color: var(--text-muted);">Unit</span>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        🛒 Masukkan ke Keranjang Belanja
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-danger" style="margin-bottom: 0; text-align: center; justify-content: center;">
                    ⚠️ Maaf, Stok Produk Ini Telah Habis!
                </div>
            <?php endif; ?>
        </div>

        <!-- Informasi Detail Toko Penjual -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px dashed var(--border); font-size: 13px; color: var(--text-muted);">
            <p style="font-weight: 600; color: var(--secondary); margin-bottom: 5px;">ℹ️ Informasi Penjual</p>
            <p><strong>Kontak Telepon:</strong> <?php echo htmlspecialchars($barang['noHpPenjual']); ?></p>
            <p><strong>Alamat Toko:</strong> <?php echo htmlspecialchars($barang['alamatPenjual']); ?></p>
        </div>
    </div>
</div>
