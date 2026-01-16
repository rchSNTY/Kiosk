<?php
session_start();

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'pos_db';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['add_product'])) {
    // 1. Sanitize Text Inputs
    $sku = mysqli_real_escape_string($conn, $_POST['sku']);
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    // 2. Handle Image Upload
    $target_dir = "uploads/";
    $image_name = basename($_FILES["product_image"]["name"]);
    // Rename file with timestamp to prevent overwriting existing files
    $target_file = $target_dir . time() . "_" . $image_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["product_image"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        echo "<script>alert('File is not an image.'); window.location.href='manager.php';</script>";
        exit();
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.'); window.location.href='manager.php';</script>";
        exit();
    }

    // 3. Try to upload file and Insert to DB
    if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
        
        // Insert query
        $sql = "INSERT INTO products (sku, product_name, category, price, stock, description, image_path) 
                VALUES ('$sku', '$name', '$category', '$price', '$stock', '$desc', '$target_file')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Product Added Successfully!');
                    window.location.href = 'manager.php';
                  </script>";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

    } else {
        echo "<script>alert('Sorry, there was an error uploading your file.'); window.location.href='manager.php';</script>";
    }
}
?>