<?php
/**
 * =========================================================================
 * Berkas: models/TransaksiModel.php
 * Peran: Menangani query basis data untuk Transaksi dan Detail Transaksi (MVC - Model)
 * =========================================================================
 */

class TransaksiModel {
    private $conn;

    /**
     * Constructor kelas TransaksiModel
     * @param PDO $db Objek koneksi basis data PDO
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Membuat transaksi baru di tabel utama
     * @param int $idPembeli ID Pembeli yang checkout
     * @param string $metodePembayaran Pilihan 'Transfer' atau 'COD'
     * @param float $totalHarga Total biaya seluruh belanjaan
     * @return int|false Mengembalikan ID Transaksi yang baru dibuat, atau false jika gagal
     */
    public function create($idPembeli, $metodePembayaran, $totalHarga) {
        $query = "INSERT INTO transaksi (idPembeli, metodePembayaran, status, totalHarga) 
                  VALUES (:idPembeli, :metodePembayaran, 'Pending', :totalHarga)";
                  
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":idPembeli", $idPembeli, PDO::PARAM_INT);
        $stmt->bindParam(":metodePembayaran", $metodePembayaran);
        $stmt->bindParam(":totalHarga", $totalHarga);
        
        if ($stmt->execute()) {
            // Mengembalikan ID Transaksi (Auto Increment) untuk dimasukkan ke detail_transaksi
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Memasukkan item belanjaan ke tabel detail_transaksi
     * @return bool True jika sukses, false jika gagal
     */
    public function createDetail($idTransaksi, $idBarang, $jumlah, $hargaSatuan, $subtotal) {
        $query = "INSERT INTO detail_transaksi (idTransaksi, idBarang, jumlah, hargaSatuan, subtotal) 
                  VALUES (:idTransaksi, :idBarang, :jumlah, :hargaSatuan, :subtotal)";
                  
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":idTransaksi", $idTransaksi, PDO::PARAM_INT);
        $stmt->bindParam(":idBarang", $idBarang, PDO::PARAM_INT);
        $stmt->bindParam(":jumlah", $jumlah, PDO::PARAM_INT);
        $stmt->bindParam(":hargaSatuan", $hargaSatuan);
        $stmt->bindParam(":subtotal", $subtotal);
        
        return $stmt->execute();
    }

    /**
     * Mengambil riwayat belanja dari seorang pembeli
     * @param int $idPembeli ID Pembeli
     * @return array Array daftar transaksi
     */
    public function getByPembeli($idPembeli) {
        $query = "SELECT t.* 
                  FROM transaksi t
                  WHERE t.idPembeli = :idPembeli 
                  ORDER BY t.tglTransaksi DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idPembeli", $idPembeli, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil riwayat penjualan untuk seorang penjual (barang miliknya saja)
     * @param int $idPenjual ID Penjual
     * @return array Daftar barang terjual beserta info transaksi dan nama pembeli
     */
    public function getByPenjual($idPenjual) {
        $query = "SELECT dt.*, b.namaBarang, t.tglTransaksi, t.metodePembayaran, t.status, p.nama as namaPembeli
                  FROM detail_transaksi dt
                  JOIN transaksi t ON dt.idTransaksi = t.idTransaksi
                  JOIN barang b ON dt.idBarang = b.idBarang
                  JOIN pembeli p ON t.idPembeli = p.idPembeli
                  WHERE b.idPenjual = :idPenjual
                  ORDER BY t.tglTransaksi DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idPenjual", $idPenjual, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil seluruh transaksi yang ada di sistem (untuk Admin)
     * @return array Daftar seluruh transaksi beserta info pembeli
     */
    public function getAll() {
        $query = "SELECT t.*, p.nama as namaPembeli, p.userName as userNamePembeli
                  FROM transaksi t
                  JOIN pembeli p ON t.idPembeli = p.idPembeli
                  ORDER BY t.tglTransaksi DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil data transaksi spesifik berdasarkan ID Transaksi
     * @param int $idTransaksi ID Transaksi
     * @return array|false Data transaksi utama
     */
    public function getById($idTransaksi) {
        $query = "SELECT t.*, p.nama as namaPembeli, p.noHp as noHpPembeli, p.alamat as alamatPembeli
                  FROM transaksi t
                  JOIN pembeli p ON t.idPembeli = p.idPembeli
                  WHERE t.idTransaksi = :idTransaksi LIMIT 1";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idTransaksi", $idTransaksi, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil rincian item (barang) yang dibeli dalam satu ID Transaksi
     * @param int $idTransaksi ID Transaksi
     * @return array Daftar barang belanjaan detail
     */
    public function getTransactionDetails($idTransaksi) {
        $query = "SELECT dt.*, b.namaBarang, b.foto 
                  FROM detail_transaksi dt
                  JOIN barang b ON dt.idBarang = b.idBarang
                  WHERE dt.idTransaksi = :idTransaksi";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idTransaksi", $idTransaksi, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Memperbarui status transaksi (oleh Admin)
     * @param int $idTransaksi ID Transaksi
     * @param string $status Pilihan 'Pending', 'Selesai', 'Dibatalkan'
     * @return bool True jika sukses, false jika gagal
     */
    public function updateStatus($idTransaksi, $status) {
        $query = "UPDATE transaksi SET status = :status WHERE idTransaksi = :idTransaksi";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":idTransaksi", $idTransaksi, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}
?>
