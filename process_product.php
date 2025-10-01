<?php
session_start();
header('Content-Type: application/json'); // Penting untuk respons JSON

// Cek keamanan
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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

// Ambil data POST
$id          = $_POST['id'] ?? null;
$name        = trim($_POST['name']);
$price       = trim($_POST['price']);
$stock       = trim($_POST['stock']);
$category    = trim($_POST['category']);
$description = trim($_POST['description']);
// Dapatkan URL lama (dari hidden field)
$image_url_to_save = $_POST['current_image_url'] ?? null; 


// Cek data wajib
if (empty($name) || empty($price) || !isset($stock)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nama, Harga, dan Stok wajib diisi.']);
    exit;
}


// =========================================================
// LOGIKA UPLOAD FILE KE /uploads/images/
// =========================================================
$upload_dir = 'uploads/images/'; 

// Cek apakah ada file baru yang diupload dari field 'image_file'
if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['image_file'];
    
    // Validasi tipe file (sederhana)
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed_types)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Tipe file tidak didukung. Harap gunakan format gambar.']);
        exit;
    }
    
    // Membuat nama file yang unik dan target path
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_file_name = uniqid('prod_', true) . '.' . $extension;
    $target_file = $upload_dir . $new_file_name;

    // Memindahkan file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Hapus file lama jika ini mode EDIT dan file lama ada
        if (!empty($id) && !empty($image_url_to_save) && file_exists($image_url_to_save)) {
            unlink($image_url_to_save);
        }
        
        // Update path yang akan disimpan ke database
        $image_url_to_save = $target_file; 
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal memindahkan file. Cek izin folder uploads/images/.']);
        exit;
    }
}
// Jika tidak ada file baru diupload, $image_url_to_save akan mempertahankan path lamanya.


// ==========================================
// LOGIKA 1: UPDATE (Jika ID ada)
// ==========================================
if (!empty($id)) {
    $sql = "UPDATE products SET name=?, price=?, description=?, image_url=?, category=?, stock=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    
    // 7 parameter: s(name), d(price), s(desc), s(url), s(cat), i(stock), i(id)
    $stmt->bind_param("sdsssii", $name, $price, $description, $image_url_to_save, $category, $stock, $id); 
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Data produk berhasil diperbarui!']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data: ' . $stmt->error]);
    }
    $stmt->close();
    
// ==========================================
// LOGIKA 2: INSERT (Jika ID tidak ada)
// ==========================================
} else {
    $sql = "INSERT INTO products (name, price, description, image_url, category, stock) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    // 6 parameter: s(name), d(price), s(desc), s(url), s(cat), i(stock)
    // PASTIKAN HANYA 6 VARIABEL YANG DIKIRIM (tanpa $id)
    $stmt->bind_param("sdsssi", $name, $price, $description, $image_url_to_save, $category, $stock); 
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Produk baru berhasil ditambahkan!']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan produk: ' . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();