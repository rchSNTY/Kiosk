 // Existing popup functions
        function openLoginPopup() {
            document.getElementById('loginPopupOverlay').classList.add('active');
        }

        function closeLoginPopup() {
            document.getElementById('loginPopupOverlay').classList.remove('active');
        }

        function openSignupPopup() {
            document.getElementById('signupPopupOverlay').classList.add('active');
        }

        function closeSignupPopup() {
            document.getElementById('signupPopupOverlay').classList.remove('active');
        }

        function closePopupOutside(event) {
            if (event.target.classList.contains('popup-overlay')) {
                closeLoginPopup();
                closeSignupPopup();
            }
        }

        function switchToSignup() {
            closeLoginPopup();
            openSignupPopup();
        }

        function switchToLogin() {
            closeSignupPopup();
            openLoginPopup();
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }

        // 1. SIDEBAR FILTERING LOGIC
function filterProducts(event, element) {
    event.preventDefault(); // Prevent page jump

    // 1. Get Data from the clicked link
    let category = element.getAttribute('data-category');
    let headerText = element.getAttribute('data-header');
    let descText = element.getAttribute('data-desc');

    // 2. Update Sidebar Active State
    let items = document.querySelectorAll('.menu .item');
    items.forEach(item => item.classList.remove('active'));
    element.classList.add('active');

    // 3. Update the Page Header Text
    // Make sure your HTML has id="categoryHeader" containing an h3 and p
    let headerContainer = document.getElementById('categoryHeader');
    if (headerContainer) {
        headerContainer.querySelector('h3').innerText = headerText;
        headerContainer.querySelector('p').innerText = descText;
    }

    // 4. Filter the Product Cards
    let products = document.querySelectorAll('.product-card');

    products.forEach(card => {
        let productCategory = card.getAttribute('data-category');

        if (category === 'all') {
            card.style.display = 'flex'; 
        } else {
            if (productCategory === category) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        }
    });
}

// 2. CART LOGIC (Using LocalStorage)
function addToCart(id, name, price) {
    // Get existing cart from storage or start empty array
    let cart = JSON.parse(localStorage.getItem('posCart')) || [];

    // Check if product already exists in cart
    let existingItem = cart.find(item => item.id === id);

    if (existingItem) {
        existingItem.qty += 1; // Increase quantity
    } else {
        // Add new item
        cart.push({
            id: id,
            name: name,
            price: price,
            qty: 1
        });
    }

    // Save back to storage
    localStorage.setItem('posCart', JSON.stringify(cart));

    // Show Dialog/Alert
    alert(name + " has been added to your order!");
}