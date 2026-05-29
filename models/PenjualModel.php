<?php
/**
 * =========================================================================
 * Berkas: models/PenjualModel.php
 * Peran: Menangani query basis data untuk entitas Penjual (MVC - Model)
 * =========================================================================
 */

class PenjualModel {
    private $conn;
    private $table_name = "penjual";

    /**
     * Constructor kelas PenjualModel
     * @param PDO $db Objek koneksi basis data PDO
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Menambahkan data penjual baru (Registrasi)
     * Status verifikasi default adalah 'pending'
     * @param string $userName Nama pengguna unik penjual
     * @param string $password Password yang telah di-hash
     * @param string $noHp Nomor handphone aktif
     * @param string $alamat Alamat lengkap penjual
     * @return bool True jika berhasil, false jika gagal
     */
    public function create($userName, $password, $noHp, $alamat) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (userName, password, noHp, alamat, statusVerifikasi) 
                  VALUES (:userName, :password, :noHp, :alamat, 'pending')";
                  
        $stmt = $this->conn->prepare($query);
        
        // Sanitasi dan pengikatan parameter
        $stmt->bindParam(":userName", $userName);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":noHp", $noHp);
        $stmt->bindParam(":alamat", $alamat);
        
        return $stmt->execute();
    }

    /**
     * Mengambil data penjual berdasarkan userName (untuk Login)
     * @param string $userName Username penjual
     * @return array|false Data penjual dalam bentuk array asosiatif, atau false
     */
    public function getByUserName($userName) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE userName = :userName LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":userName", $userName);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil data penjual berdasarkan idPenjual
     * @param int $idPenjual ID penjual
     * @return array|false Data penjual
     */
    public function getById($idPenjual) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idPenjual = :idPenjual LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idPenjual", $idPenjual, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil seluruh data penjual (digunakan oleh Admin)
     * @return array Array berisi seluruh data penjual
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY idPenjual DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Memperbarui status verifikasi penjual (oleh Admin)
     * @param int $idPenjual ID penjual yang akan diverifikasi
     * @param string $status Pilihan status: 'pending', 'verified', 'rejected'
     * @return bool True jika berhasil, false jika gagal
     */
    public function updateStatus($idPenjual, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET statusVerifikasi = :status 
                  WHERE idPenjual = :idPenjual";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":idPenjual", $idPenjual, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Menghapus akun penjual (oleh Admin)
     * @param int $idPenjual ID penjual yang akan dihapus
     * @return bool True jika berhasil, false jika gagal
     */
    public function delete($idPenjual) {
        $query = "DELETE FROM " . $this->table_name . " WHERE idPenjual = :idPenjual";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idPenjual", $idPenjual, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}
?>
