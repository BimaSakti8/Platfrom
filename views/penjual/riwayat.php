<?php
/**
 * =========================================================================
 * Berkas: views/penjual/riwayat.php
 * Peran: Halaman Laporan Riwayat Penjualan Produk Toko (MVC - View)
 * =========================================================================
 */
?>

<!-- Header Halaman -->
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Riwayat Penjualan Toko 📈</h1>
        <p style="font-size: 14px; color: var(--text-muted);">Pantau seluruh barang dagangan Anda yang telah dipesan oleh pelanggan.</p>
    </div>
    
    <!-- Tombol ke Dashboard Barang -->
    <a href="index.php?page=seller-dashboard" class="btn btn-secondary btn-sm">📦 Lihat Produk Saya</a>
</div>

<!-- Laporan Kinerja Penjualan (Statistik Sederhana Dinamis) -->
<?php 
$totalTerjual = 0;
$omsetToko = 0;
$transaksiSukses = 0;

foreach ($riwayat as $sales) {
    $totalTerjual += $sales['jumlah'];
    $omsetToko += $sales['subtotal'];
    if ($sales['status'] === 'Selesai') {
        $transaksiSukses++;
    }
}
?>
<div class="dashboard-stat-row">
    <div class="stat-card">
        <span class="stat-label">Total Barang Terjual</span>
        <span class="stat-val">🛍️ <?php echo $totalTerjual; ?> unit</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Total Omset Penjualan</span>
        <span class="stat-val" style="color: var(--success);">Rp <?php echo number_format($omsetToko, 0, ',', '.'); ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Pesanan Sukses (Selesai)</span>
        <span class="stat-val">✔️ <?php echo $transaksiSukses; ?> pesanan</span>
    </div>
</div>

<!-- Tabel Laporan Riwayat Penjualan -->
<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 100px;">ID Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Produk</th>
                <th>Pembeli</th>
                <th style="text-align: right;">Harga Satuan</th>
                <th style="text-align: center; width: 80px;">Jumlah</th>
                <th style="text-align: right;">Total Pendapatan</th>
                <th style="text-align: center; width: 130px;">Status Pesanan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($riwayat)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Belum ada barang dagangan Anda yang terjual di sistem kami.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($riwayat as $sales): ?>
                    <tr>
                        <!-- ID Transaksi TRX -->
                        <td>
                            <strong style="color: var(--secondary);">#TRX-<?php echo str_pad($sales['idTransaksi'], 5, '0', STR_PAD_LEFT); ?></strong>
                        </td>
                        
                        <!-- Tanggal Terjual -->
                        <td style="font-size: 13px;">
                            <?php echo date("d M Y H:i", strtotime($sales['tglTransaksi'])); ?>
                        </td>
                        
                        <!-- Nama Barang -->
                        <td>
                            <strong style="color: var(--secondary);"><?php echo htmlspecialchars($sales['namaBarang']); ?></strong>
                        </td>
                        
                        <!-- Nama Pembeli -->
                        <td>
                            <span style="font-size: 13px; font-weight: 500;"><?php echo htmlspecialchars($sales['namaPembeli']); ?></span>
                            <span style="display: block; font-size: 11px; color: var(--text-muted);"><?php echo htmlspecialchars($sales['metodePembayaran']); ?></span>
                        </td>
                        
                        <!-- Harga Satuan -->
                        <td style="text-align: right;">
                            Rp <?php echo number_format($sales['hargaSatuan'], 0, ',', '.'); ?>
                        </td>
                        
                        <!-- Jumlah Kuantitas -->
                        <td style="text-align: center; font-weight: 600;">
                            x <?php echo $sales['jumlah']; ?>
                        </td>
                        
                        <!-- Subtotal Pendapatan -->
                        <td style="text-align: right; font-weight: 700; color: var(--primary);">
                            Rp <?php echo number_format($sales['subtotal'], 0, ',', '.'); ?>
                        </td>
                        
                        <!-- Status Pesanan (Pending/Selesai/Dibatalkan) -->
                        <td style="text-align: center;">
                            <?php 
                            $statusClass = 'badge-pending';
                            if ($sales['status'] === 'Selesai') $statusClass = 'badge-success';
                            if ($sales['status'] === 'Dibatalkan') $statusClass = 'badge-danger';
                            ?>
                            <span class="badge <?php echo $statusClass; ?>" style="font-size: 11px;">
                                <?php echo $sales['status']; ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
