<?php
/**
 * =========================================================================
 * Berkas: views/barang/seller_list.php
 * Peran: Dashboard Kelola Produk Milik Penjual (MVC - View)
 * =========================================================================
 */
?>

<!-- Header Dashboard -->
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Dashboard Penjual</h1>
        <p style="font-size: 14px; color: var(--text-muted);">Kelola seluruh barang dagangan Anda di sini.</p>
    </div>
    
    <!-- Tombol Tambah Barang Aktif jika Terverifikasi -->
    <?php if ($_SESSION['statusVerifikasi'] === 'verified'): ?>
        <a href="index.php?page=seller-barang-add" class="btn btn-primary">➕ Tambah Produk Baru</a>
    <?php endif; ?>
</div>

<!-- Pesan Peringatan Status Akun Penjual -->
<?php if ($_SESSION['statusVerifikasi'] === 'pending'): ?>
    <div class="alert alert-warning">
        <span style="font-size: 20px;">⏳</span>
        <div>
            <strong>Akun Toko Anda Sedang Menunggu Verifikasi Admin!</strong>
            <p style="font-weight: normal; margin-top: 3px; font-size: 13px;">
                Saat ini Anda belum dapat menambahkan atau mengunggah produk baru. Harap menunggu hingga Administrator menyetujui pendaftaran toko Anda.
            </p>
        </div>
    </div>
<?php elseif ($_SESSION['statusVerifikasi'] === 'rejected'): ?>
    <div class="alert alert-danger">
        <span style="font-size: 20px;">❌</span>
        <div>
            <strong>Pendaftaran Toko Anda Ditolak oleh Admin!</strong>
            <p style="font-weight: normal; margin-top: 3px; font-size: 13px;">
                Silakan hubungi administrator sistem untuk mendapatkan informasi verifikasi lebih lanjut.
            </p>
        </div>
    </div>
<?php else: ?>
    <!-- Banner Sukses jika Terverifikasi -->
    <div class="alert alert-success" style="padding: 12px 20px; font-size: 13px; margin-bottom: 25px;">
        <span>✔️</span> Akun toko Anda telah <strong>Terverifikasi</strong>. Anda memiliki akses penuh untuk menambah, mengubah, dan menghapus produk.
    </div>
<?php endif; ?>

<!-- Tabel Barang Dagangan Penjual -->
<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 80px;">Foto</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th style="text-align: right;">Harga</th>
                <th style="text-align: center; width: 100px;">Stok</th>
                <th style="text-align: center; width: 180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($barangList)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Belum ada produk yang terdaftar di toko Anda. 
                        <?php if ($_SESSION['statusVerifikasi'] === 'verified'): ?>
                            <a href="index.php?page=seller-barang-add" style="color: var(--primary); font-weight: 600;">Unggah produk pertama Anda sekarang!</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($barangList as $barang): ?>
                    <tr>
                        <!-- Gambar Produk -->
                        <td>
                            <img src="public/uploads/<?php echo $barang['foto']; ?>" 
                                 onerror="this.onerror=null; this.src='https://placehold.co/100x100/e2e8f0/475569?text=Product';" 
                                 class="table-img" alt="Produk">
                        </td>
                        
                        <!-- Nama & Detail Deskripsi Singkat -->
                        <td>
                            <strong style="color: var(--secondary);"><?php echo htmlspecialchars($barang['namaBarang']); ?></strong>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 4px; max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?php echo htmlspecialchars($barang['deskripsi']); ?>
                            </p>
                        </td>
                        
                        <!-- Nama Kategori -->
                        <td>
                            <span class="badge badge-pending" style="background-color: var(--primary-light); color: var(--primary);">
                                <?php echo htmlspecialchars($barang['namaKategori']); ?>
                            </span>
                        </td>
                        
                        <!-- Harga -->
                        <td style="text-align: right; font-weight: 600;">
                            Rp <?php echo number_format($barang['harga'], 0, ',', '.'); ?>
                        </td>
                        
                        <!-- Ketersediaan Stok -->
                        <td style="text-align: center;">
                            <?php if ($barang['stok'] > 10): ?>
                                <span class="badge badge-success"><?php echo $barang['stok']; ?> pcs</span>
                            <?php elseif ($barang['stok'] > 0): ?>
                                <span class="badge badge-pending"><?php echo $barang['stok']; ?> pcs (Menipis)</span>
                            <?php else: ?>
                                <span class="badge badge-rejected">Habis</span>
                            <?php endif; ?>
                        </td>
                        
                        <!-- Aksi Tombol Edit & Hapus -->
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="index.php?page=seller-barang-edit&id=<?php echo $barang['idBarang']; ?>" 
                                   class="btn btn-sm btn-warning">✏️ Edit</a>
                                <a href="index.php?page=seller-barang-delete&id=<?php echo $barang['idBarang']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">🗑️ Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
