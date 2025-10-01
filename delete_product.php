<?php
session_start();
header('Content-Type: application/json');

// Cek keamanan (hanya admin yang boleh menghapus)
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login sebagai admin.']);
    exit;
}

// Sertakan koneksi database
include("db.php"); 

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal.']);
    exit;
}

// Pastikan ID produk diterima
if (!isset($_POST['id']) || empty($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID produk tidak ditemukan.']);
    exit;
}

$product_id = $_POST['id'];

// Query DELETE menggunakan prepared statement
$sql = "DELETE FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id); // 'i' untuk integer

if ($stmt->execute()) {
    // Beri respons sukses
    echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus dari database!']);
} else {
    // Beri respons gagal
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus produk: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>