<?php
session_start();
// Pastikan path ke db.php sudah benar. Asumsi: db.php ada di folder utama, dan authenticate.php ada di verifikasi/
include("../db.php");

// Pastikan koneksi ($conn) berhasil sebelum melanjutkan
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login      = $_POST['login'];
    $password   = $_POST['password'];

    // --- 1. DEFINISI AKUN ADMIN YANG SUDAH DITENTUKAN ---
    // Pastikan 'Admin' (huruf A kapital) di sini sesuai dengan input form kamu.
    $admin_username = 'Admin'; 
    
    // PENTING: Jika kamu menggunakan hash ini, pastikan password Admin-nya adalah 'admin_password'
    // Saya ganti hash placeholder sebelumnya dengan hash yang kamu berikan
    $admin_hashed_password = '$2y$10$0xo/ebzIA.nD28mD1WpayOVhUOuwBdCttmQvjo/EQrVgmxq7DbGLW'; 

    // Cek apakah input sesuai dengan akun Admin
    if ($login === $admin_username && password_verify($password, $admin_hashed_password)) {
        // LOGIN SUKSES SEBAGAI ADMIN

        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $admin_username;
        $_SESSION['role']     = 'admin';
        
        // Arahkan ke dashboard admin
        header("Location: ../admin_dashboard.php");
        exit;
    } 
    // --- AKHIR DEFINISI AKUN ADMIN ---


    // --- 2. LOGIKA DEFAULT (CUSTOMER) ---
    // Jika bukan Admin (atau password Admin salah), cari di database untuk Customer
    $sql  = "SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    
    // Pengecekan keamanan: Pastikan statement berhasil disiapkan
    if ($stmt === false) {
        // Jika prepare gagal (misal: kesalahan query), berikan error.
        error_log('MySQL prepare error: ' . $conn->error);
        header("Location: Login.php?error=internal_server_error");
        exit;
    }
    
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $stmt->close(); // Tutup statement segera setelah fetch data

        // Verifikasi password Customer
        if (password_verify($password, $user['password'])) {
            // LOGIN SUKSES SEBAGAI CUSTOMER
            
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = 'customer';
            
            // Arahkan ke halaman utama customer (index.php)
            header("Location: ../index.php");
            exit;
            
        } else {
            // Password Customer salah
            header("Location: Login.php?error=password_salah");
            exit;
        }
    } else {
        // Tutup statement sebelum redirect jika tidak ada hasil
        $stmt->close(); 
        
        // Username/Email tidak terdaftar
        header("Location: Login.php?error=username_tidak_terdaftar");
        exit;
    }

}
// Koneksi ditutup hanya setelah semua logic selesai
$conn->close();
?>