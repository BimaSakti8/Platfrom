<?php
/**
 * =========================================================================
 * Berkas: models/PembeliModel.php
 * Peran: Menangani query basis data untuk entitas Pembeli (MVC - Model)
 * =========================================================================
 */

class PembeliModel {
    private $conn;
    private $table_name = "pembeli";

    /**
     * Constructor kelas PembeliModel
     * @param PDO $db Objek koneksi basis data PDO
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Menambahkan data pembeli baru (Registrasi)
     * @param string $userName Nama pengguna unik pembeli
     * @param string $password Password yang telah di-hash
     * @param string $nama Nama lengkap pembeli
     * @param string $noHp Nomor telepon pembeli
     * @param string $alamat Alamat lengkap pengiriman barang
     * @return bool True jika sukses, false jika gagal
     */
    public function create($userName, $password, $nama, $noHp, $alamat) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (userName, password, nama, noHp, alamat) 
                  VALUES (:userName, :password, :nama, :noHp, :alamat)";
                  
        $stmt = $this->conn->prepare($query);
        
        // Mengikat nilai dengan filter sanitasi parameter
        $stmt->bindParam(":userName", $userName);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":noHp", $noHp);
        $stmt->bindParam(":alamat", $alamat);
        
        return $stmt->execute();
    }

    /**
     * Mengambil data pembeli berdasarkan userName (untuk Login)
     * @param string $userName Username pembeli
     * @return array|false Data pembeli dalam bentuk array asosiatif, atau false
     */
    public function getByUserName($userName) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE userName = :userName LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":userName", $userName);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil data pembeli berdasarkan idPembeli (untuk Profil / Checkout)
     * @param int $idPembeli ID Pembeli
     * @return array|false Data pembeli
     */
    public function getById($idPembeli) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idPembeli = :idPembeli LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idPembeli", $idPembeli, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
