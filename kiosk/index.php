<?php
session_start(); // Essential for $_SESSION to work

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'pos_db';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 1. Handle Signup Logic
if (isset($_POST['signup'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $mgr_name = mysqli_real_escape_string($conn, $_POST['manager_name']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    
    $insert_query = "INSERT INTO manager_signup (username, manager_name, password) 
                     VALUES ('$user', '$mgr_name', '$pass')";
    
    if(mysqli_query($conn, $insert_query)) {
        $signup_success = "Signup successful! Please login.";
    } else {
        $signup_error = "Registration failed. Username might be taken.";
    }
}

// 2. Handle Login Logic
if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    
    $query = "SELECT * FROM manager_signup WHERE username = '$user'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($pass === $row['password']) {
            $_SESSION['manager_id'] = $row['manager_id'];
            $_SESSION['manager_name'] = $row['manager_name'];
            $_SESSION['logged_in'] = true;
            
            echo "<script>
                alert('Login Successful!');
                window.location.href = 'manager.php';
            </script>";
            exit();
        } else {
            $login_error = "Incorrect password!";
        }
    } else {
        $login_error = "User not found!";
    }
}

// FETCH PRODUCTS FOR DISPLAY
$product_query = "SELECT * FROM products ORDER BY created_at DESC";
$product_result = mysqli_query($conn, $product_query);

// (Optional) Calculate Category Counts for the Sidebar
// This counts how many items are in each category
$count_query = "SELECT category, COUNT(*) as count FROM products GROUP BY category";
$count_result = mysqli_query($conn, $count_query);
$category_counts = [];
while ($row = mysqli_fetch_assoc($count_result)) {
    // Create a slug like 'best-sellers' from 'Best Sellers'
    $slug = strtolower(str_replace(' ', '-', $row['category']));
    $category_counts[$slug] = $row['count'];
}
?>

<script>
// Function to show/hide popups
function togglePopup(id, show) {
    const popup = document.getElementById(id);
    if (popup) {
        popup.style.display = show ? 'flex' : 'none';
    }
}

// Function to switch between Login and Signup
function switchPopup(hideId, showId) {
    togglePopup(hideId, false);
    togglePopup(showId, true);
}

// Close popup if clicking the dark background area
function closeOutside(event, id) {
    if (event.target.id === id) {
        togglePopup(id, false);
    }
}

// AUTO-OPEN Logic: If PHP returns an error, keep the popup open
window.onload = function() {
    <?php if (isset($login_error) || isset($signup_success)): ?>
        togglePopup('loginPopupOverlay', true);
    <?php endif; ?>

    <?php if (isset($signup_error)): ?>
        togglePopup('signupPopupOverlay', true);
    <?php endif; ?>
};
</script>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> POS Version 2 </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
             <h1>Swiftgrab POS</h1>
        </div>
        <button class="login-btn" onclick="togglePopup('loginPopupOverlay', true)">Manage Products</button>    
    </nav>


    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h2>Welcome to Swiftgrab POS</h2>
            <p>Discover our amazing selection of products. Fresh, delicious, and ready for you!</p>
        </div>
    </div>

    <!-- Products Display -->
    <div class="products-container">
        <div class="category-header" id="categoryHeader">
            <h3>All Products</h3>
            <p>Browse our complete collection of amazing products</p>
        </div>
        
      <div class="products-grid" id="productsGrid">

    <?php if (mysqli_num_rows($product_result) > 0): ?>
        
        <?php while($row = mysqli_fetch_assoc($product_result)): ?>
            <?php 
                // Create a clean category slug for filtering (e.g., "Combo Meals" -> "combo-meals")
                $cat_slug = strtolower(str_replace(' ', '-', $row['category']));
            ?>
            
            <div class="product-card" data-category="<?php echo $cat_slug; ?>">
                
                <div class="card-image">
                    <img src="<?php echo $row['image_path']; ?>" alt="<?php echo $row['product_name']; ?>">
                </div>

                <div class="card-details">
                    <div class="card-header">
                        <h4><?php echo $row['product_name']; ?></h4>
                        <span class="price">₱<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                    
                    <p class="description"><?php echo $row['description']; ?></p>
                    
                    <div class="card-footer">
                        <small>Stock: <?php echo $row['stock']; ?></small>
                        
                        <button class="add-btn" onclick="addToCart(<?php echo $row['product_id']; ?>, '<?php echo $row['product_name']; ?>', <?php echo $row['price']; ?>)">
                            Add +
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

    <?php else: ?>

        <div class="no-products">
            <div class="no-products-icon">🛒</div>
            <h3>No Products Available</h3>
            <p>Products will appear here once added by the manager</p>
        </div>

    <?php endif; ?>

