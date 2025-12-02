// Items Page JavaScript
let allItems = [];

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    // Store all items for filtering
    const foodCards = document.querySelectorAll('.food-card');
    allItems = Array.from(foodCards).map(card => ({
        element: card,
        id: card.dataset.id,
        name: card.dataset.name.toLowerCase(),
        category: card.dataset.category,
        price: parseFloat(card.dataset.price)
    }));
});

function showSuccessMessage(message) {
    const msgDiv = document.createElement('div');
    msgDiv.className = 'success-message';
    msgDiv.innerHTML = `<span>✔</span> ${message}`;
    document.body.appendChild(msgDiv);
    setTimeout(() => msgDiv.remove(), 3000);
}

function updateCartTotals() {
    let subtotal = 0;
    document.querySelectorAll('.cart-item').forEach(item => {
        const itemId = item.dataset.orderItemId;
        const qtyElement = item.querySelector(`[data-item-id="${itemId}"].qty-display`);
        const priceElement = item.querySelector(`[data-item-id="${itemId}"].item-price`);
        if (qtyElement && priceElement) {
            const qty = parseInt(qtyElement.textContent);
            const unitPrice = parseFloat(priceElement.dataset.price);
            const itemTotal = qty * unitPrice;
            priceElement.textContent = `Rs. ${itemTotal.toFixed(2)}`;
            subtotal += itemTotal;
        }
    });
    const deliveryFee = 150;
    const tax = subtotal * 0.05;
    const total = subtotal + deliveryFee + tax;
    document.getElementById('subtotal').textContent = `Rs. ${subtotal.toFixed(2)}`;
    document.getElementById('tax').textContent = `Rs. ${tax.toFixed(2)}`;
    document.getElementById('total').textContent = `Rs. ${total.toFixed(2)}`;
}

function addToCart(itemId, itemName, price) {
    const btn = event.target;
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="loading"></span>';
    
    fetch('api/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `item_id=${encodeURIComponent(itemId)}&item_name=${encodeURIComponent(itemName)}&price=${price}&quantity=1`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<span>✓</span> Added';
            btn.classList.add('added');
            showSuccessMessage('Item added to cart!');
            setTimeout(() => location.reload(), 500);
        } else {
            alert('❌ ' + (data.message || 'Failed to add item'));
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ An error occurred');
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    });
}

function removeFromCart(orderItemId) {
    if (!confirm('Remove this item?')) return;
    fetch('api/remove_from_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `order_item_id=${orderItemId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const item = document.querySelector(`[data-order-item-id="${orderItemId}"]`);
            item.style.animation = 'slideOut 0.3s';
            setTimeout(() => {
                item.remove();
                const cartCount = document.querySelectorAll('.cart-item').length;
                const cartCountElem = document.getElementById('cartCount');
                const cartToggleCount = document.getElementById('cartToggleCount');
                if (cartCountElem) cartCountElem.textContent = cartCount;
                if (cartToggleCount) cartToggleCount.textContent = cartCount;
                if (cartCount === 0) {
                    document.getElementById('cartContent').innerHTML = `
                        <div class="cart-empty">
                            <div class="cart-empty-icon">🛒</div>
                            <p>Your cart is empty</p>
                            <p style="font-size: 13px; margin-top: 10px;">Add some delicious items to get started!</p>
                        </div>
                    `;
                } else {
                    updateCartTotals();
                }
                showSuccessMessage('Item removed');
            }, 300);
        } else {
            alert('❌ ' + (data.message || 'Failed'));
        }
    });
}

function updateQuantity(orderItemId, change) {
    const qtyElement = document.querySelector(`[data-item-id="${orderItemId}"].qty-display`);
    const currentQty = parseInt(qtyElement.textContent);
    const newQty = currentQty + change;
    if (newQty < 1) {
        removeFromCart(orderItemId);
        return;
    }
    const buttons = event.target.closest('.quantity-controls').querySelectorAll('.qty-btn');
    buttons.forEach(btn => btn.disabled = true);
    fetch('api/update_cart_quantity.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `order_item_id=${orderItemId}&change=${change}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            qtyElement.textContent = newQty;
            updateCartTotals();
            showSuccessMessage(change > 0 ? 'Quantity increased' : 'Quantity decreased');
        } else {
            alert('❌ ' + (data.message || 'Failed'));
        }
        buttons.forEach(btn => btn.disabled = false);
    })
    .catch(error => {
        console.error('Error:', error);
        buttons.forEach(btn => btn.disabled = false);
    });
}

