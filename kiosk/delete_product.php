<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'pos_db';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Optional: Delete the image file from folder before deleting from DB
    // $img_query = "SELECT image_path FROM products WHERE product_id = $id";
    // $img_result = mysqli_query($conn, $img_query);
    // $img_row = mysqli_fetch_assoc($img_result);
    // if(file_exists($img_row['image_path'])) { unlink($img_row['image_path']); }

    $query = "DELETE FROM products WHERE product_id = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Product deleted successfully!');
                window.location.href = 'manager.php';
              </script>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>