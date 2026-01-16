<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Swiftgrab POS</title>
    <link rel="stylesheet" href="checkout.css">
</head>
<body>

<div class="checkout-container">
    <a href="index.php" class="btn-back">← Back to Menu</a>
    
    <h1>Order Summary</h1>
    
    <table class="cart-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="cartBody">
            </tbody>
    </table>

    <div class="payment-section" style="margin-top: 30px; border-top: 2px solid #eee; padding-top: 20px;">
        <div class="totals-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            
            <div class="breakdown" style="text-align: left; color: #666;">
                <p>Vatable Sales: <span id="vatableSales">₱0.00</span></p>
                <p>VAT (12%): <span id="vatAmount">₱0.00</span></p>
                <h2 style="color: #333;">Total Due: <span id="grandTotal">₱0.00</span></h2>
            </div>

            <div class="payment-input" style="text-align: right;">
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">Cash Amount (₱)</label>
                <input type="number" id="cashInput" placeholder="Enter Cash" onkeyup="calculateChange()" 
                       style="padding: 10px; font-size: 1.2rem; width: 150px; text-align: right;">
                
                <h3 style="margin-top: 15px; color: #2E7D32;">Change: <span id="changeAmount">₱0.00</span></h3>
            </div>
        </div>
    </div>

    <div class="action-buttons">
          <button class="btn-confirm" id="btnConfirm" onclick="processOrder()">Confirm Purchase</button>
    
        <button class="btn-print" id="btnPrint" onclick="openReceipt()" style="display: none; background-color: #555; margin-top: 10px;">
        📄 Print Receipt
          </button>
    
        <button class="btn-new" id="btnNew" onclick="window.location.href='index.php'" style="display: none; background-color: #2E7D32; margin-top: 10px;">
        Start New Order
        </button>
    </div>

</div>

<script src="checkout.js"></script>

</body>
</html>