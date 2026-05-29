<?php
/**
 * =========================================================================
 * Berkas: models/BarangModel.php
 * Peran: Menangani query basis data untuk entitas Barang (MVC - Model)
 * =========================================================================
 */

class BarangModel {
    private $conn;
    private $table_name = "barang";

    /**
     * Constructor kelas BarangModel
     * @param PDO $db Objek koneksi basis data PDO
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Mengambil daftar seluruh barang aktif (milik penjual yang sudah diverifikasi)
     * Dapat difilter berdasarkan kata kunci pencarian dan ID kategori
     * @param string|null $search Kata kunci pencarian nama atau deskripsi barang
     * @param int|null $idKategori ID Kategori produk untuk penyaringan
     * @return array Array berisi daftar barang yang sesuai
     */
    public function getAll($search = null, $idKategori = null) {
        // Query menggabungkan data kategori dan penjual
        // Hanya menampilkan barang milik penjual dengan status 'verified'
        $query = "SELECT b.*, k.namaKategori, p.userName as namaPenjual 
                  FROM " . $this->table_name . " b
                  JOIN kategori k ON b.idKategori = k.idKategori
                  JOIN penjual p ON b.idPenjual = p.idPenjual
                  WHERE p.statusVerifikasi = 'verified'";
        
        // Menambahkan filter kategori jika disediakan
        if ($idKategori) {
            $query .= " AND b.idKategori = :idKategori";
        }
        // Menambahkan filter pencarian jika disediakan
        if ($search) {
            $query .= " AND (b.namaBarang LIKE :search OR b.deskripsi LIKE :search)";
        }
        
        $query .= " ORDER BY b.idBarang DESC";

        $stmt = $this->conn->prepare($query);

        // Pengikatan parameter dinamis
        if ($idKategori) {
            $stmt->bindValue(":idKategori", $idKategori, PDO::PARAM_INT);
        }
        if ($search) {
            $searchTerm = "%" . $search . "%";
            $stmt->bindValue(":search", $searchTerm, PDO::PARAM_STR);
        }

        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil data lengkap satu barang berdasarkan ID (beserta info penjual)
     * @param int $idBarang ID barang yang dicari
     * @return array|false Data barang detail jika ditemukan
     */
    public function getById($idBarang) {
        $query = "SELECT b.*, k.namaKategori, p.userName as namaPenjual, p.noHp as noHpPenjual, p.alamat as alamatPenjual
                  FROM " . $this->table_name . " b
                  JOIN kategori k ON b.idKategori = k.idKategori
                  JOIN penjual p ON b.idPenjual = p.idPenjual
                  WHERE b.idBarang = :idBarang LIMIT 1";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idBarang", $idBarang, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil seluruh barang milik penjual tertentu (untuk Dashboard Penjual)
     * @param int $idPenjual ID Penjual
     * @return array Array berisi barang dagangan penjual tersebut
     */
    public function getByPenjual($idPenjual) {
        $query = "SELECT b.*, k.namaKategori 
                  FROM " . $this->table_name . " b
                  JOIN kategori k ON b.idKategori = k.idKategori
                  WHERE b.idPenjual = :idPenjual 
                  ORDER BY b.idBarang DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idPenjual", $idPenjual, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Menambahkan barang baru (oleh Penjual)
     * @return bool True jika berhasil, false jika gagal
     */
    public function create($idPenjual, $idKategori, $namaBarang, $harga, $stok, $deskripsi, $foto) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (idPenjual, idKategori, namaBarang, harga, stok, deskripsi, foto) 
                  VALUES (:idPenjual, :idKategori, :namaBarang, :harga, :stok, :deskripsi, :foto)";
                  
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":idPenjual", $idPenjual, PDO::PARAM_INT);
        $stmt->bindParam(":idKategori", $idKategori, PDO::PARAM_INT);
        $stmt->bindParam(":namaBarang", $namaBarang);
        $stmt->bindParam(":harga", $harga);
        $stmt->bindParam(":stok", $stok, PDO::PARAM_INT);
        $stmt->bindParam(":deskripsi", $deskripsi);
        $stmt->bindParam(":foto", $foto);
        
        return $stmt->execute();
    }

    /**
     * Mengubah data barang dagangan (oleh Penjual)
     * @return bool True jika berhasil, false jika gagal
     */
    public function update($idBarang, $idKategori, $namaBarang, $harga, $stok, $deskripsi, $foto) {
        $query = "UPDATE " . $this->table_name . " 
                  SET idKategori = :idKategori, namaBarang = :namaBarang, harga = :harga, 
                      stok = :stok, deskripsi = :deskripsi, foto = :foto 
                  WHERE idBarang = :idBarang";
                  
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":idKategori", $idKategori, PDO::PARAM_INT);
        $stmt->bindParam(":namaBarang", $namaBarang);
        $stmt->bindParam(":harga", $harga);
        $stmt->bindParam(":stok", $stok, PDO::PARAM_INT);
        $stmt->bindParam(":deskripsi", $deskripsi);
        $stmt->bindParam(":foto", $foto);
        $stmt->bindParam(":idBarang", $idBarang, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Menghapus barang dagangan (oleh Penjual)
     * @param int $idBarang ID barang yang akan dihapus
     * @return bool True jika berhasil, false jika gagal
     */
    public function delete($idBarang) {
        $query = "DELETE FROM " . $this->table_name . " WHERE idBarang = :idBarang";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idBarang", $idBarang, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Mengurangi stok barang setelah terjadi pembelian (Checkout sukses)
     * @param int $idBarang ID barang
     * @param int $jumlahTerjual Jumlah barang yang dibeli
     * @return bool True jika sukses, false jika gagal
     */
    public function updateStok($idBarang, $jumlahTerjual) {
        $query = "UPDATE " . $this->table_name . " 
                  SET stok = stok - :jumlahTerjual 
                  WHERE idBarang = :idBarang AND stok >= :jumlahTerjual";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":jumlahTerjual", $jumlahTerjual, PDO::PARAM_INT);
        $stmt->bindParam(":idBarang", $idBarang, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}
?>
