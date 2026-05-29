<?php
/**
 * =========================================================================
 * Berkas: views/barang/list.php
 * Peran: Tampilan katalog produk utama untuk pembeli (MVC - View)
 * =========================================================================
 */
?>

<div class="catalog-section">
    <!-- Box Header Katalog: Pencarian dan Filter -->
    <div class="catalog-header">
        <div class="search-filter-box">
            <!-- Form Pencarian -->
            <form action="index.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Cari produk impian Anda..." 
                       value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>" class="form-input">
                <?php if (isset($idKategori) && $idKategori > 0): ?>
                    <input type="hidden" name="category" value="<?php echo $idKategori; ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>

            <!-- Navigasi Kategori (Filter Tab) -->
            <ul class="category-filter">
                <li>
                    <a href="index.php<?php echo !empty($search) ? '?search=' . urlencode($search) : ''; ?>" 
                       class="category-link <?php echo (!$idKategori) ? 'active' : ''; ?>">Semua Kategori</a>
                </li>
                <?php foreach ($kategoriList as $kat): ?>
                    <li>
                        <a href="index.php?category=<?php echo $kat['idKategori']; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                           class="category-link <?php echo ($idKategori == $kat['idKategori']) ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($kat['namaKategori']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php if (!empty($search)): ?>
            <div style="font-size: 14px; color: var(--text-muted);">
                Hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search); ?>"</strong> 
                (<a href="index.php" style="color: var(--primary); font-weight: 500;">Bersihkan</a>)
            </div>
        <?php endif; ?>
    </div>

    <!-- Tampilan Daftar Grid Produk -->
    <?php if (empty($barangList)): ?>
        <!-- Notifikasi jika katalog kosong -->
        <div class="alert alert-warning" style="text-align: center; justify-content: center; padding: 40px 20px; flex-direction: column;">
            <span style="font-size: 48px;">📦</span>
            <h3 style="margin-top: 15px; font-weight: 600;">Belum Ada Produk</h3>
            <p style="font-weight: normal; margin-top: 5px; color: var(--text-muted);">Maaf, saat ini tidak ada barang terverifikasi yang sesuai dengan kriteria Anda.</p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($barangList as $barang): ?>
                <div class="product-card-wrapper">
                    <div class="product-card">
                        <!-- Box Gambar Produk -->
                        <div class="product-img-box">
                            <?php 
                            $imagePath = 'public/uploads/' . $barang['foto'];
                            // Cek jika gambar ada secara fisik, jika tidak pakai placeholder
                            if (!empty($barang['foto']) && file_exists($imagePath)) {
                                $src = $imagePath;
                            } else {
                                $src = 'public/css/placeholder.png'; // Atau fallback placeholder jika file gambar tidak ditemukan
                            }
                            ?>
                            <!-- Gunakan penanganan error JS jika file upload tidak ditemukan fisiknya -->
                            <img src="<?php echo $imagePath; ?>" 
                                 onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=<?php echo urlencode($barang['namaBarang']); ?>';" 
                                 alt="<?php echo htmlspecialchars($barang['namaBarang']); ?>">
                        </div>

                        <!-- Informasi Detail Singkat Produk -->
                        <div class="product-info">
                            <span class="product-cat"><?php echo htmlspecialchars($barang['namaKategori']); ?></span>
                            <h3 class="product-name">
                                <a href="index.php?page=detail&id=<?php echo $barang['idBarang']; ?>">
                                    <?php echo htmlspecialchars($barang['namaBarang']); ?>
                                </a>
                            </h3>
                            <div class="product-price">Rp <?php echo number_format($barang['harga'], 0, ',', '.'); ?></div>
                            
                            <div class="product-footer">
                                <span class="product-stock">Stok: <span><?php echo $barang['stok']; ?> pcs</span></span>
                                
                                <?php if ($barang['stok'] > 0): ?>
                                    <a href="index.php?page=detail&id=<?php echo $barang['idBarang']; ?>" class="btn btn-sm btn-primary">Detail</a>
                                <?php else: ?>
                                    <span class="badge badge-rejected" style="font-size: 11px;">Habis</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
