<?php
session_start();
// Redirect if not logged in
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'pos_db';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch products for the table
$query = "SELECT * FROM products ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link rel="stylesheet" href="manager.css">
</head>
<body>

<div class="manager-container">
    <header class="manager-header">
    <h1>Inventory Management</h1>
    <div class="header-actions">
        <button class="btn-report" onclick="window.location.href='sales.php'">
            View Sales Report
        </button>
        
        <button class="btn-add" onclick="openProductModal()">+ Add Product</button>
        
        <div class="search-box">
            <input type="text" id="tableSearch" placeholder="Search products..." onkeyup="searchTable()">
        </div>

        <button class="btn-logout" onclick="togglePopup('logoutPopup', true)">
            Logout
        </button>
    </div>
</header>

<div class="popup-overlay" id="logoutPopup" onclick="closeOutside(event, 'logoutPopup')">
    <div class="popup">
        <span class="close-btn" onclick="togglePopup('logoutPopup', false)">&times;</span>
        
        <h2>Confirm Logout</h2>
        
        <div class="switch-form">
            <p>Are you sure you want to logout, <strong><?php echo $_SESSION['manager_name']; ?></strong>?</p>
        </div>

        <div class="modal-footer" style="margin-top: 20px; display: flex; gap: 10px;">
            <button class="submit-btn" onclick="window.location.href='index.php'" style="background-color: #d32f2f;">
                Yes, Logout
            </button>
            
            <button class="submit-btn" onclick="togglePopup('logoutPopup', false)" style="background-color: #9e9e9e;">
                No, Stay
            </button>
        </div>
    </div>
</div>

    <div class="table-wrapper">
        <table id="productTable">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><strong><?php echo $row['sku']; ?></strong></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><span class="cat-badge"><?php echo $row['category']; ?></span></td>
                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td class="td-desc"><?php echo $row['description']; ?></td>
                    <td>
                        <img src="<?php echo $row['image_path']; ?>" class="table-img" alt="Product">
                    </td>
                    <td>
                        <div class="action-btns">
                            <button class="btn-update" onclick="updateStock(<?php echo $row['product_id']; ?>)">Stock</button>
                            <button class="btn-delete" onclick="deleteProduct(<?php echo $row['product_id']; ?>)">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="productModal" class="modal-overlay">
    <div class="modal">
        <span class="close" onclick="closeProductModal()">&times;</span>
        <h2>Add New Product</h2>
        <form action="process_product.php" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="f-group">
                    <label>SKU</label>
                    <input type="text" name="sku" required>
                </div>
                <div class="f-group">
                    <label>Product Name</label>
                    <input type="text" name="product_name" required>
                </div>
                <div class="f-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="Best Sellers">Best Sellers</option>
                        <option value="Combo Meals">Combo Meals</option>
                        <option value="Drinks">Drinks</option>
                        <option value="Desserts">Desserts</option>
                    </select>
                </div>
                <div class="f-group">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="f-group">
                    <label>Stock</label>
                    <input type="number" name="stock" required>
                </div>
                <div class="f-group full">
                    <label>Description</label>
                    <textarea name="description" rows="3"></textarea>
                </div>
                <div class="f-group full">
                    <label>Product Image</label>
                    <input type="file" id="imageInput" name="product_image" accept="image/*" onchange="previewImage(event)">
                    <img id="imgPreview" class="preview-box" src="#" alt="Preview" style="display:none;">
                </div>
            </div>
            <button type="submit" name="add_product" class="submit-btn">Save Product</button>
        </form>
    </div>
</div>

<script src="manager.js"></script>
</body>
</html>