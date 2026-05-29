<?php
/**
 * =========================================================================
 * Berkas: views/pembeli/keranjang.php
 * Peran: Tampilan Keranjang Belanja Pembeli (MVC - View)
 * =========================================================================
 */
?>

<h1 class="dashboard-title" style="margin-bottom: 25px;">Keranjang Belanja Anda 🛒</h1>

<!-- Alert status aksi keranjang -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success">✔️ <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (empty($cartItems)): ?>
    <!-- Keranjang Belanja Kosong -->
    <div class="alert alert-warning" style="text-align: center; justify-content: center; padding: 40px 20px; flex-direction: column;">
        <span style="font-size: 54px;">🛒</span>
        <h3 style="margin-top: 15px; font-weight: 600;">Keranjang Belanja Anda Kosong</h3>
        <p style="font-weight: normal; margin-top: 5px; color: var(--text-muted); margin-bottom: 20px;">Silakan jelajahi katalog produk kami dan tambahkan barang yang Anda sukai.</p>
        <a href="index.php" class="btn btn-primary">🛍️ Belanja Sekarang</a>
    </div>
<?php else: ?>
    <!-- Keranjang Belanja Berisi Item (Flexbox Cart Layout) -->
    <div class="cart-layout">
        
        <!-- Sisi Kiri: Daftar Barang -->
        <div class="cart-items-side">
            <form action="index.php?page=cart-update" method="POST">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Foto</th>
                                <th>Nama Produk</th>
                                <th style="text-align: right; width: 140px;">Harga</th>
                                <th style="text-align: center; width: 120px;">Jumlah</th>
                                <th style="text-align: right; width: 140px;">Subtotal</th>
                                <th style="text-align: center; width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <!-- Foto Produk -->
                                    <td>
                                        <img src="public/uploads/<?php echo $item['foto']; ?>" 
                                             onerror="this.onerror=null; this.src='https://placehold.co/80x80/e2e8f0/475569?text=Product';" 
                                             class="table-img" alt="Produk">
                                    </td>
                                    
                                    <!-- Nama Produk & Sisa Stok -->
                                    <td>
                                        <strong>
                                            <a href="index.php?page=detail&id=<?php echo $item['idBarang']; ?>" style="color: var(--secondary);">
                                                <?php echo htmlspecialchars($item['namaBarang']); ?>
                                            </a>
                                        </strong>
                                        <p style="font-size: 11px; color: var(--text-muted); margin-top: 3px;">Toko: <?php echo htmlspecialchars($item['namaPenjual']); ?> (Tersedia: <?php echo $item['stok']; ?> pcs)</p>
                                    </td>
                                    
                                    <!-- Harga Satuan -->
                                    <td style="text-align: right; font-weight: 500;">
                                        Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                                    </td>
                                    
                                    <!-- Input Kuantitas Jumlah -->
                                    <td style="text-align: center;">
                                        <input type="number" name="jumlah[<?php echo $item['idBarang']; ?>]" 
                                               value="<?php echo $item['jumlah']; ?>" min="1" max="<?php echo $item['stok']; ?>" 
                                               class="form-input" style="width: 70px; text-align: center; padding: 6px;">
                                    </td>
                                    
                                    <!-- Subtotal per Barang -->
                                    <td style="text-align: right; font-weight: 600; color: var(--primary);">
                                        Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                    </td>
                                    
                                    <!-- Tombol Hapus Produk dari Keranjang -->
                                    <td style="text-align: center;">
                                        <a href="index.php?page=cart-delete&id=<?php echo $item['idBarang']; ?>" 
                                           class="btn btn-sm btn-danger" style="padding: 6px 10px;"
                                           onclick="return confirm('Hapus item ini dari keranjang belanja?');">❌</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Update Keranjang -->
                <div style="display: flex; justify-content: space-between; align-items: center; background-color: var(--white); padding: 15px 20px; border-radius: var(--radius-md); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                    <a href="index.php" class="btn btn-secondary btn-sm">🛍️ Lanjut Belanja</a>
                    <button type="submit" class="btn btn-warning btn-sm">🔄 Perbarui Keranjang Belanja</button>
                </div>
            </form>
        </div>

        <!-- Sisi Kanan: Summary Card Biaya & Checkout -->
        <div class="cart-summary-side">
            <div class="summary-card">
                <h3 style="font-size: 16px; font-weight: 700; color: var(--secondary); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Ringkasan Biaya</h3>
                
                <div class="summary-row">
                    <span>Total Item:</span>
                    <span style="font-weight: 600;"><?php echo count($cartItems); ?> jenis produk</span>
                </div>
                
                <div class="summary-total">
                    <span>Total Harga:</span>
                    <span>Rp <?php echo number_format($totalHarga, 0, ',', '.'); ?></span>
                </div>

                <!-- Tombol Checkout Dinamis -->
                <?php if (isset($_SESSION['pembeli'])): ?>
                    <a href="index.php?page=checkout" class="btn btn-primary" style="width: 100%; margin-top: 25px; padding: 12px;">
                        💳 Lanjutkan ke Checkout
                    </a>
                <?php else: ?>
                    <div style="margin-top: 25px; border-top: 1px dashed var(--border); padding-top: 20px; text-align: center;">
                        <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px;">Anda harus masuk ke akun belanja terlebih dahulu untuk checkout.</p>
                        <a href="index.php?page=login" class="btn btn-danger" style="width: 100%; padding: 12px;">
                            🔑 Masuk Akun Pembeli
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
<?php endif; ?>
