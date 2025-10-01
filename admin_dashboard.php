<?php
// PHP GUARD (Harus ada di baris paling atas)
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: verifikasi/Login.php');
    exit;
}

// 1. SERTAKAN KONEKSI DATABASE SEBELUM DIGUNAKAN
// Pastikan path ke db.php sudah benar dari lokasi admin_dashboard.php
// Jika db.php berada di root project (satu folder di atas verifikasi/):
include("db.php"); 

// PENTING: Cek kembali path di atas. Jika db.php ada di folder utama, pakai "db.php"
// Jika $conn gagal terdefinisi, kemungkinan besar path di atas salah.

// LOGIKA PENGAMBILAN DATA CUSTOMER
// Variabel $conn sekarang sudah terdefinisi
$sql_users = "SELECT id, username, email, created_at FROM users ORDER BY created_at DESC";
$result_users = $conn->query($sql_users);
// LOGIKA PENGAMBILAN DATA CUSTOMER
// Variabel $conn sekarang sudah terdefinisi
$sql_users = "SELECT id, username, email, created_at FROM users ORDER BY created_at DESC";
$result_users = $conn->query($sql_users);

// === TAMBAHKAN LOGIKA UNTUK PRODUCTS DI SINI ===
$sql_products = "SELECT id, name, price, image_url, category, stock FROM products ORDER BY id DESC";
$result_products = $conn->query($sql_products);

// Hitung summary produk
$count_sql = "SELECT COUNT(id) AS total, SUM(CASE WHEN stock > 0 THEN 1 ELSE 0 END) AS active_count FROM products";
$count_result = $conn->query($count_sql)->fetch_assoc();
// ===============================================

