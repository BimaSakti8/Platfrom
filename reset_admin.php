<?php
/**
 * =========================================================================
 * Berkas: reset_admin.php
 * Peran: Helper Utility untuk merestart/membuat akun Admin dengan hash password yang benar
 * Petunjuk: Akses berkas ini melalui browser (misal: http://localhost/reset_admin.php)
 *           Setelah berhasil masuk, harap HAPUS berkas ini demi keamanan!
 * =========================================================================
 */

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengimpor koneksi database
require_once "config/database.php";

$message = "";
$status = "";

try {
    $database = new Database();
    $db = $database->getConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? 'admin');
        $password = trim($_POST['password'] ?? 'admin123');

        if (empty($username) || empty($password)) {
            $message = "Username dan password tidak boleh kosong!";
            $status = "error";
        } else {
            // Membuat hash password menggunakan algoritma bcrypt (password_hash)
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Cek apakah tabel admin ada
            $checkTable = $db->query("SHOW TABLES LIKE 'admin'")->rowCount();
            if ($checkTable == 0) {
                // Jika tabel admin belum dibuat, buat secara otomatis
                $db->exec("CREATE TABLE IF NOT EXISTS admin (
                    idAdmin INT AUTO_INCREMENT PRIMARY KEY,
                    nama VARCHAR(100) NOT NULL,
                    password VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            }

            // Hapus data admin lama dengan nama yang sama (atau reset seluruh tabel jika diinginkan)
            // Di sini kita update jika ada, atau buat baru jika belum ada.
            $queryCheck = "SELECT idAdmin FROM admin WHERE nama = :nama LIMIT 1";
            $stmtCheck = $db->prepare($queryCheck);
            $stmtCheck->execute([':nama' => $username]);
            $adminExist = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($adminExist) {
                // Update password admin yang sudah ada
                $queryUpdate = "UPDATE admin SET password = :password WHERE nama = :nama";
                $stmtUpdate = $db->prepare($queryUpdate);
                $stmtUpdate->execute([
                    ':password' => $hashedPassword,
                    ':nama' => $username
                ]);
                $message = "Akun admin lama ditemukan. Password untuk username <strong>" . htmlspecialchars($username) . "</strong> berhasil diperbarui menjadi password baru Anda!";
                $status = "success";
            } else {
                // Tambahkan admin baru
                $queryInsert = "INSERT INTO admin (nama, password) VALUES (:nama, :password)";
                $stmtInsert = $db->prepare($queryInsert);
                $stmtInsert->execute([
                    ':nama' => $username,
                    ':password' => $hashedPassword
                ]);
                $message = "Akun admin baru dengan username <strong>" . htmlspecialchars($username) . "</strong> berhasil dibuat!";
                $status = "success";
            }
        }
    }
} catch (PDOException $e) {
    $message = "Gagal memproses ke database: " . $e->getMessage();
    $status = "error";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset / Buat Akun Admin - TokoKita</title>
    <style>
        :root {
            --primary: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
            --text: #1f2937;
            --bg: #f3f4f6;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            padding: 30px;
            box-sizing: border-box;
        }
        h2 {
            margin-top: 0;
            color: var(--primary);
            text-align: center;
        }
        p.desc {
            font-size: 14px;
            color: #6b7280;
            text-align: center;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }
        button:hover {
            background-color: #4338ca;
        }
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }
        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .alert-error {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .warning-box {
            background-color: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
            padding: 12px;
            border-radius: 6px;
            font-size: 12px;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Reset Password / Akun Admin</h2>
    <p class="desc">Gunakan halaman ini untuk mendaftarkan akun admin atau mereset password admin dengan enkripsi/hash PHP yang kompatibel secara otomatis.</p>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $status; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username Admin</label>
            <input type="text" id="username" name="username" value="admin" placeholder="Masukkan username (contoh: admin)" required>
        </div>
        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" id="password" name="password" value="admin123" placeholder="Masukkan password (contoh: admin123)" required>
        </div>
        <button type="submit">Proses & Simpan ke Database</button>
    </form>

    <div class="warning-box">
        <strong>⚠️ PENTING:</strong> Setelah berhasil melakukan reset/penambahan admin, demi alasan keamanan <strong>segera hapus berkas <code>reset_admin.php</code></strong> dari folder proyek Anda!
    </div>
</div>

</body>
</html>
