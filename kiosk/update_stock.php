<?php
session_start();
// Security: Redirect if not logged in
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

// Check if ID and Stock are passed in the URL
if (isset($_GET['id']) && isset($_GET['stock'])) {
    
    $id = (int)$_GET['id'];       // Force to integer for security
    $stock = (int)$_GET['stock']; // Force to integer for security

    // Update query
    $query = "UPDATE products SET stock = $stock WHERE product_id = $id";

    if (mysqli_query($conn, $query)) {
        // Success: Go back to manager page
        echo "<script>
                alert('Stock updated successfully!');
                window.location.href = 'manager.php';
              </script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    // If someone tries to access this file directly without data
    header("Location: manager.php");
}
?>