// Tutup koneksi PHP di akhir script, tapi kita deklarasikan di sini
// supaya terstruktur:
$conn_close_needed = true;
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Norsk</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="dashboard-container">

        <aside class="sidebar">
            <div class="app-title">Dashboard Admin</div>
            <ul class="nav-menu">
                <li class="nav-item active" data-page="products"><i class="fa-solid fa-box"></i> Products</li>
                <li class="nav-item" data-page="customers"><i class="fa-solid fa-user-group"></i> Customers</li>
                <li class="nav-separator">---</li>
                <li class="nav-item" data-page="projects"><i class="fa-solid fa-list-check"></i> Projects</li>
                <li class="nav-item" data-page="logs"><i class="fa-solid fa-clock-rotate-left"></i> Logs</li>
                <li class="nav-item" data-page="reports"><i class="fa-solid fa-chart-pie"></i> Reports</li>
            </ul>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Search...">
                </div>
                <div class="user-info">
                    <i class="fa-solid fa-bell"></i>
                    <div class="user-profile">
                        <div>
                            <div class="user-name"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin User'); ?></div>
                            <div class="user-role">Admin for Associations</div>
                        </div>
                    </div>
                </div>
            </header>

            <section class="content-area">

             <div id="products-page" class="page-content active-page">
                    <div class="tabs-header">
                        <span class="tab active">All Products</span>
                        <span class="tab">On Sale</span>
                    </div>

                    <div class="members-header">
                        <h2 class="section-title">Products</h2>
                        <div class="actions">
                            <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New</button>
                            <button class="btn btn-secondary">Import Products</button>
                            <a href="export_products.php" class="btn btn-secondary" role="button">Export Products (Excel)</a>
                            <button class="btn btn-filter"><i class="fa-solid fa-sliders"></i> Filter</button>
                        </div>
                    </div>

                    <div class="data-summary">
                        <span>Total products: <?php echo htmlspecialchars($count_result['total'] ?? 0); ?></span>
                        <span class="used-info">In-stock products: <?php echo htmlspecialchars($count_result['active_count'] ?? 0); ?></span>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            if (isset($result_products) && $result_products->num_rows > 0) {
                                while($product = $result_products->fetch_assoc()) {
                                    
                                    $status = ($product['stock'] > 0) ? 'In Stock' : 'Out of Stock';
                                    $status_class = ($status == 'In Stock') ? 'active' : 'inactive';
                                    
                                    echo '<tr data-id="' . htmlspecialchars($product['id']) . '">';
                                    
                                    // Kolom Image
                                    $img_src = !empty($product['image_url']) ? htmlspecialchars($product['image_url']) : 'https://picsum.photos/40/40';
                                    echo '<td><img src="' . $img_src . '" alt="Prod Image" class="product-img"></td>';
                                    
                                    // Kolom Product Name
                                    echo '<td>' . htmlspecialchars($product['name']) . '</td>';
                                    
                                    // Kolom Price
                                    echo '<td>Rp ' . number_format($product['price'], 0, ',', '.') . '</td>';
                                    
                                    // Kolom Category
                                    echo '<td>' . htmlspecialchars(ucwords($product['category'])) . '</td>';
                                    
                                    // Kolom Stock
                                    echo '<td>' . htmlspecialchars($product['stock']) . '</td>';
                                    
                                    // Kolom Status
                                    echo '<td><span class="status-badge ' . $status_class . '">' . $status . '</span></td>';
                                    
                                    // Kolom Actions
                                    echo '<td class="actions-cell">';
                                    echo '<i class="fa-solid fa-pencil action-icon edit"></i>';
                                    echo '<i class="fa-solid fa-trash-can action-icon delete"></i>';
                                    echo '<button class="btn btn-login">Detail</button>';
                                    echo '</td>';
                                    
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="7" style="text-align: center;">Tidak ada data produk ditemukan di database.</td></tr>';
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="customers-page" class="page-content">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Join Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            
                            <?php
                            // Lakukan pengecekan untuk menghindari error jika query gagal
                            if (isset($result_users) && $result_users->num_rows > 0) {
                                while($user = $result_users->fetch_assoc()) {
                                    // Tampilkan baris data users
                                     echo '<tr data-id="' . htmlspecialchars($user['id']) . '" 
          data-username="' . htmlspecialchars($user['username']) . '" 
          data-email="' . htmlspecialchars($user['email']) . '">'; // <<< BARIS INI KRUSIAL
    
    // ... (Kolom di bawahnya)
    echo '<td>' . htmlspecialchars($user['username']) . '</td>';
    echo '<td>' . htmlspecialchars($user['email']) . '</td>';
    echo '<td>' . date('Y-m-d', strtotime($user['created_at'])) . '</td>';
    
    // ... (Kolom Actions)
    echo '<td class="actions-cell">';
    echo '<i class="fa-solid fa-pencil action-icon edit-customer"></i>'; // Target JS
    echo '<i class="fa-solid fa-trash-can action-icon delete-customer"></i>'; // Target JS
    echo '<button class="btn btn-login view-customer">View Profile</button>';
    echo '</td>';
    
    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="4" style="text-align: center;">Tidak ada data pengguna (users) ditemukan.</td></tr>';
                            }
                            ?>
                            
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="projects-page" class="page-content">
                    </div>

                <div id="logs-page" class="page-content">
                    </div>

                <div id="reports-page" class="page-content">
                    </div>

            </section>
        </main>
    </div>

    <div id="editProductModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('editProductModal').style.display='none'">&times;</span>
            
            <div class="edit-product-form-container">
                <h2>Edit Product: <span id="product-name-display">Premium Headphone XYZ</span></h2>
                <form id="editProductForm" enctype="multipart/form-data">
                    
                    <input type="hidden" id="product-id" name="id" value="101"> 
                    
                    <div class="form-group">
                        <label for="name">Product Name:</label>
                        <input type="text" id="name" name="name" value="Premium Headphone XYZ" required>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (Rp):</label>
                        <input type="number" id="price" name="price" value="1250000.00" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock:</label>
                        <input type="number" id="stock" name="stock" value="35" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category:</label>
                        <select id="category" name="category">
                            <option value="Promo">Promo</option>
                            <option value="Terbaru" selected>Terbaru</option>
                            <option value="Terlaris">Terlaris</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="4">A high-quality, noise-cancelling headphone with deep bass and ergonomic design.</textarea>
                    </div>

                    <div class="form-group">
    <label for="image_file">Product Image:</label>
    <input type="file" id="image_file" name="image_file" accept="image/*">
    <input type="hidden" id="current_image_url" name="current_image_url"> <small>Current Image Preview:</small>
    <img id="image-preview" src="http://example.com/images/placeholder.jpg" alt="Current Product Image" style="max-width: 100px; display: block; margin-top: 5px;">
</div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('editProductModal').style.display='none'">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    ```


    <div id="customerModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('customerModal').style.display='none'">&times;</span>
            
            <div class="edit-product-form-container">
                <h2 id="customer-form-title">Add New User</h2>
                <form id="customerForm">
                    
                    <input type="hidden" id="customer-id" name="id" value=""> 
                    
                    <div class="form-group">
                        <label for="customer_username">Username:</label>
                        <input type="text" id="customer_username" name="username" required>
                    </div>

                    <div class="form-group">
                        <label for="customer_email">Email:</label>
                        <input type="email" id="customer_email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password (Optional):</label>
                        <input type="password" id="new_password" name="new_password">
                        <small>Isi hanya jika ingin mengubah/menentukan password.</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="customer-submit-btn">Add User</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('customerModal').style.display='none'">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
 

        <div id="addProductModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <span class="close-btn" onclick="document.getElementById('addProductModal').style.display='none'">&times;</span>
        
        <div class="edit-product-form-container">
            <h2 id="add-product-form-title">Add New Product</h2>
            <form id="addProductForm" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="new_name">Product Name:</label>
                    <input type="text" id="new_name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="new_price">Price (Rp):</label>
                    <input type="number" id="new_price" name="price" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="new_stock">Stock:</label>
                    <input type="number" id="new_stock" name="stock" required>
                </div>

                <div class="form-group">
                    <label for="new_category">Category:</label>
                    <select id="new_category" name="category">
                        <option value="Promo">Promo</option>
                        <option value="Terbaru">Terbaru</option>
                        <option value="Terlaris">Terlaris</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="new_description">Description:</label>
                    <textarea id="new_description" name="description" rows="4"></textarea>
                </div>

                <div class="form-group">
    <label for="image_file_add">Product Image (Choose File):</label>
    <input type="file" id="image_file_add" name="image_file" accept="image/*"> 

    <small>Image Preview:</small>
    <img id="image-preview-add" src="https://picsum.photos/40/40" alt="New Product Image" style="max-width: 100px; display: block; margin-top: 5px;">
</div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Product</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('addProductModal').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>

    </div>
</div>
    
    <script src="admin_scripts.js"></script>
    
    <?php 
    // Tutup koneksi di akhir dokumen setelah semua query selesai
    if (isset($conn_close_needed) && $conn_close_needed) {
        $conn->close();
    }
    ?>

    <div id="toast-container"></div>
</body>
</html>