function clearCart() {
    if (!confirm('Clear entire cart?')) return;
    fetch('api/clear_cart.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('cartContent').innerHTML = `
                <div class="cart-empty">
                    <div class="cart-empty-icon">🛒</div>
                    <p>Your cart is empty</p>
                    <p style="font-size: 13px; margin-top: 10px;">Add some delicious items to get started!</p>
                </div>
            `;
            const cartCountElem = document.getElementById('cartCount');
            const cartToggleCount = document.getElementById('cartToggleCount');
            if (cartCountElem) cartCountElem.textContent = '0';
            if (cartToggleCount) cartToggleCount.textContent = '0';
            showSuccessMessage('Cart cleared');
        } else {
            alert('❌ ' + (data.message || 'Failed'));
        }
    });
}

// Mobile cart toggle
function toggleCartMobile(forceOpen) {
    const sidebar = document.getElementById('cartSidebar');
    const btn = document.getElementById('cartToggleBtn');
    if (!sidebar || !btn) return;
    const isOpen = sidebar.classList.contains('open');
    const shouldOpen = typeof forceOpen !== 'undefined' ? forceOpen : !isOpen;
    if (shouldOpen) {
        sidebar.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
    } else {
        sidebar.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
    }
}

// Close cart when clicking outside (mobile behavior)
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('cartSidebar');
    const btn = document.getElementById('cartToggleBtn');
    if (!sidebar || !btn) return;
    if (window.innerWidth > 768) return; // only on small screens
    const target = e.target;
    if (!sidebar.classList.contains('open')) return;
    if (!sidebar.contains(target) && !btn.contains(target)) {
        toggleCartMobile(false);
    }
});

function proceedToCheckout() {
    window.location.href = '?page=place_order';
}

function filterItems() {
    const searchElem = document.getElementById('searchInput');
    const search = searchElem ? searchElem.value.toLowerCase() : '';
    const category = document.getElementById('categoryFilter').value;
    const priceRange = document.getElementById('priceFilter').value;
    
    let visibleCount = 0;
    
    allItems.forEach(item => {
        const matchSearch = !search || item.name.includes(search);
        const matchCategory = !category || item.category === category;
        
        // Price range filtering
        let matchPrice = true;
        if (priceRange) {
            if (priceRange === '0-500') {
                matchPrice = item.price <= 500;
            } else if (priceRange === '500-1000') {
                matchPrice = item.price >= 500 && item.price <= 1000;
            } else if (priceRange === '1000-2000') {
                matchPrice = item.price >= 1000 && item.price <= 2000;
            } else if (priceRange === '2000+') {
                matchPrice = item.price > 2000;
            }
        }
        
        const isVisible = matchSearch && matchCategory && matchPrice;
        item.element.style.display = isVisible ? 'flex' : 'none';
        
        if (isVisible) visibleCount++;
    });
    
    // Update items count (only if element exists) — removed visual count by default in PHP
    const itemsCountElem = document.getElementById('itemsCount');
    if (itemsCountElem) itemsCountElem.textContent = `Showing ${visibleCount} items`;
}

function sortItems() {
    const sortBy = document.getElementById('sortSelect').value;
    const grid = document.getElementById('foodGrid');
    const cards = Array.from(grid.querySelectorAll('.food-card'));
    
    cards.sort((a, b) => {
        if (sortBy === 'price-low') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (sortBy === 'price-high') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
        if (sortBy === 'name') return a.dataset.name.localeCompare(b.dataset.name);
        return 0;
    });
    
    cards.forEach(card => grid.appendChild(card));
}

function clearFilters() {
    const searchElem = document.getElementById('searchInput');
    if (searchElem) searchElem.value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('priceFilter').value = '';
    document.getElementById('sortSelect').value = '';
    filterItems();
}

// Add slideOut animation style
const style = document.createElement('style');
style.textContent = '@keyframes slideOut { to { opacity: 0; transform: translateX(20px); } }';
document.head.appendChild(style);