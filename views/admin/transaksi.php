<?php
/**
 * =========================================================================
 * Berkas: views/admin/transaksi.php
 * Peran: Halaman Pemantauan Seluruh Transaksi Global oleh Admin (MVC - View)
 * =========================================================================
 */
?>

<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Monitoring Transaksi Sistem 📊</h1>
        <p style="font-size: 14px; color: var(--text-muted);">Pantau dan ubah status seluruh pesanan belanja pembeli di dalam sistem.</p>
    </div>
</div>

<!-- Alert status operasi -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success">✔️ <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (empty($riwayat)): ?>
    <!-- Jika belum ada transaksi sama sekali di sistem -->
    <div class="alert alert-warning" style="text-align: center; justify-content: center; padding: 40px 20px; flex-direction: column;">
        <span style="font-size: 54px;">🧾</span>
        <h3 style="margin-top: 15px; font-weight: 600;">Belum Ada Transaksi</h3>
        <p style="font-weight: normal; margin-top: 5px; color: var(--text-muted);">Belum terjadi aktivitas transaksi belanja dari pelanggan di sistem.</p>
    </div>
<?php else: ?>
    <!-- Loop Daftar Transaksi Pembeli Global -->
    <?php foreach ($riwayat as $tr): ?>
        <div class="history-item" style="border-radius: var(--radius-md); overflow: hidden; margin-bottom: 30px;">
            <!-- Header Kartu: Informasi Penting Pemesanan -->
            <div class="history-header">
                <div style="display: flex; gap: 20px; flex-wrap: wrap; flex: 1;">
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); display: block; font-weight: 600;">ID Transaksi</span>
                        <strong style="color: var(--secondary);">#TRX-<?php echo str_pad($tr['idTransaksi'], 5, '0', STR_PAD_LEFT); ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); display: block; font-weight: 600;">Nama Pembeli (User)</span>
                        <strong style="color: var(--secondary);"><?php echo htmlspecialchars($tr['namaPembeli']); ?> (<?php echo htmlspecialchars($tr['userNamePembeli']); ?>)</strong>
                    </div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); display: block; font-weight: 600;">Tanggal Pemesanan</span>
                        <span style="font-size: 13px; font-weight: 500; color: var(--text-main);"><?php echo date("d M Y - H:i", strtotime($tr['tglTransaksi'])); ?></span>
                    </div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); display: block; font-weight: 600;">Metode Bayar</span>
                        <span class="badge" style="background-color: var(--primary-light); color: var(--primary); font-size: 11px;"><?php echo htmlspecialchars($tr['metodePembayaran']); ?></span>
                    </div>
                </div>

                <!-- Bagian Kanan Header: Status & Tombol Aksi Admin -->
                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                    
                    <!-- Lencana Status -->
                    <div>
                        <?php 
                        $statusClass = 'badge-pending';
                        if ($tr['status'] === 'Selesai') $statusClass = 'badge-success';
                        if ($tr['status'] === 'Dibatalkan') $statusClass = 'badge-danger';
                        ?>
                        <span class="badge <?php echo $statusClass; ?>" style="font-size: 12px; padding: 6px 12px;">
                            <?php echo $tr['status']; ?>
                        </span>
                    </div>

                    <!-- Tombol Kontrol Status (Hanya Muncul jika Status adalah Pending) -->
                    <?php if ($tr['status'] === 'Pending'): ?>
                        <div style="display: flex; gap: 6px;">
                            <a href="index.php?page=admin-transaksi&action=update-status-selesai&id=<?php echo $tr['idTransaksi']; ?>" 
                               class="btn btn-sm btn-success" style="font-size: 11px; padding: 6px 10px;"
                               onclick="return confirm('Tandai transaksi ini sebagai Selesai?');">✔️ Selesaikan</a>
                            
                            <a href="index.php?page=admin-transaksi&action=update-status-batal&id=<?php echo $tr['idTransaksi']; ?>" 
                               class="btn btn-sm btn-danger" style="font-size: 11px; padding: 6px 10px;"
                               onclick="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini?');">❌ Batalkan</a>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>

            <!-- Body Kartu: Rincian Produk yang Dibeli dalam Transaksi Terkait -->
            <div class="history-body" style="padding: 0;">
                <table class="data-table" style="border: none; box-shadow: none; border-radius: 0; margin-bottom: 0;">
                    <tbody>
                        <?php foreach ($tr['details'] as $item): ?>
                            <tr>
                                <!-- Gambar Barang -->
                                <td style="width: 80px; padding: 12px 25px;">
                                    <img src="public/uploads/<?php echo $item['foto']; ?>" 
                                         onerror="this.onerror=null; this.src='https://placehold.co/60x60/e2e8f0/475569?text=Product';" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);" alt="Produk">
                                </td>
                                
                                <!-- Nama Barang -->
                                <td style="padding: 12px 20px;">
                                    <strong style="color: var(--secondary); font-size: 14px;"><?php echo htmlspecialchars($item['namaBarang']); ?></strong>
                                    <span style="display: block; font-size: 11px; color: var(--text-muted);">ID Produk: #BRG-<?php echo $item['idBarang']; ?></span>
                                </td>
                                
                                <!-- Harga Satuan -->
                                <td style="text-align: right; width: 150px; padding: 12px 20px; color: var(--text-muted);">
                                    Rp <?php echo number_format($item['hargaSatuan'], 0, ',', '.'); ?>
                                </td>
                                
                                <!-- Kuantitas -->
                                <td style="text-align: center; width: 100px; padding: 12px 20px; font-weight: 500;">
                                    x <?php echo $item['jumlah']; ?>
                                </td>
                                
                                <!-- Subtotal per Item -->
                                <td style="text-align: right; width: 180px; padding: 12px 20px; font-weight: 600; color: var(--secondary);">
                                    Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Footer Kartu: Informasi Total Pembayaran Transaksi -->
            <div style="background-color: var(--secondary-light); border-top: 1px solid var(--border); padding: 15px 25px; display: flex; justify-content: flex-end; align-items: center; gap: 10px;">
                <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Total Biaya Transaksi:</span>
                <span style="font-size: 18px; font-weight: 700; color: var(--primary);">Rp <?php echo number_format($tr['totalHarga'], 0, ',', '.'); ?></span>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
