<?php
session_start();
header('Content-Type: application/json');

// Cek keamanan
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login sebagai admin.']);
    exit;
}

include("db.php"); 

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal.']);
    exit;
}

// Ambil data POST
$id          = $_POST['id'] ?? null;
$username    = trim($_POST['username']);
$email       = trim($_POST['email']);
$new_password = $_POST['new_password'] ?? ''; 

if (empty($username) || empty($email)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Username dan Email wajib diisi.']);
    exit;
}


// LOGIKA 1: UPDATE (Jika ID ada)

if (!empty($id)) {
    
    $update_fields = ["username = ?", "email = ?"];
    $types = "ss"; 
    $params = [$username, $email];
    
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_fields[] = "password = ?";
        $types .= "s"; 
        $params[] = $hashed_password;
    }
    
   
    $sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = ?";
    $types .= "i";
    $params[] = $id; 

    $stmt = $conn->prepare($sql);


    if ($stmt) {
        $stmt->bind_param($types, ...$params); 
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Data user berhasil diperbarui!']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menyiapkan statement UPDATE: ' . $conn->error]);
    }
    

// LOGIKA 2: INSERT (Jika ID tidak ada)

} else {

    if (empty($new_password)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Password wajib diisi untuk user baru.']);
        exit;
    }
    
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashed_password); 
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'User baru berhasil ditambahkan!']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan user: ' . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();