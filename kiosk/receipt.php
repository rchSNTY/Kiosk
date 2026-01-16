<?php
// receipt.php
$host = 'localhost'; $username = 'root'; $password = ''; $dbname = 'pos_db';
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!isset($_GET['order_id'])) { die("Order ID missing."); }

$order_id = (int)$_GET['order_id'];

// Fetch Order Details
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE order_id = $order_id");
$order = mysqli_fetch_assoc($order_query);

// Fetch Items
$items_query = mysqli_query($conn, "SELECT i.*, p.product_name FROM order_items i JOIN products p ON i.product_id = p.product_id WHERE order_id = $order_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt #<?php echo $order_id; ?></title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 14px; max-width: 300px; margin: 0 auto; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; }
        td { vertical-align: top; }
        
        /* Hide buttons when printing */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center">
        <h2>SWIFTGRAB POS</h2>
        <p>123 Food Street, Manila</p>
        <p>VAT REG TIN: 000-123-456-000</p>
    </div>

    <div class="line"></div>
    <p>Order #: <?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?><br>
    Date: <?php echo $order['order_date']; ?></p>
    <div class="line"></div>

    <table>
        <?php while($item = mysqli_fetch_assoc($items_query)): ?>
        <tr>
            <td width="50%"><?php echo $item['product_name']; ?></td>
            <td width="15%">x<?php echo $item['quantity']; ?></td>
            <td width="35%" class="text-right"><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td>Vatable Sales</td>
            <td class="text-right"><?php echo number_format($order['vatable_sales'], 2); ?></td>
        </tr>
        <tr>
            <td>VAT (12%)</td>
            <td class="text-right"><?php echo number_format($order['vat_amount'], 2); ?></td>
        </tr>
        <tr>
            <td><strong>TOTAL</strong></td>
            <td class="text-right"><strong><?php echo number_format($order['total_amount'], 2); ?></strong></td>
        </tr>
        <tr>
            <td>Cash</td>
            <td class="text-right"><?php echo number_format($order['cash_given'], 2); ?></td>
        </tr>
        <tr>
            <td>Change</td>
            <td class="text-right"><?php echo number_format($order['change_amount'], 2); ?></td>
        </tr>
    </table>

    <div class="line"></div>
    <div class="text-center">
        <p>Thank you for your purchase!</p>
        <small>This serves as your OFFICIAL RECEIPT</small>
    </div>

    <br>
    <button class="no-print" onclick="window.close()" style="width:100%; padding: 10px;">Close Window</button>

</body>
</html>