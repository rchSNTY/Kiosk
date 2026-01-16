<?php
session_start();
// Security Check
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}

$host = 'localhost'; $username = 'root'; $password = ''; $dbname = 'pos_db';
$conn = mysqli_connect($host, $username, $password, $dbname);

// --- 1. DASHBOARD SUMMARIES (Daily, Weekly, Monthly) ---

// Daily Sales
$daily_query = "SELECT SUM(total_amount) as total, SUM(vat_amount) as total_vat FROM orders WHERE DATE(order_date) = CURDATE()";
$daily_res = mysqli_fetch_assoc(mysqli_query($conn, $daily_query));
$daily_sales = $daily_res['total'] ?? 0;

// Weekly Sales (Current Week)
$weekly_query = "SELECT SUM(total_amount) as total FROM orders WHERE YEARWEEK(order_date, 1) = YEARWEEK(CURDATE(), 1)";
$weekly_res = mysqli_fetch_assoc(mysqli_query($conn, $weekly_query));
$weekly_sales = $weekly_res['total'] ?? 0;

// Monthly Sales & VAT Summary
$monthly_query = "SELECT SUM(total_amount) as total, SUM(vatable_sales) as vatable, SUM(vat_amount) as vat FROM orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE())";
$monthly_res = mysqli_fetch_assoc(mysqli_query($conn, $monthly_query));
$monthly_sales = $monthly_res['total'] ?? 0;
$monthly_vatable = $monthly_res['vatable'] ?? 0;
$monthly_vat = $monthly_res['vat'] ?? 0;

// --- 2. TOP SELLING PRODUCTS ---
$top_query = "
    SELECT p.product_name, SUM(i.quantity) as total_sold, SUM(i.quantity * i.price) as revenue
    FROM order_items i
    JOIN products p ON i.product_id = p.product_id
    GROUP BY i.product_id
    ORDER BY total_sold DESC
    LIMIT 5
";
$top_result = mysqli_query($conn, $top_query);

// --- 3. TRANSACTION HISTORY ---
$history_query = "SELECT * FROM orders ORDER BY order_date DESC LIMIT 50";
$history_result = mysqli_query($conn, $history_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - SwiftGrab Manager</title>
    <link rel="stylesheet" href="sales.css">
</head>
<body>

<div class="dashboard-container">
    
    <div class="page-header">
        <h1>📊 Sales Dashboard</h1>
        <a href="manager.php" class="btn-back">← Back to Inventory</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Today's Sales</h3>
            <div class="value">₱<?php echo number_format($daily_sales, 2); ?></div>
            <div class="sub-text">VAT Collected Today: ₱<?php echo number_format($daily_res['total_vat'] ?? 0, 2); ?></div>
        </div>

        <div class="stat-card" style="border-left-color: #2196F3;">
            <h3>Weekly Sales</h3>
            <div class="value">₱<?php echo number_format($weekly_sales, 2); ?></div>
            <div class="sub-text">Current week total</div>
        </div>

        <div class="stat-card" style="border-left-color: #FF9800;">
            <h3>Monthly Sales</h3>
            <div class="value">₱<?php echo number_format($monthly_sales, 2); ?></div>
            <div class="sub-text">Current month total</div>
        </div>

        <div class="stat-card" style="border-left-color: #9C27B0;">
            <h3>Tax Report (Month)</h3>
            <div class="value">₱<?php echo number_format($monthly_vat, 2); ?></div>
            <div class="sub-text">Vatable Sales: ₱<?php echo number_format($monthly_vatable, 2); ?></div>
        </div>
    </div>

    <div class="content-grid">
        
        <div class="section-box">
            <h2 class="section-title">🏆 Top Selling Items</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align:center;">Qty Sold</th>
                        <th style="text-align:right;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($top_result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($top_result)): ?>
                        <tr>
                            <td><?php echo $row['product_name']; ?></td>
                            <td style="text-align:center; font-weight:bold;"><?php echo $row['total_sold']; ?></td>
                            <td style="text-align:right;">₱<?php echo number_format($row['revenue'], 2); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No sales data yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="section-box">
            <h2 class="section-title">📜 Transaction History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date & Time</th>
                        <th>Total</th>
                        <th>VAT</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($history_result) > 0): ?>
                        <?php while($order = mysqli_fetch_assoc($history_result)): ?>
                        <tr>
                            <td>#<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo date('M d, h:i A', strtotime($order['order_date'])); ?></td>
                            <td style="font-weight:bold;">₱<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td style="color:#666;">₱<?php echo number_format($order['vat_amount'], 2); ?></td>
                            <td>
                                <button class="btn-view" onclick="reprintReceipt(<?php echo $order['order_id']; ?>)">
                                    View Receipt
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
// Reuse the receipt logic to allow re-printing from history
function reprintReceipt(id) {
    window.open('receipt.php?order_id=' + id, '_blank', 'width=400,height=600');
}
</script>

</body>
</html>