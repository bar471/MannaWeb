<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Tangani permintaan POST untuk menambah/menghapus produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    if (!$userId) {
        echo json_encode(["status" => "error", "message" => "Anda harus login untuk memproses wishlist."]);
        exit;
    }
    
    $productId = (int)$_POST['product_id'];

    $checkSql = "SELECT * FROM wishlists WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param("ii", $userId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows > 0) {
        $deleteSql = "DELETE FROM wishlists WHERE user_id = ? AND product_id = ?";
        $stmt_delete = $conn->prepare($deleteSql);
        $stmt_delete->bind_param("ii", $userId, $productId);
        $stmt_delete->execute();
        $stmt_delete->close();
        echo json_encode(["status" => "removed", "message" => "Produk dihapus dari wishlist"]);
    } else {
        $insertSql = "INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)";
        $stmt_insert = $conn->prepare($insertSql);
        $stmt_insert->bind_param("ii", $userId, $productId);
        $stmt_insert->execute();
        $stmt_insert->close();
        echo json_encode(["status" => "added", "message" => "Produk ditambahkan ke wishlist"]);
    }
} 
// Tangani permintaan GET untuk mengambil daftar wishlist
elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $products = [];
    if ($userId) {
        $sql = "SELECT p.*, pp.discount_price 
                FROM wishlists w 
                JOIN products p ON w.product_id = p.id 
                LEFT JOIN products_promo pp ON p.id = pp.product_id
                WHERE w.user_id = ? 
                ORDER BY w.created_at DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        $stmt->close();
    }
    
    echo json_encode($products);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}

$conn->close();
?>