</div>
                   
                </div>
        </div>
    </div>

  <div class="popup-overlay" id="loginPopupOverlay" onclick="closeOutside(event, 'loginPopupOverlay')">
    <div class="popup">
        <span class="close-btn" onclick="togglePopup('loginPopupOverlay', false)">&times;</span>
        <h2>Manager Login</h2>
        
        <?php if (isset($login_error)): ?>
            <div class="message error"><?php echo $login_error; ?></div>
        <?php endif; ?>

        <?php if (isset($signup_success)): ?>
            <div class="message success"><?php echo $signup_success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="login" class="submit-btn">Login</button>
        </form>
        <div class="switch-form">
            <p>Don't have an Account? <a href="javascript:void(0)" onclick="switchPopup('loginPopupOverlay', 'signupPopupOverlay')">Signup Here</a></p>
        </div>
    </div>
</div>

<div class="popup-overlay" id="signupPopupOverlay" onclick="closeOutside(event, 'signupPopupOverlay')">
    <div class="popup">
        <span class="close-btn" onclick="togglePopup('signupPopupOverlay', false)">&times;</span>
        <h2>Manager Signup</h2>
        
        <?php if (isset($signup_error)): ?>
            <div class="message error"><?php echo $signup_error; ?></div>
        <?php endif; ?>
          
        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Manager Name</label>
                <input type="text" name="manager_name" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="signup" class="submit-btn">Sign Up</button>
        </form>
        <div class="switch-form">
            <p>Already Have an Account? <a href="javascript:void(0)" onclick="switchPopup('signupPopupOverlay', 'loginPopupOverlay')">Login Here</a></p>
        </div>
    </div>
</div>

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <h3>Categories</h3>
        <small>Filter by category</small>
    </div>

 <nav class="menu">
    <a href="#" class="item active" 
       data-category="all" 
       data-header="All Products" 
       data-desc="Browse our complete collection of amazing products"
       onclick="filterProducts(event, this)">
       
        <div class="link-text">
            <span class="label">All Products</span>
        </div>
    </a>

    <a href="#" class="item" 
       data-category="best-sellers" 
       data-header="Best Sellers" 
       data-desc="Our most popular choices selected by customers"
       onclick="filterProducts(event, this)">
       
        <div class="link-text">
            <span class="label">Best Sellers</span>
        </div>
        <span class="badge"><?php echo $category_counts['best-sellers'] ?? 0; ?></span>
    </a>

    <a href="#" class="item" 
       data-category="combo-meals" 
       data-header="Combo Meals" 
       data-desc="Perfect pairings for a complete meal experience"
       onclick="filterProducts(event, this)">
       
        <div class="link-text">
            <span class="label">Combo Meals</span>
        </div>
        <span class="badge"><?php echo $category_counts['combo-meals'] ?? 0; ?></span>
    </a>

    <a href="#" class="item" 
       data-category="drinks" 
       data-header="Drinks" 
       data-desc="Quench your thirst with our refreshing beverages"
       onclick="filterProducts(event, this)">
       
        <div class="link-text">
            <span class="label">Drinks</span>
        </div>
        <span class="badge"><?php echo $category_counts['drinks'] ?? 0; ?></span>
    </a>

    <a href="#" class="item" 
       data-category="desserts" 
       data-header="Desserts" 
       data-desc="Sweet treats to finish your meal perfectly"
       onclick="filterProducts(event, this)">
       
        <div class="link-text">
            <span class="label">Desserts</span>
        </div>
        <span class="badge"><?php echo $category_counts['desserts'] ?? 0; ?></span>
    </a>
</nav>

    <div class="sidebar-footer">
        <a href="checkout.php" class="btn-checkout">
            <span>Checkout Now</span>
            <span class="arrow">→</span>
        </a>
    </div>
</aside>





















    <script src="index.js"></script>
        
</body>
</html>