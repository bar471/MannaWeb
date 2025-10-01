<?php
session_start();
header('Content-Type: application/json');

// --- SECURITY GUARD ---
// Pastikan hanya admin yang bisa mengakses endpoint ini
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

// Pastikan ID user diterima
if (!isset($_POST['id']) || empty($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID user tidak ditemukan.']);
    exit;
}

$user_id = $_POST['id'];

// Query DELETE dari tabel users
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menyiapkan query: ' . $conn->error]);
    $conn->close();
    exit;
}

$stmt->bind_param("i", $user_id); // 'i' untuk integer ID

if ($stmt->execute()) {
    // Beri respons sukses
    echo json_encode(['success' => true, 'message' => 'User berhasil dihapus dari database!']);
} else {
    // Beri respons gagal
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus user: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
// Tidak menggunakan tag penutup PHP untuk mencegah output yang bocor