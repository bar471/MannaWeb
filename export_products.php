<?php
session_start();

// --- SECURITY GUARD ---
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak. Silakan login sebagai admin.");
}

// Sertakan koneksi database
include("db.php"); 

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Menonaktifkan output buffering yang berpotensi menyebabkan masalah
if (ob_get_level() > 0) {
    ob_end_clean();
}

// --- PENGATURAN HEADER UNTUK FILE DOWNLOAD EXCEL/CSV ---
$filename = "products_export_" . date('Ymd_His') . ".csv";

// Menggunakan Content-Type application/csv
header('Content-Type: application/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header("Pragma: no-cache");
header("Expires: 0");

// Menggunakan stream PHP standard untuk output
$output = fopen('php://output', 'w');

// --- 1. BARIS HEADER CSV (NAMA KOLOM) ---
$headers = ['ID', 'NAME', 'PRICE', 'CATEGORY', 'STOCK', 'DESCRIPTION', 'IMAGE_URL'];
// Menggunakan koma (,) sebagai delimiter standar internasional
fputcsv($output, $headers, ','); 

// --- 2. QUERY DATA PRODUK ---
$sql = "SELECT id, name, price, category, stock, description, image_url FROM products ORDER BY id ASC";
$result = $conn->query($sql);

// --- 3. LOOPING DATA DAN MENULIS KE FILE ---
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data = [
            $row['id'],
            $row['name'],
            $row['price'],
            $row['category'],
            $row['stock'],
            $row['description'],
            $row['image_url']
        ];
        
        // Tulis baris data ke file CSV menggunakan koma sebagai delimiter
        fputcsv($output, $data, ',');
    }
}

// Tutup output stream dan koneksi
fclose($output);
$conn->close();
exit;