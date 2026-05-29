<?php
/**
 * =========================================================================
 * Berkas: models/AdminModel.php
 * Peran: Menangani query basis data untuk entitas Admin (MVC - Model)
 * =========================================================================
 */

class AdminModel {
    // Properti koneksi database dan nama tabel
    private $conn;
    private $table_name = "admin";

    /**
     * Constructor kelas AdminModel
     * @param PDO $db Objek koneksi basis data PDO
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Mengambil data admin berdasarkan nama (username)
     * @param string $nama Nama admin yang dicari
     * @return array|false Asosiatif array data admin jika ditemukan, atau false jika gagal
     */
    public function getByNama($nama) {
        // Query aman menggunakan Prepared Statements
        $query = "SELECT * FROM " . $this->table_name . " WHERE nama = :nama LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        
        // Mengikat parameter nama untuk mencegah SQL Injection
        $stmt->bindParam(":nama", $nama);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
