<?php
session_start();
header('Content-Type: application/json');

// Cek keamanan: WAJIB ADA
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login sebagai admin.']);
    exit;
}

include 'db.php';

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal.']);
    exit;
}

// ==============================================================
// LOGIKA UNTUK FORM EDIT (VIA POST)
// ==============================================================
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $product_id = $_POST['id'];
    
    // Ambil semua kolom dasar yang dibutuhkan untuk mengisi form Edit
    $sql = "SELECT id, name, price, description, image_url, category, stock FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menyiapkan query: ' . $conn->error]);
        $conn->close();
        exit;
    }
    
    $stmt->bind_param("i", $product_id); 
    $stmt->execute();
    $result = $stmt->get_result();
    $product_data = $result->fetch_assoc();
    $stmt->close();
    
    if ($product_data) {
        echo json_encode(['success' => true, 'data' => $product_data]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan di database.']);
    }
    
    $conn->close();
    exit;
}

// Jika dipanggil tanpa ID POST
http_response_code(400); 
echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid. ID produk diperlukan.']);
$conn->close();
// Hapus tag penutup PHP 