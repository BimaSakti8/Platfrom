<?php
/**
 * =========================================================================
 * Berkas: config/database.php
 * Peran: Menghubungkan aplikasi ke basis data MySQL menggunakan PDO
 * =========================================================================
 */

class Database {
    // Properti konfigurasi basis data
    private $host = "localhost";
    private $db_name = "db_ecommerce";
    private $username = "root";
    private $password = ""; // Secara default kosong pada XAMPP/Laragon. Silakan sesuaikan jika berbeda.
    public $conn;

    /**
     * Membangun koneksi ke basis data MySQL
     * @return PDO|null Mengembalikan object PDO jika sukses, atau null jika gagal
     */
    public function getConnection() {
        $this->conn = null;

        try {
            // Membuat koneksi PDO baru
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            
            // Mengatur mode error PDO ke Exception agar mudah didebug
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Memaksa penggunaan set karakter UTF-8 untuk kompatibilitas teks universal
            $this->conn->exec("set names utf8mb4");
            
        } catch(PDOException $exception) {
            // Menampilkan pesan kesalahan jika koneksi gagal (sangat berguna untuk pemula saat setup awal)
            die("Koneksi database gagal: " . $exception->getMessage());
        }

        return $this->conn;
    }
}
?>
