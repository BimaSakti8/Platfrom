<?php
/**
 * =========================================================================
 * Berkas: models/KategoriModel.php
 * Peran: Menangani query basis data untuk entitas Kategori (MVC - Model)
 * =========================================================================
 */

class KategoriModel {
    private $conn;
    private $table_name = "kategori";

    /**
     * Constructor kelas KategoriModel
     * @param PDO $db Objek koneksi basis data PDO
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Mengambil seluruh data kategori produk secara berurutan abjad
     * @return array Array berisi seluruh baris kategori
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY namaKategori ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil data kategori berdasarkan idKategori
     * @param int $idKategori ID kategori
     * @return array|false Data kategori jika ditemukan
     */
    public function getById($idKategori) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idKategori = :idKategori LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idKategori", $idKategori, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Menambahkan kategori baru (oleh Admin)
     * @param string $namaKategori Nama kategori baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function create($namaKategori) {
        $query = "INSERT INTO " . $this->table_name . " (namaKategori) VALUES (:namaKategori)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":namaKategori", $namaKategori);
        
        return $stmt->execute();
    }

    /**
     * Mengubah nama kategori produk (oleh Admin)
     * @param int $idKategori ID kategori yang diubah
     * @param string $namaKategori Nama kategori yang baru
     * @return bool True jika sukses, false jika gagal
     */
    public function update($idKategori, $namaKategori) {
        $query = "UPDATE " . $this->table_name . " 
                  SET namaKategori = :namaKategori 
                  WHERE idKategori = :idKategori";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":namaKategori", $namaKategori);
        $stmt->bindParam(":idKategori", $idKategori, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Menghapus kategori produk (oleh Admin)
     * @param int $idKategori ID kategori yang akan dihapus
     * @return bool True jika sukses, false jika gagal
     */
    public function delete($idKategori) {
        $query = "DELETE FROM " . $this->table_name . " WHERE idKategori = :idKategori";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idKategori", $idKategori, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}
?>
