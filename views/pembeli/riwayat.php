<?php
/**
 * =========================================================================
 * Berkas: views/pembeli/riwayat.php
 * Peran: Tampilan Riwayat Pembelian Barang oleh Pembeli (MVC - View)
 * =========================================================================
 */
?>

<h1 class="dashboard-title" style="margin-bottom: 25px;">Daftar Belanjaan Saya 🛍️</h1>

<!-- Notifikasi sukses jika checkout baru selesai -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success">🎉 <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if (empty($riwayat)): ?>
    <!-- Jika belum ada riwayat belanja -->
    <div class="alert alert-warning" style="text-align: center; justify-content: center; padding: 45px 20px; flex-direction: column;">
        <span style="font-size: 54px;">📦</span>
        <h3 style="margin-top: 15px; font-weight: 600;">Belum Ada Riwayat Pembelian</h3>
        <p style="font-weight: normal; margin-top: 5px; color: var(--text-muted); margin-bottom: 20px;">Anda belum melakukan transaksi belanja apapun di TokoKita.</p>
        <a href="index.php" class="btn btn-primary">🛍️ Mulai Berbelanja</a>
    </div>
<?php else: ?>
    <!-- List Kartu Riwayat Pembelian -->
    <?php foreach ($riwayat as $tr): ?>
        <div class="history-item">
            <!-- Header Kartu: Info Utama Transaksi -->
            <div class="history-header">
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); display: block; font-weight: 600;">ID Transaksi</span>
                        <strong style="color: var(--secondary);">#TRX-<?php echo str_pad($tr['idTransaksi'], 5, '0', STR_PAD_LEFT); ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); display: block; font-weight: 600;">Tanggal Transaksi</span>
                        <span style="font-size: 14px; font-weight: 500; color: var(--text-main);"><?php echo date("d M Y - H:i", strtotime($tr['tglTransaksi'])); ?> WIB</span>
                    </div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); display: block; font-weight: 600;">Metode Pembayaran</span>
                        <span class="badge" style="background-color: var(--primary-light); color: var(--primary); font-size: 11px;"><?php echo htmlspecialchars($tr['metodePembayaran']); ?></span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 15px;">
                    <!-- Status Badge -->
                    <div>
                        <?php 
                        $statusClass = 'badge-pending';
                        if ($tr['status'] === 'Selesai') $statusClass = 'badge-success';
                        if ($tr['status'] === 'Dibatalkan') $statusClass = 'badge-danger';
                        ?>
                        <span class="badge <?php echo $statusClass; ?>" style="font-size: 13px; padding: 6px 14px;">
                            <?php echo $tr['status']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Body Kartu: Daftar Item Rincian Pembelian -->
            <div class="history-body" style="padding: 0;">
                <table class="data-table" style="border: none; box-shadow: none; border-radius: 0; margin-bottom: 0;">
                    <tbody>
                        <?php foreach ($tr['details'] as $item): ?>
                            <tr>
                                <!-- Gambar Barang -->
                                <td style="width: 80px; padding: 15px 20px;">
                                    <img src="public/uploads/<?php echo $item['foto']; ?>" 
                                         onerror="this.onerror=null; this.src='https://placehold.co/60x60/e2e8f0/475569?text=Product';" 
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);" alt="Produk">
                                </td>
                                
                                <!-- Nama Barang -->
                                <td style="padding: 15px 20px;">
                                    <strong style="color: var(--secondary); font-size: 14px;"><?php echo htmlspecialchars($item['namaBarang']); ?></strong>
                                </td>
                                
                                <!-- Harga Satuan -->
                                <td style="text-align: right; width: 150px; padding: 15px 20px; color: var(--text-muted);">
                                    Rp <?php echo number_format($item['hargaSatuan'], 0, ',', '.'); ?>
                                </td>
                                
                                <!-- Kuantitas -->
                                <td style="text-align: center; width: 100px; padding: 15px 20px; font-weight: 500;">
                                    x <?php echo $item['jumlah']; ?>
                                </td>
                                
                                <!-- Subtotal per Item -->
                                <td style="text-align: right; width: 180px; padding: 15px 20px; font-weight: 600; color: var(--secondary);">
                                    Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Footer Kartu: Informasi Total Harga Pembayaran -->
            <div style="background-color: var(--secondary-light); border-top: 1px solid var(--border); padding: 15px 25px; display: flex; justify-content: flex-end; align-items: center; gap: 10px;">
                <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Total Biaya Transaksi:</span>
                <span style="font-size: 18px; font-weight: 700; color: var(--primary);">Rp <?php echo number_format($tr['totalHarga'], 0, ',', '.'); ?></span>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
