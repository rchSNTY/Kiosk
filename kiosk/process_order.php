<?php
// process_order.php
header('Content-Type: application/json');
$host = 'localhost'; $username = 'root'; $password = ''; $dbname = 'pos_db';
$conn = mysqli_connect($host, $username, $password, $dbname);

// Get JSON Input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

$cart = $data['cart'];
$cash = floatval($data['cash']);
$total = floatval($data['total']);

// 1. Calculate VAT Breakdown (Server-side validation)
// Formula: Price / 1.12 = Vatable | Price - Vatable = VAT
$vatable_sales = $total / 1.12;
$vat_amount = $total - $vatable_sales;
$change = $cash - $total;

// Start Transaction (Ensures we don't save order if stock fails)
mysqli_begin_transaction($conn);

try {
    // 2. CHECK STOCK LEVELS FIRST
    foreach ($cart as $item) {
        $id = (int)$item['id'];
        $qty = (int)$item['qty'];
        
        $checkStock = mysqli_query($conn, "SELECT stock, product_name FROM products WHERE product_id = $id");
        $product = mysqli_fetch_assoc($checkStock);
        
        if ($product['stock'] < $qty) {
            throw new Exception("Insufficient stock for " . $product['product_name'] . ". Available: " . $product['stock']);
        }
    }

    // 3. INSERT INTO ORDERS TABLE
    $stmt = $conn->prepare("INSERT INTO orders (total_amount, vatable_sales, vat_amount, cash_given, change_amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ddddd", $total, $vatable_sales, $vat_amount, $cash, $change);
    $stmt->execute();
    $order_id = $conn->insert_id; // Get the new Order ID

    // 4. INSERT ITEMS AND DECREMENT STOCK
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");

    foreach ($cart as $item) {
        $p_id = (int)$item['id'];
        $p_qty = (int)$item['qty'];
        $p_price = (float)$item['price'];

        // Save Item
        $stmt_item->bind_param("iiid", $order_id, $p_id, $p_qty, $p_price);
        $stmt_item->execute();

        // Reduce Stock
        $stmt_stock->bind_param("ii", $p_qty, $p_id);
        $stmt_stock->execute();
    }

    // Commit Transaction
    mysqli_commit($conn);
        echo json_encode([
        'success' => true, 
        'message' => 'Order processed successfully!',
        'order_id' => $order_id  // <--- IMPORTANT: We are sending the ID back
                 ]);

                 
} catch (Exception $e) {
    // Rollback if error
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>