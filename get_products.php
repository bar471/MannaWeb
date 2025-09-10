<?php
include 'db.php';
header('Content-Type: application/json');


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Pastikan p.stock selalu ada di hasil query
    $sql = "SELECT p.*, p.stock, pp.discount_price, pp.end_date FROM products p LEFT JOIN products_promo pp ON p.id = pp.product_id WHERE p.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    
    // Ambil data varian
    $sql_variants = "SELECT variant_name, price_modifier, stock FROM product_variants WHERE product_id = ?";
    $stmt_variants = $conn->prepare($sql_variants);
    $stmt_variants->bind_param("i", $id);
    $stmt_variants->execute();
    $result_variants = $stmt_variants->get_result();
    $variants = [];
    while ($row = $result_variants->fetch_assoc()) {
        $variants[] = $row;
    }
    $stmt_variants->close();

    if ($product) {
        $product['variants'] = $variants;
        echo json_encode([$product]);
    } else {
        echo json_encode([]);
    }
    $conn->close();
    exit;
}

header('Content-Type: application/json');


$category = $_GET['category'] ?? '';
$products = array();

if ($category == 'promo') {
   $sql = "SELECT p.id, p.name, p.image_url, p.price, p.category, p.stock, pp.discount_price, pp.end_date FROM products p JOIN products_promo pp ON p.id = pp.product_id WHERE pp.end_date >= NOW()";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
} else if ($category) {
    // Logika untuk kategori lain seperti 'terbaru' dan 'terlaris'
    $sql = "SELECT * FROM products WHERE category = ? ORDER BY id DESC LIMIT 12";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    $stmt->close();
} else {
    // Logika untuk mengambil semua produk jika tidak ada kategori
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
}

$conn->close();
echo json_encode($products);
?>