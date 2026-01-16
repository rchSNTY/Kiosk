function openProductModal() {
    document.getElementById('productModal').style.display = 'flex';
}

function closeProductModal() {
    document.getElementById('productModal').style.display = 'none';
}

// Function to update stock
function updateStock(id) {
    // 1. Ask user for the new stock amount using a browser prompt
    let newStock = prompt("Enter the new stock quantity:");

    // 2. Check if user pressed OK (not null) and didn't leave it empty
    if (newStock !== null && newStock.trim() !== "") {
        
        // 3. Validate that the input is a number and not negative
        if (!isNaN(newStock) && newStock >= 0) {
            // 4. Redirect to the PHP handler
            window.location.href = 'update_stock.php?id=' + id + '&stock=' + newStock;
        } else {
            alert("Please enter a valid numeric stock value.");
        }
    }
}

// Function for Delete
function deleteProduct(id) {
    if(confirm('Are you sure you want to delete this product?')) {
        window.location.href = 'delete_product.php?id=' + id;
    }
}

// Function to show/hide popups
function togglePopup(id, show) {
    const popup = document.getElementById(id);
    if (popup) {
        popup.style.display = show ? 'flex' : 'none';
    }
}

// Function to close popup when clicking outside
function closeOutside(event, id) {
    if (event.target.id === id) {
        togglePopup(id, false);
    }
}

// Image Preview Logic (from previous steps, ensuring you have it)
function previewImage(event) {
    const reader = new FileReader();
    const output = document.getElementById('imgPreview');
    reader.onload = function() {
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}

function openProductModal() {
    document.getElementById('productModal').style.display = 'flex';
}

function closeProductModal() {
    document.getElementById('productModal').style.display = 'none';
}

// Table Search Logic
function searchTable() {
    let input = document.getElementById("tableSearch");
    let filter = input.value.toUpperCase();
    let table = document.getElementById("productTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let nameCol = tr[i].getElementsByTagName("td")[1];
        let skuCol = tr[i].getElementsByTagName("td")[0];
        if (nameCol || skuCol) {
            let txtValue = (nameCol.textContent || nameCol.innerText) + 
                           (skuCol.textContent || skuCol.innerText);
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}