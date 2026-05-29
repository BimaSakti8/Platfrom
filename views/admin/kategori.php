<?php
/**
 * =========================================================================
 * Berkas: views/admin/kategori.php
 * Peran: Halaman Kelola Kategori CRUD oleh Admin (MVC - View)
 * =========================================================================
 */

// Menentukan apakah sedang dalam mode edit kategori atau tambah kategori
$isEdit = false;
$editId = 0;
$editName = '';

if (isset($_GET['action']) && $_GET['action'] === 'edit-kategori') {
    $isEdit = true;
    $editId = intval($_GET['id'] ?? 0);
    foreach ($kategoriList as $kat) {
        if ($kat['idKategori'] == $editId) {
            $editName = $kat['namaKategori'];
            break;
        }
    }
}
?>

<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Kelola Kategori Produk 🏷️</h1>
        <p style="font-size: 14px; color: var(--text-muted);">Tambah, ubah, dan hapus rumpun kategori produk aplikasi.</p>
    </div>
</div>

<!-- Alert status operasi -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success">✔️ <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<!-- Tata letak dua kolom (Form di kiri, Tabel Kategori di kanan) -->
<div class="cart-layout">
    
    <!-- Kolom Kiri: Form Add / Edit -->
    <div class="cart-items-side" style="width: 35%;">
        <div class="summary-card" style="position: static; width: 100%;">
            
            <?php if ($isEdit): ?>
                <!-- FORM UBAH KATEGORI -->
                <h3 style="font-size: 15px; font-weight: 700; color: var(--secondary); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">✏️ Edit Kategori</h3>
                
                <form action="index.php?page=admin-dashboard" method="POST">
                    <input type="hidden" name="idKategori" value="<?php echo $editId; ?>">
                    
                    <div class="form-group">
                        <label for="namaKategori" class="form-label">Nama Kategori Baru</label>
                        <input type="text" id="namaKategori" name="namaKategori" class="form-input" 
                               value="<?php echo htmlspecialchars($editName); ?>" required>
                    </div>

                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="submit" name="edit_kategori" class="btn btn-sm btn-primary" style="flex: 1;">💾 Perbarui</button>
                        <a href="index.php?page=admin-dashboard" class="btn btn-sm btn-secondary" style="flex: 1; text-align: center;">Batal</a>
                    </div>
                </form>
            <?php else: ?>
                <!-- FORM TAMBAH KATEGORI -->
                <h3 style="font-size: 15px; font-weight: 700; color: var(--secondary); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">➕ Tambah Kategori</h3>
                
                <form action="index.php?page=admin-dashboard" method="POST">
                    <div class="form-group">
                        <label for="namaKategori" class="form-label">Nama Kategori</label>
                        <input type="text" id="namaKategori" name="namaKategori" class="form-input" 
                               placeholder="Contoh: Otomotif, Kuliner" required>
                    </div>

                    <button type="submit" name="add_kategori" class="btn btn-sm btn-primary" style="width: 100%; margin-top: 15px; padding: 10px;">
                        💾 Simpan Kategori
                    </button>
                </form>
            <?php endif; ?>

        </div>
    </div>

    <!-- Kolom Kanan: Tabel Data Kategori -->
    <div class="cart-summary-side" style="width: 65%;">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 80px; text-align: center;">No</th>
                        <th>Nama Kategori</th>
                        <th style="text-align: center; width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kategoriList)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                Belum ada kategori produk.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($kategoriList as $kat): ?>
                            <tr>
                                <td style="text-align: center; font-weight: 600; color: var(--text-muted);"><?php echo $no++; ?></td>
                                <td>
                                    <strong style="color: var(--secondary);"><?php echo htmlspecialchars($kat['namaKategori']); ?></strong>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <!-- Tombol Edit memicu URL parameter edit-kategori -->
                                        <a href="index.php?page=admin-dashboard&action=edit-kategori&id=<?php echo $kat['idKategori']; ?>" 
                                           class="btn btn-sm btn-warning" style="padding: 6px 12px; font-size: 11px;">✏️ Edit</a>
                                        
                                        <!-- Tombol Hapus memicu aksi delete-kategori -->
                                        <a href="index.php?page=admin-dashboard&action=delete-kategori&id=<?php echo $kat['idKategori']; ?>" 
                                           class="btn btn-sm btn-danger" style="padding: 6px 12px; font-size: 11px;"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Seluruh barang yang terikat dengan kategori ini juga akan terhapus!');">🗑️ Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
