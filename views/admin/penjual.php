<?php
/**
 * =========================================================================
 * Berkas: views/admin/penjual.php
 * Peran: Halaman Verifikasi & Pengelolaan Mitra Penjual oleh Admin (MVC - View)
 * =========================================================================
 */
?>

<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Kelola Mitra Penjual 🏪</h1>
        <p style="font-size: 14px; color: var(--text-muted);">Verifikasi keabsahan toko baru, tolak berkas, atau hapus mitra dari sistem.</p>
    </div>
</div>

<!-- Alert status operasi -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success">✔️ <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<!-- Tabel Pengelolaan Penjual -->
<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 60px; text-align: center;">ID</th>
                <th>Username Toko</th>
                <th>Nomor HP / Kontak</th>
                <th>Alamat Fisik</th>
                <th style="text-align: center; width: 140px;">Status Verifikasi</th>
                <th style="text-align: center; width: 280px;">Aksi Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($penjualList)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Belum ada mitra penjual yang mendaftar di sistem.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($penjualList as $seller): ?>
                    <tr>
                        <!-- ID Penjual -->
                        <td style="text-align: center; font-weight: 600; color: var(--text-muted);">
                            #SLR-<?php echo $seller['idPenjual']; ?>
                        </td>
                        
                        <!-- Nama Toko / Username -->
                        <td>
                            <strong style="color: var(--secondary); font-size: 15px;"><?php echo htmlspecialchars($seller['userName']); ?></strong>
                        </td>
                        
                        <!-- No HP -->
                        <td>
                            <span style="font-family: monospace; font-size: 13px; font-weight: 500; color: var(--text-main);">
                                <?php echo htmlspecialchars($seller['noHp']); ?>
                            </span>
                        </td>
                        
                        <!-- Alamat Toko -->
                        <td style="font-size: 13px; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <?php echo htmlspecialchars($seller['alamat']); ?>
                        </td>
                        
                        <!-- Status Verifikasi -->
                        <td style="text-align: center;">
                            <?php 
                            $statusClass = 'badge-pending';
                            $statusLabel = '⏳ Pending';
                            
                            if ($seller['statusVerifikasi'] === 'verified') {
                                $statusClass = 'badge-verified';
                                $statusLabel = '✔️ Verified';
                            } elseif ($seller['statusVerifikasi'] === 'rejected') {
                                $statusClass = 'badge-rejected';
                                $statusLabel = '❌ Rejected';
                            }
                            ?>
                            <span class="badge <?php echo $statusClass; ?>" style="font-size: 11px;">
                                <?php echo $statusLabel; ?>
                            </span>
                        </td>
                        
                        <!-- Aksi Tombol (Verifikasi, Tolak, Hapus) -->
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                
                                <!-- Tombol Verifikasi (Hanya muncul/aktif jika belum verified) -->
                                <?php if ($seller['statusVerifikasi'] !== 'verified'): ?>
                                    <a href="index.php?page=admin-penjual&action=verify-penjual&id=<?php echo $seller['idPenjual']; ?>" 
                                       class="btn btn-sm btn-success" style="font-size: 11px;">✔️ Setujui</a>
                                <?php endif; ?>

                                <!-- Tombol Tolak (Hanya muncul jika belum ditolak) -->
                                <?php if ($seller['statusVerifikasi'] !== 'rejected'): ?>
                                    <a href="index.php?page=admin-penjual&action=reject-penjual&id=<?php echo $seller['idPenjual']; ?>" 
                                       class="btn btn-sm btn-warning" style="font-size: 11px;">❌ Tolak</a>
                                <?php endif; ?>

                                <!-- Tombol Hapus Akun secara permanen -->
                                <a href="index.php?page=admin-penjual&action=delete-penjual&id=<?php echo $seller['idPenjual']; ?>" 
                                   class="btn btn-sm btn-danger" style="font-size: 11px;"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus permanen mitra penjual ini beserta seluruh data barangnya?');">🗑️ Hapus</a>
                                   
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
