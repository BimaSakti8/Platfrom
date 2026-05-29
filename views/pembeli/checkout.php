<?php
/**
 * =========================================================================
 * Berkas: views/pembeli/checkout.php
 * Peran: Halaman Formulir Checkout dan Tinjauan Pembelian (MVC - View)
 * =========================================================================
 */
?>

<!-- Tombol Kembali ke Keranjang -->
<div style="margin-bottom: 20px;">
    <a href="index.php?page=cart" class="btn btn-secondary btn-sm">⬅️ Kembali ke Keranjang Belanja</a>
</div>

<h1 class="dashboard-title" style="margin-bottom: 25px;">Checkout Pemesanan</h1>

<!-- Notifikasi Error Checkout -->
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<!-- Pembungkus Dua Kolom Checkout (Flexbox) -->
<div class="cart-layout">
    
    <!-- Sisi Kiri: Profil & Alamat Penerima serta Metode Pembayaran -->
    <div class="cart-items-side" style="width: 60%;">
        <div class="summary-card" style="position: static; width: 100%; margin-bottom: 25px;">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--secondary); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">📋 Informasi Pengiriman & Penerima</h3>
            
            <div class="form-group">
                <label class="form-label" style="color: var(--text-muted);">Nama Penerima</label>
                <div style="font-weight: 600; font-size: 15px; color: var(--secondary);"><?php echo htmlspecialchars($pembeli['nama']); ?></div>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: var(--text-muted);">Nomor Handphone</label>
                <div style="font-weight: 500; font-size: 14px; color: var(--secondary);"><?php echo htmlspecialchars($pembeli['noHp']); ?></div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="color: var(--text-muted);">Alamat Utama Pengiriman</label>
                <div style="font-size: 14px; background-color: var(--secondary-light); padding: 15px; border-radius: var(--radius-md); border: 1px solid var(--border); color: var(--text-main); margin-top: 5px;">
                    <?php echo nl2br(htmlspecialchars($pembeli['alamat'])); ?>
                </div>
                <p style="font-size: 11px; color: var(--text-muted); margin-top: 6px;">*Pastikan alamat di atas sudah benar untuk kelancaran kurir pengirim.</p>
            </div>
        </div>

        <!-- Form Pemilihan Metode Pembayaran -->
        <form action="index.php?page=checkout" method="POST">
            <div class="summary-card" style="position: static; width: 100%;">
                <h3 style="font-size: 16px; font-weight: 700; color: var(--secondary); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">💳 Metode Pembayaran</h3>
                
                <div class="form-group" style="margin-bottom: 0;">
                    <!-- Pilihan Transfer -->
                    <label style="display: flex; align-items: center; gap: 12px; background-color: var(--secondary-light); border: 1px solid var(--border); padding: 15px; border-radius: var(--radius-md); cursor: pointer; transition: var(--transition); margin-bottom: 15px;">
                        <input type="radio" name="metodePembayaran" value="Transfer" checked style="width: 18px; height: 18px; accent-color: var(--primary);">
                        <div>
                            <strong style="color: var(--secondary); display: block; font-size: 14px;">Bank Transfer (Otomatis / Manual)</strong>
                            <span style="font-size: 12px; color: var(--text-muted);">Kirim pembayaran transfer ke Rekening TokoKita (BCA / Mandiri).</span>
                        </div>
                    </label>

                    <!-- Pilihan COD -->
                    <label style="display: flex; align-items: center; gap: 12px; background-color: var(--secondary-light); border: 1px solid var(--border); padding: 15px; border-radius: var(--radius-md); cursor: pointer; transition: var(--transition);">
                        <input type="radio" name="metodePembayaran" value="COD" style="width: 18px; height: 18px; accent-color: var(--primary);">
                        <div>
                            <strong style="color: var(--secondary); display: block; font-size: 14px;">Cash on Delivery (COD)</strong>
                            <span style="font-size: 12px; color: var(--text-muted);">Lakukan pembayaran tunai di tempat saat barang diantar kurir.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Tombol Konfirmasi Checkout Pesanan -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; margin-top: 20px; font-size: 16px; font-weight: 600;">
                🎉 Konfirmasi & Buat Pesanan
            </button>
        </form>
    </div>

    <!-- Sisi Kanan: Tinjauan Belanjaan Detail -->
    <div class="cart-summary-side" style="width: 40%;">
        <div class="summary-card" style="width: 100%;">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--secondary); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">🛍️ Rincian Pesanan</h3>
            
            <!-- Daftar Produk -->
            <div style="display: flex; flex-direction: column; gap: 15px; max-height: 350px; overflow-y: auto; padding-right: 5px;">
                <?php foreach ($cartItems as $item): ?>
                    <div style="display: flex; gap: 15px; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 15px;">
                        <img src="public/uploads/<?php echo $item['foto']; ?>" 
                             onerror="this.onerror=null; this.src='https://placehold.co/60x60/e2e8f0/475569?text=Product';" 
                             style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                        <div style="flex: 1;">
                            <strong style="font-size: 13px; color: var(--secondary); display: block; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?php echo htmlspecialchars($item['namaBarang']); ?>
                            </strong>
                            <span style="font-size: 12px; color: var(--text-muted);"><?php echo $item['jumlah']; ?> unit x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></span>
                        </div>
                        <div style="font-size: 14px; font-weight: 600; color: var(--secondary);">
                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Kalkulasi Harga -->
            <div style="margin-top: 20px;">
                <div class="summary-row">
                    <span>Subtotal Produk:</span>
                    <span>Rp <?php echo number_format($totalHarga, 0, ',', '.'); ?></span>
                </div>
                <div class="summary-row">
                    <span>Biaya Pengiriman (Ongkir):</span>
                    <span style="color: var(--success); font-weight: 600;">GRATIS (PROMO)</span>
                </div>
                <div class="summary-total" style="margin-top: 15px; padding-top: 15px;">
                    <span>Total Pembayaran:</span>
                    <span style="color: var(--primary);">Rp <?php echo number_format($totalHarga, 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>
    </div>

</div>
