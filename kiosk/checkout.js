 // 1. LOAD CART ON PAGE LOAD
    window.onload = function() {
        renderCart();
    };

    function renderCart() {
        let cart = JSON.parse(localStorage.getItem('posCart')) || [];
        let tbody = document.getElementById('cartBody');
        let totalSpan = document.getElementById('grandTotal');
        
        tbody.innerHTML = ''; // Clear table
        let grandTotal = 0;

        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Your cart is empty.</td></tr>';
            totalSpan.innerText = '₱0.00';
            return;
        }

        cart.forEach((item, index) => {
            let subtotal = item.price * item.qty;
            grandTotal += subtotal;

            let row = `
                <tr>
                    <td><strong>${item.name}</strong></td>
                    <td>₱${item.price.toFixed(2)}</td>
                    <td>
                        <div class="qty-controls">
                            <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                            <span>${item.qty}</span>
                            <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                    </td>
                    <td>₱${subtotal.toFixed(2)}</td>
                    <td><span class="remove-btn" onclick="removeItem(${index})">Remove</span></td>
                </tr>
            `;
            tbody.innerHTML += row;
        });

        totalSpan.innerText = '₱' + grandTotal.toFixed(2);
    }

    // 2. UPDATE QUANTITY
    function updateQty(index, change) {
        let cart = JSON.parse(localStorage.getItem('posCart'));
        
        cart[index].qty += change;

        // If quantity drops to 0, ask to remove or keep at 1? 
        // Usually, 0 means remove.
        if (cart[index].qty <= 0) {
            let confirmDelete = confirm("Remove this item?");
            if (confirmDelete) {
                cart.splice(index, 1);
            } else {
                cart[index].qty = 1; // Reset to 1 if they cancel delete
            }
        }

        localStorage.setItem('posCart', JSON.stringify(cart));
        renderCart(); // Refresh table
    }

    // 3. REMOVE ITEM
    function removeItem(index) {
        let cart = JSON.parse(localStorage.getItem('posCart'));
        cart.splice(index, 1);
        localStorage.setItem('posCart', JSON.stringify(cart));
        renderCart();
    }

   // 1. RENDER CART & CALCULATE VAT
function renderCart() {
    let cart = JSON.parse(localStorage.getItem('posCart')) || [];
    let tbody = document.getElementById('cartBody');
    
    tbody.innerHTML = ''; 
    let grandTotal = 0;

    if (cart.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Your cart is empty.</td></tr>';
        resetTotals();
        return;
    }

    cart.forEach((item, index) => {
        let subtotal = item.price * item.qty;
        grandTotal += subtotal;

        let row = `
            <tr>
                <td><strong>${item.name}</strong></td>
                <td>₱${item.price.toFixed(2)}</td>
                <td>
                    <div class="qty-controls">
                        <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                        <span>${item.qty}</span>
                        <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                    </div>
                </td>
                <td>₱${subtotal.toFixed(2)}</td>
                <td><span class="remove-btn" onclick="removeItem(${index})">Remove</span></td>
            </tr>
        `;
        tbody.innerHTML += row;
    });

    // VAT CALCULATION (Tax Inclusive Logic)
    // Formula: Total / 1.12 = Vatable Sales
    let vatableSales = grandTotal / 1.12;
    let vatAmount = grandTotal - vatableSales;

    // Display Values
    document.getElementById('grandTotal').innerText = '₱' + grandTotal.toFixed(2);
    document.getElementById('vatableSales').innerText = '₱' + vatableSales.toFixed(2);
    document.getElementById('vatAmount').innerText = '₱' + vatAmount.toFixed(2);

    calculateChange(); // Recalculate change if total changed
}

// 2. CALCULATE CHANGE (Triggered by KeyUp on Input)
function calculateChange() {
    let totalText = document.getElementById('grandTotal').innerText.replace('₱', '');
    let total = parseFloat(totalText) || 0;
    
    let cashInput = document.getElementById('cashInput').value;
    let cash = parseFloat(cashInput) || 0;

    let change = cash - total;

    let changeEl = document.getElementById('changeAmount');
    if (change >= 0) {
        changeEl.innerText = '₱' + change.toFixed(2);
        changeEl.style.color = "#2E7D32"; // Green
    } else {
        changeEl.innerText = 'Insufficient Cash';
        changeEl.style.color = "#c62828"; // Red
    }
}

let globalOrderId = null; // Store ID for printing

function processOrder() {
    let cart = JSON.parse(localStorage.getItem('posCart')) || [];
    if(cart.length === 0) {
        alert("Cart is empty!");
        return;
    }

    // Get Money values
    let totalText = document.getElementById('grandTotal').innerText.replace('₱', '');
    let total = parseFloat(totalText);
    let cash = parseFloat(document.getElementById('cashInput').value);

    // Validation
    if (isNaN(cash) || cash < total) {
        alert("Please enter sufficient cash amount.");
        return;
    }

    // Disable button to prevent double click
    document.getElementById('btnConfirm').innerText = "Processing...";
    document.getElementById('btnConfirm').disabled = true;

    // SEND DATA TO PHP
    fetch('process_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            cart: cart,
            total: total,
            cash: cash
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // SUCCESS LOGIC
            alert("Order Success! Change: ₱" + (cash - total).toFixed(2));
            
            // 1. Clear Cart
            localStorage.removeItem('posCart'); 
            
            // 2. Save Order ID globally
            globalOrderId = data.order_id; 

            // 3. Swap Buttons
            document.getElementById('btnConfirm').style.display = 'none'; // Hide Confirm
            document.getElementById('btnPrint').style.display = 'block'; // Show Print
            document.getElementById('btnNew').style.display = 'block';   // Show New Order
            
            // 4. Disable Inputs
            document.getElementById('cashInput').disabled = true;
            let qtyButtons = document.querySelectorAll('.qty-btn, .remove-btn');
            qtyButtons.forEach(btn => btn.disabled = true); // Lock the table

        } else {
            // ERROR LOGIC
            alert("Order Failed: " + data.message);
            document.getElementById('btnConfirm').innerText = "Confirm Purchase";
            document.getElementById('btnConfirm').disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("An error occurred processing the request.");
        document.getElementById('btnConfirm').innerText = "Confirm Purchase";
        document.getElementById('btnConfirm').disabled = false;
    });
}

// Function to open the receipt in a new window
function openReceipt() {
    if (globalOrderId) {
        // Open receipt.php with the order ID
        window.open('receipt.php?order_id=' + globalOrderId, '_blank', 'width=400,height=600');
    }
}